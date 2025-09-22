<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Categoria;

class ViewServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Compartir categorías en todas las vistas
        View::composer('*', function ($view) {
            $categorias = Categoria::where('estado', 1)->get();
            $view->with('categorias', $categorias);
        });
    }
}
