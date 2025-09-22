@extends('admin.layout')

@section('title', 'Crear Categoría')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-tag"></i> Crear Nueva Categoría
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.categorias.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="categoria_nombre">Nombre de la Categoría *</label>
                                    <input type="text" class="form-control" id="categoria_nombre" name="categoria_nombre" 
                                           value="{{ old('categoria_nombre') }}" required 
                                           placeholder="Ej: Electrónica, Computadoras, etc.">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="parent_id">Categoría Padre</label>
                                    <select class="form-control" id="parent_id" name="parent_id">
                                        <option value="">Seleccionar categoría padre...</option>
                                        @foreach($categoriasPrincipales as $categoria)
                                        <option value="{{ $categoria->categoria_id }}" 
                                            {{ old('parent_id') == $categoria->categoria_id ? 'selected' : '' }}>
                                            {{ $categoria->categoria_nombre }}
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
                                      rows="3" placeholder="Descripción de la categoría...">{{ old('descripcion') }}</textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Crear Categoría
                            </button>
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