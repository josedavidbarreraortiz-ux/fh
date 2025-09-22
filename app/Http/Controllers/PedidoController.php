<?php
namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Cliente;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'total' => 'required|numeric'
        ]);

        $user = $request->user();
        $cliente = Cliente::where('cliente_email',$user->email)->first();

        $pedido = Pedido::create([
            'cliente_id' => $cliente->cliente_id,
            'fecha' => now(),
            'total' => $data['total'],
            'estado' => 'Pendiente'
        ]);

        return response()->json($pedido, 201);
    }

    public function misPedidos(Request $request)
    {
        $user = $request->user();
        $cliente = Cliente::where('cliente_email',$user->email)->first();

        return response()->json($cliente->pedidos);
    }

    public function index()
    {
        return response()->json(Pedido::with('cliente')->get());
    }
}
