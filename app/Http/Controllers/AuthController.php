<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);

        $user->assignRole('cliente');

        $token = $user->createToken('api-token')->plainTextToken;

        if ($user->hasRole('Administrador')) {
            return redirect()->route('dashboard.admin')->with('success', 'Bienvenido Administrador');
        }
        
        return redirect()->route('dashboard.cliente')->with('success', 'Bienvenido Cliente');
        
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);
    
        $user = User::where('email', $request->email)->first();
    
        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Credenciales inválidas.'],
            ]);
        }
    
        $token = $user->createToken('api-token')->plainTextToken;
    
        // Roles (colección), rol principal (string) y bandera admin principal
        $roles = $user->getRoleNames(); // ej: ["Administrador"]
        $mainRole = $roles->first();    // ej: "Administrador" o null
        $isMainAdmin = $user->email === 'admin@fh.com';
    
        return response()->json([
            'user' => $user,
            'token' => $token,
            'roles' => $roles,
            'role' => $mainRole,
            'is_main_admin' => $isMainAdmin,
        ], 200);
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Sesión cerrada'], 200);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }
}
