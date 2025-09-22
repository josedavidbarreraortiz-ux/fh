<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use App\Models\VentaDetalle;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\MetodoPago;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with(['cliente', 'metodoPago', 'user'])
                      ->orderBy('venta_fecha', 'desc')
                      ->paginate(15);
        
        return view('admin.ventas.index', compact('ventas'));
    }

    public function show($id)
    {
        $venta = Venta::with(['cliente.user', 'metodoPago', 'detalles.producto'])
                     ->findOrFail($id);
        
        return view('admin.ventas.show', compact('venta'));
    }

    public function create()
    {
        $clientes = Cliente::with('user')->get();
        $productos = Producto::where('producto_estado', 'Disponible')->get();
        $metodosPago = MetodoPago::all();
        
        return view('admin.ventas.create', compact('clientes', 'productos', 'metodosPago'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:cliente,cliente_id',
            'metodo_pago_id' => 'required|exists:metodos_pago,metodo_pago_id',
            'productos' => 'required|array',
            'productos.*.id' => 'required|exists:productos,producto_id',
            'productos.*.cantidad' => 'required|integer|min:1'
        ]);

        // Crear venta
        $venta = Venta::create([
            'venta_codigo' => time(),
            'cliente_id' => $request->cliente_id,
            'metodo_pago_id' => $request->metodo_pago_id,
            'venta_fecha' => now(),
            'venta_hora' => now()->format('H:i:s'),
            'venta_total' => 0,
            'user_id' => auth()->id()
        ]);

        $total = 0;
        $cantidadTotal = 0;

        // Crear detalles de venta
        foreach ($request->productos as $item) {
            $producto = Producto::find($item['id']);
            $subtotal = $producto->producto_precio_venta * $item['cantidad'];
            
            VentaDetalle::create([
                'venta_codigo' => $venta->venta_codigo,
                'producto_id' => $producto->producto_id,
                'venta_detalle_cantidad' => $item['cantidad'],
                'venta_detalle_precio_venta' => $producto->producto_precio_venta,
                'subtotal' => $subtotal
            ]);

            $total += $subtotal;
            $cantidadTotal += $item['cantidad'];
        }

        // Actualizar total de venta
        $venta->update([
            'venta_total' => $total,
            'cantidad' => $cantidadTotal
        ]);

        return redirect()->route('admin.ventas.show', $venta->venta_codigo)
                         ->with('success', 'Venta registrada exitosamente.');
    }
}