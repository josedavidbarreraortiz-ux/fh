@extends('admin.layout')

@section('title', 'Detalles de la Categoría')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-tag"></i> Detalles de la Categoría: {{ $categoria->categoria_nombre }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.categorias.edit', $categoria->categoria_id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Información de la Categoría -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h4 class="card-title mb-0">Información de la Categoría</h4>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="40%">ID:</th>
                                            <td>{{ $categoria->categoria_id }}</td>
                                        </tr>
                                        <tr>
                                            <th>Nombre:</th>
                                            <td>{{ $categoria->categoria_nombre }}</td>
                                        </tr>
                                        <tr>
                                            <th>Estado:</th>
                                            <td>
                                                <span class="badge badge-{{ $categoria->estado ? 'success' : 'danger' }}">
                                                    {{ $categoria->estado ? 'Activa' : 'Inactiva' }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Productos:</th>
                                            <td>
                                                <span class="badge badge-info">
                                                    {{ $estadisticas['total_productos'] }} productos
                                                </span>
                                                <span class="badge badge-success">
                                                    {{ $estadisticas['productos_activos'] }} activos
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Subcategorías:</th>
                                            <td>
                                                <span class="badge badge-warning">
                                                    {{ $estadisticas['subcategorias'] }} subcategorías
                                                </span>
                                            </td>
                                        </tr>
                                        @if($categoria->parent)
                                        <tr>
                                            <th>Categoría Padre:</th>
                                            <td>
                                                <span class="badge badge-secondary">
                                                    {{ $categoria->parent->categoria_nombre }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Descripción y Acciones -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-success text-white">
                                    <h4 class="card-title mb-0">Descripción</h4>
                                </div>
                                <div class="card-body">
                                    @if($categoria->descripcion)
                                    <div class="bg-light p-3 rounded mb-3">
                                        <p class="mb-0">{{ $categoria->descripcion }}</p>
                                    </div>
                                    @else
                                    <div class="text-center text-muted py-3">
                                        <i class="fas fa-info-circle fa-2x mb-2"></i>
                                        <p>No hay descripción para esta categoría</p>
                                    </div>
                                    @endif

                                    <div class="mt-3">
                                        <h6><i class="fas fa-chart-pie"></i> Estadísticas</h6>
                                        <div class="row text-center">
                                            <div class="col-6">
                                                <div class="border rounded p-2 bg-light">
                                                    <div class="h4 mb-0 text-primary">{{ $estadisticas['total_productos'] }}</div>
                                                    <small>Total Productos</small>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="border rounded p-2 bg-light">
                                                    <div class="h4 mb-0 text-success">{{ $estadisticas['productos_activos'] }}</div>
                                                    <small>Productos Activos</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Subcategorías -->
                    @if($categoria->children->count() > 0)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-warning text-white">
                                    <h4 class="card-title mb-0">
                                        <i class="fas fa-sitemap"></i> Subcategorías
                                        <span class="badge badge-light">{{ $categoria->children->count() }}</span>
                                    </h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($categoria->children as $subcategoria)
                                        <div class="col-md-4 mb-3">
                                            <div class="card border-warning">
                                                <div class="card-body">
                                                    <h6 class="card-title">
                                                        {{ $subcategoria->categoria_nombre }}
                                                        @if(!$subcategoria->estado)
                                                        <span class="badge badge-secondary">Inactiva</span>
                                                        @endif
                                                    </h6>
                                                    <p class="card-text text-muted small">
                                                        {{ Str::limit($subcategoria->descripcion, 50) }}
                                                    </p>
                                                    <div class="d-flex justify-content-between">
                                                        <span class="badge badge-info">
                                                            {{ $subcategoria->productos->count() }} productos
                                                        </span>
                                                        <a href="{{ route('admin.categorias.show', $subcategoria->categoria_id) }}" 
                                                           class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Productos de la Categoría (vista previa) -->
                    @if($categoria->productos->count() > 0)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-dark text-white">
                                    <h4 class="card-title mb-0">
                                        <i class="fas fa-boxes"></i> Productos de esta Categoría
                                        <span class="badge badge-light">{{ $categoria->productos->count() }}</span>
                                    </h4>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Producto</th>
                                                    <th>Precio</th>
                                                    <th>Stock</th>
                                                    <th>Estado</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($categoria->productos->take(5) as $producto)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $producto->producto_nombre }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $producto->producto_marca }}</small>
                                                    </td>
                                                    <td>${{ number_format($producto->producto_precio_venta, 2) }}</td>
                                                    <td>
                                                        <span class="badge badge-{{ $producto->inventario->inventario_stock_actual > 10 ? 'success' : 'warning' }}">
                                                            {{ $producto->inventario->inventario_stock_actual ?? 0 }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-{{ $producto->producto_estado == 'Disponible' ? 'success' : 'danger' }}">
                                                            {{ $producto->producto_estado }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('admin.productos.show', $producto->producto_id) }}" 
                                                           class="btn btn-info btn-sm">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    @if($categoria->productos->count() > 5)
                                    <div class="text-center mt-3">
                                        <a href="{{ route('admin.categorias.productos', $categoria->categoria_id) }}" 
                                           class="btn btn-primary">
                                            <i class="fas fa-list"></i> Ver todos los productos ({{ $categoria->productos->count() }})
                                        </a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="mt-3">
                        <a href="{{ route('admin.categorias.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                        <a href="{{ route('admin.categorias.edit', $categoria->categoria_id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar Categoría
                        </a>
                        @if($categoria->productos->count() > 0)
                        <a href="{{ route('admin.categorias.productos', $categoria->categoria_id) }}" class="btn btn-primary">
                            <i class="fas fa-boxes"></i> Ver Todos los Productos
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection