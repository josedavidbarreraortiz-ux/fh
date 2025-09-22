<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Inventario;
use App\Models\Atributo;
use App\Models\AtributoValores;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Producto::with(['categoria', 'inventario'])
                            ->orderBy('producto_id', 'desc')
                            ->paginate(20);
        
        return view('admin.products_inventory', compact('productos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::where('estado', 1)->get();
        $atributos = Atributo::with('valores')->get();
        
        return view('admin.products_create', compact('categorias', 'atributos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'producto_nombre' => 'required|string|max:100',
            'producto_codigo_bar' => 'nullable|string|max:100|unique:productos,producto_codigo_bar',
            'producto_precio_venta' => 'required|numeric|min:0',
            'categoria_id' => 'required|exists:categoria,categoria_id',
            'producto_marca' => 'required|string|max:100',
            'tipo_unidad' => 'required|string|max:50',
            'especificacion' => 'nullable|string',
            'resumen' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'inventario_stock_actual' => 'required|integer|min:0',
            'inventario_stock_minimo' => 'required|integer|min:0',
            'inventario_stock_maximo' => 'required|integer|min:0',
            'inventario_ubicacion' => 'required|string|max:100'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Procesar imagen
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('productos', 'public');
        }

        // Crear producto
        $producto = Producto::create([
            'producto_codigo_bar' => $request->producto_codigo_bar,
            'producto_nombre' => $request->producto_nombre,
            'tipo_unidad' => $request->tipo_unidad,
            'producto_precio_venta' => $request->producto_precio_venta,
            'producto_marca' => $request->producto_marca,
            'producto_estado' => 'Disponible',
            'foto' => $fotoPath,
            'categoria_id' => $request->categoria_id,
            'especificacion' => $request->especificacion,
            'resumen' => $request->resumen
        ]);

        // Crear registro de inventario
        Inventario::create([
            'producto_id' => $producto->producto_id,
            'inventario_stock_actual' => $request->inventario_stock_actual,
            'inventario_stock_minimo' => $request->inventario_stock_minimo,
            'inventario_stock_maximo' => $request->inventario_stock_maximo,
            'inventario_ubicacion' => $request->inventario_ubicacion,
            'inventario_fecha_actualizacion' => now()
        ]);

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto creado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $producto = Producto::with(['categoria', 'inventario', 'garantias.garantia'])
                          ->findOrFail($id);
        
        return view('admin.products_show', compact('producto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $producto = Producto::with('inventario')->findOrFail($id);
        $categorias = Categoria::where('estado', 1)->get();
        $atributos = Atributo::with('valores')->get();
        
        return view('admin.products_edit', compact('producto', 'categorias', 'atributos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'producto_nombre' => 'required|string|max:100',
            'producto_codigo_bar' => 'nullable|string|max:100|unique:productos,producto_codigo_bar,' . $id . ',producto_id',
            'producto_precio_venta' => 'required|numeric|min:0',
            'categoria_id' => 'required|exists:categoria,categoria_id',
            'producto_marca' => 'required|string|max:100',
            'tipo_unidad' => 'required|string|max:50',
            'especificacion' => 'nullable|string',
            'resumen' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'producto_estado' => 'required|in:Disponible,No Disponible'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Procesar imagen
        $fotoPath = $producto->foto;
        if ($request->hasFile('foto')) {
            // Eliminar imagen anterior si existe
            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = $request->file('foto')->store('productos', 'public');
        }

        $producto->update([
            'producto_codigo_bar' => $request->producto_codigo_bar,
            'producto_nombre' => $request->producto_nombre,
            'tipo_unidad' => $request->tipo_unidad,
            'producto_precio_venta' => $request->producto_precio_venta,
            'producto_marca' => $request->producto_marca,
            'producto_estado' => $request->producto_estado,
            'foto' => $fotoPath,
            'categoria_id' => $request->categoria_id,
            'especificacion' => $request->especificacion,
            'resumen' => $request->resumen
        ]);

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $producto = Producto::findOrFail($id);
        
        // Eliminar imagen si existe
        if ($producto->foto) {
            Storage::disk('public')->delete($producto->foto);
        }
        
        // Eliminar inventario asociado
        Inventario::where('producto_id', $id)->delete();
        
        $producto->delete();

        return redirect()->route('admin.productos.index')
            ->with('success', 'Producto eliminado exitosamente');
    }

    /**
     * Actualizar stock del producto
     */
    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'inventario_stock_actual' => 'required|integer|min:0',
            'inventario_stock_minimo' => 'required|integer|min:0',
            'inventario_stock_maximo' => 'required|integer|min:0',
            'inventario_ubicacion' => 'required|string|max:100'
        ]);

        $inventario = Inventario::where('producto_id', $id)->first();
        
        if ($inventario) {
            $inventario->update([
                'inventario_stock_actual' => $request->inventario_stock_actual,
                'inventario_stock_minimo' => $request->inventario_stock_minimo,
                'inventario_stock_maximo' => $request->inventario_stock_maximo,
                'inventario_ubicacion' => $request->inventario_ubicacion,
                'inventario_fecha_actualizacion' => now()
            ]);
        } else {
            Inventario::create([
                'producto_id' => $id,
                'inventario_stock_actual' => $request->inventario_stock_actual,
                'inventario_stock_minimo' => $request->inventario_stock_minimo,
                'inventario_stock_maximo' => $request->inventario_stock_maximo,
                'inventario_ubicacion' => $request->inventario_ubicacion,
                'inventario_fecha_actualizacion' => now()
            ]);
        }

        return redirect()->back()->with('success', 'Stock actualizado exitosamente');
    }
}