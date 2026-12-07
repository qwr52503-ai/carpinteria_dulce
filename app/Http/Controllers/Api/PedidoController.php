<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BitacoraEstadoPedido;
use App\Models\Cotizacion;
use App\Models\Diseno;
use App\Models\EstadoPedido;
use App\Models\Pago;
use App\Models\Pedido;
use App\Services\PersonalizacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PedidoController extends Controller
{
    public function index(Request $request, PersonalizacionService $persService): JsonResponse
    {
        $cliente = $request->user()->cliente;
        if (! $cliente) {
            return response()->json(['message' => 'El usuario no tiene perfil de cliente registrado.'], 422);
        }

        $pedidos = Pedido::query()
            ->where('cliente_id', $cliente->id_cliente)
            ->with(array_merge([
                'cotizacion.diseno.mueble.categoria',
                'cotizacion.diseno.madera',
                'cotizacion.diseno.acabado',
                'estadoPedido',
                'pagos',
                'bitacoras.estadoPedido',
            ], array_map(fn ($r) => "cotizacion.diseno.{$r}", PersonalizacionService::allRelations())))
            ->orderByDesc('id_pedido')
            ->get()
            ->map(function (Pedido $pedido) use ($persService) {
                $totalPagado = round((float) $pedido->pagos->sum('monto'), 2);
                $saldoPendiente = round(max(0, (float) $pedido->monto_total - $totalPagado), 2);
                $diseno = $pedido->cotizacion?->diseno;
                $pers = $diseno ? $persService->extractFromDiseno($diseno) : ['tipo' => null, 'label' => null, 'datos' => null];

                $arr = $pedido->toArray();
                $arr['total_pagado'] = number_format($totalPagado, 2, '.', '');
                $arr['saldo_pendiente'] = number_format($saldoPendiente, 2, '.', '');
                $arr['personalizacion_resumen'] = $pers;

                return $arr;
            });

        return response()->json([
            'data' => $pedidos,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $cliente = $request->user()->cliente;
        if (! $cliente) {
            return response()->json(['message' => 'El usuario no tiene perfil de cliente registrado.'], 422);
        }

        $validated = $request->validate([
            'diseno_id' => ['required', 'integer', 'exists:diseno,id_diseno'],
        ]);

        $diseno = Diseno::with(['cotizaciones.pedido'])->findOrFail($validated['diseno_id']);

        if ($diseno->cliente_id !== $cliente->id_cliente) {
            return response()->json(['message' => 'No tienes permiso para solicitar un pedido de este diseño.'], 403);
        }

        if ($diseno->cotizaciones()->whereHas('pedido')->exists()) {
            return response()->json([
                'message' => 'Este diseño ya tiene un pedido registrado.',
            ], 422);
        }

        $estadoInicial = EstadoPedido::where('nombre_estado', 'Pendiente')->first()
            ?? EstadoPedido::orderBy('id_estado_pedido')->firstOrFail();

        $pedido = DB::transaction(function () use ($diseno, $cliente, $estadoInicial): Pedido {
            $cotizacion = $diseno->cotizaciones()
                ->doesntHave('pedido')
                ->whereIn('estado_cotizacion', ['confirmada', 'en_revision', 'pendiente'])
                ->latest('id_cotizacion')
                ->first();

            if (! $cotizacion) {
                $cotizacion = Cotizacion::create([
                    'diseno_id' => $diseno->id_diseno,
                    'precio_final' => null,
                    'observaciones_admin' => null,
                    'estado_cotizacion' => 'pendiente',
                ]);
            }

            $montoTotal = $cotizacion->precio_final !== null
                ? (float) $cotizacion->precio_final
                : (float) $diseno->precio_estimado;

            $pedido = Pedido::create([
                'cotizacion_id' => $cotizacion->id_cotizacion,
                'cliente_id' => $cliente->id_cliente,
                'fecha_entrega_estimada' => null,
                'monto_total' => round($montoTotal, 2),
                'estado_pedido_id' => $estadoInicial->id_estado_pedido,
            ]);

            $diseno->update(['estado' => 'en_pedido']);

            BitacoraEstadoPedido::create([
                'pedido_id' => $pedido->id_pedido,
                'estado_pedido_id' => $estadoInicial->id_estado_pedido,
                'comentario' => 'Pedido registrado por el cliente. Cotización pendiente de confirmación por el administrador.',
            ]);

            return $pedido;
        });

        $pedido->load(['cotizacion.diseno.mueble', 'cotizacion.diseno.madera', 'cotizacion.diseno.acabado', 'estadoPedido', 'bitacoras.estadoPedido', 'pagos']);

        return response()->json([
            'message' => 'Pedido registrado correctamente en estado Pendiente.',
            'data' => $pedido,
        ], 201);
    }

    public function seguimiento(Request $request, int $id, PersonalizacionService $persService): JsonResponse
    {
        $cliente = $request->user()->cliente;
        $pedido = Pedido::with(array_merge([
            'cotizacion.diseno.mueble.categoria',
            'cotizacion.diseno.madera',
            'cotizacion.diseno.acabado',
            'estadoPedido',
            'pagos',
            'bitacoras' => fn ($q) => $q->with('estadoPedido')->orderBy('fecha_cambio')->orderBy('id_bitacora'),
        ], array_map(fn ($r) => "cotizacion.diseno.{$r}", PersonalizacionService::allRelations())))
            ->findOrFail($id);

        if ($request->user()->rol !== 'admin' && (! $cliente || $pedido->cliente_id !== $cliente->id_cliente)) {
            return response()->json(['message' => 'No tienes permiso para consultar este pedido.'], 403);
        }

        $estados = EstadoPedido::orderBy('id_estado_pedido')->get();
        $totalPagado = round((float) $pedido->pagos->sum('monto'), 2);
        $saldoPendiente = round(max(0, (float) $pedido->monto_total - $totalPagado), 2);
        $diseno = $pedido->cotizacion?->diseno;
        $pers = $diseno ? $persService->extractFromDiseno($diseno) : ['tipo' => null, 'label' => null, 'datos' => null];

        return response()->json([
            'data' => [
                'pedido' => $pedido,
                'personalizacion' => $pers,
                'estados_secuencia' => $estados,
                'bitacora' => $pedido->bitacoras,
                'pagos' => $pedido->pagos,
                'total_pagado' => number_format($totalPagado, 2, '.', ''),
                'saldo_pendiente' => number_format($saldoPendiente, 2, '.', ''),
            ],
        ]);
    }

    public function registrarPago(Request $request, int $id): JsonResponse
    {
        $cliente = $request->user()->cliente;
        $pedido = Pedido::with('pagos')->findOrFail($id);

        if (! $cliente || $pedido->cliente_id !== $cliente->id_cliente) {
            return response()->json(['message' => 'No tienes permiso para registrar pagos en este pedido.'], 403);
        }

        $validated = $request->validate([
            'monto' => ['required', 'numeric', 'gt:0', 'max:999999999.99'],
            'metodo_pago' => ['required', 'in:efectivo,transferencia,deposito,tarjeta'],
            'comprobante' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'comprobante_url' => ['nullable', 'string', 'max:255'],
        ], [
            'monto.required' => 'El monto del pago es obligatorio.',
            'monto.gt' => 'El monto del pago debe ser mayor que cero.',
            'metodo_pago.required' => 'Debes seleccionar un método de pago.',
            'metodo_pago.in' => 'El método de pago debe ser efectivo, transferencia, depósito o tarjeta.',
        ]);

        $metodoEntrada = $validated['metodo_pago'];
        // La columna pago.metodo_pago en MySQL es ENUM('efectivo','transferencia','tarjeta')
        $metodoDb = $metodoEntrada === 'deposito' ? 'transferencia' : $metodoEntrada;

        $montoNuevo = round((float) $validated['monto'], 2);
        $totalPagado = round((float) $pedido->pagos->sum('monto'), 2);
        $montoTotal = round((float) $pedido->monto_total, 2);

        if (round($totalPagado + $montoNuevo, 2) > $montoTotal) {
            $saldo = number_format(max(0, $montoTotal - $totalPagado), 2, '.', '');

            return response()->json([
                'message' => "La suma de los pagos no puede superar el monto total del pedido. Saldo pendiente: \${$saldo}.",
            ], 422);
        }

        $comprobanteUrl = $validated['comprobante_url'] ?? null;
        if ($request->hasFile('comprobante')) {
            $file = $request->file('comprobante');
            $dir = public_path('uploads/comprobantes');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = 'pago_cliente_'.$pedido->id_pedido.'_'.time().'_'.Str::random(5).'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $comprobanteUrl = '/uploads/comprobantes/'.$filename;
        }

        $pago = Pago::create([
            'pedido_id' => $pedido->id_pedido,
            'monto' => $montoNuevo,
            'metodo_pago' => $metodoDb,
            'comprobante_url' => $comprobanteUrl,
        ]);

        $nuevoTotalPagado = round($totalPagado + $montoNuevo, 2);
        $nuevoSaldo = round(max(0, $montoTotal - $nuevoTotalPagado), 2);

        return response()->json([
            'message' => 'Pago registrado correctamente.',
            'data' => $pago,
            'resumen' => [
                'monto_total' => number_format($montoTotal, 2, '.', ''),
                'total_pagado' => number_format($nuevoTotalPagado, 2, '.', ''),
                'saldo_pendiente' => number_format($nuevoSaldo, 2, '.', ''),
            ],
        ], 201);
    }
}
