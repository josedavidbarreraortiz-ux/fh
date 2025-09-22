<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::with(['parent', 'children', 'productos'])
                             ->withCount('productos')
                             ->orderBy('categoria_nombre')
                             ->get();
        
        // Obtener categorías principales para el select
        $categoriasPrincipales = Categoria::whereNull('parent_id')
                                         ->where('estado', 1)
                                         ->get();

        $totalProductos = Producto::count();
        $categoriasActivas = Categoria::where('estado', 1)->count();

        return view('admin.categorias.index', compact('categorias', 'categoriasPrincipales', 'totalProductos', 'categoriasActivas'));
    }

    public function create()
    {
        $categoriasPrincipales = Categoria::whereNull('parent_id')
                                         ->where('estado', 1)
                                         ->get();
        
        return view('admin.categorias.create', compact('categoriasPrincipales'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'categoria_nombre' => 'required|string|max:100|unique:categoria,categoria_nombre',
            'parent_id' => 'nullable|exists:categoria,categoria_id',
            'descripcion' => 'nullable|string|max:500'
        ]);

        Categoria::create([
            'categoria_nombre' => $request->categoria_nombre,
            'parent_id' => $request->parent_id,
            'descripcion' => $request->descripcion,
            'estado' => 1
        ]);

        return redirect()->route('admin.categorias.index')
                         ->with('success', 'Categoría creada exitosamente.');
    }

    public function show($id)
    {
        $categoria = Categoria::with(['parent', 'children', 'productos' => function($query) {
            $query->with('inventario')->orderBy('producto_nombre');
        }])->findOrFail($id);

        $estadisticas = [
            'total_productos' => $categoria->productos->count(),
            'productos_activos' => $categoria->productos->where('producto_estado', 'Disponible')->count(),
            'subcategorias' => $categoria->children->count()
        ];

        return view('admin.categorias.show', compact('categoria', 'estadisticas'));
    }

    public function edit($id)
    {
        $categoria = Categoria::findOrFail($id);
        $categoriasPrincipales = Categoria::whereNull('parent_id')
                                         ->where('estado', 1)
                                         ->where('categoria_id', '!=', $id)
                                         ->get();
        
        return view('admin.categorias.edit', compact('categoria', 'categoriasPrincipales'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'categoria_nombre' => 'required|string|max:100|unique:categoria,categoria_nombre,' . $id . ',categoria_id',
            'parent_id' => 'nullable|exists:categoria,categoria_id',
            'descripcion' => 'nullable|string|max:500',
            'estado' => 'required|boolean'
        ]);

        // Prevenir que una categoría sea su propio padre
        if ($request->parent_id == $id) {
            return redirect()->back()
                             ->with('error', 'Una categoría no puede ser padre de sí misma.');
        }

        $categoria = Categoria::findOrFail($id);
        $categoria->update($request->all());

        return redirect()->route('admin.categorias.index')
                         ->with('success', 'Categoría actualizada exitosamente.');
    }

    public function destroy($id)
    {
        $categoria = Categoria::findOrFail($id);
        
        // Verificar si tiene productos asociados
        if ($categoria->productos()->count() > 0) {
            return redirect()->route('admin.categorias.index')
                             ->with('error', 'No se puede eliminar la categoría porque tiene productos asociados.');
        }

        // Verificar si tiene subcategorías
        if ($categoria->children()->count() > 0) {
            return redirect()->route('admin.categorias.index')
                             ->with('error', 'No se puede eliminar la categoría porque tiene subcategorías asociadas.');
        }

        $categoria->delete();

        return redirect()->route('admin.categorias.index')
                         ->with('success', 'Categoría eliminada exitosamente.');
    }

    public function cambiarEstado($id)
    {
        $categoria = Categoria::findOrFail($id);
        $categoria->update([
            'estado' => !$categoria->estado
        ]);
        $estado = $categoria->estado ? 'activada' : 'desactivada';
        return redirect()->route('admin.categorias.index')
                         ->with('success', "Categoría {$estado} exitosamente.");
    }

    public function productos($id)
    {
        $categoria = Categoria::with('productos.inventario')->findOrFail($id);
        $productos = $categoria->productos()
                             ->with('inventario')
                             ->orderBy('producto_nombre')
                             ->paginate(20);

        return view('admin.categorias.productos', compact('categoria', 'productos'));
    }
}
