<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\MovimientoInventario;
use App\Models\Inventario;   // ← ESTA LÍNEA ES CRÍTICA
use App\Models\Producto;
use App\Models\Venta;
use App\Models\User;


class MovimientoInventarioController extends Controller
{
    /**
     * Listado de movimientos
     */
    public function index()
    {
        $movimientos = MovimientoInventario::with(['producto', 'user'])
            ->orderBy('movimiento_fecha', 'desc')
            ->paginate(20);

        return view('admin.movimientos_inventario.index', compact('movimientos'));
    }

    /**
     * Formulario para crear un nuevo movimiento
     */
    public function create()
    {
        $productos = Producto::all();
        return view('admin.movimientos_inventario.create', compact('productos'));
    }

    /**
     * Guardar un movimiento de inventario
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'producto_id'       => 'required|exists:productos,producto_id',
            'movimiento_tipo'   => 'required|in:entrada,salida,venta,ajuste',
            'movimiento_cantidad' => 'required|integer|min:1',
            'movimiento_fecha'  => 'required|date',
            'movimiento_motivo' => 'required|string|max:255',
            'user_id'           => 'required|exists:users,id',
            'venta_id'          => 'nullable|exists:ventas,venta_id',
        ], [
            'producto_id.required' => 'El producto es obligatorio.',
            'movimiento_tipo.required' => 'El tipo de movimiento es obligatorio.',
            'movimiento_cantidad.required' => 'La cantidad es obligatoria.',
            'movimiento_cantidad.min' => 'La cantidad debe ser al menos 1.',
            'movimiento_fecha.required' => 'La fecha es obligatoria.',
            'movimiento_motivo.required' => 'El motivo es obligatorio.',
            'user_id.exists' => 'El usuario no existe.',
            'venta_id.exists' => 'La venta no existe.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Obtener stock actual para referencia
        $inventario = \App\Models\Inventario::where('producto_id', $request->producto_id)->first();
        $stockAnterior = $inventario ? $inventario->inventario_stock_actual : 0;

        $data = $request->only([
            'producto_id',
            'movimiento_tipo',
            'movimiento_cantidad',
            'movimiento_fecha',
            'movimiento_motivo',
            'user_id',
            'venta_id'
        ]);

        $data['movimiento_stock_anterior'] = $stockAnterior;
        

        // El trigger en la BD actualizará el stock y el stock nuevo
        MovimientoInventario::create($data);

        return redirect()->route('admin.movimientos-inventario.index')
            ->with('success', 'Movimiento de inventario registrado exitosamente.');
    }

    /**
     * Mostrar un movimiento
     */
    public function show(MovimientoInventario $movimientoInventario)
    {
        return view('admin.movimientos_inventario.show', compact('movimientoInventario'));
    }

    /**
     * Editar movimiento
     */
    public function edit(MovimientoInventario $movimientoInventario)
    {
        $productos = Producto::all();
        return view('admin.movimientos_inventario.edit', compact('movimientoInventario', 'productos'));
    }

    /**
     * Actualizar movimiento
     */
    public function update(Request $request, MovimientoInventario $movimientoInventario)
    {
        // Podrías aplicar reglas similares al store()
    }

    /**
     * Eliminar movimiento
     */
    public function destroy(MovimientoInventario $movimientoInventario)
    {
        $movimientoInventario->delete();
        return redirect()->route('admin.movimientos-inventario.index')
            ->with('success', 'Movimiento eliminado correctamente.');
    }
}
