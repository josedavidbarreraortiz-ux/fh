<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminEmailMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $allowedEmail = 'admin@fh.com';
    
        if (!Auth::check()) {
            return redirect('/')->with('error', 'Debes iniciar sesión');
        }
    
        $user = Auth::user();
    
        // ✅ Permitir si es el email configurado o si tiene el rol "Administrador"
        if ($user->email === $allowedEmail || $user->hasRole('Administrador')) {
            return $next($request);
        }
    
        return redirect('/')->with('error', 'No tienes acceso a esta sección');
    }
    
}
