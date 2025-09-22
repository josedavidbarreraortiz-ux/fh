<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MovimientoInventario;
use App\Models\Producto;
use App\Models\User;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class MovimientoInventarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = MovimientoInventario::with(['producto', 'user', 'venta']); // Eager load relaciones

        // Búsqueda
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('producto', function ($pq) use ($search) {
                    $pq->where('producto_nombre', 'like', "%{$search}%")
                       ->orWhere('producto_codigo_bar', 'like', "%{$search}%");
                })->orWhereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%")
                       ->orWhere('email', 'like', "%{$search}%");
                })->orWhere('movimiento_motivo', 'like', "%{$search}%");
            });
        }

        // Filtros
        if ($request->filled('tipo')) {
            $query->porTipo($request->tipo);
        }
        if ($request->filled('producto_id')) {
            $query->where('producto_id', $request->producto_id);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('venta_id')) {
            $query->where('venta_id', $request->venta_id);
        }
        // Filtros por fecha (rango)
        if ($request->filled('fecha_inicio') && $request->filled('fecha_fin')) {
            $query->porFecha($request->fecha_inicio, $request->fecha_fin);
        } elseif ($request->filled('fecha_inicio')) {
            $query->whereDate('movimiento_fecha', '>=', $request->fecha_inicio);
        } elseif ($request->filled('fecha_fin')) {
            $query->whereDate('movimiento_fecha', '<=', $request->fecha_fin);
        }

        $movimientos = $query->orderBy('movimiento_fecha', 'desc')->paginate(10);

        // Variables para filtros en vista
        $productos = Producto::select('producto_id', 'producto_nombre')->get();
        $usuarios = User::select('id', 'name')->get();
        $ventas = Venta::select('venta_codigo as id', 'venta_codigo')->get(); // Usar venta_codigo como ID visible
        $tipos = ['ENTRADA' => 'Entrada', 'SALIDA' => 'Salida'];

        return view('admin.movimientos-inventario.index', compact('movimientos', 'productos', 'usuarios', 'ventas', 'tipos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $productos = Producto::select('producto_id', 'producto_nombre')->get();
        $usuarios = User::select('id', 'name')->get();
        $ventas = Venta::select('venta_codigo as id', 'venta_codigo')->get();
        $tipos = ['ENTRADA' => 'Entrada', 'SALIDA' => 'Salida'];

        return view('admin.movimientos-inventario.create', compact('productos', 'usuarios', 'ventas', 'tipos'));
    }

    /**
     * Store a newly created resource in storage.
     * Nota: El trigger en BD actualizará el stock automáticamente.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'producto_id' => 'required|exists:productos,producto_id',
            'movimiento_tipo' => 'required|in:ENTRADA,SALIDA',
            'movimiento_cantidad' => 'required|integer|min:1',
            'movimiento_fecha' => 'required|date',
            'movimiento_motivo' => 'required|string|max:255',
            'user_id' => 'nullable|exists:users,id',
            'venta_id' => 'nullable|exists:ventas,venta_codigo',
            'movimiento_stock_anterior' => 'nullable|integer',
            'movimiento_stock_nuevo' => 'nullable|integer',
        ], [
            'producto_id.required' => 'Seleccione un producto.',
            'producto_id.exists' => 'El producto no existe.',
            'movimiento_tipo.required' => 'Seleccione el tipo de movimiento.',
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

        // Obtener stock actual para referencia (opcional, ya que el trigger lo maneja)
        $inventario = Inventario::where('producto_id', $request->producto_id)->first();
        $stockAnterior = $inventario ? $inventario->inventario_stock_actual : 0;

        $data = $request->only([
            'producto_id', 'movimiento_tipo', 'movimiento_cantidad',
            'movimiento_fecha', 'movimiento_motivo', 'user_id', 'venta_id'
        ]);
        $data['movimiento_stock_anterior'] = $request->movimiento_stock_anterior ?? $stockAnterior;

        // El trigger calculará movimiento_stock_nuevo y actualizará inventario
        MovimientoInventario::create($data);

        return redirect()->route('admin.movimientos-inventario.index')
            ->with('success', 'Movimiento de inventario registrado exitosamente. El stock ha sido actualizado.');
    }

    /**
     * Display the specified resource.
     */
    public function show(MovimientoInventario $movimientoInventario)
    {
        $movimientoInventario->load(['producto', 'user', 'venta']);

        $estadisticas = [
            'stock_anterior' => $movimientoInventario->movimiento_stock_anterior,
            'stock_nuevo' => $movimientoInventario->movimiento_stock_nuevo,
            'diferencia' => $movimientoInventario->diferencia_stock,
        ];

        return view('admin.movimientos-inventario.show', compact('movimientoInventario', 'estadisticas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MovimientoInventario $movimientoInventario)
    {
        $productos = Producto::select('producto_id', 'producto_nombre')->get();
        $usuarios = User::select('id', 'name')->get();
        $ventas = Venta::select('venta_codigo as id', 'venta_codigo')->get();
        $tipos = ['ENTRADA' => 'Entrada', 'SALIDA' => 'Salida'];

        return view('admin.movimientos-inventario.edit', compact('movimientoInventario', 'productos', 'usuarios', 'ventas', 'tipos'));
    }

    /**
     * Update the specified resource in storage.
     * Nota: Al actualizar, el trigger ajustará el stock basado en los valores nuevos.
     */
    public function update(Request $request, MovimientoInventario $movimientoInventario)
    {
        $validator = Validator::make($request->all(), [
            'producto_id' => 'required|exists:productos,producto_id',
            'movimiento_tipo' => 'required|in:ENTRADA,SALIDA',
            'movimiento_cantidad' => 'required|integer|min:1',
            'movimiento_fecha' => 'required|date',
            'movimiento_motivo' => 'required|string|max:255',
            'user_id' => 'nullable|exists:users,id',
            'venta_id' => 'nullable|exists:ventas,venta_codigo',
            'movimiento_stock_anterior' => 'nullable|integer',
            'movimiento_stock_nuevo' => 'nullable|integer',
        ], [
            // Mismos mensajes que en store
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Obtener stock actual para referencia
        $inventario = Inventario::where('producto_id', $request->producto_id)->first();
        $stockAnterior = $inventario ? $inventario->inventario_stock_actual : 0;

        $data = $request->only([
            'producto_id', 'movimiento_tipo', 'movimiento_cantidad',
            'movimiento_fecha', 'movimiento_motivo', 'user_id', 'venta_id'
        ]);
        $data['movimiento_stock_anterior'] = $request->movimiento_stock_anterior ?? $stockAnterior;

        // El trigger manejará el stock_nuevo y actualización de inventario
        $movimientoInventario->update($data);

        return redirect()->route('admin.movimientos-inventario.index')
            ->with('success', 'Movimiento actualizado exitosamente. El stock ha sido ajustado.');
    }

    /**
     * Remove the specified resource from storage.
     * Nota: Eliminar un movimiento revertirá el stock vía trigger (si se configura), pero aquí solo eliminamos el registro.
     */
    public function destroy(MovimientoInventario $movimientoInventario)
    {
        // Opcional: Verificar si está asociado a una venta (no eliminar si es crítico)
        if ($movimientoInventario->venta_id && Venta::find($movimientoInventario->venta_id)) {
            return redirect()->back()
                ->with('error', 'No se puede eliminar este movimiento porque está asociado a una venta.');
        }

        // Antes de eliminar, el stock se revertirá manualmente si es necesario (o vía trigger en DELETE si lo configuras)
        $stockAnterior = $movimientoInventario->movimiento_stock_anterior;
        $productoId = $movimientoInventario->producto_id;

        // Revertir stock manualmente (ya que DELETE no tiene trigger por defecto)
        $inventario = Inventario::where('producto_id', $productoId)->first();
        if ($inventario) {
            $inventario->update(['inventario_stock_actual' => $stockAnterior]);
        }

        $movimientoInventario->delete();

        return redirect()->route('admin.movimientos-inventario.index')
            ->with('success', 'Movimiento eliminado y stock revertido exitosamente.');
    }
}
