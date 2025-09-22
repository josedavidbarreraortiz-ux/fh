@extends('admin.layout')

@section('title', 'Detalles del Cliente')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-user"></i> Detalles del Cliente: {{ $cliente->user->name ?? 'N/A' }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.clientes.edit', $cliente->cliente_id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-secondary text-white">
                                    <h4 class="card-title mb-0">Información Personal</h4>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="30%">ID Cliente:</th>
                                            <td>{{ $cliente->cliente_id }}</td>
                                        </tr>
                                        <tr>
                                            <th>Nombre:</th>
                                            <td>{{ $cliente->user->name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Email:</th>
                                            <td>{{ $cliente->cliente_email }}</td>
                                        </tr>
                                        <tr>
                                            <th>Documento:</th>
                                            <td>{{ $cliente->cliente_tipo_documento }}: {{ $cliente->cliente_numero_documento }}</td>
                                        </tr>
                                        <tr>
                                            <th>Teléfono:</th>
                                            <td>{{ $cliente->cliente_telefono }}</td>
                                        </tr>
                                        <tr>
                                            <th>Dirección:</th>
                                            <td>{{ $cliente->cliente_direccion }}</td>
                                        </tr>
                                        <tr>
                                            <th>Usuario ID:</th>
                                            <td>{{ $cliente->user_id }}</td>
                                        </tr>
                                        <tr>
                                            <th>Fecha Registro:</th>
                                            <td>{{ $cliente->user->created_at->format('d/m/Y H:i') ?? 'N/A' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-success text-white">
                                    <h4 class="card-title mb-0">Estadísticas de Compras</h4>
                                </div>
                                <div class="card-body text-center">
                                    @php
                                        $totalCompras = $cliente->ventas->count();
                                        $totalGastado = $cliente->ventas->sum('venta_total');
                                        $ultimaCompra = $cliente->ventas->sortByDesc('venta_fecha')->first();
                                    @endphp

                                    <div class="row">
                                        <div class="col-6">
                                            <div class="info-box bg-gradient-primary">
                                                <span class="info-box-icon"><i class="fas fa-shopping-cart"></i></span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Total Compras</span>
                                                    <span class="info-box-number">{{ $totalCompras }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="info-box bg-gradient-success">
                                                <span class="info-box-icon"><i class="fas fa-dollar-sign"></i></span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Total Gastado</span>
                                                    <span class="info-box-number">${{ number_format($totalGastado, 2) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if($ultimaCompra)
                                    <div class="mt-3 p-3 bg-light rounded">
                                        <h5>Última Compra</h5>
                                        <p class="mb-1"><strong>Código:</strong> V-{{ $ultimaCompra->venta_codigo }}</p>
                                        <p class="mb-1"><strong>Fecha:</strong> {{ $ultimaCompra->venta_fecha->format('d/m/Y') }}</p>
                                        <p class="mb-1"><strong>Total:</strong> ${{ number_format($ultimaCompra->venta_total, 2) }}</p>
                                        <p class="mb-0"><strong>Método Pago:</strong> {{ $ultimaCompra->metodoPago->metodo_pago_nombre ?? 'N/A' }}</p>
                                    </div>
                                    @else
                                    <div class="mt-3 p-3 bg-light rounded text-center">
                                        <i class="fas fa-shopping-cart fa-2x text-muted mb-2"></i>
                                        <p class="text-muted mb-0">El cliente no ha realizado compras</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Historial de Compras -->
                    @if($cliente->ventas->count() > 0)
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h4 class="card-title mb-0">
                                        <i class="fas fa-history"></i> Historial de Compras ({{ $totalCompras }})
                                    </h4>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Código Venta</th>
                                                    <th>Fecha</th>
                                                    <th>Total</th>
                                                    <th>Productos</th>
                                                    <th>Método Pago</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($cliente->ventas->sortByDesc('venta_fecha') as $venta)
                                                <tr>
                                                    <td>V-{{ $venta->venta_codigo }}</td>
                                                    <td>{{ $venta->venta_fecha->format('d/m/Y') }}</td>
                                                    <td>${{ number_format($venta->venta_total, 2) }}</td>
                                                    <td>{{ $venta->cantidad }} productos</td>
                                                    <td>{{ $venta->metodoPago->metodo_pago_nombre ?? 'N/A' }}</td>
                                                    <td>
                                                        <a href="{{ route('admin.ventas.show', $venta->venta_codigo) }}" 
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
                        <a href="{{ route('admin.clientes.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                        <a href="{{ route('admin.clientes.edit', $cliente->cliente_id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar Cliente
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection