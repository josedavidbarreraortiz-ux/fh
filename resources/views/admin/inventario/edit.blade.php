@extends('admin.layout')

@section('title', 'Editar Inventario')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-edit"></i> Editar Inventario: {{ $inventario->producto->producto_nombre ?? 'N/A' }}
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.inventario.update', $inventario->inventario_id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="inventario_stock_actual">Stock Actual *</label>
                                    <input type="number" class="form-control" id="inventario_stock_actual" 
                                           name="inventario_stock_actual" 
                                           value="{{ old('inventario_stock_actual', $inventario->inventario_stock_actual) }}" 
                                           min="0" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="inventario_stock_minimo">Stock Mínimo *</label>
                                    <input type="number" class="form-control" id="inventario_stock_minimo" 
                                           name="inventario_stock_minimo" 
                                           value="{{ old('inventario_stock_minimo', $inventario->inventario_stock_minimo) }}" 
                                           min="0" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="inventario_stock_maximo">Stock Máximo</label>
                                    <input type="number" class="form-control" id="inventario_stock_maximo" 
                                           name="inventario_stock_maximo" 
                                           value="{{ old('inventario_stock_maximo', $inventario->inventario_stock_maximo) }}" 
                                           min="0">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="inventario_ubicacion">Ubicación</label>
                                    <input type="text" class="form-control" id="inventario_ubicacion" 
                                           name="inventario_ubicacion" 
                                           value="{{ old('inventario_ubicacion', $inventario->inventario_ubicacion) }}"
                                           placeholder="Ej: Bodega A, Estante 2">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ubicacion_id">Ubicación (Bodega)</label>
                                    <select class="form-control" id="ubicacion_id" name="ubicacion_id">
                                        <option value="">Seleccionar ubicación...</option>
                                        @foreach($ubicaciones as $ubicacion)
                                        <option value="{{ $ubicacion->ubicacion_id }}" 
                                            {{ old('ubicacion_id', $inventario->ubicacion_id) == $ubicacion->ubicacion_id ? 'selected' : '' }}>
                                            {{ $ubicacion->ubicacion_nombre }} ({{ $ubicacion->ubicacion_cod }})
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="observaciones">Observaciones</label>
                            <textarea class="form-control" id="observaciones" name="observaciones" 
                                      rows="3" placeholder="Observaciones sobre el inventario...">{{ old('observaciones', $inventario->observaciones) }}</textarea>
                        </div>

                        <!-- Información del Producto (solo lectura) -->
                        <div class="card mt-4">
                            <div class="card-header bg-light">
                                <h5 class="card-title mb-0">Información del Producto</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong>Producto:</strong> {{ $inventario->producto->producto_nombre ?? 'N/A' }}
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Categoría:</strong> {{ $inventario->producto->categoria->categoria_nombre ?? 'N/A' }}
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Precio:</strong> ${{ number_format($inventario->producto->producto_precio_venta ?? 0, 2) }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Actualizar Inventario
                            </button>
                            <a href="{{ route('admin.inventario.show', $inventario->inventario_id) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i> Ver Detalles
                            </a>
                            <a href="{{ route('admin.inventario.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Validación para que el stock mínimo no sea mayor al máximo
        const stockMinimo = document.getElementById('inventario_stock_minimo');
        const stockMaximo = document.getElementById('inventario_stock_maximo');

        if (stockMinimo && stockMaximo) {
            stockMinimo.addEventListener('change', function() {
                if (stockMaximo.value && parseInt(this.value) > parseInt(stockMaximo.value)) {
                    alert('El stock mínimo no puede ser mayor al stock máximo');
                    this.value = stockMaximo.value;
                }
            });

            stockMaximo.addEventListener('change', function() {
                if (this.value && parseInt(this.value) < parseInt(stockMinimo.value)) {
                    alert('El stock máximo no puede ser menor al stock mínimo');
                    this.value = stockMinimo.value;
                }
            });
        }
    });
</script>
@endsection