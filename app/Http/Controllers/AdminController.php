<?php
namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Venta;
use App\Models\Inventario;
use App\Models\OrdenCompra;
use App\Models\Pago;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin.email']);
    }

    public function index()
    {
        // Datos básicos para el dashboard
        $totalProductos = Producto::count();
        $totalClientes = Cliente::count();
        $totalVentas = Venta::count();
        $ventasHoy = Venta::whereDate('venta_fecha', today())->count();
        
        // Datos recientes para mostrar en el dashboard
        $productosRecientes = Producto::with('categoria')->latest()->take(5)->get();
        $ventasRecientes = Venta::with(['cliente', 'metodoPago'])
                                ->latest('venta_fecha')
                                ->take(10)
                                ->get();
        
        return view('admin.dashboard', compact(
            'totalProductos',
            'totalClientes', 
            'totalVentas',
            'ventasHoy',
            'productosRecientes',
            'ventasRecientes'
        ));
    }

    // Métodos específicos para cada sección
    public function productos()
    {
        $productos = Producto::with('categoria')->paginate(20);
        return view('admin.productos', compact('productos'));
    }

    public function clientes()
    {
        $clientes = Cliente::with('users')->paginate(20);
        return view('admin.clientes', compact('clientes'));
    }

    public function ventas()
    {
        $ventas = Venta::with(['cliente', 'metodoPago', 'ventaDetalles.producto'])
                       ->orderBy('venta_fecha', 'desc')
                       ->paginate(20);
        return view('admin.ventas', compact('ventas'));
    }

    public function inventario()
    {
        $inventarios = Inventario::with('producto')->paginate(20);
        return view('admin.inventario', compact('inventarios'));
    }
}