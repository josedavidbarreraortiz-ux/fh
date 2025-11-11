@extends('admin.layout')

@section('title', 'Crear Movimiento de Inventario')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Registrar Movimiento de Inventario</h1>

    <form action="{{ route('admin.movimientos-inventario.store') }}" method="POST">
        @csrf

        {{-- Producto --}}
        <div class="mb-3">
            <label for="producto_id" class="form-label">Producto</label>
            <select name="producto_id" id="producto_id" class="form-control @error('producto_id') is-invalid @enderror" required>
                <option value="">Seleccione un producto</option>
                @foreach ($productos as $producto)
                    <option value="{{ $producto->producto_id }}">{{ $producto->producto_nombre }}</option>
                @endforeach
            </select>
            @error('producto_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tipo de Movimiento --}}
        <div class="mb-3">
            <label for="movimiento_tipo" class="form-label">Tipo de Movimiento</label>
            <select name="movimiento_tipo" id="movimiento_tipo" class="form-control @error('movimiento_tipo') is-invalid @enderror" required>
                <option value="">Seleccione el tipo</option>
                <option value="entrada">Entrada</option>
                <option value="salida">Salida</option>
                <option value="venta">Venta</option>
                <option value="ajuste">Ajuste</option>
            </select>
            @error('movimiento_tipo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Cantidad --}}
        <div class="mb-3">
            <label for="movimiento_cantidad" class="form-label">Cantidad</label>
            <input type="number" name="movimiento_cantidad" id="movimiento_cantidad" 
                   class="form-control @error('movimiento_cantidad') is-invalid @enderror" 
                   min="1" required>
            @error('movimiento_cantidad')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Fecha --}}
        <div class="mb-3">
            <label for="movimiento_fecha" class="form-label">Fecha</label>
            <input type="date" name="movimiento_fecha" id="movimiento_fecha" 
                   class="form-control @error('movimiento_fecha') is-invalid @enderror" 
                   required>
            @error('movimiento_fecha')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Motivo --}}
        <div class="mb-3">
            <label for="movimiento_motivo" class="form-label">Motivo</label>
            <input type="text" name="movimiento_motivo" id="movimiento_motivo" 
                   class="form-control @error('movimiento_motivo') is-invalid @enderror" 
                   maxlength="255" required>
            @error('movimiento_motivo')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Botones --}}
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('admin.movimientos-inventario.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
