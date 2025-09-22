<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::with('user')
                          ->orderBy('cliente_id', 'desc')
                          ->paginate(15);
        
        return view('admin.clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('admin.clientes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'cliente_tipo_documento' => 'required|string|max:50',
            'cliente_numero_documento' => 'required|string|max:50|unique:cliente,cliente_numero_documento',
            'cliente_telefono' => 'required|string|max:20',
            'cliente_direccion' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed'
        ]);

        // Crear usuario primero
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        // Asignar rol de cliente
        $user->assignRole('cliente');

        // Crear cliente
        Cliente::create([
            'cliente_id' => Cliente::max('cliente_id') + 1,
            'cliente_tipo_documento' => $request->cliente_tipo_documento,
            'cliente_numero_documento' => $request->cliente_numero_documento,
            'cliente_telefono' => $request->cliente_telefono,
            'cliente_direccion' => $request->cliente_direccion,
            'cliente_email' => $request->email,
            'user_id' => $user->id
        ]);

        return redirect()->route('admin.clientes.index')
                         ->with('success', 'Cliente creado exitosamente.');
    }

    public function show($id)
    {
        $cliente = Cliente::with([
            'user', 
            'ventas' => function($query) {
                $query->with('metodoPago')->orderBy('venta_fecha', 'desc');
            },
            'ventas.detalles'
        ])->findOrFail($id);
        
        return view('admin.clientes.show', compact('cliente'));
    }

    public function edit($id)
    {
        $cliente = Cliente::with('user')->findOrFail($id);
        return view('admin.clientes.edit', compact('cliente'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $request->user_id,
            'cliente_tipo_documento' => 'required|string|max:50',
            'cliente_numero_documento' => 'required|string|max:50|unique:cliente,cliente_numero_documento,' . $id . ',cliente_id',
            'cliente_telefono' => 'required|string|max:20',
            'cliente_direccion' => 'required|string|max:255'
        ]);

        $cliente = Cliente::findOrFail($id);
        
        // Actualizar usuario
        User::where('id', $cliente->user_id)->update([
            'name' => $request->name,
            'email' => $request->email
        ]);

        // Actualizar cliente
        $cliente->update([
            'cliente_tipo_documento' => $request->cliente_tipo_documento,
            'cliente_numero_documento' => $request->cliente_numero_documento,
            'cliente_telefono' => $request->cliente_telefono,
            'cliente_direccion' => $request->cliente_direccion,
            'cliente_email' => $request->email
        ]);

        return redirect()->route('admin.clientes.index')
                         ->with('success', 'Cliente actualizado exitosamente.');
    }

    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id);
        $user = User::find($cliente->user_id);
        
        if ($user) {
            $user->delete();
        }
        
        $cliente->delete();

        return redirect()->route('admin.clientes.index')
                         ->with('success', 'Cliente eliminado exitosamente.');
    }
}