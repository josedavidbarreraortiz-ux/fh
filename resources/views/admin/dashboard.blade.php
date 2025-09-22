@extends('admin.layout')

@section('title', 'Dashboard Administrador')

@section('content')
<div class="dashboard-header">
    <h1>Dashboard Administrador</h1>
    <p class="text-muted">Resumen general del sistema - {{ now()->format('d/m/Y') }}</p>
</div>

<!-- Tarjetas de Estadísticas -->
<div class="stats-grid">
    <div class="stat-card primary">
        <div class="card-title">Total Ventas</div>
        <div class="card-value">${{ number_format($stats['total_ventas'], 2) }}</div>
        <div class="text-success"><small><i class="bi bi-arrow-up"></i> {{ $stats['ventas_mes_actual'] }} ventas este mes</small></div>
        <i class="bi bi-currency-dollar card-icon"></i>
    </div>
    
    <div class="stat-card success">
        <div class="card-title">Total Productos</div>
        <div class="card-value">{{ $stats['total_productos'] }}</div>
        <div class="text-muted"><small>{{ $stats['total_categorias'] }} categorías</small></div>
        <i class="bi bi-box-seam card-icon"></i>
    </div>
    
    <div class="stat-card warning">
        <div class="card-title">Total Clientes</div>
        <div class="card-value">{{ $stats['total_clientes'] }}</div>
        <div class="text-muted"><small>Clientes registrados</small></div>
        <i class="bi bi-people card-icon"></i>
    </div>
    
    <div class="stat-card danger">
        <div class="card-title">Stock Crítico</div>
        <div class="card-value">{{ $stats['stock_critico'] }}</div>
        <div class="text-danger"><small>Productos con stock bajo</small></div>
        <i class="bi bi-exclamation-triangle card-icon"></i>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Gráfico Ventas y Movimientos -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2 class="section-title">Estadísticas Mensuales</h2>
            </div>
            <canvas id="chartVentasMovimientos" height="120"></canvas>
        </div>

        <!-- Últimas Ventas -->
        <div class="dashboard-section mt-4">
            <div class="section-header">
                <h2 class="section-title">Últimas Ventas</h2>
                <a href="{{ route('admin.ventas.index') }}" class="view-all">Ver todas</a>
            </div>
            
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Fecha</th>
                            <th>Método Pago</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ultimasVentas as $venta)
                        <tr>
                            <td>V-{{ $venta->venta_codigo }}</td>
                            <td>{{ $venta->cliente->user->name ?? 'Cliente no encontrado' }}</td>
                            <td>${{ number_format($venta->venta_total, 2) }}</td>
                            <td>{{ $venta->venta_fecha->format('d/m/Y') }}</td>
                            <td>{{ $venta->metodoPago->metodo_pago_nombre ?? 'N/A' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">No hay ventas registradas</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Productos con Stock Bajo -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2 class="section-title">Stock Crítico</h2>
                <a href="{{ route('admin.inventario.index') }}" class="view-all">Ver inventario</a>
            </div>
            
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Stock</th>
                            <th>Mínimo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stockCritico as $inventario)
                        <tr>
                            <td>{{ $inventario->producto->producto_nombre ?? 'N/A' }}</td>
                            <td class="text-danger">{{ $inventario->inventario_stock_actual }}</td>
                            <td>{{ $inventario->inventario_stock_minimo }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center">No hay productos con stock crítico</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Acciones Rápidas -->
<div class="dashboard-section">
    <div class="section-header">
        <h2 class="section-title">Acciones Rápidas</h2>
    </div>
    
    <div class="quick-actions">
        <a href="{{ route('admin.productos.index') }}" class="action-btn">
            <i class="bi bi-plus-circle"></i>
            <span>Gestionar Productos</span>
        </a>
        <a href="{{ route('admin.ventas.create') }}" class="action-btn">
            <i class="bi bi-cart-plus"></i>
            <span>Nueva Venta</span>
        </a>
        <a href="{{ route('admin.clientes.create') }}" class="action-btn">
            <i class="bi bi-person-plus"></i>
            <span>Nuevo Cliente</span>
        </a>
        <a href="{{ route('admin.inventario.index') }}" class="action-btn">
            <i class="bi bi-clipboard-check"></i>
            <span>Ver Inventario</span>
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('chartVentasMovimientos').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartData['meses']),
            datasets: [
                {
                    label: 'Ventas',
                    data: @json($chartData['ventas']),
                    borderColor: '#4e73df',
                    backgroundColor: 'rgba(78, 115, 223, 0.1)',
                    tension: 0.3,
                    fill: true
                },
                {
                    label: 'Movimientos',
                    data: @json($chartData['movimientos']),
                    borderColor: '#1cc88a',
                    backgroundColor: 'rgba(28, 200, 138, 0.1)',
                    tension: 0.3,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
});
</script>
@endpush
