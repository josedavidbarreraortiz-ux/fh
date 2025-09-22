@extends('admin.layout')

@section('title', 'Detalles de Inventario')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-box"></i> Detalles de Inventario: {{ $inventario->producto->producto_nombre ?? 'N/A' }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.inventario.edit', $inventario->inventario_id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Información del Producto -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h4 class="card-title mb-0">Información del Producto</h4>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="40%">Producto:</th>
                                            <td>{{ $inventario->producto->producto_nombre ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Categoría:</th>
                                            <td>{{ $inventario->producto->categoria->categoria_nombre ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Código:</th>
                                            <td>{{ $inventario->producto->producto_codigo_bar ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Precio:</th>
                                            <td>${{ number_format($inventario->producto->producto_precio_venta ?? 0, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <th>Marca:</th>
                                            <td>{{ $inventario->producto->producto_marca ?? 'N/A' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Información de Inventario -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-success text-white">
                                    <h4 class="card-title mb-0">Estado de Inventario</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row text-center mb-3">
                                        <div class="col-4">
                                            <div class="info-box bg-gradient-{{ $inventario->inventario_stock_actual <= $inventario->inventario_stock_minimo ? 'danger' : 'info' }}">
                                                <span class="info-box-icon"><i class="fas fa-boxes"></i></span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Stock Actual</span>
                                                    <span class="info-box-number">{{ $inventario->inventario_stock_actual }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="info-box bg-gradient-warning">
                                                <span class="info-box-icon"><i class="fas fa-exclamation-triangle"></i></span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Stock Mínimo</span>
                                                    <span class="info-box-number">{{ $inventario->inventario_stock_minimo }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="info-box bg-gradient-secondary">
                                                <span class="info-box-icon"><i class="fas fa-chart-line"></i></span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Stock Máximo</span>
                                                    <span class="info-box-number">{{ $inventario->inventario_stock_maximo ?? 'N/A' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="40%">Ubicación:</th>
                                            <td>{{ $inventario->inventario_ubicacion ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Estado:</th>
                                            <td>
                                                @if($inventario->inventario_stock_actual == 0)
                                                <span class="badge badge-danger">Agotado</span>
                                                @elseif($inventario->inventario_stock_actual <= $inventario->inventario_stock_minimo)
                                                <span class="badge badge-warning">Stock Crítico</span>
                                                @else
                                                <span class="badge badge-success">Disponible</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Última Actualización:</th>
                                            <td>{{ $inventario->inventario_fecha_actualizacion ? $inventario->inventario_fecha_actualizacion->format('d/m/Y H:i') : 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Observaciones:</th>
                                            <td>{{ $inventario->observaciones ?? 'Sin observaciones' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Formulario de Movimiento Rápido -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-warning">
                                    <h4 class="card-title mb-0">Registrar Movimiento Rápido</h4>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('admin.inventario.movimiento', $inventario->inventario_id) }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="movimiento_tipo">Tipo de Movimiento *</label>
                                                    <select class="form-control" id="movimiento_tipo" name="movimiento_tipo" required>
                                                        <option value="ENTRADA">Entrada</option>
                                                        <option value="SALIDA">Salida</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="movimiento_cantidad">Cantidad *</label>
                                                    <input type="number" class="form-control" id="movimiento_cantidad" 
                                                           name="movimiento_cantidad" min="1" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="movimiento_motivo">Motivo *</label>
                                                    <input type="text" class="form-control" id="movimiento_motivo" 
                                                           name="movimiento_motivo" required>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>&nbsp;</label>
                                                    <button type="submit" class="btn btn-primary btn-block">
                                                        <i class="fas fa-save"></i> Registrar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Historial de Movimientos -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-dark text-white">
                                    <h4 class="card-title mb-0">
                                        <i class="fas fa-history"></i> Historial de Movimientos
                                    </h4>
                                </div>
                                <div class="card-body">
                                    @if($movimientos->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Fecha</th>
                                                    <th>Tipo</th>
                                                    <th>Cantidad</th>
                                                    <th>Stock Anterior</th>
                                                    <th>Stock Nuevo</th>
                                                    <th>Motivo</th>
                                                    <th>Usuario</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($movimientos as $movimiento)
                                                <tr>
                                                    <td>{{ $movimiento->movimiento_fecha->format('d/m/Y H:i') }}</td>
                                                    <td>
                                                        <span class="badge badge-{{ $movimiento->movimiento_tipo == 'ENTRADA' ? 'success' : 'danger' }}">
                                                            {{ $movimiento->movimiento_tipo }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $movimiento->movimiento_cantidad }}</td>
                                                    <td>{{ $movimiento->movimiento_stock_anterior }}</td>
                                                    <td>{{ $movimiento->movimiento_stock_nuevo }}</td>
                                                    <td>{{ $movimiento->movimiento_motivo }}</td>
                                                    <td>{{ $movimiento->user->name ?? 'Sistema' }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="d-flex justify-content-center mt-3">
                                        {{ $movimientos->links() }}
                                    </div>
                                    @else
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-history fa-2x mb-2"></i>
                                        <p>No hay movimientos registrados para este producto</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('admin.inventario.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                        <a href="{{ route('admin.inventario.edit', $inventario->inventario_id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar Inventario
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection