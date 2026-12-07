<?php

use App\Http\Controllers\Api\Admin\AdminAcabadoController;
use App\Http\Controllers\Api\Admin\AdminCategoriaController;
use App\Http\Controllers\Api\Admin\AdminClienteController;
use App\Http\Controllers\Api\Admin\AdminCotizacionController;
use App\Http\Controllers\Api\Admin\AdminDashboardController;
use App\Http\Controllers\Api\Admin\AdminMaderaController;
use App\Http\Controllers\Api\Admin\AdminMuebleController;
use App\Http\Controllers\Api\Admin\AdminPagoController;
use App\Http\Controllers\Api\Admin\AdminPedidoController;
use App\Http\Controllers\Api\Admin\AdminReporteController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CatalogoController;
use App\Http\Controllers\Api\CotizacionController;
use App\Http\Controllers\Api\DisenoController;
use App\Http\Controllers\Api\PedidoController;
use Illuminate\Support\Facades\Route;

// Usuarios y autenticación (públicos)
Route::post('/usuarios/registrar', [AuthController::class, 'registrar']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Catálogo público y estimación de cotizaciones (visitantes y clientes)
Route::get('/categorias', [CatalogoController::class, 'categorias']);
Route::get('/muebles', [CatalogoController::class, 'muebles']);
Route::get('/maderas', [CatalogoController::class, 'maderas']);
Route::get('/acabados', [CatalogoController::class, 'acabados']);
Route::post('/cotizaciones/estimar', [CotizacionController::class, 'estimar']);

// Rutas autenticadas (cliente o admin)
Route::middleware('auth')->group(function (): void {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/usuario', [AuthController::class, 'usuario']);

    // Seguimiento accesible para cliente dueño o admin
    Route::get('/pedidos/{id}/seguimiento', [PedidoController::class, 'seguimiento'])
        ->whereNumber('id');
});

// Rutas exclusivas para clientes
Route::middleware(['auth', 'role:cliente'])->group(function (): void {
    Route::get('/disenos', [DisenoController::class, 'index']);
    Route::post('/disenos', [DisenoController::class, 'store']);
    Route::get('/disenos/{id}', [DisenoController::class, 'show'])->whereNumber('id');
    Route::put('/disenos/{id}', [DisenoController::class, 'update'])->whereNumber('id');
    Route::delete('/disenos/{id}', [DisenoController::class, 'destroy'])->whereNumber('id');

    Route::get('/pedidos', [PedidoController::class, 'index']);
    Route::post('/pedidos', [PedidoController::class, 'store']);
    Route::post('/pedidos/{id}/pagos', [PedidoController::class, 'registrarPago'])->whereNumber('id');
});

// Rutas exclusivas para administradores
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('/dashboard', [AdminDashboardController::class, 'index']);

    Route::get('/categorias', [AdminCategoriaController::class, 'index']);
    Route::post('/categorias', [AdminCategoriaController::class, 'store']);
    Route::put('/categorias/{id}', [AdminCategoriaController::class, 'update'])->whereNumber('id');
    Route::delete('/categorias/{id}', [AdminCategoriaController::class, 'destroy'])->whereNumber('id');

    Route::get('/muebles', [AdminMuebleController::class, 'index']);
    Route::post('/muebles', [AdminMuebleController::class, 'store']);
    Route::put('/muebles/{id}', [AdminMuebleController::class, 'update'])->whereNumber('id');
    Route::post('/muebles/{id}', [AdminMuebleController::class, 'update'])->whereNumber('id');
    Route::delete('/muebles/{id}', [AdminMuebleController::class, 'destroy'])->whereNumber('id');

    Route::get('/maderas', [AdminMaderaController::class, 'index']);
    Route::post('/maderas', [AdminMaderaController::class, 'store']);
    Route::put('/maderas/{id}', [AdminMaderaController::class, 'update'])->whereNumber('id');
    Route::delete('/maderas/{id}', [AdminMaderaController::class, 'destroy'])->whereNumber('id');

    Route::get('/acabados', [AdminAcabadoController::class, 'index']);
    Route::post('/acabados', [AdminAcabadoController::class, 'store']);
    Route::put('/acabados/{id}', [AdminAcabadoController::class, 'update'])->whereNumber('id');
    Route::delete('/acabados/{id}', [AdminAcabadoController::class, 'destroy'])->whereNumber('id');

    Route::get('/clientes', [AdminClienteController::class, 'index']);

    Route::get('/cotizaciones', [AdminCotizacionController::class, 'index']);
    Route::put('/cotizaciones/{id}/confirmar', [AdminCotizacionController::class, 'confirmar'])->whereNumber('id');

    Route::get('/pedidos', [AdminPedidoController::class, 'index']);
    Route::put('/pedidos/{id}/estado', [AdminPedidoController::class, 'actualizarEstado'])->whereNumber('id');
    Route::get('/pedidos/{id}/pagos', [AdminPagoController::class, 'index'])->whereNumber('id');
    Route::post('/pedidos/{id}/pagos', [AdminPagoController::class, 'store'])->whereNumber('id');

    Route::get('/reportes/{tipo}', [AdminReporteController::class, 'consultar']);
    Route::get('/reportes/{tipo}/pdf', [AdminReporteController::class, 'exportarPdf']);
    Route::get('/reportes/{tipo}/excel', [AdminReporteController::class, 'exportarExcel']);
});
