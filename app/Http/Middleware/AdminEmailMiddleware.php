<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminEmailMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $allowedEmail = 'admin@fh.com'; // tu email de admin

        if (!Auth::check() || Auth::user()->email !== $allowedEmail) {
            return redirect('/')->with('error', 'No tienes acceso a esta sección');
        }

        return $next($request);
    }
}
