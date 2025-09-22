<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore - Finalizar Compra</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <link rel="stylesheet" href="{{ asset('product-style.css') }}"> 
    <style>
        /* Estilos específicos para la página de checkout */
        .checkout-page {
            padding: 150px 0 50px;
            background: white;
            min-height: calc(100vh - 100px);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .checkout-container {
            max-width: 900px;
            width: 100%;
            background-color: #f9f9f9;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            padding: 2.5rem;
            text-align: left;
        }

        .checkout-container h1 {
            font-size: 2.5rem;
            color: #0d47a1;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .section-title {
            font-size: 1.8rem;
            color: #ff6b6b;
            margin-top: 2rem;
            margin-bottom: 1.5rem;
            border-bottom: 2px solid #eee;
            padding-bottom: 0.5rem;
        }

        .product-summary-checkout {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 2rem;
            padding: 1rem;
            border: 1px solid #eee;
            border-radius: 10px;
            background-color: #fff;
        }

        .product-summary-checkout img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .product-summary-details {
            flex-grow: 1;
        }

        .product-summary-details h3 {
            font-size: 1.3rem;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .product-summary-details p {
            font-size: 0.95rem;
            color: #666;
            margin-bottom: 0.25rem;
        }

        .product-summary-details .price {
            font-size: 1.2rem;
            font-weight: bold;
            color: #0d47a1;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #333;
        }

        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="tel"],
        .form-group input[type="number"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }

        .payment-options {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 1rem;
        }

        .payment-option {
            flex: 1 1 180px;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
            color: #555;
        }

        .payment-option:hover {
            border-color: #667eea;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        }

        .payment-option input[type="radio"] {
            margin-right: 0.5rem;
            accent-color: #667eea;
        }

        .payment-option.selected {
            border-color: #0d47a1;
            background-color: #e0e7ff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .order-summary {
            background-color: #e6f0ff;
            border-radius: 10px;
            padding: 1.5rem;
            margin-top: 3rem;
        }

        .order-summary h3 {
            font-size: 1.5rem;
            color: #0d47a1;
            margin-bottom: 1rem;
            text-align: center;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px dashed #cce0ff;
        }

        .summary-item:last-child {
            border-bottom: none;
            font-weight: bold;
            font-size: 1.1rem;
            color: #0d47a1;
        }

        .final-price {
            font-size: 1.8rem;
            font-weight: bold;
            color: #ff6b6b;
            text-align: right;
            margin-top: 1rem;
        }

        .submit-checkout-btn {
            background-color: #28a745;
            color: white;
            padding: 1rem 2rem;
            border-radius: 50px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.2rem;
            margin-top: 2.5rem;
            width: 100%;
            transition: background-color 0.2s ease, transform 0.2s ease;
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.2);
        }

        .submit-checkout-btn:hover {
            background-color: #218838;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(40, 167, 69, 0.3);
        }

        /* Responsive adjustments for smaller screens */
        @media (max-width: 768px) {
            .checkout-container {
                padding: 1.5rem;
                margin: 1rem;
            }
            .checkout-container h1 {
                font-size: 2rem;
            }
            .section-title {
                font-size: 1.5rem;
            }
            .product-summary-checkout {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
            .payment-options {
                flex-direction: column;
            }
            .payment-option {
                flex: none;
                width: 100%;
            }
        }
    </style>
</head>
<body>
<header>
    <div class="main-nav-container">
        <a href="{{ route('home') }}" class="logo">FH</a>
        
        <ul class="nav-links-main">
            <li><a href="{{ route('home') }}#inicio">Inicio</a></li>
            <li><a href="{{ route('productos.index') }}">Productos</a></li>
            <li><a href="{{ route('home') }}#caracteristicas">Características</a></li>
            <li><a href="{{ route('home') }}#contacto">Contacto</a></li>
        </ul>

        <div class="header-icons">
            @guest
                <!-- Si NO está logueado -->
                <a href="{{ route('auth.form') }}" class="header-icon-item">
                    <i class="fa-solid fa-user"></i>
                    <span>Iniciar sesión</span>
                </a>
            @endguest

            @auth
                <!-- Si está logueado -->
                <a href="{{ route('dashboard.cliente') }}" class="header-icon-item">
                    <i class="fa-solid fa-user"></i>
                    <span>{{ Auth::user()->name }}</span>
                </a>
                <div class="icon-divider"></div>
                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="header-icon-item" style="background:none; border:none; cursor:pointer;">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Salir</span>
                    </button>
                </form>
            @endauth

            <div class="icon-divider"></div>
            <a href="{{ route('dashboard.cliente') }}" class="header-icon-item">
                <i class="fa-solid fa-shopping-cart"></i>
                <span>Mi carrito</span>
            </a>
        </div>
    </div>

    <!-- 🔽 Categorías -->
    <div class="categories-nav">
        <ul class="categories-list">
            <li><a href="{{ route('productos.categoria', 1) }}">Electrónica</a></li>
            <li><a href="{{ route('productos.categoria', 2) }}">Componentes Electrónicos</a></li>
            <li><a href="{{ route('productos.categoria', 3) }}">Audio y Video</a></li>
            <li><a href="{{ route('productos.categoria', 4) }}">Informática y Accesorios</a></li>
            <li><a href="{{ route('productos.categoria', 5) }}">Cámaras y Drones</a></li>
            <li><a href="{{ route('productos.categoria', 6) }}">Redes y Conectividad</a></li>
        </ul>
    </div>
</header>

    <section class="checkout-page">
        <div class="container checkout-container">
            <h1>Finalizar Compra</h1>

            <h2 class="section-title">Resumen de tu Producto</h2>
            <div id="productSummaryCheckout" class="product-summary-checkout">
                @if ($producto)
                    <img src="{{ $producto->foto }}" alt="{{ $producto->producto_nombre }}">
                    <div class="product-summary-details">
                        <h3>{{ $producto->producto_nombre }}</h3>
                        <p>{{ $producto->producto_descripcion }}</p>
                        <p>Categoría: {{ $producto->categoria->categoria_nombre }}</p>
                        <p class="price">${{ number_format($producto->producto_precio_venta, 2) }}</p>
                    </div>
                @else
                    <p>No se encontró el producto. Asegúrate de seleccionarlo correctamente.</p>
                @endif
            </div>

            <form id="checkoutForm" action="{{ route('checkout.store') }}" method="POST">
    @csrf

    <h2 class="section-title">Información del Cliente</h2>

    <div class="form-group">
        <label for="fullName">Nombre Completo</label>
        <input type="text" id="fullName" name="fullName" value="{{ Auth::user()->name ?? old('fullName') }}" required>
    </div>

    <div class="form-group">
        <label for="email">Correo electrónico</label>
        <input type="email" id="email" name="email" value="{{ Auth::user()->email ?? old('email') }}" required>
    </div>

    <div class="form-group">
        <label for="telefono">Teléfono</label>
        <input type="tel" id="telefono" name="telefono" value="{{ old('telefono') }}" required>
    </div>

    <div class="form-group">
        <label for="direccion">Dirección</label>
        <input type="text" id="direccion" name="direccion" value="{{ old('direccion') }}" required>
    </div>

    <div class="form-group">
        <label for="documento">Número de Documento</label>
        <input type="text" id="numero_documento" name="numero_documento" value="{{ old('numero_documento') }}" required>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h2 class="section-title">Método de Pago</h2>
    <div class="form-group">
        <div class="payment-options">
            @foreach ($metodosPago as $metodo)
                <label class="payment-option">
                    <input type="radio" name="metodo_pago_id" value="{{ $metodo->metodo_pago_id }}" required>
                    {{ $metodo->metodo_pago_nombre }}
                </label>
            @endforeach
        </div>
    </div>

    <input type="hidden" name="productos" id="productos-carrito">

    <h2 class="section-title">Resumen de la Orden</h2>
    <div class="order-summary">
        <h3>Detalles del Pedido</h3>
        <div id="summary-items-container"></div>
        <div class="summary-item total-item">
            <span>Total a Pagar:</span>
            <span id="total-price" class="final-price"></span>
        </div>
    </div>

    <button type="submit" class="submit-checkout-btn">Confirmar Compra</button>
</form>


    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const productSummaryCheckout = document.getElementById('productSummaryCheckout');
        const productosInput = document.getElementById('productos-carrito');
        const summaryContainer = document.getElementById('summary-items-container');
        const totalPriceEl = document.getElementById('total-price');

        // Función para cargar los datos del carrito desde localStorage
        function loadCartData() {
    const checkoutItems = localStorage.getItem('checkoutItems');
    if (checkoutItems) {
        const productos = JSON.parse(checkoutItems);
        productosInput.value = checkoutItems;

        let total = 0;
        summaryContainer.innerHTML = '';
        
        productos.forEach(producto => {
            // Asegurarse de que el precio sea un número y no un string
            const price = parseFloat(producto.price);
            const itemTotal = price * producto.quantity;
            total += itemTotal;
            
            const itemDiv = document.createElement('div');
            itemDiv.classList.add('summary-item');
            itemDiv.innerHTML = `
                <span>${producto.name} (${producto.quantity})</span>
                <span>$${itemTotal.toFixed(2)}</span>
            `;
            summaryContainer.appendChild(itemDiv);
        });

        totalPriceEl.textContent = `$${total.toFixed(2)}`;
    } else {
        summaryContainer.innerHTML = '<p>No hay productos en tu carrito.</p>';
        totalPriceEl.textContent = '$0.00';
    }
}

        // Llama a la función al cargar la página para mostrar el resumen
        loadCartData();

        // Agrega la lógica para el formulario
        document.getElementById('checkoutForm').addEventListener('submit', function(event) {
            const checkoutItems = localStorage.getItem('checkoutItems');
            if (!checkoutItems || checkoutItems === '[]') {
                event.preventDefault(); 
                alert('No hay productos para procesar la compra.');
            }
        });
    });
</script>
</body>
</html>