<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AdminDashboardController;

/* ------------------ Páginas Públicas ------------------ */
Route::get('/', fn() => view('index'))->name('home');
Route::get('/auth', fn() => view('form'))->name('auth.form');
Route::post('/login', [WebAuthController::class,'login'])->name('login.post');
Route::post('/logout', [WebAuthController::class,'logout'])->name('logout');
Route::post('/register', [WebAuthController::class, 'register'])->name('register.post');

/* ------------------ Productos ------------------ */
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
Route::get('/productos/{id}', [ProductoController::class, 'show'])->name('producto.show');
Route::get('/productos/categoria/{id}', [ProductoController::class, 'porCategoria'])->name('productos.categoria');

/* ------------------ PQRS ------------------ */
Route::get('/pqrs', fn() => view('pqrs'))->name('pqrs.form');

/* ------------------ Cliente ------------------ */
Route::middleware(['auth', 'role:cliente'])->group(function () {
    Route::get('/cliente/dashboard', function () {
        return view('cliente.client_dashboard');
    })->name('dashboard.cliente');

    Route::get('/cliente/compras', fn() => view('cliente.purchase'))->name('mis.compras');
    Route::post('/cliente/profile/update', [ClienteController::class, 'updateProfile'])
        ->name('cliente.profile.update');

    // Checkout
    Route::get('/checkout', [CompraController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/store', [CompraController::class, 'store'])->name('checkout.store');
});

/* ------------------ Administración ------------------ */
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin.email'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // CRUDs principales
    Route::resource('productos', \App\Http\Controllers\Admin\ProductoController::class);
    Route::resource('ventas', \App\Http\Controllers\Admin\VentaController::class);
    Route::resource('clientes', \App\Http\Controllers\Admin\ClienteController::class);
    Route::resource('inventario', \App\Http\Controllers\Admin\InventarioController::class);
    Route::resource('proveedores', \App\Http\Controllers\Admin\ProveedorController::class);
    Route::resource('ordenes-compra', \App\Http\Controllers\Admin\OrdenCompraController::class);
    Route::resource('garantias', \App\Http\Controllers\Admin\GarantiaController::class);
    Route::resource('pqrs', \App\Http\Controllers\Admin\PqrsController::class);
    Route::resource('categorias', \App\Http\Controllers\Admin\CategoriaController::class);
    Route::resource('metodos-pago', \App\Http\Controllers\Admin\MetodoPagoController::class);
    Route::resource('ubicaciones', \App\Http\Controllers\Admin\UbicacionController::class);
    Route::resource('usuarios', \App\Http\Controllers\Admin\UserController::class);
    Route::resource('movimientos-inventario', \App\Http\Controllers\Admin\MovimientoInventarioController::class);

    // Rutas adicionales de inventario para productos
    Route::get('productos/{id}/inventario', [\App\Http\Controllers\Admin\ProductoController::class, 'inventory'])
         ->name('productos.inventory');
    Route::put('productos/{id}/inventario', [\App\Http\Controllers\Admin\ProductoController::class, 'updateInventory'])
         ->name('productos.inventory.update');

    // Ejemplo de ruta adicional (garantías con productos asociados)
    Route::get('garantias/productos', [\App\Http\Controllers\Admin\GarantiaController::class, 'productos'])
         ->name('garantias.productos');
});
