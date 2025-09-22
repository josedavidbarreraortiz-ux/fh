<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\PedidoController;

Route::post('/register', [AuthController::class,'register']);
Route::post('/login', [AuthController::class,'login']);

Route::get('/productos', [ProductoController::class,'index']);
Route::get('/productos/{id}', [ProductoController::class,'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class,'logout']);
    Route::get('/me', [AuthController::class,'me']);

    Route::get('/cliente/perfil', [ClienteController::class,'perfil']);
    Route::get('/cliente/pedidos', [PedidoController::class,'misPedidos']);
    Route::post('/cliente/pedidos', [PedidoController::class,'store']);

    Route::middleware('role:Administrador')->group(function () {
        Route::post('/productos', [ProductoController::class,'store']);
        Route::get('/admin/pedidos', [PedidoController::class,'index']);
        Route::get('/admin/inventario', [InventarioController::class,'index']);
        Route::post('/admin/inventario', [InventarioController::class,'store']);
    });

    Route::middleware('role:proveedor')->group(function () {
        Route::get('/proveedor/inventario', [InventarioController::class,'index']);
        Route::post('/proveedor/inventario', [InventarioController::class,'store']);
    });
});
