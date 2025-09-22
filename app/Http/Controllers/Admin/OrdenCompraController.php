<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrdenCompra;
use App\Models\Proveedor;
use App\Models\Producto;
use App\Models\OrdenCompraDetalle;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;

class OrdenCompraController extends Controller
{
    public function index()
    {
        $ordenes = OrdenCompra::with(['proveedor', 'detalles.producto'])
                            ->orderBy('fecha_orden', 'desc')
                            ->paginate(15);
        
        $estadisticas = [
            'total_ordenes' => OrdenCompra::count(),
            'ordenes_activas' => OrdenCompra::where('estado_order', 1)->count(),
            'total_compras' => OrdenCompra::sum('total_order')
        ];

        return view('admin.ordenes-compra.index', compact('ordenes', 'estadisticas'));
    }

    public function create(Request $request)
    {
        $proveedores = Proveedor::where('estado', 1)->get();
        $productos = Producto::with('inventario')->where('producto_estado', 'Disponible')->get();
        
        $proveedorSeleccionado = $request->proveedor_id ? Proveedor::find($request->proveedor_id) : null;

        return view('admin.ordenes-compra.create', compact('proveedores', 'productos', 'proveedorSeleccionado'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'proveedor_id' => 'required|exists:proveedores,proveedor_id',
            'productos' => 'required|array|min:1',
            'productos.*.id' => 'required|exists:productos,producto_id',
            'productos.*.cantidad' => 'required|integer|min:1',
            'productos.*.precio' => 'required|numeric|min:0',
            'observaciones' => 'nullable|string|max:500'
        ]);

        // Calcular total de la orden
        $total = 0;
        foreach ($request->productos as $producto) {
            $total += $producto['cantidad'] * $producto['precio'];
        }

        // Crear orden de compra
        $orden = OrdenCompra::create([
            'order_id' => OrdenCompra::max('order_id') + 1,
            'proveedor_id' => $request->proveedor_id,
            'total_order' => $total,
            'fecha_orden' => now(),
            'estado_order' => 1, // Activa
            'observaciones' => $request->observaciones
        ]);

        // Crear detalles de la orden
        foreach ($request->productos as $productoData) {
            $subtotal = $productoData['cantidad'] * $productoData['precio'];
            
            OrdenCompraDetalle::create([
                'orden_compra_id' => $orden->order_id,
                'producto_id' => $productoData['id'],
                'cantidad' => $productoData['cantidad'],
                'precio_unitario' => $productoData['precio'],
                'subtotal' => $subtotal
            ]);
        }

        return redirect()->route('admin.ordenes-compra.show', $orden->order_id)
                         ->with('success', 'Orden de compra creada exitosamente.');
    }

    public function show($id)
    {
        $orden = OrdenCompra::with(['proveedor', 'detalles.producto'])->findOrFail($id);
        return view('admin.ordenes-compra.show', compact('orden'));
    }

    public function edit($id)
    {
        $orden = OrdenCompra::with(['proveedor', 'detalles.producto'])->findOrFail($id);
        $proveedores = Proveedor::where('estado', 1)->get();
        $productos = Producto::with('inventario')->where('producto_estado', 'Disponible')->get();

        return view('admin.ordenes-compra.edit', compact('orden', 'proveedores', 'productos'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'proveedor_id' => 'required|exists:proveedores,proveedor_id',
            'estado_order' => 'required|boolean',
            'observaciones' => 'nullable|string|max:500'
        ]);

        $orden = OrdenCompra::findOrFail($id);
        $orden->update($request->all());

        return redirect()->route('admin.ordenes-compra.show', $orden->order_id)
                         ->with('success', 'Orden de compra actualizada exitosamente.');
    }

    public function destroy($id)
    {
        $orden = OrdenCompra::findOrFail($id);
        
        // Eliminar detalles primero
        $orden->detalles()->delete();
        $orden->delete();

        return redirect()->route('admin.ordenes-compra.index')
                         ->with('success', 'Orden de compra eliminada exitosamente.');
    }

    public function recibir($id)
    {
        $orden = OrdenCompra::with(['detalles.producto'])->findOrFail($id);
        
        if ($orden->estado_order == 0) {
            return redirect()->back()->with('error', 'La orden ya ha sido recibida anteriormente.');
        }

        // Actualizar inventario y registrar movimientos
        foreach ($orden->detalles as $detalle) {
            if ($detalle->producto) {
                $inventario = $detalle->producto->inventario;
                
                if ($inventario) {
                    $stockAnterior = $inventario->inventario_stock_actual;
                    $stockNuevo = $stockAnterior + $detalle->cantidad;

                    // Actualizar inventario
                    $inventario->update([
                        'inventario_stock_actual' => $stockNuevo,
                        'inventario_fecha_actualizacion' => now()
                    ]);

                    // Registrar movimiento
                    MovimientoInventario::create([
                        'movimiento_id' => MovimientoInventario::max('movimiento_id') + 1,
                        'producto_id' => $detalle->producto_id,
                        'movimiento_tipo' => 'ENTRADA',
                        'movimiento_cantidad' => $detalle->cantidad,
                        'movimiento_fecha' => now(),
                        'movimiento_motivo' => "Recepción orden compra #{$orden->order_id}",
                        'user_id' => auth()->id(),
                        'movimiento_stock_anterior' => $stockAnterior,
                        'movimiento_stock_nuevo' => $stockNuevo
                    ]);
                }
            }
        }

        // Marcar orden como recibida
        $orden->update(['estado_order' => 0]);

        return redirect()->route('admin.ordenes-compra.show', $orden->order_id)
                         ->with('success', 'Orden de compra recibida y inventario actualizado exitosamente.');
    }
}