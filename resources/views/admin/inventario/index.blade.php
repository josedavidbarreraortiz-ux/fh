@extends('admin.layout')

@section('title', 'Gestión de Inventario')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-boxes"></i> Gestión de Inventario
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.inventario.stock-critico') }}" class="btn btn-danger btn-sm">
                            <i class="fas fa-exclamation-triangle"></i> Stock Crítico
                            @if($stockCritico > 0)
                            <span class="badge badge-light">{{ $stockCritico }}</span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">
                            <thead class="bg-dark text-white">
                                <tr>
                                    <th>Producto</th>
                                    <th>Categoría</th>
                                    <th>Stock Actual</th>
                                    <th>Stock Mínimo</th>
                                    <th>Stock Máximo</th>
                                    <th>Estado</th>
                                    <th>Ubicación</th>
                                    <th>Última Actualización</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($inventario as $item)
                                @php
                                    $stockStatus = 'success';
                                    if ($item->inventario_stock_actual <= $item->inventario_stock_minimo) {
                                        $stockStatus = 'danger';
                                    } elseif ($item->inventario_stock_actual <= $item->inventario_stock_minimo * 2) {
                                        $stockStatus = 'warning';
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $item->producto->producto_nombre ?? 'N/A' }}</td>
                                    <td>{{ $item->producto->categoria->categoria_nombre ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $stockStatus }} badge-pill">
                                            {{ $item->inventario_stock_actual }}
                                        </span>
                                    </td>
                                    <td>{{ $item->inventario_stock_minimo }}</td>
                                    <td>{{ $item->inventario_stock_maximo ?? 'N/A' }}</td>
                                    <td>
                                        @if($item->inventario_stock_actual == 0)
                                        <span class="badge badge-danger">Agotado</span>
                                        @elseif($item->inventario_stock_actual <= $item->inventario_stock_minimo)
                                        <span class="badge badge-warning">Crítico</span>
                                        @else
                                        <span class="badge badge-success">Normal</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->inventario_ubicacion ?? 'N/A' }}</td>
                                    <td>{{ $item->inventario_fecha_actualizacion ? $item->inventario_fecha_actualizacion->format('d/m/Y') : 'N/A' }}</td>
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
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        <i class="fas fa-box-open fa-2x mb-2"></i>
                                        <p>No hay registros de inventario</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $inventario->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection