<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pago;
use App\Models\Pedido;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminPagoController extends Controller
{
    public function index(int $id): JsonResponse
    {
        $pedido = Pedido::with(['pagos' => fn ($q) => $q->orderByDesc('fecha_pago')->orderByDesc('id_pago')])->findOrFail($id);
        $totalPagado = round((float) $pedido->pagos->sum('monto'), 2);
        $saldoPendiente = round(max(0, (float) $pedido->monto_total - $totalPagado), 2);

        return response()->json([
            'data' => $pedido->pagos,
            'resumen' => [
                'pedido_id' => $pedido->id_pedido,
                'monto_total' => number_format((float) $pedido->monto_total, 2, '.', ''),
                'total_pagado' => number_format($totalPagado, 2, '.', ''),
                'saldo_pendiente' => number_format($saldoPendiente, 2, '.', ''),
            ],
        ]);
    }

    public function store(Request $request, int $id): JsonResponse
    {
        $pedido = Pedido::with('pagos')->findOrFail($id);

        $validated = $request->validate([
            'monto' => ['required', 'numeric', 'gt:0', 'max:999999999.99'],
            'metodo_pago' => ['required', 'in:efectivo,transferencia,deposito,tarjeta'],
            'comprobante_url' => ['nullable', 'string', 'max:255'],
            'comprobante' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ], [
            'monto.gt' => 'El monto del pago debe ser mayor que cero.',
            'metodo_pago.in' => 'El método de pago debe ser efectivo, transferencia, depósito o tarjeta.',
        ]);

        $metodoDb = $validated['metodo_pago'] === 'deposito' ? 'transferencia' : $validated['metodo_pago'];

        $montoNuevo = round((float) $validated['monto'], 2);
        $totalPagado = round((float) $pedido->pagos->sum('monto'), 2);
        $montoTotal = round((float) $pedido->monto_total, 2);

        if (round($totalPagado + $montoNuevo, 2) > $montoTotal) {
            $saldo = number_format(max(0, $montoTotal - $totalPagado), 2, '.', '');

            return response()->json([
                'message' => "La suma de los pagos no puede superar el monto total del pedido. Saldo pendiente disponible: \${$saldo}.",
            ], 422);
        }

        $comprobanteUrl = $validated['comprobante_url'] ?? null;
        if ($request->hasFile('comprobante')) {
            $file = $request->file('comprobante');
            $dir = public_path('uploads/comprobantes');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = 'pago_'.$pedido->id_pedido.'_'.time().'_'.Str::random(5).'.'.$file->getClientOriginalExtension();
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
