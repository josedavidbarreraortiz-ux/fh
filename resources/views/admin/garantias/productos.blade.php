@extends('admin.layout')

@section('title', 'Productos con Garantía')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-boxes"></i> Productos con Garantía
                    </h3>
                    <div class="card-tools">
                        <form action="{{ route('admin.garantias.actualizar') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-warning btn-sm" 
                                    onclick="return confirm('¿Actualizar estado de garantías? Se marcarán las vencidas.')">
                                <i class="fas fa-sync-alt"></i> Actualizar Garantías
                            </button>
                        </form>
                        <a href="{{ route('admin.garantias.index') }}" class="btn btn-light btn-sm ml-2">
                            <i class="fas fa-shield-alt"></i> Ver Garantías
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="info-box bg-gradient-info">
                <span class="info-box-icon"><i class="fas fa-box"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Productos</span>
                    <span class="info-box-number">{{ $productosGarantia->total() }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-gradient-success">
                <span class="info-box-icon"><i class="fas fa-check-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Garantías Vigentes</span>
                    <span class="info-box-number">{{ $estadisticas['vigentes'] }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-gradient-danger">
                <span class="info-box-icon"><i class="fas fa-exclamation-triangle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Garantías Vencidas</span>
                    <span class="info-box-number">{{ $estadisticas['vencidas'] }}</span>
                </div>
            </div>
        </div>
    </div>

    @if($estadisticas['proximas_vencer'] > 0)
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-circle"></i>
        <strong>Advertencia:</strong> Hay {{ $estadisticas['proximas_vencer'] }} garantías que vencerán en los próximos 30 días.
    </div>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">
                            <thead class="bg-dark text-white">
                                <tr>
                                    <th>Producto</th>
                                    <th>Garantía</th>
                                    <th>Fecha Compra</th>
                                    <th>Fecha Vencimiento</th>
                                    <th>Días Restantes</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($productosGarantia as $productoGarantia)
                                @php
                                    $diasRestantes = now()->diffInDays($productoGarantia->fecha_vencimiento, false);
                                    $estadoColor = 'success';
                                    $estadoTexto = 'Vigente';
                                    
                                    if ($diasRestantes < 0) {
                                        $estadoColor = 'danger';
                                        $estadoTexto = 'Vencida';
                                    } elseif ($diasRestantes <= 7) {
                                        $estadoColor = 'danger';
                                        $estadoTexto = 'Por vencer';
                                    } elseif ($diasRestantes <= 30) {
                                        $estadoColor = 'warning';
                                        $estadoTexto = 'Próxima a vencer';
                                    }
                                @endphp
                                <tr class="{{ $diasRestantes < 0 ? 'bg-light-danger' : ($diasRestantes <= 7 ? 'bg-light-warning' : '') }}">
                                    <td>
                                        <strong>{{ $productoGarantia->producto->producto_nombre ?? 'N/A' }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $productoGarantia->producto->producto_marca ?? 'N/A' }}</small>
                                    </td>
                                    <td>
                                        <small>{{ $productoGarantia->garantia->nombre_garantia }}</small>
                                        <br>
                                        <span class="badge badge-info">{{ $productoGarantia->garantia->duracion_meses }} meses</span>
                                    </td>
                                    <td>{{ $productoGarantia->fecha_compra->format('d/m/Y') }}</td>
                                    <td>{{ $productoGarantia->fecha_vencimiento->format('d/m/Y') }}</td>
                                    <td>
                                        @if($productoGarantia->estado_garantia == 'VIGENTE')
                                        <span class="badge badge-{{ $estadoColor }}">
                                            {{ abs($diasRestantes) }} días
                                        </span>
                                        @else
                                        <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $estadoColor }}">
                                            {{ $productoGarantia->estado_garantia }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.productos.show', $productoGarantia->producto_id) }}" 
                                               class="btn btn-info btn-sm" title="Ver Producto">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.garantias.show', $productoGarantia->garantia_id) }}" 
                                               class="btn btn-secondary btn-sm" title="Ver Garantía">
                                                <i class="fas fa-shield-alt"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="fas fa-box-open fa-2x mb-2"></i>
                                        <p>No hay productos con garantía registrados</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $productosGarantia->links() }}
                    </div>

                    <!-- Leyenda de Estados -->
                    <div class="mt-4 p-3 bg-light rounded">
                        <h5><i class="fas fa-info-circle"></i> Leyenda de Estados</h5>
                        <div class="row">
                            <div class="col-md-3">
                                <span class="badge badge-success">Vigente</span> - Más de 30 días restantes
                            </div>
                            <div class="col-md-3">
                                <span class="badge badge-warning">Próxima a vencer</span> - Entre 8 y 30 días
                            </div>
                            <div class="col-md-3">
                                <span class="badge badge-danger">Por vencer</span> - Menos de 7 días
                            </div>
                            <div class="col-md-3">
                                <span class="badge badge-danger">Vencida</span> - Garantía expirada
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .bg-light-danger {
        background-color: #ffe6e6 !important;
    }
    .bg-light-warning {
        background-color: #fff3cd !important;
    }
</style>
@endsection