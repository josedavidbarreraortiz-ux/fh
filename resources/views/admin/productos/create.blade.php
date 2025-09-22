@extends('admin.layout')

@section('title', 'Crear Nuevo Producto')

@section('content')
<div class="container">
    <div class="header">
        <h1>Crear Nuevo Producto</h1>
        <a href="{{ route('admin.productos.index') }}" class="btn btn-secondary">
            ← Volver
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.productos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-grid">
            <div class="form-section">
                <h3>Información Básica</h3>
                
                <div class="form-group">
                    <label for="producto_nombre">Nombre del Producto *</label>
                    <input type="text" id="producto_nombre" name="producto_nombre" 
                           value="{{ old('producto_nombre') }}" required class="form-control">
                </div>

                <div class="form-group">
                    <label for="producto_codigo_bar">Código de Barras</label>
                    <input type="text" id="producto_codigo_bar" name="producto_codigo_bar" 
                           value="{{ old('producto_codigo_bar') }}" class="form-control">
                </div>

                <div class="form-group">
                    <label for="producto_marca">Marca *</label>
                    <input type="text" id="producto_marca" name="producto_marca" 
                           value="{{ old('producto_marca') }}" required class="form-control">
                </div>

                <div class="form-group">
                    <label for="categoria_id">Categoría *</label>
                    <select id="categoria_id" name="categoria_id" required class="form-control">
                        <option value="">Seleccionar categoría</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->categoria_id }}" 
                                {{ old('categoria_id') == $categoria->categoria_id ? 'selected' : '' }}>
                                {{ $categoria->categoria_nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-section">
                <h3>Precio y Unidad</h3>
                
                <div class="form-group">
                    <label for="producto_precio_venta">Precio de Venta *</label>
                    <input type="number" id="producto_precio_venta" name="producto_precio_venta" 
                           step="0.01" min="0" value="{{ old('producto_precio_venta') }}" 
                           required class="form-control">
                </div>

                <div class="form-group">
                    <label for="tipo_unidad">Tipo de Unidad *</label>
                    <select id="tipo_unidad" name="tipo_unidad" required class="form-control">
                        <option value="">Seleccionar unidad</option>
                        <option value="Unidad" {{ old('tipo_unidad') == 'Unidad' ? 'selected' : '' }}>Unidad</option>
                        <option value="Set" {{ old('tipo_unidad') == 'Set' ? 'selected' : '' }}>Set</option>
                        <option value="Paquete" {{ old('tipo_unidad') == 'Paquete' ? 'selected' : '' }}>Paquete</option>
                        <option value="Caja" {{ old('tipo_unidad') == 'Caja' ? 'selected' : '' }}>Caja</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="foto">Imagen del Producto</label>
                    <input type="file" id="foto" name="foto" accept="image/*" class="form-control">
                    <small class="text-muted">O puede ingresar una URL de imagen:</small>
                    <input type="url" name="foto_url" placeholder="https://ejemplo.com/imagen.jpg" class="form-control mt-2" value="{{ old('foto_url') }}">
                </div>
            </div>

            <div class="form-section">
                <h3>Inventario</h3>
                
                <div class="form-group">
                    <label for="inventario_stock_actual">Stock Actual *</label>
                    <input type="number" id="inventario_stock_actual" name="inventario_stock_actual" 
                           value="{{ old('inventario_stock_actual', 0) }}" min="0" required class="form-control">
                </div>

                <div class="form-group">
                    <label for="inventario_stock_minimo">Stock Mínimo *</label>
                    <input type="number" id="inventario_stock_minimo" name="inventario_stock_minimo" 
                           value="{{ old('inventario_stock_minimo', 5) }}" min="0" required class="form-control">
                </div>

                <div class="form-group">
                    <label for="inventario_stock_maximo">Stock Máximo *</label>
                    <input type="number" id="inventario_stock_maximo" name="inventario_stock_maximo" 
                           value="{{ old('inventario_stock_maximo', 100) }}" min="0" required class="form-control">
                </div>

                <div class="form-group">
                    <label for="inventario_ubicacion">Ubicación en Bodega *</label>
                    <input type="text" id="inventario_ubicacion" name="inventario_ubicacion" 
                           value="{{ old('inventario_ubicacion') }}" required class="form-control" 
                           placeholder="Ej: BOG-A01-1-1">
                </div>
            </div>

            @if($atributos->count() > 0)
            <div class="form-section">
                <h3>Atributos del Producto</h3>
                <small class="text-muted mb-3 d-block">Complete los atributos que apliquen a este producto</small>
                
                @foreach($atributos as $atributo)
                    <div class="form-group">
                        <label for="atributos_{{ $atributo->atributo_id }}">
                            {{ $atributo->atributo_nombre }}
                        </label>
                        
                        @if($atributo->atributo_tipo === 'seleccion' && $atributo->valores->count() > 0)
                            <select name="atributos[{{ $atributo->atributo_id }}]" 
                                    id="atributos_{{ $atributo->atributo_id }}" class="form-control">
                                <option value="">Seleccionar {{ strtolower($atributo->atributo_nombre) }}</option>
                                @foreach($atributo->valores as $valor)
                                    <option value="{{ $valor->valor_id }}" 
                                        {{ old("atributos.{$atributo->atributo_id}") == $valor->valor_id ? 'selected' : '' }}>
                                        {{ $valor->valor }}
                                    </option>
                                @endforeach
                            </select>
                        
                        @elseif($atributo->atributo_tipo === 'color' && $atributo->valores->count() > 0)
                             <select name="atributos[{{ $atributo->atributo_id }}]" 
                                     id="atributos_{{ $atributo->atributo_id }}" class="form-control">
                                 <option value="">Seleccionar color</option>
                                 @foreach($atributo->valores as $valor)
                                     <option value="{{ $valor->valor_id }}" 
                                         {{ old("atributos.{$atributo->atributo_id}") == $valor->valor_id ? 'selected' : '' }}>
                                         {{ $valor->valor }}
                                     </option>
                                 @endforeach
                             </select>
                        
                        @elseif($atributo->atributo_tipo === 'numero')
                            <input type="number" step="0.01" name="atributos[{{ $atributo->atributo_id }}]" 
                                   id="atributos_{{ $atributo->atributo_id }}" 
                                   value="{{ old("atributos.{$atributo->atributo_id}") }}"
                                   class="form-control" 
                                   placeholder="Ingrese {{ strtolower($atributo->atributo_nombre) }}">
                        
                        @else
                            <input type="text" name="atributos[{{ $atributo->atributo_id }}]" 
                                   id="atributos_{{ $atributo->atributo_id }}" 
                                   value="{{ old("atributos.{$atributo->atributo_id}") }}"
                                   class="form-control" 
                                   placeholder="Ingrese {{ strtolower($atributo->atributo_nombre) }}">
                        @endif
                    </div>
                @endforeach
            </div>
            @endif

            <div class="form-section full-width">
                <h3>Descripción</h3>
                
                <div class="form-group">
                    <label for="resumen">Resumen (Breve descripción)</label>
                    <textarea id="resumen" name="resumen" class="form-control" 
                              rows="3" placeholder="Descripción breve del producto para mostrar en listados">{{ old('resumen') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="especificacion">Especificaciones Técnicas</label>
                    <textarea id="especificacion" name="especificacion" class="form-control" 
                              rows="5" placeholder="Características técnicas detalladas del producto">{{ old('especificacion') }}</textarea>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Crear Producto</button>
            <a href="{{ route('admin.productos.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection

@push('styles')
<style>
/* ... (tu CSS aquí, no necesita cambios) ... */
.container { padding: 20px; max-width: 1200px; }
.header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px; }
.btn { padding: 10px 20px; border-radius: 6px; text-decoration: none; display: inline-block; border: none; cursor: pointer; }
.btn-primary { background: #007bff; color: white; }
.btn-secondary { background: #6c757d; color: white; }
.btn:hover { opacity: 0.9; }
.alert-danger { background-color: #f8d7da; border-color: #f5c6cb; color: #721c24; padding: .75rem 1.25rem; margin-bottom: 1rem; border: 1px solid transparent; border-radius: .25rem; }
.form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px; }
.form-section { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
.form-section.full-width { grid-column: 1 / -1; }
.form-section h3 { margin-top: 0; margin-bottom: 20px; color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
.form-group { margin-bottom: 15px; }
.form-group label { display: block; margin-bottom: 5px; font-weight: 600; color: #333; }
.form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
.form-control:focus { outline: none; border-color: #007bff; box-shadow: 0 0 0 2px rgba(0,123,255,0.25); }
textarea.form-control { resize: vertical; min-height: 80px; }
.text-muted { color: #6c757d !important; font-size: 0.875rem; }
.mt-2 { margin-top: 0.5rem; }
.mb-3 { margin-bottom: 1rem; }
.d-block { display: block; }
.form-actions { display: flex; gap: 15px; justify-content: flex-end; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
</style>
@endpush