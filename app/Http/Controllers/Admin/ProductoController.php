<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Atributo;
use App\Models\Inventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with(['categoria', 'inventario'])->paginate(15);
        return view('admin.productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias = Categoria::where('estado', 1)->orderBy('categoria_nombre')->get();
        $atributos = Atributo::with('valores')->get();
        
        return view('admin.productos.create', compact('categorias', 'atributos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'producto_nombre' => 'required|string|max:100',
            'producto_precio_venta' => 'required|numeric|min:0',
            'producto_marca' => 'required|string|max:100',
            'categoria_id' => 'required|exists:categoria,categoria_id',
            'tipo_unidad' => 'required|string|max:50',
            'inventario_stock_actual' => 'required|integer|min:0',
            'inventario_stock_minimo' => 'required|integer|min:0',
            'inventario_stock_maximo' => 'required|integer|min:0',
            'inventario_ubicacion' => 'required|string|max:100',
            'especificacion' => 'nullable|string',
            'resumen' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'foto_url' => 'nullable|url',
            'atributos' => 'nullable|array',
            'atributos.*' => 'nullable'
        ]);

        DB::beginTransaction();
        
        try {
            // Manejar la imagen
            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $fotoPath = $this->handleImageUpload($request);
            } elseif ($request->filled('foto_url')) {
                $fotoPath = $request->foto_url;
            }
            
            // Crear producto usando Eloquent
            $producto = new Producto();
            $producto->producto_nombre = $request->producto_nombre;
            $producto->producto_precio_venta = $request->producto_precio_venta;
            $producto->producto_marca = $request->producto_marca;
            $producto->categoria_id = $request->categoria_id;
            $producto->tipo_unidad = $request->tipo_unidad;
            $producto->resumen = $request->resumen;
            $producto->especificacion = $request->especificacion;
            $producto->foto = $fotoPath;
            $producto->producto_estado = 'Disponible';
            
            // Si no se proporcionó código de barras, guardar primero para obtener el ID
            if (!$request->filled('producto_codigo_bar')) {
                $producto->save(); // Guardar para obtener el ID
                $producto->producto_codigo_bar = $this->generateCodigoBar($producto->producto_id);
                $producto->save(); // Guardar nuevamente con el código generado
            } else {
                $producto->producto_codigo_bar = $request->producto_codigo_bar;
                $producto->save();
            }

            $productoId = $producto->producto_id;

            // Guardar atributos
            if ($request->has('atributos')) {
                foreach ($request->atributos as $atributo_id => $valor) {
                    if (!empty($valor)) {
                        $atributo = Atributo::find($atributo_id);
                        $data = [
                            'producto_id' => $productoId, 
                            'atributo_id' => $atributo_id,
                            'atributo_valor_id' => null,
                            'valor_texto' => null,
                            'valor_numero' => null
                        ];

                        if ($atributo && $atributo->atributo_tipo === 'numero') {
                            $data['valor_numero'] = $valor;
                        } elseif ($atributo && in_array($atributo->atributo_tipo, ['color', 'seleccion']) && is_numeric($valor)) {
                            $data['atributo_valor_id'] = $valor;
                        } else {
                            $data['valor_texto'] = $valor;
                        }

                        DB::table('producto_atributo_valor')->insert($data);
                    }
                }
            }

            // Crear inventario
            Inventario::create([
                'producto_id' => $productoId,
                'inventario_stock_actual' => $request->inventario_stock_actual,
                'inventario_stock_minimo' => $request->inventario_stock_minimo,
                'inventario_stock_maximo' => $request->inventario_stock_maximo,
                'inventario_ubicacion' => $request->inventario_ubicacion,
                'inventario_fecha_actualizacion' => now()->toDateString(),
                'observaciones' => 'Stock inicial del producto.'
            ]);

            DB::commit();
            
            return redirect()->route('admin.productos.index')
                ->with('success', 'Producto creado exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating product: ' . $e->getMessage());
            return back()->withInput()
                ->withErrors(['error' => 'No se pudo crear el producto. Por favor, intente de nuevo.']);
        }
    }

    private function handleImageUpload(Request $request)
    {
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('public/productos', $filename); 
            return 'storage/productos/' . $filename;
        }
        return null;
    }

    private function generateCodigoBar($productoId)
    {
        return 'ELC' . str_pad($productoId, 3, '0', STR_PAD_LEFT);
    }
}
