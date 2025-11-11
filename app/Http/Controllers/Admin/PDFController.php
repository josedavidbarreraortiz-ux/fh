<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Categoria;
use Barryvdh\DomPDF\Facade\Pdf;

class PDFController extends Controller
{
    public function productosPDF()
    {
        $productos = \App\Models\Producto::all();
 // solo 2 por probar
        $empresa_nombre = "FH";
        $empresa_logo = public_path('images/logo.jpg');
    
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'admin.productos.pdf',
            compact('productos', 'empresa_nombre', 'empresa_logo')
        );
    
        return $pdf->download('productos.pdf');
    }
} 

