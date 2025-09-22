<?php
namespace App\Http\Controllers;

use App\Models\Inventario;
use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function index()
    {
        return response()->json(Inventario::with('producto')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'producto_id' => 'required|integer',
            'cantidad' => 'required|integer',
            'proveedor_id' => 'nullable|integer'
        ]);

        $inv = Inventario::create($data);
        return response()->json($inv, 201);
    }
}
