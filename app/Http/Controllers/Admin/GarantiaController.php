<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Garantia;
use App\Models\ProductoGarantia;
use App\Models\Producto;
use Illuminate\Http\Request;

class GarantiaController extends Controller
{
    public function index()
    {
        $garantias = Garantia::withCount('productosGarantia')
                           ->orderBy('nombre_garantia')
                           ->paginate(15);
        
        $garantiasVencidas = ProductoGarantia::where('estado_garantia', 'VENCIDA')->count();
        $garantiasVigentes = ProductoGarantia::where('estado_garantia', 'VIGENTE')->count();

        return view('admin.garantias.index', compact('garantias', 'garantiasVencidas', 'garantiasVigentes'));
    }

    public function create()
    {
        return view('admin.garantias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_garantia' => 'required|string|max:100|unique:garantias,nombre_garantia',
            'duracion_meses' => 'required|integer|min:1|max:120',
            'cobertura' => 'required|string|max:500'
        ]);

        Garantia::create([
            'garantia_id' => Garantia::max('garantia_id') + 1,
            'nombre_garantia' => $request->nombre_garantia,
            'duracion_meses' => $request->duracion_meses,
            'cobertura' => $request->cobertura,
            'estado' => 1
        ]);

        return redirect()->route('admin.garantias.index')
                         ->with('success', 'Garantía creada exitosamente.');
    }

    public function show($id)
    {
        $garantia = Garantia::with(['productosGarantia.producto'])->findOrFail($id);
        
        $productosConGarantia = ProductoGarantia::with('producto')
                                               ->where('garantia_id', $id)
                                               ->orderBy('fecha_vencimiento', 'desc')
                                               ->paginate(10);

        return view('admin.garantias.show', compact('garantia', 'productosConGarantia'));
    }

    public function edit($id)
    {
        $garantia = Garantia::findOrFail($id);
        return view('admin.garantias.edit', compact('garantia'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre_garantia' => 'required|string|max:100|unique:garantias,nombre_garantia,' . $id . ',garantia_id',
            'duracion_meses' => 'required|integer|min:1|max:120',
            'cobertura' => 'required|string|max:500',
            'estado' => 'required|boolean'
        ]);

        $garantia = Garantia::findOrFail($id);
        $garantia->update($request->all());

        return redirect()->route('admin.garantias.index')
                         ->with('success', 'Garantía actualizada exitosamente.');
    }

    public function destroy($id)
    {
        $garantia = Garantia::findOrFail($id);
        
        // Verificar si tiene productos asociados
        if ($garantia->productosGarantia()->count() > 0) {
            return redirect()->route('admin.garantias.index')
                             ->with('error', 'No se puede eliminar la garantía porque tiene productos asociados.');
        }

        $garantia->delete();

        return redirect()->route('admin.garantias.index')
                         ->with('success', 'Garantía eliminada exitosamente.');
    }

    public function productosConGarantia()
    {
        $productosGarantia = ProductoGarantia::with(['producto', 'garantia'])
                                           ->orderBy('fecha_vencimiento', 'asc')
                                           ->paginate(20);

        $estadisticas = [
            'vigentes' => ProductoGarantia::where('estado_garantia', 'VIGENTE')->count(),
            'vencidas' => ProductoGarantia::where('estado_garantia', 'VENCIDA')->count(),
            'proximas_vencer' => ProductoGarantia::where('fecha_vencimiento', '<=', now()->addDays(30))
                                                ->where('estado_garantia', 'VIGENTE')
                                                ->count()
        ];

        return view('admin.garantias.productos', compact('productosGarantia', 'estadisticas'));
    }

    public function actualizarGarantias()
    {
        // Ejecutar el procedimiento almacenado para actualizar garantías vencidas
        \DB::statement('CALL actualizar_garantias_vencidas()');

        $garantiasActualizadas = ProductoGarantia::where('estado_garantia', 'VENCIDA')
                                                ->whereDate('updated_at', today())
                                                ->count();

        return redirect()->route('admin.garantias.productos')
                         ->with('success', "Garantías actualizadas. {$garantiasActualizadas} garantías marcadas como vencidas.");
    }
}