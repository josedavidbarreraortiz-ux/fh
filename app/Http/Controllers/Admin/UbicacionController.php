<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ubicacion;
use App\Models\Inventario;
use Illuminate\Http\Request;

class UbicacionController extends Controller
{
    public function index()
    {
        $ubicaciones = Ubicacion::withCount('inventarios')
                              ->orderBy('ubicacion_bodega')
                              ->orderBy('pasillo')
                              ->orderBy('estante')
                              ->orderBy('nivel')
                              ->paginate(15);
        
        $estadisticas = [
            'total_ubicaciones' => Ubicacion::count(),
            'ubicaciones_ocupadas' => Ubicacion::has('inventarios')->count(),
            'total_productos' => Inventario::count()
        ];

        return view('admin.ubicaciones.index', compact('ubicaciones', 'estadisticas'));
    }

    public function create()
    {
        // Generar sugerencia de código automático
        $ultimaUbicacion = Ubicacion::orderBy('ubicacion_id', 'desc')->first();
        $sugerenciaCodigo = 'BOG-A01-1-1'; // Valor por defecto
        
        if ($ultimaUbicacion) {
            // Lógica simple para generar siguiente código
            $sugerenciaCodigo = $this->generarSiguienteCodigo($ultimaUbicacion->ubicacion_cod);
        }

        $bodegas = ['Bodega Principal', 'Bodega Auxiliar', 'Bodega Secundaria'];
        
        return view('admin.ubicaciones.create', compact('sugerenciaCodigo', 'bodegas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ubicacion_cod' => 'required|string|max:45|unique:ubicacion,ubicacion_cod',
            'ubicacion_nombre' => 'required|string|max:100',
            'ubicacion_tipo' => 'required|string|max:50',
            'ubicacion_bodega' => 'required|string|max:50',
            'pasillo' => 'required|integer|min:1',
            'estante' => 'required|integer|min:1',
            'nivel' => 'required|integer|min:1',
            'capacidad' => 'required|string|max:100',
            'ubicacion_descripcion' => 'nullable|string|max:500'
        ]);

        // Verificar si ya existe una ubicación con los mismos valores
        $existente = Ubicacion::where('ubicacion_bodega', $request->ubicacion_bodega)
                             ->where('pasillo', $request->pasillo)
                             ->where('estante', $request->estante)
                             ->where('nivel', $request->nivel)
                             ->first();

        if ($existente) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Ya existe una ubicación con estos valores de bodega, pasillo, estante y nivel.');
        }

        Ubicacion::create([
            'ubicacion_id' => Ubicacion::max('ubicacion_id') + 1,
            'ubicacion_cod' => $request->ubicacion_cod,
            'ubicacion_nombre' => $request->ubicacion_nombre,
            'ubicacion_tipo' => $request->ubicacion_tipo,
            'ubicacion_bodega' => $request->ubicacion_bodega,
            'pasillo' => $request->pasillo,
            'estante' => $request->estante,
            'nivel' => $request->nivel,
            'capacidad' => $request->capacidad,
            'ubicacion_descripcion' => $request->ubicacion_descripcion,
            'ubicacion_estado' => 1
        ]);

        return redirect()->route('admin.ubicaciones.index')
                         ->with('success', 'Ubicación creada exitosamente.');
    }

    public function show($id)
    {
        $ubicacion = Ubicacion::with(['inventarios.producto'])->findOrFail($id);
        
        $productosEnUbicacion = $ubicacion->inventarios()
                                        ->with('producto')
                                        ->paginate(10);

        return view('admin.ubicaciones.show', compact('ubicacion', 'productosEnUbicacion'));
    }

    public function edit($id)
    {
        $ubicacion = Ubicacion::findOrFail($id);
        $bodegas = ['Bodega Principal', 'Bodega Auxiliar', 'Bodega Secundaria'];
        
        return view('admin.ubicaciones.edit', compact('ubicacion', 'bodegas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'ubicacion_cod' => 'required|string|max:45|unique:ubicacion,ubicacion_cod,' . $id . ',ubicacion_id',
            'ubicacion_nombre' => 'required|string|max:100',
            'ubicacion_tipo' => 'required|string|max:50',
            'ubicacion_bodega' => 'required|string|max:50',
            'pasillo' => 'required|integer|min:1',
            'estante' => 'required|integer|min:1',
            'nivel' => 'required|integer|min:1',
            'capacidad' => 'required|string|max:100',
            'ubicacion_descripcion' => 'nullable|string|max:500',
            'ubicacion_estado' => 'required|boolean'
        ]);

        // Verificar duplicados excluyendo la actual
        $existente = Ubicacion::where('ubicacion_bodega', $request->ubicacion_bodega)
                             ->where('pasillo', $request->pasillo)
                             ->where('estante', $request->estante)
                             ->where('nivel', $request->nivel)
                             ->where('ubicacion_id', '!=', $id)
                             ->first();

        if ($existente) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Ya existe otra ubicación con estos valores de bodega, pasillo, estante y nivel.');
        }

        $ubicacion = Ubicacion::findOrFail($id);
        $ubicacion->update($request->all());

        return redirect()->route('admin.ubicaciones.show', $ubicacion->ubicacion_id)
                         ->with('success', 'Ubicación actualizada exitosamente.');
    }

    public function destroy($id)
    {
        $ubicacion = Ubicacion::findOrFail($id);
        
        // Verificar si tiene inventarios asociados
        if ($ubicacion->inventarios()->count() > 0) {
            return redirect()->route('admin.ubicaciones.index')
                             ->with('error', 'No se puede eliminar la ubicación porque tiene productos asociados.');
        }

        $ubicacion->delete();

        return redirect()->route('admin.ubicaciones.index')
                         ->with('success', 'Ubicación eliminada exitosamente.');
    }

    public function cambiarEstado($id)
    {
        $ubicacion = Ubicacion::findOrFail($id);
        $ubicacion->update([
            'ubicacion_estado' => !$ubicacion->ubicacion_estado
        ]);

        $estado = $ubicacion->ubicacion_estado ? 'activada' : 'desactivada';
        return redirect()->route('admin.ubicaciones.index')
                         ->with('success', "Ubicación {$estado} exitosamente.");
    }

    private function generarSiguienteCodigo($codigoActual)
    {
        // Lógica simple para generar el siguiente código
        // Ejemplo: BOG-A01-1-1 → BOG-A01-1-2
        $partes = explode('-', $codigoActual);
        
        if (count($partes) === 4) {
            $ultimoNumero = (int) $partes[3];
            $partes[3] = $ultimoNumero + 1;
            return implode('-', $partes);
        }
        
        return $codigoActual . '-1';
    }

    public function mapa()
    {
        $bodegas = Ubicacion::select('ubicacion_bodega')
                           ->distinct()
                           ->pluck('ubicacion_bodega');
        
        $mapaUbicaciones = [];
        
        foreach ($bodegas as $bodega) {
            $mapaUbicaciones[$bodega] = Ubicacion::where('ubicacion_bodega', $bodega)
                                                ->withCount('inventarios')
                                                ->orderBy('pasillo')
                                                ->orderBy('estante')
                                                ->orderBy('nivel')
                                                ->get();
        }

        return view('admin.ubicaciones.mapa', compact('mapaUbicaciones'));
    }
}