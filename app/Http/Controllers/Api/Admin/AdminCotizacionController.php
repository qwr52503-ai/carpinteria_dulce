<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cotizacion;
use App\Models\Diseno;
use App\Services\PersonalizacionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminCotizacionController extends Controller
{
    public function index(PersonalizacionService $persService): JsonResponse
    {
        $cotizaciones = Cotizacion::query()
            ->with(array_merge([
                'diseno.cliente.usuario',
                'diseno.mueble.categoria',
                'diseno.madera',
                'diseno.acabado',
                'pedido.estadoPedido',
            ], array_map(fn ($r) => "diseno.{$r}", PersonalizacionService::allRelations())))
            ->orderByDesc('id_cotizacion')
            ->get()
            ->map(function (Cotizacion $c) use ($persService) {
                $arr = $c->toArray();
                $arr['personalizacion_resumen'] = $c->diseno
                    ? $persService->extractFromDiseno($c->diseno)
                    : ['tipo' => null, 'label' => null, 'datos' => null];

                return $arr;
            });

        $disenos = Diseno::query()
            ->with(array_merge([
                'cliente.usuario',
                'mueble.categoria',
                'madera',
                'acabado',
                'cotizaciones.pedido.estadoPedido',
            ], PersonalizacionService::allRelations()))
            ->orderByDesc('id_diseno')
            ->get()
            ->map(function (Diseno $d) use ($persService) {
                $arr = $d->toArray();
                $arr['personalizacion_resumen'] = $persService->extractFromDiseno($d);

                return $arr;
            });

        return response()->json([
            'data' => $cotizaciones,
            'disenos' => $disenos,
        ]);
    }

    public function confirmar(Request $request, int $id): JsonResponse
    {
        $cotizacion = Cotizacion::with(['diseno', 'pedido.pagos'])->findOrFail($id);

        $validated = $request->validate([
            'estado_cotizacion' => ['required', 'in:pendiente,en_revision,confirmada,rechazada'],
            'precio_final' => ['required', 'numeric', 'min:1', 'max:999999999.99'],
            'observaciones_admin' => ['required', 'string', 'max:2000'],
        ], [
            'precio_final.required' => 'El precio final es obligatorio.',
            'observaciones_admin.required' => 'Las observaciones del administrador son obligatorias.',
        ]);

        $nuevoEstado = $validated['estado_cotizacion'] ?? 'confirmada';

        if ($nuevoEstado === 'confirmada' && empty($validated['precio_final']) && $cotizacion->precio_final === null) {
            return response()->json([
                'message' => 'Debes indicar el precio final para confirmar la cotización.',
            ], 422);
        }

        $precioFinal = isset($validated['precio_final'])
            ? round((float) $validated['precio_final'], 2)
            : ($cotizacion->precio_final !== null ? (float) $cotizacion->precio_final : null);

        if ($cotizacion->pedido && $precioFinal !== null) {
            $pagado = round((float) $cotizacion->pedido->pagos->sum('monto'), 2);
            if ($precioFinal < $pagado) {
                return response()->json([
                    'message' => "El precio final no puede ser menor al total ya pagado (\${$pagado}).",
                ], 422);
            }
        }

        DB::transaction(function () use ($cotizacion, $nuevoEstado, $precioFinal, $validated): void {
            $cotizacion->update([
                'estado_cotizacion' => $nuevoEstado,
                'precio_final' => $precioFinal,
                'observaciones_admin' => $validated['observaciones_admin'] ?? $cotizacion->observaciones_admin,
            ]);

            if ($cotizacion->pedido && $nuevoEstado === 'confirmada' && $precioFinal !== null) {
                $cotizacion->pedido->update([
                    'monto_total' => $precioFinal,
                ]);
            }
        });

        $cotizacion->refresh()->load(['diseno.cliente.usuario', 'diseno.mueble', 'pedido.estadoPedido']);

        return response()->json([
            'message' => $nuevoEstado === 'confirmada'
                ? 'Cotización confirmada con éxito.'
                : 'Cotización actualizada correctamente.',
            'data' => $cotizacion,
        ]);
    }
}
