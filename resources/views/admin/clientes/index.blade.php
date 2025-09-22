@extends('admin.layout')

@section('title', 'Gestión de Clientes')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-users"></i> Gestión de Clientes
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.clientes.create') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-plus"></i> Nuevo Cliente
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
                                    <th>Email</th>
                                    <th>Documento</th>
                                    <th>Teléfono</th>
                                    <th>Compras</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($clientes as $cliente)
                                <tr>
                                    <td>{{ $cliente->cliente_id }}</td>
                                    <td>{{ $cliente->user->name ?? 'N/A' }}</td>
                                    <td>{{ $cliente->cliente_email }}</td>
                                    <td>{{ $cliente->cliente_tipo_documento }}: {{ $cliente->cliente_numero_documento }}</td>
                                    <td>{{ $cliente->cliente_telefono }}</td>
                                    <td>
                                        <span class="badge badge-info">
                                            {{ $cliente->ventas_count ?? 0 }} compras
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.clientes.show', $cliente->cliente_id) }}" 
                                               class="btn btn-info btn-sm" title="Ver">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.clientes.edit', $cliente->cliente_id) }}" 
                                               class="btn btn-warning btn-sm" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.clientes.destroy', $cliente->cliente_id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                        onclick="return confirm('¿Eliminar este cliente?')" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="fas fa-users fa-2x mb-2"></i>
                                        <p>No hay clientes registrados</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $clientes->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection