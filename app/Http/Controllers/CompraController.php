<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\MetodoPago;
use App\Models\Venta;
use App\Models\VentaDetalle;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CompraController extends Controller
{
    // Mostrar checkout
    public function index(Request $request)
    {
        $producto_id = $request->get('producto_id');
        $producto = null;
    
        if ($producto_id) {
            $producto = Producto::with('categoria')->find($producto_id);
            if (!$producto) {
                return redirect()->back()->withErrors(['error' => 'Producto no encontrado.']);
            }
    
            // Si es "comprar ahora", metemos ese producto en el localStorage vía JS
            echo "<script>
                localStorage.setItem('checkoutItems', JSON.stringify([{
                    id: {$producto->producto_id},
                    name: '{$producto->producto_nombre}',
                    price: {$producto->producto_precio_venta},
                    quantity: 1
                }]));
            </script>";
        }
    
        $metodosPago = MetodoPago::all(); 
    
        return view('checkout', compact('producto', 'metodosPago'));
    }
    

    // Guardar la compra
    public function store(Request $request)
    {
        // Validaciones
        $request->validate([
            'fullName' => 'required|string|min:3|max:255|regex:/^[\pL\s]+$/u',
            // Solo letras y espacios (nombres reales), mínimo 3 caracteres.
        
            'metodo_pago_id' => 'required|integer|exists:metodos_pago,metodo_pago_id',
            // Debe existir en la tabla metodos_pago
        
            'productos' => 'required|json',
            // Ya que mandas los productos en JSON desde el carrito
        
            'numero_documento' => 'required|numeric|digits_between:6,15',
            // Solo números, mínimo 6 y máximo 15 dígitos (cedulas, DNI, etc.)
        
            'telefono' => 'required|numeric|digits_between:9,11',
            // Solo números, entre 9 y 11 dígitos
        
            'direccion' => 'required|string|min:5|max:255',
            // Entre 5 y 255 caracteres (evitar direcciones demasiado cortas)
            
            'email' => 'required|email:rfc,dns|max:255',
            // Email válido y bien formado
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect()->back()->withErrors(['error' => 'Usuario no autenticado.']);
        }

        DB::beginTransaction();

        try {
            // Crear o actualizar cliente
            $cliente = Cliente::updateOrCreate(
                ['cliente_email' => $user->email],
                [
                    'cliente_nombre' => $request->fullName,
                    'cliente_numero_documento' => $request->numero_documento,
                    'cliente_telefono' => $request->telefono,
                    'cliente_direccion' => $request->direccion,
                    'user_id' => $user->id,
                ]
            );

            // Decodificar productos del carrito
            $productos = json_decode($request->productos, true);
            if (empty($productos) || !is_array($productos)) {
                throw new \Exception('No se proporcionaron productos válidos.');
            }

            $venta_total = 0;
            $cantidad_total = 0;

            // Verificar stock y calcular totales
            foreach ($productos as $item) {
                if (!isset($item['id']) || !isset($item['quantity'])) {
                    throw new \Exception('Estructura de productos inválida.');
                }
                $producto = Producto::with('inventario')->find($item['id']);
                if (!$producto || !$producto->inventario) {
                    throw new \Exception("Producto ID {$item['id']} no encontrado o sin inventario.");
                }
                if ($producto->inventario->inventario_stock_actual < $item['quantity']) {
                    throw new \Exception("Stock insuficiente para el producto {$producto->producto_nombre}.");
                }
                $subtotal = $producto->producto_precio_venta * $item['quantity'];
                $venta_total += $subtotal;
                $cantidad_total += $item['quantity'];
            }

            // Crear venta
            $venta = new Venta();
            $venta->cliente_id = $cliente->cliente_id;
            $venta->user_id = $user->id;
            $venta->metodo_pago_id = $request->metodo_pago_id;
            $venta->venta_fecha = now();
            $venta->venta_hora = now()->format('H:i:s');
            $venta->venta_codigo = time();
            $venta->venta_total = $venta_total;
            $venta->cantidad = $cantidad_total;
            $venta->save();

            // Crear detalles de venta y actualizar inventario
            foreach ($productos as $item) {
                $producto = Producto::with('inventario')->find($item['id']);
                VentaDetalle::create([
                    'venta_codigo' => $venta->venta_codigo,
                    'producto_id' => $producto->producto_id,
                    'venta_detalle_cantidad' => $item['quantity'],
                    'venta_detalle_precio_venta' => $producto->producto_precio_venta,
                    'venta_detalle_iva' => 0, // Ajusta si aplicas IVA
                    'venta_detalle_descripcion' => $producto->producto_nombre,
                    'subtotal' => $producto->producto_precio_venta * $item['quantity'],
                ]);

                // Actualizar stock en inventario
                $producto->inventario->inventario_stock_actual -= $item['quantity'];
                $producto->inventario->inventario_fecha_actualizacion = now()->toDateString();
                $producto->inventario->save();
            }

            DB::commit();

            return redirect()->route('dashboard.cliente')
                ->with('success', 'Compra realizada con éxito. Código: ' . $venta->venta_codigo);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error en la compra: ' . $e->getMessage());
            return redirect()->back()->withInput()
                ->withErrors(['error' => 'Error al procesar la compra: ' . $e->getMessage()]);
        }
    }
}