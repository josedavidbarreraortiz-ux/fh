@extends('admin.layout')

@section('title', 'Productos de la Categoría')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-boxes"></i> Productos de: {{ $categoria->categoria_nombre }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.categorias.show', $categoria->categoria_id) }}" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left"></i> Volver a la Categoría
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="info-box bg-gradient-info">
                <span class="info-box-icon"><i class="fas fa-box"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Productos</span>
                    <span class="info-box-number">{{ $productos->total() }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box bg-gradient-success">
                <span class="info-box-icon"><i class="fas fa-check-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Disponibles</span>
                    <span class="info-box-number">{{ $categoria->productos->where('producto_estado', 'Disponible')->count() }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box bg-gradient-warning">
                <span class="info-box-icon"><i class="fas fa-exclamation-triangle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Stock Bajo</span>
                    <span class="info-box-number">{{ $categoria->productos->filter(function($producto) {
                        return $producto->inventario && $producto->inventario->inventario_stock_actual <= $producto->inventario->inventario_stock_minimo;
                    })->count() }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box bg-gradient-secondary">
                <span class="info-box-icon"><i class="fas fa-dollar-sign"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Valor Total</span>
                    <span class="info-box-number">${{ number_format($categoria->productos->sum('producto_precio_venta'), 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if($productos->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">
                            <thead class="bg-dark text-white">
                                <tr>
                                    <th>Producto</th>
                                    <th>Código</th>
                                    <th>Precio</th>
                                    <th>Stock</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($productos as $producto)
                                <tr>
                                    <td>
                                        <strong>{{ $producto->producto_nombre }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $producto->producto_marca }}</small>
                                    </td>
                                    <td>{{ $producto->producto_codigo_bar ?? 'N/A' }}</td>
                                    <td>${{ number_format($producto->producto_precio_venta, 2) }}</td>
                                    <td>
                                        @if($producto->inventario)
                                        <span class="badge badge-{{ $producto->inventario->inventario_stock_actual > 10 ? 'success' : 'warning' }}">
                                            {{ $producto->inventario->inventario_stock_actual }}
                                            @if($producto->inventario->inventario_stock_actual <= $producto->inventario->inventario_stock_minimo)
                                            <i class="fas fa-exclamation-triangle ml-1"></i>
                                            @endif
                                        </span>
                                        <br>
                                        <small class="text-muted">Mín: {{ $producto->inventario->inventario_stock_minimo }}</small>
                                        @else
                                        <span class="badge badge-danger">Sin inventario</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $producto->producto_estado == 'Disponible' ? 'success' : 'danger' }}">
                                            {{ $producto->producto_estado }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.productos.show', $producto->producto_id) }}" 
                                               class="btn btn-info btn-sm" title="Ver">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.productos.edit', $producto->producto_id) }}" 
                                               class="btn btn-warning btn-sm" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $productos->links() }}
                    </div>
                    @else
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-box-open fa-3x mb-3"></i>
                        <h4>No hay productos en esta categoría</h4>
                        <p class="mb-4">Esta categoría no tiene productos asociados.</p>
                        <a href="{{ route('admin.productos.create') }}?categoria_id={{ $categoria->categoria_id }}" 
                           class="btn btn-primary">
                            <i class="fas fa-plus"></i> Crear Producto en esta Categoría
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('admin.categorias.show', $categoria->categoria_id) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver a la Categoría
        </a>
        <a href="{{ route('admin.categorias.index') }}" class="btn btn-info">
            <i class="fas fa-tags"></i> Ver Todas las Categorías
        </a>
    </div>
</div>
@endsection