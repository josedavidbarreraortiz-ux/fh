@extends('admin.layout')

@section('title', 'Editar Categoría')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-edit"></i> Editar Categoría: {{ $categoria->categoria_nombre }}
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.categorias.update', $categoria->categoria_id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="categoria_nombre">Nombre de la Categoría *</label>
                                    <input type="text" class="form-control" id="categoria_nombre" name="categoria_nombre" 
                                           value="{{ old('categoria_nombre', $categoria->categoria_nombre) }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="parent_id">Categoría Padre</label>
                                    <select class="form-control" id="parent_id" name="parent_id">
                                        <option value="">Seleccionar categoría padre...</option>
                                        @foreach($categoriasPrincipales as $cat)
                                        <option value="{{ $cat->categoria_id }}" 
                                            {{ old('parent_id', $categoria->parent_id) == $cat->categoria_id ? 'selected' : '' }}>
                                            {{ $cat->categoria_nombre }}
                                        </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Opcional. Dejar vacío para categoría principal.</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="descripcion">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" 
                                      rows="3" placeholder="Descripción de la categoría...">{{ old('descripcion', $categoria->descripcion) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="estado">Estado *</label>
                            <select class="form-control" id="estado" name="estado" required>
                                <option value="1" {{ old('estado', $categoria->estado) == 1 ? 'selected' : '' }}>Activa</option>
                                <option value="0" {{ old('estado', $categoria->estado) == 0 ? 'selected' : '' }}>Inactiva</option>
                            </select>
                        </div>

                        <!-- Información de la Categoría (solo lectura) -->
                        <div class="card mt-4">
                            <div class="card-header bg-light">
                                <h5 class="card-title mb-0">Información de la Categoría</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong>ID:</strong> {{ $categoria->categoria_id }}
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Productos:</strong> 
                                        <span class="badge badge-info">{{ $categoria->productos->count() }}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Subcategorías:</strong> 
                                        <span class="badge badge-success">{{ $categoria->children->count() }}</span>
                                    </div>
                                </div>
                                @if($categoria->parent)
                                <div class="row mt-2">
                                    <div class="col-12">
                                        <strong>Categoría Padre:</strong> 
                                        <span class="badge badge-warning">{{ $categoria->parent->categoria_nombre }}</span>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Actualizar Categoría
                            </button>
                            <a href="{{ route('admin.categorias.show', $categoria->categoria_id) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i> Ver Detalles
                            </a>
                            <a href="{{ route('admin.categorias.index') }}" class="btn btn-secondary">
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
        // Validar que no se seleccione a sí misma como padre
        const parentSelect = document.getElementById('parent_id');
        const categoriaId = {{ $categoria->categoria_id }};
        
        if (parentSelect) {
            parentSelect.addEventListener('change', function() {
                if (this.value == categoriaId) {
                    alert('Una categoría no puede ser padre de sí misma.');
                    this.value = '';
                }
            });
        }
    });
</script>
@endsection