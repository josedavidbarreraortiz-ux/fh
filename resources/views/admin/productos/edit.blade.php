@extends('admin.layout')

@section('title', 'Editar Producto')

@section('content')
<div class="container">
    <div class="header">
        <h1>Editar Producto: {{ $producto->producto_nombre }}</h1>
        <a href="{{ route('admin.productos.index') }}" class="btn btn-secondary">
            ← Volver
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.productos.update', $producto->producto_id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-grid">
            <!-- Información Básica -->
            <div class="form-section">
                <h3>Información Básica</h3>
                
                <div class="form-group">
                    <label for="producto_nombre">Nombre del Producto *</label>
                    <input type="text" id="producto_nombre" name="producto_nombre" 
                           value="{{ old('producto_nombre', $producto->producto_nombre) }}" required class="form-control">
                </div>

                <div class="form-group">
                    <label for="producto_codigo_bar">Código de Barras</label>
                    <input type="text" id="producto_codigo_bar" name="producto_codigo_bar" 
                           value="{{ old('producto_codigo_bar', $producto->producto_codigo_bar) }}" class="form-control">
                </div>

                <div class="form-group">
                    <label for="producto_marca">Marca *</label>
                    <input type="text" id="producto_marca" name="producto_marca" 
                           value="{{ old('producto_marca', $producto->producto_marca) }}" required class="form-control">
                </div>

                <div class="form-group">
                    <label for="categoria_id">Categoría *</label>
                    <select id="categoria_id" name="categoria_id" required class="form-control">
                        <option value="">Seleccionar categoría</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->categoria_id }}" 
                                {{ (old('categoria_id', $producto->categoria_id) == $categoria->categoria_id) ? 'selected' : '' }}>
                                {{ $categoria->categoria_nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="producto_estado">Estado *</label>
                    <select id="producto_estado" name="producto_estado" required class="form-control">
                        <option value="Disponible" {{ old('producto_estado', $producto->producto_estado) == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                        <option value="No Disponible" {{ old('producto_estado', $producto->producto_estado) == 'No Disponible' ? 'selected' : '' }}>No Disponible</option>
                    </select>
                </div>
            </div>

            <!-- Precio y Unidad -->
            <div class="form-section">
                <h3>Precio y Unidad</h3>
                
                <div class="form-group">
                    <label for="producto_precio_venta">Precio de Venta *</label>
                    <input type="number" id="producto_precio_venta" name="producto_precio_venta" 
                           step="0.01" min="0" value="{{ old('producto_precio_venta', $producto->producto_precio_venta) }}" 
                           required class="form-control">
                </div>

                <div class="form-group">
                    <label for="tipo_unidad">Tipo de Unidad *</label>
                    <select id="tipo_unidad" name="tipo_unidad" required class="form-control">
                        <option value="Unidad" {{ old('tipo_unidad', $producto->tipo_unidad) == 'Unidad' ? 'selected' : '' }}>Unidad</option>
                        <option value="Set" {{ old('tipo_unidad', $producto->tipo_unidad) == 'Set' ? 'selected' : '' }}>Set</option>
                        <option value="Paquete" {{ old('tipo_unidad', $producto->tipo_unidad) == 'Paquete' ? 'selected' : '' }}>Paquete</option>
                        <option value="Caja" {{ old('tipo_unidad', $producto->tipo_unidad) == 'Caja' ? 'selected' : '' }}>Caja</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="foto">Imagen del Producto</label>
                    @if($producto->foto)
                        <div style="margin-bottom: 10px;">
                            <img src="{{ asset('storage/' . $producto->foto) }}" 
                                 alt="{{ $producto->producto_nombre }}" 
                                 style="width: 100px; height: 100px; object-fit: cover; border-radius: 4px;">
                            <div>
                                <input type="checkbox" id="eliminar_foto" name="eliminar_foto" value="1">
                                <label for="eliminar_foto" style="font-weight: normal;">Eliminar imagen actual</label>
                            </div>
                        </div>
                    @endif
                    <input type="file" id="foto" name="foto" accept="image/*" class="form-control">
                </div>
            </div>

            <!-- Descripción -->
            <div class="form-section full-width">
                <h3>Descripción</h3>
                
                <div class="form-group">
                    <label for="resumen">Resumen (Breve descripción)</label>
                    <textarea id="resumen" name="resumen" class="form-control" 
                              rows="3">{{ old('resumen', $producto->resumen) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="especificacion">Especificaciones Técnicas</label>
                    <textarea id="especificacion" name="especificacion" class="form-control" 
                              rows="5">{{ old('especificacion', $producto->especificacion) }}</textarea>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Actualizar Producto</button>
            <a href="{{ route('admin.productos.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>

    <!-- Sección para actualizar stock -->
    <div class="stock-section">
        <h3>Gestión de Inventario</h3>
        <form action="{{ route('admin.productos.stock', $producto->producto_id) }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label for="inventario_stock_actual">Stock Actual *</label>
                    <input type="number" id="inventario_stock_actual" name="inventario_stock_actual" 
                           value="{{ old('inventario_stock_actual', $producto->inventario->inventario_stock_actual ?? 0) }}" 
                           min="0" required class="form-control">
                </div>

                <div class="form-group">
                    <label for="inventario_stock_minimo">Stock Mínimo *</label>
                    <input type="number" id="inventario_stock_minimo" name="inventario_stock_minimo" 
                           value="{{ old('inventario_stock_minimo', $producto->inventario->inventario_stock_minimo ?? 5) }}" 
                           min="0" required class="form-control">
                </div>

                <div class="form-group">
                    <label for="inventario_stock_maximo">Stock Máximo *</label>
                    <input type="number" id="inventario_stock_maximo" name="inventario_stock_maximo" 
                           value="{{ old('inventario_stock_maximo', $producto->inventario->inventario_stock_maximo ?? 100) }}" 
                           min="0" required class="form-control">
                </div>

                <div class="form-group">
                    <label for="inventario_ubicacion">Ubicación en Bodega *</label>
                    <input type="text" id="inventario_ubicacion" name="inventario_ubicacion" 
                           value="{{ old('inventario_ubicacion', $producto->inventario->inventario_ubicacion ?? '') }}" 
                           required class="form-control" placeholder="Ej: BOG-A01-1-1">
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-success">Actualizar Stock</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
.container { padding: 20px; max-width: 1200px; }
.header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px; }
.btn { padding: 10px 20px; border-radius: 6px; text-decoration: none; display: inline-block; border: none; cursor: pointer; }
.btn-primary { background: #007bff; color: white; }
.btn-secondary { background: #6c757d; color: white; }
.btn-success { background: #28a745; color: white; }
.btn:hover { opacity: 0.9; }

.alert { padding: 15px; border-radius: 6px; margin-bottom: 20px; }
.alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
.alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

.form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px; }
.form-section { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.form-section.full-width { grid-column: 1 / -1; }
.form-section h3 { margin-top: 0; margin-bottom: 20px; color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }

.stock-section { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-top: 30px; }
.stock-section h3 { margin-top: 0; margin-bottom: 20px; color: #333; border-bottom: 2px solid #28a745; padding-bottom: 10px; }

.form-group { margin-bottom: 15px; }
.form-group label { display: block; margin-bottom: 5px; font-weight: 600; color: #333; }
.form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
.form-control:focus { outline: none; border-color: #007bff; box-shadow: 0 0 0 2px rgba(0,123,255,0.25); }
textarea.form-control { resize: vertical; min-height: 80px; }

.form-actions { display: flex; gap: 15px; justify-content: flex-end; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-top: 20px; }
</style>
@endpush