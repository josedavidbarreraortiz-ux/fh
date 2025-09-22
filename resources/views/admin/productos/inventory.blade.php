@extends('admin.layout')

@section('title', 'Gestión de Productos')

@section('content')
<div class="container">
    <div class="header">
        <h1>Gestión de Productos e Inventario</h1>
        <a href="{{ route('admin.productos.create') }}" class="btn btn-primary">
            + Nuevo Producto
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="filters">
        <input type="text" id="searchInput" placeholder="Buscar productos..." class="form-control">
    </div>

    <div class="table-responsive">
        <table class="table" id="productsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Categoría</th>
                    <th>Stock</th>
                    <th>Ubicación</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productos as $producto)
                @php
                    $inventario = $producto->inventario;
                    $stock = $inventario->inventario_stock_actual ?? 0;
                    $minimo = $inventario->inventario_stock_minimo ?? 0;
                    $stockClass = $stock == 0 ? 'danger' : ($stock <= $minimo ? 'warning' : 'success');
                @endphp
                <tr>
                    <td>{{ $producto->producto_id }}</td>
                    <td>
                        @if($producto->foto)
                            <img src="{{ asset('storage/' . $producto->foto) }}" 
                                 alt="{{ $producto->producto_nombre }}" 
                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                        @else
                            <div style="width: 50px; height: 50px; background: #eee; display: flex; align-items: center; justify-content: center; border-radius: 4px;">
                                <span>📷</span>
                            </div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $producto->producto_nombre }}</strong>
                        <br>
                        <small class="text-muted">{{ $producto->producto_marca }}</small>
                    </td>
                    <td>${{ number_format($producto->producto_precio_venta, 2) }}</td>
                    <td>{{ $producto->categoria->categoria_nombre ?? 'Sin categoría' }}</td>
                    <td>
                        <span class="badge badge-{{ $stockClass }}">
                            {{ $stock }}
                        </span>
                        @if($inventario)
                            <br>
                            <small class="text-muted">Mín: {{ $inventario->inventario_stock_minimo }}</small>
                        @endif
                    </td>
                    <td>{{ $inventario->inventario_ubicacion ?? 'N/A' }}</td>
                    <td>
                        <span class="badge badge-{{ $producto->producto_estado == 'Disponible' ? 'success' : 'secondary' }}">
                            {{ $producto->producto_estado }}
                        </span>
                    </td>
                    <td>
                        <div class="btn-group">
                            <a href="{{ route('admin.productos.show', $producto->producto_id) }}" 
                               class="btn btn-sm btn-info" title="Ver">
                                👁️
                            </a>
                            <a href="{{ route('admin.productos.edit', $producto->producto_id) }}" 
                               class="btn btn-sm btn-warning" title="Editar">
                                ✏️
                            </a>
                            <form action="{{ route('admin.productos.destroy', $producto->producto_id) }}" 
                                  method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" 
                                        onclick="return confirm('¿Eliminar este producto?')" title="Eliminar">
                                    🗑️
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center">No hay productos registrados</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $productos->links() }}
</div>
@endsection

@push('styles')
<style>
.container { padding: 20px; max-width: 1400px; }
.header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px; }
.btn { padding: 10px 20px; border-radius: 6px; text-decoration: none; display: inline-block; }
.btn-primary { background: #007bff; color: white; border: none; }
.btn-primary:hover { background: #0056b3; }
.alert-success { background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #c3e6cb; }
.filters { margin-bottom: 20px; }
.form-control { padding: 10px; border: 1px solid #ddd; border-radius: 6px; width: 300px; max-width: 100%; }
.table { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1); width: 100%; }
.table th { background: #f8f9fa; padding: 15px; font-weight: 600; }
.table td { padding: 12px; vertical-align: middle; }
.badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; }
.badge-success { background: #28a745; color: white; }
.badge-warning { background: #ffc107; color: black; }
.badge-danger { background: #dc3545; color: white; }
.badge-secondary { background: #6c757d; color: white; }
.btn-group { display: flex; gap: 5px; }
.btn-sm { padding: 5px 10px; font-size: 12px; }
.text-muted { color: #6c757d !important; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('productsTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    
    searchInput.addEventListener('keyup', function() {
        const searchText = this.value.toLowerCase();
        
        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            const cells = row.getElementsByTagName('td');
            let found = false;
            
            for (let j = 0; j < cells.length; j++) {
                const cellText = cells[j].textContent.toLowerCase();
                if (cellText.includes(searchText)) {
                    found = true;
                    break;
                }
            }
            
            row.style.display = found ? '' : 'none';
        }
    });
});
</script>
@endpush