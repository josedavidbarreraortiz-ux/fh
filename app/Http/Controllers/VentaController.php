<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use Illuminate\Http\Request;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with(['cliente.user', 'metodoPago'])
            ->orderBy('venta_fecha', 'desc')
            ->orderBy('venta_hora', 'desc')
            ->paginate(20);
        
        return view('admin.ventas.index', compact('ventas'));
    }

    public function show($id)
    {
        $venta = Venta::with(['cliente.user', 'metodoPago', 'detalles.producto'])
            ->findOrFail($id);
        
        return view('admin.ventas.show', compact('venta'));
    }
}