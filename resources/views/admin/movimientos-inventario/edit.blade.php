@extends('admin.layout')

@section('title', 'Editar Movimiento de Inventario')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card card-warning">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-edit"></i> Editar Movimiento</h3>
                </div>
                <form action="{{ route('admin.movimientos-inventario.update', $movimientoInventario->movimiento_id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <!-- Producto -->
                        <div class="form-group">
                            <label for="producto_id">Producto</label>
                            <select name="producto_id" class="form-control @error('producto_id') is-invalid @enderror" required>
                                @foreach($productos as $producto)
                                    <option value="{{ $producto->producto_id }}" {{ $movimientoInventario->producto_id == $producto->producto_id ? 'selected' : '' }}>
                                        {{ $producto->producto_nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @error('producto_id') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Tipo -->
                        <div class="form-group">
                            <label for="movimiento_tipo">Tipo</label>
                            <select name="movimiento_tipo" class="form-control @error('movimiento_tipo') is-invalid @enderror" required>
                                @foreach($tipos as $key => $label)
                                    <option value="{{ $key }}" {{ $movimientoInventario->movimiento_tipo == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('movimiento_tipo') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Cantidad -->
                        <div class="form-group">
                            <label for="movimiento_cantidad">Cantidad</label>
                            <input type="number" name="movimiento_cantidad" class="form-control @error('movimiento_cantidad') is-invalid @enderror" 
                                   value="{{ old('movimiento_cantidad', $movimientoInventario->movimiento_cantidad) }}" min="1" required>
                            @error('movimiento_cantidad') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Motivo -->
                        <div class="form-group">
                            <label for="movimiento_motivo">Motivo</label>
                            <input type="text" name="movimiento_motivo" class="form-control @error('movimiento_motivo') is-invalid @enderror" 
                                   value="{{ old('movimiento_motivo', $movimientoInventario->movimiento_motivo) }}" required>
                            @error('movimiento_motivo') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Fecha -->
                        <div class="form-group">
                            <label for="movimiento_fecha">Fecha</label>
                            <input type="datetime-local" name="movimiento_fecha" class="form-control @error('movimiento_fecha') is-invalid @enderror" 
                                   value="{{ old('movimiento_fecha', $movimientoInventario->movimiento_fecha->format('Y-m-d\TH:i')) }}" required>
                            @error('movimiento_fecha') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Usuario -->
                        <div class="form-group">
                            <label for="user_id">Usuario</label>
                            <select name="user_id" class="form-control @error('user_id') is-invalid @enderror">
                                <option value="">-- Ninguno --</option>
                                @foreach($usuarios as $usuario)
                                    <option value="{{ $usuario->id }}" {{ $movimientoInventario->user_id == $usuario->id ? 'selected' : '' }}>
                                        {{ $usuario->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>

                        <!-- Venta -->
                        <div class="form-group">
                            <label for="venta_id">Venta (opcional)</label>
                            <select name="venta_id" class="form-control @error('venta_id') is-invalid @enderror">
                                <option value="">-- Ninguna --</option>
                                @foreach($ventas as $venta)
                                    <option value="{{ $venta->id }}" {{ $movimientoInventario->venta_id == $venta->id ? 'selected' : '' }}>
                                        {{ $venta->venta_codigo }}
                                    </option>
                                @endforeach
                            </select>
                            @error('venta_id') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="card-footer">
                        <a href="{{ route('admin.movimientos-inventario.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-warning float-right">
                            <i class="fas fa-save"></i> Actualizar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
