@extends('admin.layout')

@section('title', 'Detalles del Producto')

@section('content')
<div class="container">
    <div class="header">
        <h1>Detalles del Producto: {{ $producto->producto_nombre }}</h1>
        <div class="action-buttons">
            <a href="{{ route('admin.productos.edit', $producto->producto_id) }}" class="btn btn-warning">
                ✏️ Editar
            </a>
            <a href="{{ route('admin.productos.index') }}" class="btn btn-secondary">
                ← Volver
            </a>
        </div>
    </div>

    <div class="product-details">
        <div class="product-image">
            @if($producto->foto)
                <img src="{{ asset('storage/' . $producto->foto) }}" 
                     alt="{{ $producto->producto_nombre }}" 
                     style="max-width: 300px; max-height: 300px; border-radius: 8px;">
            @else
                <div style="width: 300px; height: 300px; background: #eee; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                    <span style="font-size: 48px;">📷</span>
                </div>
            @endif
        </div>

        <div class="product-info">
            <div class="info-section">
                <h3>Información Básica</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <strong>ID:</strong> {{ $producto->producto_id }}
                    </div>
                    <div class="info-item">
                        <strong>Nombre:</strong> {{ $producto->producto_nombre }}
                    </div>
                    <div class="info-item">
                        <strong>Código de Barras:</strong> {{ $producto->producto_codigo_bar ?? 'N/A' }}
                    </div>
                    <div class="info-item">
                        <strong>Marca:</strong> {{ $producto->producto_marca }}
                    </div>
                    <div class="info-item">
                        <strong>Categoría:</strong> {{ $producto->categoria->categoria_nombre ?? 'Sin categoría' }}
                    </div>
                    <div class="info-item">
                        <strong>Estado:</strong>
                        <span class="badge badge-{{ $producto->producto_estado == 'Disponible' ? 'success' : 'secondary' }}">
                            {{ $producto->producto_estado }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="info-section">
                <h3>Precio y Unidad</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Precio de Venta:</strong> ${{ number_format($producto->producto_precio_venta, 2) }}
                    </div>
                    <div class="info-item">
                        <strong>Tipo de Unidad:</strong> {{ $producto->tipo_unidad }}
                    </div>
                </div>
            </div>

            <div class="info-section">
                <h3>Inventario</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Stock Actual:</strong>
                        <span class="badge badge-{{ $producto->inventario->inventario_stock_actual == 0 ? 'danger' : ($producto->inventario->inventario_stock_actual <= $producto->inventario->inventario_stock_minimo ? 'warning' : 'success') }}">
                            {{ $producto->inventario->inventario_stock_actual ?? 0 }}
                        </span>
                    </div>
                    <div class="info-item">
                        <strong>Stock Mínimo:</strong> {{ $producto->inventario->inventario_stock_minimo ?? 0 }}
                    </div>
                    <div class="info-item">
                        <strong>Stock Máximo:</strong> {{ $producto->inventario->inventario_stock_maximo ?? 0 }}
                    </div>
                    <div class="info-item">
                        <strong>Ubicación:</strong> {{ $producto->inventario->inventario_ubicacion ?? 'N/A' }}
                    </div>
                    <div class="info-item">
                        <strong>Última actualización:</strong> 
                        {{ $producto->inventario->inventario_fecha_actualizacion ? $producto->inventario->inventario_fecha_actualizacion->format('d/m/Y H:i') : 'N/A' }}
                    </div>
                </div>
            </div>

            @if($producto->resumen)
            <div class="info-section">
                <h3>Resumen</h3>
                <p>{{ $producto->resumen }}</p>
            </div>
            @endif

            @if($producto->especificacion)
            <div class="info-section">
                <h3>Especificaciones Técnicas</h3>
                <p>{{ $producto->especificacion }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.container { padding: 20px; max-width: 1200px; }
.header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px; }
.action-buttons { display: flex; gap: 10px; }

.btn { padding: 10px 20px; border-radius: 6px; text-decoration: none; display: inline-block; border: none; }
.btn-warning { background: #ffc107; color: black; }
.btn-secondary { background: #6c757d; color: white; }
.btn:hover { opacity: 0.9; }

.product-details { display: grid; grid-template-columns: 300px 1fr; gap: 30px; }
.product-image { text-align: center; }
.product-info { display: flex; flex-direction: column; gap: 20px; }

.info-section { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.info-section h3 { margin-top: 0; margin-bottom: 15px; color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }

.info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; }
.info-item { display: flex; flex-direction: column; }

.badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; display: inline-block; width: fit-content; }
.badge-success { background: #28a745; color: white; }
.badge-warning { background: #ffc107; color: black; }
.badge-danger { background: #dc3545; color: white; }
.badge-secondary { background: #6c757d; color: white; }

@media (max-width: 768px) {
    .product-details { grid-template-columns: 1fr; }
    .product-image { order: -1; }
}
</style>
@endpush