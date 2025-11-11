<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;




class ProductoController extends Controller
{
    /**
     * Display a listing of the resource for customers.
     */
    public function index(Request $request)
    {
        $query = Producto::with(['categoria', 'inventario']);
    
        // 👇 Ajusta según tu BD: si producto_estado es 'ACTIVO' (texto), cambia aquí
        $query->where('producto_estado', 'Disponible');
    
        // 🔹 Filtro por nombre
        if ($request->filled('nombre')) {
            $query->where('producto_nombre', 'LIKE', "%{$request->nombre}%");
        }
    
        // 🔹 Filtro por categoría
        if ($request->filled('categoria_id')) {
            $query->where('categoria_id', $request->categoria_id);
        }
    
        // 🔹 Filtro por marca
        if ($request->filled('marca')) {
            $query->where('producto_marca', 'LIKE', "%{$request->marca}%");
        }
    
        // 🔹 Filtro por rango de precios
        if ($request->filled('precio_min')) {
            $query->where('producto_precio_venta', '>=', $request->precio_min);
        }
        if ($request->filled('precio_max')) {
            $query->where('producto_precio_venta', '<=', $request->precio_max);
        }
    
        // 🔹 Filtros dinámicos por atributos
        if ($request->has('atributos')) {
            foreach ($request->atributos as $atributoId => $valorId) {
                if ($valorId) {
                    $query->whereHas('atributos', function($q) use ($atributoId, $valorId) {
                        $q->where('atributos.atributo_id', $atributoId)
                          ->where('atributo_valores.valor_id', $valorId);
                    });
                }
            }
        }
    
        $productos = $query->orderBy('producto_id', 'desc')->paginate(20);
    
        // 🔹 Pasamos categorías y atributos para el sidebar
        $categorias = \App\Models\Categoria::all();
        $atributos = \App\Models\Atributo::with('valores')->get();
    
        return view('products', compact('productos', 'categorias', 'atributos'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Los clientes no crean productos
        return redirect()->route('productos.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Los clientes no crean productos
        return redirect()->route('productos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $producto = Producto::with(['categoria', 'inventario'])
                           ->where('producto_estado', 1)
                           ->findOrFail($id);

        return view('producto.show', compact('producto'));
    }

    /**
     * Show products by category for customers.
     */
    public function porCategoria($categoriaId)
    {
        $categoria = Categoria::findOrFail($categoriaId);
        
        $productos = Producto::with(['categoria', 'inventario'])
                            ->where('categoria_id', $categoriaId)
                            ->where('producto_estado', 1)
                            ->orderBy('producto_nombre', 'asc')
                            ->paginate(20);

        return view('productos.categoria', compact('productos', 'categoria'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Los clientes no editan productos
        return redirect()->route('productos.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Los clientes no actualizan productos
        return redirect()->route('productos.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Los clientes no eliminan productos
        return redirect()->route('productos.index');
    }
    public function exportPdf()
{
    $productos = Producto::with('categoria', 'inventario')->get();
    $empresa_nombre = "Mi Empresa S.A.S.";
    $empresa_logo = public_path('images/logo.jpg'); // Coloca tu logo en public/images/

    $pdf = Pdf::loadView('admin.productos.pdf', compact('productos', 'empresa_nombre', 'empresa_logo'));
    return $pdf->download('productos.pdf');
}
}