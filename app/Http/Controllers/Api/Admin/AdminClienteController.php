<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use Illuminate\Http\JsonResponse;

class AdminClienteController extends Controller
{
    public function index(): JsonResponse
    {
        $clientes = Cliente::with('usuario')
            ->withCount(['disenos', 'pedidos'])
            ->orderByDesc('id_cliente')
            ->get();

        return response()->json(['data' => $clientes]);
    }
}
