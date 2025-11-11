@extends('admin.layout')

@section('title', 'Stock Crítico')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-exclamation-triangle"></i> Productos con Stock Crítico ({{ $stockCritico->total() }})
                    </h3>
                </div>
                <div class="card-body">
                    @if($stockCritico->isEmpty())
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> ¡Excelente! No hay productos con stock crítico.
                        </div>
                    @else
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Stock Actual</th>
                                    <th>Stock Mínimo</th>
                                    <th>Categoría</th>
                                    <th>Ubicación</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stockCritico as $item)
                                    <tr>
                                        <td>{{ $item->producto->producto_nombre ?? 'N/A' }}</td>
                                        <td class="text-danger font-weight-bold">{{ $item->inventario_stock_actual }}</td>
                                        <td>{{ $item->inventario_stock_minimo }}</td>
                                        <td>{{ $item->producto->categoria->categoria_nombre ?? 'Sin categoría' }}</td>
                                        <td>{{ $item->inventario_ubicacion ?? 'N/A' }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('admin.inventario.edit', $item->inventario_id) }}" 
                                                   class="btn btn-warning btn-sm" title="Editar Stock">
                                                    <i class="fas fa-edit"></i> Ajustar
                                                </a>
                                                <a href="{{ route('admin.inventario.show', $item->inventario_id) }}" 
                                                   class="btn btn-info btn-sm" title="Ver Detalles">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center mt-4">
                            {{ $stockCritico->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection