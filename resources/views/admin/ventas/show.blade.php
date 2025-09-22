@extends('admin.layout')

@section('title', 'Detalles de Venta')

@section('content')
<div class="container">
    <div class="header">
        <h1>Detalles de Venta #V-{{ $venta->venta_codigo }}</h1>
        <a href="{{ route('admin.ventas.index') }}" class="btn btn-secondary">
            ← Volver al listado
        </a>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Información de la Venta</h5>
                </div>
                <div class="card-body">
                    <p><strong>Código:</strong> V-{{ $venta->venta_codigo }}</p>
                    <p><strong>Fecha:</strong> {{ $venta->venta_fecha->format('d/m/Y') }}</p>
                    <p><strong>Hora:</strong> {{ $venta->venta_hora }}</p>
                    <p><strong>Total:</strong> ${{ number_format($venta->venta_total, 2) }}</p>
                    <p><strong>Método de Pago:</strong> {{ $venta->metodoPago->metodo_pago_nombre ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Información del Cliente</h5>
                </div>
                <div class="card-body">
                    <p><strong>Nombre:</strong> {{ $venta->cliente->user->name ?? 'N/A' }}</p>
                    <p><strong>Email:</strong> {{ $venta->cliente->user->email ?? 'N/A' }}</p>
                    <p><strong>Teléfono:</strong> {{ $venta->cliente->cliente_telefono ?? 'N/A' }}</p>
                    <p><strong>Dirección:</strong> {{ $venta->cliente->cliente_direccion ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5>Productos de la Venta</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Precio Unitario</th>
                            <th>Cantidad</th>
                            <th>IVA</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($venta->detalles as $detalle)
                        <tr>
                            <td>{{ $detalle->venta_detalle_descripcion }}</td>
                            <td>${{ number_format($detalle->venta_detalle_precio_venta, 2) }}</td>
                            <td>{{ $detalle->venta_detalle_cantidad }}</td>
                            <td>${{ number_format($detalle->venta_detalle_iva, 2) }}</td>
                            <td>${{ number_format($detalle->subtotal, 2) }}</td>
                        </tr>
                        @endforeach
                        <tr class="table-success">
                            <td colspan="4" class="text-end"><strong>Total:</strong></td>
                            <td><strong>${{ number_format($venta->venta_total, 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.container { padding: 20px; max-width: 1400px; }
.header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.card { margin-bottom: 20px; }
.table { background: white; border-radius: 8px; overflow: hidden; }
</style>
@endpush