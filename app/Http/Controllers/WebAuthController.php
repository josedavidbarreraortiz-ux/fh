<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class WebAuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Todos los nuevos usuarios son clientes
        $user->assignRole('cliente');

        Auth::login($user);

        return redirect()->route('dashboard.cliente')
            ->with('success', 'Registro exitoso. Bienvenido!');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Solo el email permitido y rol administrador puede ir al dashboard admin
            if ($user->hasRole('Administrador') && $user->email === 'admin@fh.com') {
                return redirect()->route('admin.dashboard')  // ← CAMBIO AQUÍ
                    ->with('success', 'Bienvenido Administrador');
            }

            // Cualquier otro usuario va al dashboard cliente
            if ($user->hasRole('cliente')) {
                return redirect()->route('dashboard.cliente')
                    ->with('success', 'Bienvenido Cliente');
            }

            // Por si hay un rol inesperado
            Auth::logout();
            return redirect()->route('home')->with('error', 'Acceso no autorizado');
        }

        return back()->withErrors([
            'email' => 'Correo o contraseña incorrectos',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}