@extends('admin.layout')

@section('title', 'Productos')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-boxes"></i> Gestión de Productos
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.productos.create') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-plus"></i> Nuevo Producto
                        </a>
                        <a href="http://127.0.0.1:8000/pdf/test" class="btn btn-danger">
    <i class="fas fa-file-pdf"></i> Exportar PDF
</a>


                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <!-- Tabla de productos -->
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Precio</th>
                                <th>Categoría</th>
                                <th>Stock</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($productos as $producto)
                            <tr>
                                <td>{{ $producto->producto_id }}</td>
                                <td>{{ $producto->producto_nombre }}</td>
                                <td>${{ number_format($producto->producto_precio_venta, 2) }}</td>
                                <td>{{ $producto->categoria->categoria_nombre ?? 'N/A' }}</td>
                                <td>{{ $producto->inventario->inventario_stock_actual ?? 0 }}</td>
                                <td>
                                <td>
    <!-- Editar -->
    <a href="{{ route('admin.productos.edit', $producto) }}" class="btn btn-warning btn-sm">
        <i class="fas fa-edit"></i>
    </a>

    <!-- Inventario -->
    <a href="{{ route('admin.productos.inventory', $producto) }}" class="btn btn-success btn-sm">
        <i class="fas fa-boxes"></i>
    </a>

    <!-- Eliminar -->
    <form action="{{ route('admin.productos.destroy', $producto) }}" method="POST" style="display:inline-block;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm"
                onclick="return confirm('¿Seguro que deseas eliminar este producto?')">
            <i class="fas fa-trash"></i>
        </button>
    </form>
</td>

                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    {{ $productos->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
