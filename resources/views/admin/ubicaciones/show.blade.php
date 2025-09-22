@extends('admin.layout')

@section('title', 'Detalles de Ubicación')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2><i class="bi bi-map"></i> Detalles: {{ $ubicacion->ubicacion_nombre }}</h2>
                <div>
                    <a href="{{ route('admin.ubicaciones.edit', $ubicacion) }}" class="btn btn-warning me-2"><i class="bi bi-pencil"></i> Editar</a>
                    <a href="{{ route('admin.ubicaciones.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Información General</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr><th>ID:</th><td>{{ $ubicacion->ubicacion_id }}</td></tr>
                        <tr><th>Código:</th><td><strong>{{ $ubicacion->ubicacion_cod }}</strong></td></tr>
                        <tr><th>Nombre:</th><td>{{ $ubicacion->ubicacion_nombre }}</td></tr>
                        <tr><th>Tipo:</th><td><span class="badge bg-info">{{ $ubicacion->ubicacion_tipo }}</span></td></tr>
                        <tr><th>Bodega:</th><td>{{ $ubicacion->ubicacion_bodega }}</td></tr>
                        <tr><th>Ubicación Física:</th><td>{{ $ubicacion->ubicacion_fisica }}</td></tr>
                        <tr><th>Capacidad:</th><td><span class="badge bg-warning">{{ $ubicacion->capacidad }}</span></td></tr>
                        <tr><th>Estado:</th><td><span class="badge bg-{{ $ubicacion->ubicacion_estado ? 'success' : 'danger' }}">{{ $ubicacion->estado_texto }}</span></td></tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Estadísticas</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="h4 mb-1 text-primary">{{ $estadisticas['total_inventarios'] }}</div>
                            <small>Total Inventarios</small>
                        </div>
                        <div class="col-6">
                            <div class="h4 mb-1 text-success">{{ $estadisticas['total_productos'] }}</div>
                            <small>Total Productos</small>
                        </div>
                        <div class="col-6">
                            <div class="h4 mb-1 text-info">{{ $estadisticas['productos_activos'] }}</div>
                            <small>Productos Activos</small>
                        </div>
                        <div class="col-6">
                            <div class="h4 mb-1 text-warning">{{ $ubicacion->inventarios_count }}</div>
                            <small>Ocupación Actual</small>
                        </div>
                    </div>
                </div>
            </div>
            @if($ubicacion->ubicacion_descripcion)
            <div class="card mt-3">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-card-text"></i> Descripción</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $ubicacion->ubicacion_descripcion }}</p>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Inventarios/Productos Asociados -->
    @if($inventarios->count() > 0 || $productos->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-boxes"></i> Productos e Inventarios (Vista Previa)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Producto</th>
                                    <th>Stock Actual</th>
                                    <th>Stock Mínimo</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($productos as $producto)
                                <tr>
                                    <td>{{ $producto->producto_nombre }} ({{ $producto->producto_marca }})</td>
                                    <td>{{ $producto->inventario->inventario_stock_actual ?? 0 }}</td>
                                    <td>{{ $producto->inventario->inventario_stock_minimo ?? 0 }}</td>
                                    <td><span class="badge bg-{{ ($producto->inventario->inventario_stock_actual ?? 0) > 0 ? 'success' : 'danger' }}">Activo</span></td>
                                    <td>
                                        <a href="{{ route('admin.productos.show', $producto) }}" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($productos->hasMorePages())
                        <div class="text-center mt-3">
                            <a href="{{ route('admin.ubicaciones.productos', $ubicacion) }}" class="btn btn-primary">
                                <i class="bi bi-list"></i> Ver Todos los Productos ({{ $estadisticas['total_productos'] }})
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection