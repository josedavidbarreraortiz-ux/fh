<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proveedor;
use App\Models\OrdenCompra;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    public function index()
    {
        $proveedores = Proveedor::withCount('ordenesCompra')
                               ->orderBy('proveedor_nombre')
                               ->paginate(15);
        
        return view('admin.proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        return view('admin.proveedores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'proveedor_nombre' => 'required|string|max:100|unique:proveedores,proveedor_nombre',
            'proveedor_contacto' => 'required|string|max:100',
            'proveedor_telefono' => 'required|string|max:20',
            'proveedor_email' => 'required|email|unique:proveedores,proveedor_email',
            'proveedor_direccion' => 'required|string|max:255'
        ]);

        Proveedor::create([
            'proveedor_id' => Proveedor::max('proveedor_id') + 1,
            'proveedor_nombre' => $request->proveedor_nombre,
            'proveedor_contacto' => $request->proveedor_contacto,
            'proveedor_telefono' => $request->proveedor_telefono,
            'proveedor_email' => $request->proveedor_email,
            'proveedor_direccion' => $request->proveedor_direccion,
            'estado' => 1
        ]);

        return redirect()->route('admin.proveedores.index')
                         ->with('success', 'Proveedor creado exitosamente.');
    }

    public function show($id)
    {
        $proveedor = Proveedor::with(['ordenesCompra' => function($query) {
            $query->orderBy('fecha_orden', 'desc');
        }])->findOrFail($id);

        $estadisticas = [
            'total_ordenes' => $proveedor->ordenesCompra->count(),
            'total_compras' => $proveedor->ordenesCompra->sum('total_order'),
            'ultima_compra' => $proveedor->ordenesCompra->first()
        ];

        return view('admin.proveedores.show', compact('proveedor', 'estadisticas'));
    }

    public function edit($id)
    {
        $proveedor = Proveedor::findOrFail($id);
        return view('admin.proveedores.edit', compact('proveedor'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'proveedor_nombre' => 'required|string|max:100|unique:proveedores,proveedor_nombre,' . $id . ',proveedor_id',
            'proveedor_contacto' => 'required|string|max:100',
            'proveedor_telefono' => 'required|string|max:20',
            'proveedor_email' => 'required|email|unique:proveedores,proveedor_email,' . $id . ',proveedor_id',
            'proveedor_direccion' => 'required|string|max:255',
            'estado' => 'required|boolean'
        ]);

        $proveedor = Proveedor::findOrFail($id);
        $proveedor->update($request->all());

        return redirect()->route('admin.proveedores.index')
                         ->with('success', 'Proveedor actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $proveedor = Proveedor::findOrFail($id);
        
        // Verificar si tiene órdenes de compra asociadas
        if ($proveedor->ordenesCompra()->count() > 0) {
            return redirect()->route('admin.proveedores.index')
                             ->with('error', 'No se puede eliminar el proveedor porque tiene órdenes de compra asociadas.');
        }

        $proveedor->delete();

        return redirect()->route('admin.proveedores.index')
                         ->with('success', 'Proveedor eliminado exitosamente.');
    }

    public function cambiarEstado($id)
    {
        $proveedor = Proveedor::findOrFail($id);
        $proveedor->update([
            'estado' => !$proveedor->estado
        ]);

        $estado = $proveedor->estado ? 'activado' : 'desactivado';
        return redirect()->route('admin.proveedores.index')
                         ->with('success', "Proveedor {$estado} exitosamente.");
    }
}