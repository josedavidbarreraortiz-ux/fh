<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FH - Nuestros Productos</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <link rel="stylesheet" href="{{ asset('product-style.css') }}">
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

<main class="products-page">
    <section class="page-header">
        <h1 id="pageTitle">Todos Nuestros Productos</h1>
        <p id="pageDescription">Aquí encontrarás nuestra amplia selección de productos. ¡Explora las últimas novedades en tecnología!</p>
    </section>

    <section class="products-grid-container">
        <div id="productListingGrid" class="products-grid">
            @if($productos->isEmpty())
                <p class="no-products-message">Lo sentimos, no hay productos disponibles en este momento.</p>
            @else
                @foreach ($productos as $producto)
                    <div class="product-card" data-product-id="{{ $producto->producto_id }}">
                        <a href="{{ route('producto.show', ['id' => $producto->producto_id]) }}" class="product-card-link">
                            <div class="product-image-box">
                                <img src="{{ $producto->foto }}" alt="{{ $producto->producto_nombre }}">
                            </div>
                            <div class="product-info-wrapper">
                                <h3 class="product-name">{{ $producto->producto_nombre }}</h3>
                                <p class="product-description">
                                    @if(!empty($producto->resumen))
                                        {{ $producto->resumen }}
                                    @elseif(!empty($producto->producto_descripcion))
                                        {{ $producto->producto_descripcion }}
                                    @endif
                                </p>
                                @if(!empty($producto->producto_marca))
                                    <p class="product-category">Marca: {{ $producto->producto_marca }}</p>
                                @endif
                                @if(!empty($producto->categoria->categoria_nombre))
                                    <p class="product-category">Categoría: {{ $producto->categoria->categoria_nombre }}</p>
                                @endif
                                <span class="product-price">${{ number_format($producto->producto_precio_venta, 2) }}</span>
                            </div>
                        </a>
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
                @endforeach
            @endif
        </div>
    </section>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
        addToCartButtons.forEach(button => {
            button.addEventListener('click', function() {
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
        });
    });
</script>
</body>
</html>
