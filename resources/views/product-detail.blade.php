<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $producto->producto_nombre }} - Detalles</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <link rel="stylesheet" href="{{ asset('product-style.css') }}">
    <style>
        .product-detail-page { padding: 150px 0 50px; display: flex; justify-content: center; align-items: center; min-height: calc(100vh - 100px); }
        .product-detail-card { display: flex; flex-direction: column; width: 100%; max-width: 700px; background-color: #fff; border-radius: 15px; box-shadow: 0 8px 25px rgba(0,0,0,0.1); overflow: hidden; text-align: left; }
        .product-detail-image-box { width: 100%; background-color: #f7f7f7; text-align: center; }
        .product-detail-image-box img { max-width: 100%; height: auto; border-radius: 15px; padding: 20px; }
        .product-detail-info-wrapper { padding: 20px; }
        .product-detail-name { font-size: 2rem; color: #333; margin-bottom: 10px; }
        .product-detail-price { font-size: 1.8rem; color: #d35400; font-weight: bold; margin-bottom: 10px; }
        .product-detail-description { font-size: 1rem; color: #555; line-height: 1.6; margin-bottom: 20px; }
        .product-detail-category { font-size: 0.9rem; color: #777; margin-bottom: 5px; }
        .product-actions { display: flex; gap: 15px; margin-top: 20px; }
        .add-to-cart-btn, .buy-now-btn { background-color: #3498db; color: white; border: none; padding: 15px 30px; font-size: 1.2rem; cursor: pointer; border-radius: 8px; width: 100%; text-decoration: none; text-align: center; transition: 0.3s; }
        .add-to-cart-btn:hover { background-color: #2980b9; }
        .buy-now-btn { background-color: #28a745; }
        .buy-now-btn:hover { background-color: #218838; }
    </style>
</head>
<body>
<header>
    <div class="main-nav-container">
        <a href="{{ route('home') }}" class="logo">FH</a>
        
        <ul class="nav-links-main">
            <li><a href="{{ route('home') }}#inicio">Inicio</a></li>
            <li><a href="{{ route('productos') }}">Productos</a></li>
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

    
    <main class="product-detail-page">
        <div class="product-detail-card" data-product-id="{{ $producto->producto_id }}">
            <div class="product-detail-image-box">
                <img src="{{ $producto->foto }}" alt="{{ $producto->producto_nombre }}">
            </div>
            <div class="product-detail-info-wrapper">
                <h1 class="product-detail-name">{{ $producto->producto_nombre }}</h1>
                <span class="product-detail-price">${{ number_format($producto->producto_precio_venta, 2) }}</span>
                
                @if(!empty($producto->resumen) || !empty($producto->especificacion))
                    <h3>Especificaciones y Resumen</h3>
                    <p class="product-detail-description">
                        @if(!empty($producto->resumen))
                            <strong>Resumen:</strong> {{ $producto->resumen }}<br>
                        @endif
                        @if(!empty($producto->especificacion))
                            <strong>Especificaciones:</strong> {{ $producto->especificacion }}
                        @endif
                    </p>
                @endif
                
                @if(!empty($producto->producto_marca))
                    <p class="product-detail-category"><strong>Marca:</strong> {{ $producto->producto_marca }}</p>
                @endif
                <p class="product-detail-category"><strong>Categoría:</strong> {{ $producto->categoria->categoria_nombre }}</p>
                
                <div class="product-actions">
                    @auth
                        <button class="add-to-cart-btn"
                                data-id="{{ $producto->producto_id }}"
                                data-name="{{ $producto->producto_nombre }}"
                                data-price="{{ $producto->producto_precio_venta }}">
                            <i class="fa-solid fa-cart-shopping"></i> Agregar al carrito
                        </button>
                        <a href="{{ route('checkout.index', ['producto_id' => $producto->producto_id]) }}" class="buy-now-btn">
                            <i class="fa-solid fa-credit-card"></i> Comprar ahora
                        </a>
                    @else
                        <a href="{{ route('auth.form') }}" class="buy-now-btn">
                            <i class="fa-solid fa-right-to-bracket"></i> Inicia sesión para comprar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const addToCartBtn = document.querySelector('.add-to-cart-btn');
            if(addToCartBtn){
                addToCartBtn.addEventListener('click', function() {
                    const productId = this.getAttribute('data-id');
                    const productName = this.getAttribute('data-name');
                    const productPrice = parseFloat(this.getAttribute('data-price'));
                    
                    let cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
                    const existingProduct = cartItems.find(item => item.id == productId);
                    if (existingProduct) {
                        existingProduct.quantity += 1;
                    } else {
                        cartItems.push({ id: productId, name: productName, price: productPrice, quantity: 1 });
                    }
                    localStorage.setItem('cartItems', JSON.stringify(cartItems));
                    alert(`¡${productName} agregado al carrito!`);
                });
            }
        });
    </script>
</body>
</html>
