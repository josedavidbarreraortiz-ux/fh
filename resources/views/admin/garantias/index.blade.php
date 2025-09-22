@extends('admin.layout')

@section('title', 'Gestión de Garantías')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-shield-alt"></i> Gestión de Garantías
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.garantias.create') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-plus"></i> Nueva Garantía
                        </a>
                        <a href="{{ route('admin.garantias.productos') }}" class="btn btn-info btn-sm ml-2">
                            <i class="fas fa-box"></i> Ver Productos con Garantía
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="info-box bg-gradient-info">
                <span class="info-box-icon"><i class="fas fa-shield-alt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Garantías</span>
                    <span class="info-box-number">{{ $garantias->total() }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-gradient-success">
                <span class="info-box-icon"><i class="fas fa-check-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Garantías Vigentes</span>
                    <span class="info-box-number">{{ $garantiasVigentes }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-gradient-danger">
                <span class="info-box-icon"><i class="fas fa-exclamation-triangle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Garantías Vencidas</span>
                    <span class="info-box-number">{{ $garantiasVencidas }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">
                            <thead class="bg-dark text-white">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre de Garantía</th>
                                    <th>Duración</th>
                                    <th>Cobertura</th>
                                    <th>Productos</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($garantias as $garantia)
                                <tr>
                                    <td>{{ $garantia->garantia_id }}</td>
                                    <td>
                                        <strong>{{ $garantia->nombre_garantia }}</strong>
                                    </td>
                                    <td>{{ $garantia->duracion_meses }} meses</td>
                                    <td>{{ Str::limit($garantia->cobertura, 50) }}</td>
                                    <td>
                                        <span class="badge badge-info">
                                            {{ $garantia->productos_garantia_count }} productos
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $garantia->estado ? 'success' : 'danger' }}">
                                            {{ $garantia->estado ? 'Activa' : 'Inactiva' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.garantias.show', $garantia->garantia_id) }}" 
                                               class="btn btn-info btn-sm" title="Ver">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.garantias.edit', $garantia->garantia_id) }}" 
                                               class="btn btn-warning btn-sm" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.garantias.destroy', $garantia->garantia_id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                        onclick="return confirm('¿Eliminar esta garantía?')" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="fas fa-shield-alt fa-2x mb-2"></i>
                                        <p>No hay garantías registradas</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $garantias->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection