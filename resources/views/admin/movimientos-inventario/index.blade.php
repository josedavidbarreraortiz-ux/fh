@extends('admin.layout')

@section('title', 'Movimientos de Inventario')

@section('content')
<div class="container-fluid">

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="form-inline">
                <input type="text" name="search" placeholder="Buscar..." value="{{ request('search') }}" class="form-control mr-2">

                <select name="tipo" class="form-control mr-2">
                    <option value="">-- Tipo --</option>
                    @foreach($tipos as $key => $label)
                        <option value="{{ $key }}" {{ request('tipo') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>

                <select name="producto_id" class="form-control mr-2">
                    <option value="">-- Producto --</option>
                    @foreach($productos as $producto)
                        <option value="{{ $producto->producto_id }}" {{ request('producto_id') == $producto->producto_id ? 'selected' : '' }}>
                            {{ $producto->producto_nombre }}
                        </option>
                    @endforeach
                </select>

                <select name="user_id" class="form-control mr-2">
                    <option value="">-- Usuario --</option>
                    @foreach($usuarios as $usuario)
                        <option value="{{ $usuario->id }}" {{ request('user_id') == $usuario->id ? 'selected' : '' }}>
                            {{ $usuario->name }}
                        </option>
                    @endforeach
                </select>

                <input type="date" name="fecha_inicio" class="form-control mr-2" value="{{ request('fecha_inicio') }}">
                <input type="date" name="fecha_fin" class="form-control mr-2" value="{{ request('fecha_fin') }}">

                <button class="btn btn-primary"><i class="fas fa-filter"></i> Filtrar</button>
            </form>
        </div>
    </div>

    <!-- Tabla -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title mb-0"><i class="fas fa-exchange-alt"></i> Movimientos</h3>
            <div class="card-tools">
                <a href="{{ route('admin.movimientos-inventario.create') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-plus"></i> Nuevo Movimiento
                </a>
            </div>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover table-striped">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Usuario</th>
                        <th>Tipo</th>
                        <th>Cantidad</th>
                        <th>Stock Antes</th>
                        <th>Stock Nuevo</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($movimientos as $movimiento)
                    <tr>
                        <td>{{ $movimiento->movimiento_id }}</td>
                        <td>{{ $movimiento->producto->producto_nombre ?? '-' }}</td>
                        <td>{{ $movimiento->user->name ?? '-' }}</td>
                        <td>
                            <span class="badge badge-{{ $movimiento->tipo_badge }}">
                                {{ ucfirst(strtolower($movimiento->movimiento_tipo)) }}
                            </span>
                        </td>
                        <td>{{ $movimiento->movimiento_cantidad }}</td>
                        <td>{{ $movimiento->movimiento_stock_anterior }}</td>
                        <td>{{ $movimiento->movimiento_stock_nuevo }}</td>
                        <td>{{ $movimiento->movimiento_fecha->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('admin.movimientos-inventario.show', $movimiento->movimiento_id) }}" 
                               class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.movimientos-inventario.edit', $movimiento->movimiento_id) }}" 
                               class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.movimientos-inventario.destroy', $movimiento->movimiento_id) }}" 
                                  method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" 
                                    onclick="return confirm('¿Eliminar este movimiento?')"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center">No hay movimientos registrados</td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="d-flex justify-content-center mt-3">
                {{ $movimientos->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
