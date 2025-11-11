<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Inventario;
use App\Models\Categoria;
use App\Models\MetodoPago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class AdminDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin.email']);
    }

    public function index()
    {
        // Estadísticas en tiempo real - solo datos que existen en la BD
        $stats = [
            'total_ventas' => Venta::sum('venta_total') ?? 0,
            'total_productos' => Producto::count(),
            'total_clientes' => Cliente::count(),
            'total_categorias' => Categoria::where('estado', 1)->count(),
            'stock_critico' => Inventario::whereColumn('inventario_stock_actual', '<=', 'inventario_stock_minimo')->count(),
            'ventas_mes_actual' => Venta::whereMonth('venta_fecha', Carbon::now()->month)->count(),
            'ventas_hoy' => Venta::whereDate('venta_fecha', today())->count(),
        ];

        // Últimas ventas con relaciones - CORRECCIÓN: usar tabla 'cliente' en lugar de 'clientes'
        $ultimasVentas = Venta::with(['metodoPago'])
            ->join('cliente', 'ventas.cliente_id', '=', 'cliente.cliente_id')
            ->join('users', 'cliente.user_id', '=', 'users.id')
            ->select('ventas.*', 'users.name as cliente_nombre')
            ->orderBy('venta_fecha', 'desc')
            ->orderBy('venta_hora', 'desc')
            ->take(5)
            ->get();

        // Productos con stock crítico
        $stockCritico = Inventario::with('producto')
            ->whereColumn('inventario_stock_actual', '<=', 'inventario_stock_minimo')
            ->orderBy('inventario_stock_actual', 'asc')
            ->take(5)
            ->get();

        // Ventas del mes (gráfico)
        $ventasPorDia = Venta::select(
                DB::raw('DATE(venta_fecha) as fecha'),
                DB::raw('COUNT(*) as cantidad'),
                DB::raw('SUM(venta_total) as total')
            )
            ->whereMonth('venta_fecha', Carbon::now()->month)
            ->groupBy('fecha')
            ->orderBy('fecha')
            ->get();

        // Top productos más vendidos - CORRECCIÓN: usar tabla 'venta_detalle' en lugar de 'venta_detalles'
        $topProductos = DB::table('venta_detalle')
            ->join('productos', 'venta_detalle.producto_id', '=', 'productos.producto_id')
            ->select(
                'productos.producto_nombre',
                DB::raw('SUM(venta_detalle.venta_detalle_cantidad) as total_vendido')
            )
            ->groupBy('productos.producto_id', 'productos.producto_nombre')
            ->orderBy('total_vendido', 'desc')
            ->take(5)
            ->get();

        // Datos para el gráfico de Chart.js
        $chartData = [
            'meses' => ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
            'ventas' => [],
            'movimientos' => []
        ];

        // Obtener ventas y movimientos por mes del año actual
        for ($i = 1; $i <= 12; $i++) {
            $ventasMes = Venta::whereYear('venta_fecha', Carbon::now()->year)
                             ->whereMonth('venta_fecha', $i)
                             ->sum('venta_total');
            $chartData['ventas'][] = $ventasMes ?? 0;

            // Movimientos de inventario por mes (usando la tabla correcta)
            $movimientosMes = DB::table('movimientos_inventario')
                                ->whereYear('movimiento_fecha', Carbon::now()->year)
                                ->whereMonth('movimiento_fecha', $i)
                                ->count();
            $chartData['movimientos'][] = $movimientosMes ?? 0;
        }

        return view('admin.dashboard', compact(
            'stats', 
            'ultimasVentas', 
            'stockCritico', 
            'ventasPorDia',
            'topProductos',
            'chartData'
        ));
    }
    public function create()
{
    $categorias = \App\Models\Categoria::where('estado', 1)->get();
    $atributos = \App\Models\Atributo::with('valores')->get();
    
    return view('admin.productos.create', compact('categorias', 'atributos'));
}
}