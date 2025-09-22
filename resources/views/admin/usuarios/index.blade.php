@extends('admin.layout')

@section('title', 'Gestión de Usuarios')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-users"></i> Gestión de Usuarios
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.usuarios.create') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-plus"></i> Nuevo Usuario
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
                <span class="info-box-icon"><i class="fas fa-users"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Usuarios</span>
                    <span class="info-box-number">{{ $usuarios->total() }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-gradient-success">
                <span class="info-box-icon"><i class="fas fa-user-check"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Verificados</span>
                    <span class="info-box-number">{{ $usuarios->whereNotNull('email_verified_at')->count() }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-gradient-warning">
                <span class="info-box-icon"><i class="fas fa-user-clock"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Pendientes</span>
                    <span class="info-box-number">{{ $usuarios->whereNull('email_verified_at')->count() }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de usuarios -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <!-- Filtros -->
                    <form method="GET" class="form-inline mb-3">
                        <input type="text" name="search" class="form-control mr-2" 
                               placeholder="Buscar por nombre o email..." value="{{ request('search') }}">
                        
                        <select name="rol" class="form-control mr-2">
                            <option value="">-- Rol --</option>
                            @foreach($roles as $rol)
                                <option value="{{ $rol }}" {{ request('rol') == $rol ? 'selected' : '' }}>{{ $rol }}</option>
                            @endforeach
                        </select>

                        <select name="verificado" class="form-control mr-2">
                            <option value="">-- Verificación --</option>
                            <option value="1" {{ request('verificado') === '1' ? 'selected' : '' }}>Verificado</option>
                            <option value="0" {{ request('verificado') === '0' ? 'selected' : '' }}>Pendiente</option>
                        </select>

                        <button class="btn btn-primary">
                            <i class="fas fa-filter"></i> Filtrar
                        </button>
                    </form>

                    <!-- Tabla -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">
                            <thead class="bg-dark text-white">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Rol</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($usuarios as $usuario)
                                <tr>
                                    <td>{{ $usuario->id }}</td>
                                    <td><strong>{{ $usuario->name }}</strong></td>
                                    <td>{{ $usuario->email }}</td>
                                    <td>
                                        <span class="badge badge-info">
                                            {{ implode(', ', $usuario->getRoleNames()->toArray()) ?: 'Sin rol' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $usuario->email_verified_at ? 'success' : 'secondary' }}">
                                            {{ $usuario->email_verified_at ? 'Verificado' : 'Pendiente' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.usuarios.show', $usuario->id) }}" 
                                               class="btn btn-info btn-sm" title="Ver">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.usuarios.edit', $usuario->id) }}" 
                                               class="btn btn-warning btn-sm" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.usuarios.destroy', $usuario->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                        onclick="return confirm('¿Eliminar este usuario?')" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-users fa-2x mb-2"></i>
                                        <p>No hay usuarios registrados</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $usuarios->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
