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
