@extends('admin.layout')

@section('title', 'Detalles de la Garantía')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-shield-alt"></i> Detalles de la Garantía: {{ $garantia->nombre_garantia }}
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.garantias.edit', $garantia->garantia_id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Información de la Garantía -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h4 class="card-title mb-0">Información de la Garantía</h4>
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th width="40%">ID:</th>
                                            <td>{{ $garantia->garantia_id }}</td>
                                        </tr>
                                        <tr>
                                            <th>Nombre:</th>
                                            <td>{{ $garantia->nombre_garantia }}</td>
                                        </tr>
                                        <tr>
                                            <th>Duración:</th>
                                            <td>{{ $garantia->duracion_meses }} meses</td>
                                        </tr>
                                        <tr>
                                            <th>Estado:</th>
                                            <td>
                                                <span class="badge badge-{{ $garantia->estado ? 'success' : 'danger' }}">
                                                    {{ $garantia->estado ? 'Activa' : 'Inactiva' }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Productos con esta garantía:</th>
                                            <td>
                                                <span class="badge badge-info">
                                                    {{ $garantia->productosGarantia->count() }} productos
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Cobertura -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-success text-white">
                                    <h4 class="card-title mb-0">Cobertura de la Garantía</h4>
                                </div>
                                <div class="card-body">
                                    <div class="bg-light p-3 rounded">
                                        <p class="mb-0">{{ $garantia->cobertura }}</p>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <h6><i class="fas fa-info-circle"></i> Información Adicional</h6>
                                        <ul class="list-unstyled">
                                            <li><strong>Duración:</strong> {{ $garantia->duracion_meses }} meses</li>
                                            <li><strong>Estado:</strong> 
                                                <span class="badge badge-{{ $garantia->estado ? 'success' : 'danger' }}">
                                                    {{ $garantia->estado ? 'Disponible para nuevos productos' : 'No disponible' }}
                                                </span>
                                            </li>
                                            <li><strong>Productos asociados:</strong> {{ $garantia->productosGarantia->count() }}</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Productos con esta Garantía -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-dark text-white">
                                    <h4 class="card-title mb-0">
                                        <i class="fas fa-boxes"></i> Productos con esta Garantía
                                        <span class="badge badge-light">{{ $productosConGarantia->total() }}</span>
                                    </h4>
                                </div>
                                <div class="card-body">
                                    @if($productosConGarantia->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Producto</th>
                                                    <th>Fecha Compra</th>
                                                    <th>Fecha Vencimiento</th>
                                                    <th>Estado</th>
                                                    <th>Días Restantes</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($productosConGarantia as $productoGarantia)
                                                @php
                                                    $diasRestantes = now()->diffInDays($productoGarantia->fecha_vencimiento, false);
                                                    $estadoColor = 'success';
                                                    if ($diasRestantes < 0) {
                                                        $estadoColor = 'danger';
                                                    } elseif ($diasRestantes <= 30) {
                                                        $estadoColor = 'warning';
                                                    }
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <strong>{{ $productoGarantia->producto->producto_nombre ?? 'N/A' }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $productoGarantia->producto->producto_marca ?? 'N/A' }}</small>
                                                    </td>
                                                    <td>{{ $productoGarantia->fecha_compra->format('d/m/Y') }}</td>
                                                    <td>{{ $productoGarantia->fecha_vencimiento->format('d/m/Y') }}</td>
                                                    <td>
                                                        <span class="badge badge-{{ $productoGarantia->estado_garantia == 'VIGENTE' ? $estadoColor : 'secondary' }}">
                                                            {{ $productoGarantia->estado_garantia }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if($productoGarantia->estado_garantia == 'VIGENTE')
                                                        <span class="badge badge-{{ $estadoColor }}">
                                                            {{ $diasRestantes }} días
                                                        </span>
                                                        @else
                                                        <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="d-flex justify-content-center mt-3">
                                        {{ $productosConGarantia->links() }}
                                    </div>
                                    @else
                                    <div class="text-center text-muted py-4">
                                        <i class="fas fa-box-open fa-2x mb-2"></i>
                                        <p>No hay productos asociados a esta garantía</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('admin.garantias.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver al Listado
                        </a>
                        <a href="{{ route('admin.garantias.edit', $garantia->garantia_id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar Garantía
                        </a>
                        <a href="{{ route('admin.garantias.productos') }}" class="btn btn-info">
                            <i class="fas fa-boxes"></i> Ver Todos los Productos con Garantía
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection