@extends('admin.layout')

@section('title', 'Stock Crítico')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-exclamation-triangle"></i> Productos con Stock Crítico
                        <span class="badge badge-light">{{ $stockCritico->count() }}</span>
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.inventario.index') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-boxes"></i> Ver Todo el Inventario
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if($stockCritico->count() > 0)
            <div class="card">
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-circle"></i> 
                        <strong>Advertencia:</strong> Los siguientes productos tienen stock igual o por debajo del mínimo establecido.
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">
                            <thead class="bg-warning">
                                <tr>
                                    <th>Producto</th>
                                    <th>Categoría</th>
                                    <th>Stock Actual</th>
                                    <th>Stock Mínimo</th>
                                    <th>Diferencia</th>
                                    <th>Ubicación</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stockCritico as $item)
                                @php
                                    $diferencia = $item->inventario_stock_actual - $item->inventario_stock_minimo;
                                    $prioridad = 'high';
                                    if ($diferencia >= -5) {
                                        $prioridad = 'medium';
                                    }
                                    if ($item->inventario_stock_actual == 0) {
                                        $prioridad = 'critical';
                                    }
                                @endphp
                                <tr class="bg-{{ $prioridad == 'critical' ? 'danger' : ($prioridad == 'high' ? 'warning' : 'light') }}">
                                    <td>
                                        <strong>{{ $item->producto->producto_nombre ?? 'N/A' }}</strong>
                                        @if($item->producto->producto_codigo_bar)
                                        <br><small class="text-muted">Código: {{ $item->producto->producto_codigo_bar }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $item->producto->categoria->categoria_nombre ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $item->inventario_stock_actual == 0 ? 'danger' : 'warning' }} badge-pill">
                                            {{ $item->inventario_stock_actual }}
                                        </span>
                                    </td>
                                    <td>{{ $item->inventario_stock_minimo }}</td>
                                    <td>
                                        <span class="badge badge-{{ $diferencia >= 0 ? 'success' : 'danger' }}">
                                            {{ $diferencia }}
                                        </span>
                                    </td>
                                    <td>{{ $item->inventario_ubicacion ?? 'N/A' }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.inventario.show', $item->inventario_id) }}" 
                                               class="btn btn-info btn-sm" title="Ver">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.inventario.edit', $item->inventario_id) }}" 
                                               class="btn btn-warning btn-sm" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('admin.ordenes-compra.create') }}?producto_id={{ $item->producto_id }}" 
                                               class="btn btn-success btn-sm" title="Orden de Compra">
                                                <i class="fas fa-shopping-cart"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $stockCritico->links() }}
                    </div>

                    <div class="mt-4 p-3 bg-light rounded">
                        <h5><i class="fas fa-info-circle"></i> Leyenda de Prioridades</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <span class="badge badge-danger">Crítico</span> - Stock agotado (0 unidades)
                            </div>
                            <div class="col-md-4">
                                <span class="badge badge-warning">Alto</span> - Stock muy por debajo del mínimo
                            </div>
                            <div class="col-md-4">
                                <span class="badge badge-light">Medio</span> - Stock ligeramente por debajo del mínimo
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h3>¡Excelente!</h3>
                    <p class="text-muted">No hay productos con stock crítico en este momento.</p>
                    <a href="{{ route('admin.inventario.index') }}" class="btn btn-primary">
                        <i class="fas fa-boxes"></i> Ver Inventario Completo
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection