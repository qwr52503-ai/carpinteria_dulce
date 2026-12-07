<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\BitacoraEstadoPedido;
use App\Models\EstadoPedido;
use App\Models\Pedido;
use App\Services\PersonalizacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPedidoController extends Controller
{
    public const ORDEN_ESTADOS = [
        'Pendiente',
        'En revisión',
        'Aceptado',
        'En fabricación',
        'Terminado',
        'Entregado',
    ];

    public function index(PersonalizacionService $persService): JsonResponse
    {
        $estadosOrdenados = EstadoPedido::orderBy('id_estado_pedido')->get();
        $idsSecuencia = $estadosOrdenados->pluck('id_estado_pedido')->values()->all();

        $pedidos = Pedido::query()
            ->with(array_merge([
                'cliente.usuario',
                'cotizacion.diseno.mueble.categoria',
                'cotizacion.diseno.madera',
                'cotizacion.diseno.acabado',
                'estadoPedido',
                'pagos',
                'bitacoras' => fn ($q) => $q->with('estadoPedido')->orderBy('fecha_cambio')->orderBy('id_bitacora'),
            ], array_map(fn ($r) => "cotizacion.diseno.{$r}", PersonalizacionService::allRelations())))
            ->orderByDesc('id_pedido')
            ->get()
            ->map(function (Pedido $pedido) use ($estadosOrdenados, $idsSecuencia, $persService) {
                $totalPagado = round((float) $pedido->pagos->sum('monto'), 2);
                $saldoPendiente = round(max(0, (float) $pedido->monto_total - $totalPagado), 2);
                $idxActual = array_search($pedido->estado_pedido_id, $idsSecuencia, true);
                $siguienteEstado = ($idxActual !== false && isset($estadosOrdenados[$idxActual + 1]))
                    ? $estadosOrdenados[$idxActual + 1]
                    : null;

                $diseno = $pedido->cotizacion?->diseno;
                $pers = $diseno ? $persService->extractFromDiseno($diseno) : ['tipo' => null, 'label' => null, 'datos' => null];

                $arr = $pedido->toArray();
                $arr['total_pagado'] = number_format($totalPagado, 2, '.', '');
                $arr['saldo_pendiente'] = number_format($saldoPendiente, 2, '.', '');
                $arr['siguiente_estado'] = $siguienteEstado;
                $arr['personalizacion_resumen'] = $pers;

                return $arr;
            });

        return response()->json([
            'data' => $pedidos,
            'estados_secuencia' => $estadosOrdenados,
        ]);
    }

    public function actualizarEstado(Request $request, int $id): JsonResponse
    {
        $pedido = Pedido::with(['cotizacion', 'estadoPedido'])->findOrFail($id);

        $validated = $request->validate([
            'estado_pedido_id' => ['required', 'integer', 'exists:estado_pedido,id_estado_pedido'],
            'comentario' => ['required', 'string', 'max:1000'],
            'fecha_entrega_estimada' => ['nullable', 'date'],
        ]);

        $estados = EstadoPedido::orderBy('id_estado_pedido')->get()->values();
        $idsSecuencia = $estados->pluck('id_estado_pedido')->all();

        $idxActual = array_search($pedido->estado_pedido_id, $idsSecuencia, true);
        $idxObjetivo = array_search((int) $validated['estado_pedido_id'], $idsSecuencia, true);

        if ($idxActual === false || $idxObjetivo === false) {
            return response()->json(['message' => 'Secuencia de estados no válida.'], 422);
        }

        if ($idxObjetivo <= $idxActual) {
            return response()->json([
                'message' => 'No se permite retroceder ni repetir el estado del pedido.',
            ], 422);
        }

        if ($idxObjetivo !== $idxActual + 1) {
            $esperado = $estados[$idxActual + 1]->nombre_estado ?? 'siguiente estado';

            return response()->json([
                'message' => "No se permite saltar estados. El siguiente estado permitido es: {$esperado}.",
            ], 422);
        }

        $estadoObjetivo = $estados[$idxObjetivo];

        // Regla obligatoria: no puede pasar a fabricación hasta que la cotización esté confirmada
        if (
            mb_strtolower($estadoObjetivo->nombre_estado) === 'en fabricación'
            && $pedido->cotizacion?->estado_cotizacion !== 'confirmada'
        ) {
            return response()->json([
                'message' => 'El pedido no puede pasar a "En fabricación" hasta que la cotización esté confirmada por un administrador.',
            ], 422);
        }

        DB::transaction(function () use ($pedido, $estadoObjetivo, $validated): void {
            $updateData = ['estado_pedido_id' => $estadoObjetivo->id_estado_pedido];
            if (! empty($validated['fecha_entrega_estimada'])) {
                $updateData['fecha_entrega_estimada'] = $validated['fecha_entrega_estimada'];
            }

            $pedido->update($updateData);

            BitacoraEstadoPedido::create([
                'pedido_id' => $pedido->id_pedido,
                'estado_pedido_id' => $estadoObjetivo->id_estado_pedido,
                'comentario' => trim((string) ($validated['comentario'] ?? "Cambio de estado a {$estadoObjetivo->nombre_estado}.")),
            ]);
        });

        $pedido->refresh()->load([
            'cliente.usuario',
            'cotizacion',
            'estadoPedido',
            'pagos',
            'bitacoras' => fn ($q) => $q->with('estadoPedido')->orderBy('fecha_cambio')->orderBy('id_bitacora'),
        ]);

        return response()->json([
            'message' => "Estado del pedido actualizado a \"{$estadoObjetivo->nombre_estado}\" y registrado en bitácora.",
            'data' => $pedido,
        ]);
    }
}
