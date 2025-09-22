@extends('admin.layout')

@section('title', 'Detalles del Proveedor')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-truck"></i> Detalles del Proveedor: {{ $proveedor->proveedor_nombre }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.proveedores.edit', $proveedor->proveedor_id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Información del Proveedor -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h4 class="card-title mb-0">Información del Proveedor</h4>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="30%">ID:</th>
                                            <td>{{ $proveedor->proveedor_id }}</td>
                                        </tr>
                                        <tr>
                                            <th>Nombre:</th>
                                            <td>{{ $proveedor->proveedor_nombre }}</td>
                                        </tr>
                                        <tr>
                                            <th>Contacto:</th>
                                            <td>{{ $proveedor->proveedor_contacto }}</td>
                                        </tr>
                                        <tr>
                                            <th>Teléfono:</th>
                                            <td>{{ $proveedor->proveedor_telefono }}</td>
                                        </tr>
                                        <tr>
                                            <th>Email:</th>
                                            <td>{{ $proveedor->proveedor_email }}</td>
                                        </tr>
                                        <tr>
                                            <th>Dirección:</th>
                                            <td>{{ $proveedor->proveedor_direccion }}</td>
                                        </tr>
                                        <tr>
                                            <th>Estado:</th>
                                            <td>
                                                <span class="badge badge-{{ $proveedor->estado ? 'success' : 'danger' }}">
                                                    {{ $proveedor->estado ? 'Activo' : 'Inactivo' }}
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Estadísticas -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-success text-white">
                                    <h4 class="card-title mb-0">Estadísticas</h4>
                                </div>
                                <div class="card-body text-center">
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="info-box bg-gradient-info">
                                                <span class="info-box-icon"><i class="fas fa-shopping-cart"></i></span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Total Órdenes</span>
                                                    <span class="info-box-number">{{ $estadisticas['total_ordenes'] }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="info-box bg-gradient-success">
                                                <span class="info-box-icon"><i class="fas fa-dollar-sign"></i></span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Total Compras</span>
                                                    <span class="info-box-number">${{ number_format($estadisticas['total_compras'], 2) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if($estadisticas['ultima_compra'])
                                    <div class="mt-3 p-3 bg-light rounded">
                                        <h5>Última Orden de Compra</h5>
                                        <p class="mb-1"><strong>ID:</strong> OC-{{ $estadisticas['ultima_compra']->order_id }}</p>
                                        <p class="mb-1"><strong>Fecha:</strong> {{ $estadisticas['ultima_compra']->fecha_orden->format('d/m/Y') }}</p>
                                        <p class="mb-1"><strong>Total:</strong> ${{ number_format($estadisticas['ultima_compra']->total_order, 2) }}</p>
                                        <p class="mb-0"><strong>Estado:</strong> 
                                            <span class="badge badge-{{ $estadisticas['ultima_compra']->estado_order ? 'success' : 'secondary' }}">
                                                {{ $estadisticas['ultima_compra']->estado_order ? 'Activa' : 'Inactiva' }}
                                            </span>
                                        </p>
                                    </div>
                                    @else
                                    <div class="mt-3 p-3 bg-light rounded text-center">
                                        <i class="fas fa-shopping-cart fa-2x text-muted mb-2"></i>
                                        <p class="text-muted mb-0">No hay órdenes de compra registradas</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Historial de Órdenes de Compra -->
                    @if($proveedor->ordenesCompra->count() > 0)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-dark text-white">
                                    <h4 class="card-title mb-0">
                                        <i class="fas fa-file-invoice-dollar"></i> Historial de Órdenes de Compra
                                    </h4>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>ID Orden</th>
                                                    <th>Fecha</th>
                                                    <th>Total</th>
                                                    <th>Estado</th>
                                                    <th>Observaciones</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($proveedor->ordenesCompra as $orden)
                                                <tr>
                                                    <td>OC-{{ $orden->order_id }}</td>
                                                    <td>{{ $orden->fecha_orden->format('d/m/Y') }}</td>
                                                    <td>${{ number_format($orden->total_order, 2) }}</td>
                                                    <td>
                                                        <span class="badge badge-{{ $orden->estado_order ? 'success' : 'secondary' }}">
                                                            {{ $orden->estado_order ? 'Activa' : 'Inactiva' }}
                                                        </span>
                                                    </td>
                                                    <td>{{ Str::limit($orden->observaciones, 50) }}</td>
                                                    <td>
                                                        <a href="{{ route('admin.ordenes-compra.show', $orden->order_id) }}" 
                                                           class="btn btn-info btn-sm">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="mt-3">
                        <a href="{{ route('admin.proveedores.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                        <a href="{{ route('admin.proveedores.edit', $proveedor->proveedor_id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar Proveedor
                        </a>
                        <a href="{{ route('admin.ordenes-compra.create') }}?proveedor_id={{ $proveedor->proveedor_id }}" 
                           class="btn btn-success">
                            <i class="fas fa-plus"></i> Nueva Orden de Compra
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection