@extends('admin.layout')

@section('title', 'Detalle Movimiento Inventario')

@section('content')
<div class="container-fluid">

    <!-- Botón volver -->
    <div class="mb-3">
        <a href="{{ route('admin.movimientos-inventario.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <!-- Resumen -->
    <div class="row">
        <div class="col-md-4">
            <div class="info-box bg-info">
                <span class="info-box-icon"><i class="fas fa-box"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Stock Anterior</span>
                    <span class="info-box-number">{{ $estadisticas['stock_anterior'] }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-success">
                <span class="info-box-icon"><i class="fas fa-warehouse"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Stock Nuevo</span>
                    <span class="info-box-number">{{ $estadisticas['stock_nuevo'] }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-{{ $estadisticas['diferencia'] >= 0 ? 'primary' : 'danger' }}">
                <span class="info-box-icon"><i class="fas fa-exchange-alt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Diferencia</span>
                    <span class="info-box-number">{{ $estadisticas['diferencia'] }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Detalle -->
    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title mb-0"><i class="fas fa-search"></i> Detalle del Movimiento</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>ID</th>
                        <td>{{ $movimientoInventario->movimiento_id }}</td>
                    </tr>
                    <tr>
                        <th>Producto</th>
                        <td>{{ $movimientoInventario->producto->producto_nombre ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Usuario</th>
                        <td>{{ $movimientoInventario->user->name ?? 'Sistema' }}</td>
                    </tr>
                    <tr>
                        <th>Tipo</th>
                        <td>
                            <span class="badge badge-{{ $movimientoInventario->tipo_badge }}">
                                {{ ucfirst(strtolower($movimientoInventario->movimiento_tipo)) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Cantidad</th>
                        <td>{{ $movimientoInventario->movimiento_cantidad }}</td>
                    </tr>
                    <tr>
                        <th>Motivo</th>
                        <td>{{ $movimientoInventario->movimiento_motivo }}</td>
                    </tr>
                    <tr>
                        <th>Fecha</th>
                        <td>{{ $movimientoInventario->movimiento_fecha->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Venta Asociada</th>
                        <td>
                            @if($movimientoInventario->venta)
                                <span class="badge badge-info">{{ $movimientoInventario->venta->venta_codigo }}</span>
                            @else
                                <span class="text-muted">No asociada</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
