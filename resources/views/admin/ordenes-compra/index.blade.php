@extends('admin.layout')

@section('title', 'Órdenes de Compra')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-file-invoice-dollar"></i> Órdenes de Compra
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.ordenes-compra.create') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-plus"></i> Nueva Orden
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
                <span class="info-box-icon"><i class="fas fa-file-alt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Órdenes</span>
                    <span class="info-box-number">{{ $estadisticas['total_ordenes'] }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-gradient-success">
                <span class="info-box-icon"><i class="fas fa-check-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Órdenes Activas</span>
                    <span class="info-box-number">{{ $estadisticas['ordenes_activas'] }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-gradient-warning">
                <span class="info-box-icon"><i class="fas fa-dollar-sign"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Compras</span>
                    <span class="info-box-number">${{ number_format($estadisticas['total_compras'], 2) }}</span>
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
                                    <th>ID Orden</th>
                                    <th>Proveedor</th>
                                    <th>Fecha</th>
                                    <th>Total</th>
                                    <th>Productos</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ordenes as $orden)
                                <tr>
                                    <td>OC-{{ $orden->order_id }}</td>
                                    <td>
                                        <strong>{{ $orden->proveedor->proveedor_nombre }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $orden->proveedor->proveedor_contacto }}</small>
                                    </td>
                                    <td>{{ $orden->fecha_orden->format('d/m/Y') }}</td>
                                    <td>${{ number_format($orden->total_order, 2) }}</td>
                                    <td>
                                        <span class="badge badge-info">
                                            {{ $orden->detalles->count() }} productos
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $orden->estado_order ? 'success' : 'secondary' }}">
                                            {{ $orden->estado_order ? 'Activa' : 'Recibida' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.ordenes-compra.show', $orden->order_id) }}" 
                                               class="btn btn-info btn-sm" title="Ver">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.ordenes-compra.edit', $orden->order_id) }}" 
                                               class="btn btn-warning btn-sm" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if($orden->estado_order)
                                            <form action="{{ route('admin.ordenes-compra.recibir', $orden->order_id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm" 
                                                        onclick="return confirm('¿Marcar como recibida? Se actualizará el inventario.')"
                                                        title="Recibir Orden">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            @endif
                                            <form action="{{ route('admin.ordenes-compra.destroy', $orden->order_id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                        onclick="return confirm('¿Eliminar esta orden de compra?')" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="fas fa-file-invoice-dollar fa-2x mb-2"></i>
                                        <p>No hay órdenes de compra registradas</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $ordenes->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection