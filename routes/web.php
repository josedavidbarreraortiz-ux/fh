<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Admin\InventarioController;
use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\PDFController;
use Barryvdh\DomPDF\Facade\Pdf;


/* ------------------ Páginas Públicas ------------------ */
Route::get('/', fn() => view('index'))->name('home');
Route::get('/auth', fn() => view('form'))->name('auth.form');
Route::post('/login', [WebAuthController::class, 'login'])->name('login.post');
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');
Route::post('/register', [WebAuthController::class, 'register'])->name('register.post');

/* ------------------ Productos ------------------ */
Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
Route::get('/productos/{id}', [ProductoController::class, 'show'])->name('producto.show');
Route::get('/productos/categoria/{id}', [ProductoController::class, 'porCategoria'])->name('productos.categoria');

/* ------------------ PQRS ------------------ */
Route::get('/pqrs', fn() => view('pqrs'))->name('pqrs.form');
Route::get('/pdf/test', [PDFController::class, 'productosPDF']);


/* ------------------ Cliente ------------------ */
Route::middleware(['auth', 'role:cliente'])->group(function () {
    Route::get('/cliente/dashboard', fn() => view('cliente.client_dashboard'))->name('dashboard.cliente');
    Route::get('/cliente/compras', fn() => view('cliente.purchase'))->name('mis.compras');
    Route::post('/cliente/profile/update', [ClienteController::class, 'updateProfile'])->name('cliente.profile.update');
    Route::get('/checkout', [CompraController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/store', [CompraController::class, 'store'])->name('checkout.store');
});

/* ------------------ Administración ------------------ */
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin.email'])->group(function () {
    
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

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

    // Inventario por producto
    Route::get('productos/{id}/inventario', [\App\Http\Controllers\Admin\ProductoController::class, 'inventory'])->name('productos.inventory');
    Route::put('productos/{id}/inventario', [\App\Http\Controllers\Admin\ProductoController::class, 'updateInventory'])->name('productos.inventory.update');

    // Garantías
    Route::get('garantias/productos', [\App\Http\Controllers\Admin\GarantiaController::class, 'productos'])->name('garantias.productos');

    // Movimientos de inventario
    Route::post('inventario/{id}/movimiento', [\App\Http\Controllers\Admin\InventarioController::class, 'movimiento'])->name('inventario.movimiento');

    Route::get('productos/pdf', [PDFController::class, 'productosPDF'])
    ->name('productos.pdf');

    





        Route::get('categorias/{categoria_id}/productos', [CategoriaController::class, 'productos'])
        ->name('categorias.productos');
});
