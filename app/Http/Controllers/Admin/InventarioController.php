<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventario;
use App\Models\Producto;
use App\Models\Ubicacion;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function index()
    {
        $inventario = Inventario::with(['producto', 'producto.categoria', 'ubicacion'])
                               ->orderBy('inventario_stock_actual', 'asc')
                               ->paginate(15);
        
        $stockCritico = Inventario::with('producto')
                                 ->whereColumn('inventario_stock_actual', '<=', 'inventario_stock_minimo')
                                 ->count();

        return view('admin.inventario.index', compact('inventario', 'stockCritico'));
    }

    public function show($id)
    {
        $inventario = Inventario::with(['producto', 'producto.categoria', 'ubicacion', 'movimientos'])
                               ->findOrFail($id);
        
        $movimientos = MovimientoInventario::with(['producto', 'user'])
                                          ->where('producto_id', $inventario->producto_id)
                                          ->orderBy('movimiento_fecha', 'desc')
                                          ->paginate(10);

        return view('admin.inventario.show', compact('inventario', 'movimientos'));
    }

    public function edit($id)
    {
        $inventario = Inventario::with('producto')->findOrFail($id);
        $ubicaciones = Ubicacion::where('ubicacion_estado', 1)->get();
        
        return view('admin.inventario.edit', compact('inventario', 'ubicaciones'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'inventario_stock_actual' => 'required|integer|min:0',
            'inventario_stock_minimo' => 'required|integer|min:0',
            'inventario_stock_maximo' => 'nullable|integer|min:0',
            'inventario_ubicacion' => 'nullable|string|max:100',
            'observaciones' => 'nullable|string|max:500'
        ]);

        $inventario = Inventario::findOrFail($id);
        
        // Guardar stock anterior para el movimiento
        $stockAnterior = $inventario->inventario_stock_actual;
        $stockNuevo = $request->inventario_stock_actual;

        $inventario->update([
            'inventario_stock_actual' => $stockNuevo,
            'inventario_stock_minimo' => $request->inventario_stock_minimo,
            'inventario_stock_maximo' => $request->inventario_stock_maximo,
            'inventario_ubicacion' => $request->inventario_ubicacion,
            'observaciones' => $request->observaciones,
            'inventario_fecha_actualizacion' => now(),
            'user_id' => auth()->id()
        ]);

        // Registrar movimiento si el stock cambió
        if ($stockAnterior != $stockNuevo) {
            $tipoMovimiento = $stockNuevo > $stockAnterior ? 'ENTRADA' : 'SALIDA';
            $cantidadMovimiento = abs($stockNuevo - $stockAnterior);

            MovimientoInventario::create([
                'movimiento_id' => MovimientoInventario::max('movimiento_id') + 1,
                'producto_id' => $inventario->producto_id,
                'movimiento_tipo' => $tipoMovimiento,
                'movimiento_cantidad' => $cantidadMovimiento,
                'movimiento_fecha' => now(),
                'movimiento_motivo' => 'Ajuste manual de inventario',
                'user_id' => auth()->id(),
                'movimiento_stock_anterior' => $stockAnterior,
                'movimiento_stock_nuevo' => $stockNuevo
            ]);
        }

        return redirect()->route('admin.inventario.index')
                         ->with('success', 'Inventario actualizado exitosamente.');
    }

    public function stockCritico()
    {
        $stockCritico = Inventario::with(['producto', 'producto.categoria'])
                                 ->whereColumn('inventario_stock_actual', '<=', 'inventario_stock_minimo')
                                 ->orderBy('inventario_stock_actual', 'asc')
                                 ->paginate(20);

        return view('admin.inventario.stock-critico', compact('stockCritico'));
    }

    public function movimiento(Request $request, $id)
    {
        $request->validate([
            'movimiento_tipo' => 'required|in:ENTRADA,SALIDA',
            'movimiento_cantidad' => 'required|integer|min:1',
            'movimiento_motivo' => 'required|string|max:255'
        ]);

        $inventario = Inventario::findOrFail($id);

        $stockAnterior = $inventario->inventario_stock_actual;
        $stockNuevo = $request->movimiento_tipo == 'ENTRADA' 
            ? $stockAnterior + $request->movimiento_cantidad
            : $stockAnterior - $request->movimiento_cantidad;

        // Validar stock negativo
        if ($stockNuevo < 0) {
            return redirect()->back()
                             ->with('error', 'No hay suficiente stock para realizar esta salida.');
        }

        // Actualizar inventario
        $inventario->update([
            'inventario_stock_actual' => $stockNuevo,
            'inventario_fecha_actualizacion' => now(),
            'user_id' => auth()->id()
        ]);

        // Registrar movimiento
        MovimientoInventario::create([
            'movimiento_id' => MovimientoInventario::max('movimiento_id') + 1,
            'producto_id' => $inventario->producto_id,
            'movimiento_tipo' => $request->movimiento_tipo,
            'movimiento_cantidad' => $request->movimiento_cantidad,
            'movimiento_fecha' => now(),
            'movimiento_motivo' => $request->movimiento_motivo,
            'user_id' => auth()->id(),
            'movimiento_stock_anterior' => $stockAnterior,
            'movimiento_stock_nuevo' => $stockNuevo
        ]);

        return redirect()->route('admin.inventario.show', $id)
                         ->with('success', 'Movimiento de inventario registrado exitosamente.');
    }
}