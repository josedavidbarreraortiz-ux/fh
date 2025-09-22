@extends('admin.layout')

@section('title', 'Detalles de Orden de Compra')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-file-invoice-dollar"></i> Orden de Compra: OC-{{ $orden->order_id }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.ordenes-compra.edit', $orden->order_id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Información de la Orden -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h4 class="card-title mb-0">Información de la Orden</h4>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="40%">ID Orden:</th>
                                            <td>OC-{{ $orden->order_id }}</td>
                                        </tr>
                                        <tr>
                                            <th>Proveedor:</th>
                                            <td>
                                                <strong>{{ $orden->proveedor->proveedor_nombre }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    Contacto: {{ $orden->proveedor->proveedor_contacto }}<br>
                                                    Tel: {{ $orden->proveedor->proveedor_telefono }}<br>
                                                    Email: {{ $orden->proveedor->proveedor_email }}
                                                </small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Fecha de Orden:</th>
                                            <td>{{ $orden->fecha_orden->format('d/m/Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Total:</th>
                                            <td><strong>${{ number_format($orden->total_order, 2) }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>Estado:</th>
                                            <td>
                                                <span class="badge badge-{{ $orden->estado_order ? 'success' : 'secondary' }}">
                                                    {{ $orden->estado_order ? 'Activa' : 'Recibida' }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Observaciones:</th>
                                            <td>{{ $orden->observaciones ?? 'Sin observaciones' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Acciones -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-success text-white">
                                    <h4 class="card-title mb-0">Acciones</h4>
                                </div>
                                <div class="card-body text-center">
                                    @if($orden->estado_order)
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        <strong>Orden Pendiente</strong>
                                        <p class="mb-0">Esta orden está activa y esperando recepción.</p>
                                    </div>

                                    <form action="{{ route('admin.ordenes-compra.recibir', $orden->order_id) }}" method="POST" class="mb-3">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-lg" 
                                                onclick="return confirm('¿Marcar orden como recibida? Esto actualizará el inventario.')">
                                            <i class="fas fa-check-circle"></i> Marcar como Recibida
                                        </button>
                                        <p class="text-muted mt-2">
                                            <small>Al recibir la orden, se actualizará el inventario automáticamente.</small>
                                        </p>
                                    </form>
                                    @else
                                    <div class="alert alert-success">
                                        <i class="fas fa-check-circle"></i>
                                        <strong>Orden Recibida</strong>
                                        <p class="mb-0">Esta orden fue recibida y el inventario fue actualizado.</p>
                                    </div>
                                    @endif

                                    <div class="btn-group mt-3">
                                        <a href="{{ route('admin.proveedores.show', $orden->proveedor_id) }}" 
                                           class="btn btn-info">
                                            <i class="fas fa-truck"></i> Ver Proveedor
                                        </a>
                                        <a href="{{ route('admin.ordenes-compra.edit', $orden->order_id) }}" 
                                           class="btn btn-warning">
                                            <i class="fas fa-edit"></i> Editar Orden
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detalles de la Orden -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-dark text-white">
                                    <h4 class="card-title mb-0">
                                        <i class="fas fa-boxes"></i> Detalles de Productos
                                    </h4>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Producto</th>
                                                    <th>Código</th>
                                                    <th>Cantidad</th>
                                                    <th>Precio Unitario</th>
                                                    <th>Subtotal</th>
                                                    <th>Stock Actual</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($orden->detalles as $detalle)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $detalle->producto->producto_nombre }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $detalle->producto->producto_marca }}</small>
                                                    </td>
                                                    <td>{{ $detalle->producto->producto_codigo_bar ?? 'N/A' }}</td>
                                                    <td>{{ $detalle->cantidad }}</td>
                                                    <td>${{ number_format($detalle->precio_unitario, 2) }}</td>
                                                    <td><strong>${{ number_format($detalle->subtotal, 2) }}</strong></td>
                                                    <td>
                                                        <span class="badge badge-{{ $detalle->producto->inventario->inventario_stock_actual > 10 ? 'success' : 'warning' }}">
                                                            {{ $detalle->producto->inventario->inventario_stock_actual ?? 0 }}
                                                        </span>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot class="bg-light">
                                                <tr>
                                                    <td colspan="4" class="text-right"><strong>Total:</strong></td>
                                                    <td colspan="2"><strong>${{ number_format($orden->total_order, 2) }}</strong></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('admin.ordenes-compra.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                        <a href="{{ route('admin.ordenes-compra.edit', $orden->order_id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar Orden
                        </a>
                        @if($orden->estado_order)
                        <form action="{{ route('admin.ordenes-compra.recibir', $orden->order_id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success" 
                                    onclick="return confirm('¿Marcar orden como recibida? Esto actualizará el inventario.')">
                                <i class="fas fa-check"></i> Recibir Orden
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection