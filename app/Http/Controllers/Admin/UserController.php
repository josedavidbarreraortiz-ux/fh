<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::with('roles'); // Eager load roles para eficiencia

        // Búsqueda
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filtros
        if ($request->filled('rol')) {
            $query->role($request->rol); // Usando Spatie: filtra por rol
        }
        if ($request->filled('verificado')) {
            $query->whereNotNull('email_verified_at', $request->verificado === '1' ? '!=' : '=' , null);
        }

        $usuarios = $query->paginate(10);

        // Obtener roles disponibles para filtro (de Spatie)
        $roles = \Spatie\Permission\Models\Role::pluck('name', 'name');

        return view('admin.usuarios.index', compact('usuarios', 'roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = \Spatie\Permission\Models\Role::pluck('name', 'id'); // Para select en vista
        return view('admin.usuarios.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'rol_id' => 'nullable|exists:roles,id', // Asignar rol
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El email es obligatorio.',
            'email.unique' => 'El email ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Asignar rol si se selecciona (Spatie)
        if ($request->filled('rol_id')) {
            $rol = \Spatie\Permission\Models\Role::find($request->rol_id);
            $user->assignRole($rol->name);
        }

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuario creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->load(['roles', 'cliente', 'ventas' => function ($q) { $q->latest()->take(5); }, 'movimientos' => function ($q) { $q->latest()->take(5); }]);

        $estadisticas = [
            'total_ventas' => $user->ventas->count(),
            'total_movimientos' => $user->movimientos->count(),
            'cliente_asociado' => $user->cliente ? true : false,
        ];

        return view('admin.usuarios.show', compact('user', 'estadisticas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $roles = \Spatie\Permission\Models\Role::pluck('name', 'id');
        return view('admin.usuarios.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id)
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'rol_id' => 'nullable|exists:roles,id',
        ], [
            // Mismos mensajes que en store, pero password opcional
            'email.unique' => 'El email ya está registrado.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        // Actualizar rol (Spatie: remover roles previos y asignar nuevo)
        $user->syncRoles([]); // Remover todos
        if ($request->filled('rol_id')) {
            $rol = \Spatie\Permission\Models\Role::find($request->rol_id);
            $user->assignRole($rol->name);
        }

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuario actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // Verificar dependencias (ej: ventas o movimientos)
        if ($user->ventas()->count() > 0 || $user->movimientos()->count() > 0) {
            return redirect()->back()
                ->with('error', 'No se puede eliminar el usuario porque tiene ventas o movimientos asociados.');
        }

        $user->delete();

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuario eliminado exitosamente.');
    }
}
