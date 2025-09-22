@extends('admin.layout')

@section('title', 'Gestión de Proveedores')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-truck"></i> Gestión de Proveedores
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.proveedores.create') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-plus"></i> Nuevo Proveedor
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
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped">
                            <thead class="bg-dark text-white">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Contacto</th>
                                    <th>Teléfono</th>
                                    <th>Email</th>
                                    <th>Órdenes</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($proveedores as $proveedor)
                                <tr>
                                    <td>{{ $proveedor->proveedor_id }}</td>
                                    <td>
                                        <strong>{{ $proveedor->proveedor_nombre }}</strong>
                                        <br>
                                        <small class="text-muted">{{ Str::limit($proveedor->proveedor_direccion, 30) }}</small>
                                    </td>
                                    <td>{{ $proveedor->proveedor_contacto }}</td>
                                    <td>{{ $proveedor->proveedor_telefono }}</td>
                                    <td>{{ $proveedor->proveedor_email }}</td>
                                    <td>
                                        <span class="badge badge-info">
                                            {{ $proveedor->ordenes_compra_count }} órdenes
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $proveedor->estado ? 'success' : 'danger' }}">
                                            {{ $proveedor->estado ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.proveedores.show', $proveedor->proveedor_id) }}" 
                                               class="btn btn-info btn-sm" title="Ver">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.proveedores.edit', $proveedor->proveedor_id) }}" 
                                               class="btn btn-warning btn-sm" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.proveedores.destroy', $proveedor->proveedor_id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                        onclick="return confirm('¿Eliminar este proveedor?')" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.proveedores.cambiar-estado', $proveedor->proveedor_id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-{{ $proveedor->estado ? 'secondary' : 'success' }} btn-sm"
                                                        title="{{ $proveedor->estado ? 'Desactivar' : 'Activar' }}">
                                                    <i class="fas fa-{{ $proveedor->estado ? 'times' : 'check' }}"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="fas fa-truck fa-2x mb-2"></i>
                                        <p>No hay proveedores registrados</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $proveedores->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection