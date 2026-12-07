<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\CategoriaMueble;
use App\Models\Cliente;
use App\Models\Cotizacion;
use App\Models\Diseno;
use App\Models\EstadoPedido;
use App\Models\Mueble;
use App\Models\Pago;
use App\Models\Pedido;
use Illuminate\Http\JsonResponse;

class AdminDashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $clientesCount = Cliente::count();
        $mueblesActivosCount = Mueble::where('activo', true)->count();
        $disenosCount = Diseno::count();
        $cotizacionesPendientesCount = Cotizacion::whereIn('estado_cotizacion', ['pendiente', 'en_revision'])->count();
        $pedidosCount = Pedido::count();

        $pedidosEnFabricacionCount = Pedido::whereHas(
            'estadoPedido',
            fn ($q) => $q->where('nombre_estado', 'En fabricación')
        )->count();

        $pedidosEntregadosCount = Pedido::whereHas(
            'estadoPedido',
            fn ($q) => $q->where('nombre_estado', 'Entregado')
        )->count();

        $ingresosPagosTotal = round((float) Pago::sum('monto'), 2);

        $pedidosPorEstado = EstadoPedido::query()
            ->withCount('pedidos')
            ->orderBy('id_estado_pedido')
            ->get()
            ->map(fn (EstadoPedido $e) => [
                'estado' => $e->nombre_estado,
                'total' => $e->pedidos_count,
            ]);

        $metodos = ['efectivo', 'transferencia', 'tarjeta'];
        $pagosAgrupados = Pago::query()
            ->selectRaw('metodo_pago, COALESCE(SUM(monto), 0) as total, COUNT(*) as cantidad')
            ->groupBy('metodo_pago')
            ->get()
            ->keyBy('metodo_pago');

        $ingresosPorMetodo = collect($metodos)->map(fn (string $m) => [
            'metodo' => ucfirst($m),
            'total' => round((float) ($pagosAgrupados[$m]->total ?? 0), 2),
            'cantidad' => (int) ($pagosAgrupados[$m]->cantidad ?? 0),
        ]);

        $mueblesPorCategoria = CategoriaMueble::query()
            ->withCount(['muebles' => fn ($q) => $q->where('activo', true)])
            ->orderBy('id_categoria')
            ->get()
            ->map(fn (CategoriaMueble $c) => [
                'categoria' => $c->nombre,
                'total' => $c->muebles_count,
            ]);

        $estadosCot = ['pendiente', 'en_revision', 'confirmada', 'rechazada'];
        $cotAgrupadas = Cotizacion::query()
            ->selectRaw('estado_cotizacion, COUNT(*) as total')
            ->groupBy('estado_cotizacion')
            ->pluck('total', 'estado_cotizacion');

        $cotizacionesPorEstado = collect($estadosCot)->map(fn (string $est) => [
            'estado' => $est,
            'total' => (int) ($cotAgrupadas[$est] ?? 0),
        ]);

        return response()->json([
            'data' => [
                'resumen' => [
                    'clientes' => $clientesCount,
                    'muebles_activos' => $mueblesActivosCount,
                    'disenos_guardados' => $disenosCount,
                    'cotizaciones_pendientes' => $cotizacionesPendientesCount,
                    'pedidos_registrados' => $pedidosCount,
                    'pedidos_en_fabricacion' => $pedidosEnFabricacionCount,
                    'pedidos_entregados' => $pedidosEntregadosCount,
                    'ingresos_pagos' => $ingresosPagosTotal,
                ],
                'graficas' => [
                    'pedidos_por_estado' => $pedidosPorEstado,
                    'ingresos_por_metodo' => $ingresosPorMetodo,
                    'muebles_por_categoria' => $mueblesPorCategoria,
                    'cotizaciones_por_estado' => $cotizacionesPorEstado,
                ],
            ],
        ]);
    }
}
