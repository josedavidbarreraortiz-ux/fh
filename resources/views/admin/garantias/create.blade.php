@extends('admin.layout')

@section('title', 'Crear Garantía')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-shield-alt"></i> Crear Nueva Garantía
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.garantias.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="nombre_garantia">Nombre de la Garantía *</label>
                                    <input type="text" class="form-control" id="nombre_garantia" name="nombre_garantia" 
                                           value="{{ old('nombre_garantia') }}" required 
                                           placeholder="Ej: Garantía Estándar Fabricante (12 meses)">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="duracion_meses">Duración (meses) *</label>
                                    <input type="number" class="form-control" id="duracion_meses" name="duracion_meses" 
                                           value="{{ old('duracion_meses') }}" min="1" max="120" required 
                                           placeholder="Ej: 12">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="cobertura">Cobertura *</label>
                            <textarea class="form-control" id="cobertura" name="cobertura" 
                                      rows="4" required placeholder="Descripción de lo que cubre la garantía...">{{ old('cobertura') }}</textarea>
                            <small class="form-text text-muted">Describa detalladamente qué cubre esta garantía.</small>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Crear Garantía
                            </button>
                            <a href="{{ route('admin.garantias.index') }}" class="btn btn-secondary">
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