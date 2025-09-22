@extends('admin.layout')

@section('title', 'Gestión de Ubicaciones')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-map-marker-alt"></i> Gestión de Ubicaciones
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.ubicaciones.create') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-plus"></i> Nueva Ubicación
                        </a>
                        <a href="{{ route('admin.ubicaciones.mapa') }}" class="btn btn-info btn-sm ml-2">
                            <i class="fas fa-map"></i> Ver Mapa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="info-box bg-gradient-info">
                <span class="info-box-icon"><i class="fas fa-map-marker-alt"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Ubicaciones</span>
                    <span class="info-box-number">{{ $estadisticas['total_ubicaciones'] }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box bg-gradient-success">
                <span class="info-box-icon"><i class="fas fa-box"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Ubicaciones Ocupadas</span>
                    <span class="info-box-number">{{ $estadisticas['ubicaciones_ocupadas'] }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box bg-gradient-warning">
                <span class="info-box-icon"><i class="fas fa-cube"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Productos</span>
                    <span class="info-box-number">{{ $estadisticas['total_productos'] }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="info-box bg-gradient-secondary">
                <span class="info-box-icon"><i class="fas fa-warehouse"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Bodegas Activas</span>
                    <span class="info-box-number">{{ $ubicaciones->groupBy('ubicacion_bodega')->count() }}</span>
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
                                    <th>Código</th>
                                    <th>Nombre</th>
                                    <th>Bodega</th>
                                    <th>Ubicación</th>
                                    <th>Capacidad</th>
                                    <th>Productos</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ubicaciones as $ubicacion)
                                <tr>
                                    <td>
                                        <strong>{{ $ubicacion->ubicacion_cod }}</strong>
                                    </td>
                                    <td>{{ $ubicacion->ubicacion_nombre }}</td>
                                    <td>{{ $ubicacion->ubicacion_bodega }}</td>
                                    <td>
                                        P{{ $ubicacion->pasillo }} - E{{ $ubicacion->estante }} - N{{ $ubicacion->nivel }}
                                    </td>
                                    <td>{{ $ubicacion->capacidad }}</td>
                                    <td>
                                        <span class="badge badge-{{ $ubicacion->inventarios_count > 0 ? 'info' : 'secondary' }}">
                                            {{ $ubicacion->inventarios_count }} productos
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $ubicacion->ubicacion_estado ? 'success' : 'danger' }}">
                                            {{ $ubicacion->ubicacion_estado ? 'Activa' : 'Inactiva' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.ubicaciones.show', $ubicacion->ubicacion_id) }}" 
                                               class="btn btn-info btn-sm" title="Ver">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.ubicaciones.edit', $ubicacion->ubicacion_id) }}" 
                                               class="btn btn-warning btn-sm" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.ubicaciones.destroy', $ubicacion->ubicacion_id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                        onclick="return confirm('¿Eliminar esta ubicación?')" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.ubicaciones.cambiar-estado', $ubicacion->ubicacion_id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-{{ $ubicacion->ubicacion_estado ? 'secondary' : 'success' }} btn-sm"
                                                        title="{{ $ubicacion->ubicacion_estado ? 'Desactivar' : 'Activar' }}">
                                                    <i class="fas fa-{{ $ubicacion->ubicacion_estado ? 'times' : 'check' }}"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="fas fa-map-marker-alt fa-2x mb-2"></i>
                                        <p>No hay ubicaciones registradas</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $ubicaciones->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection