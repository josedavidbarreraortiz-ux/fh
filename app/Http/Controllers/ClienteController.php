<?php
namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function updateProfile(Request $request)
{
    $user = auth()->user();
    $cliente = Cliente::firstOrCreate(['usuario_id' => $user->id]);

    $request->validate([
        'name' => 'required|string|max:255',
        'lastname' => 'nullable|string|max:255',
        'documentNumber' => 'nullable|string|max:50',
        'address' => 'nullable|string|max:255',
        'phone' => 'nullable|string|max:50',
    ]);

    // Actualizar tabla cliente
    $cliente->update([
        'cliente_nombre' => $request->name,
        'cliente_apellido' => $request->lastname,
        'cliente_numero_documento' => $request->documentNumber,
        'cliente_direccion' => $request->address,
        'cliente_telefono' => $request->phone,
        'cliente_email' => $user->email,
    ]);

    return redirect()->back()->with('success', 'Perfil actualizado correctamente ✅');
}
}
