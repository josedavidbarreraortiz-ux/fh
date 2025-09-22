@extends('admin.layout')

@section('title', 'Listado de Ventas')

@section('content')
<div class="container">
    <div class="header">
        <h1>Listado de Ventas</h1>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Total</th>
                    <th>Método Pago</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ventas as $venta)
                <tr>
                    <td>V-{{ $venta->venta_codigo }}</td>
                    <td>{{ $venta->cliente->user->name ?? 'Cliente no encontrado' }}</td>
                    <td>{{ $venta->venta_fecha->format('d/m/Y') }}</td>
                    <td>{{ $venta->venta_hora }}</td>
                    <td>${{ number_format($venta->venta_total, 2) }}</td>
                    <td>{{ $venta->metodoPago->metodo_pago_nombre ?? 'N/A' }}</td>
                    <td>
                        <a href="{{ route('admin.ventas.show', $venta->venta_codigo) }}" 
                           class="btn btn-sm btn-info">
                            Ver Detalles
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">No hay ventas registradas</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $ventas->links() }}
</div>
@endsection

@push('styles')
<style>
.container { padding: 20px; max-width: 1400px; }
.header { margin-bottom: 20px; }
.table { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.btn-sm { padding: 5px 10px; font-size: 12px; }
</style>
@endpush