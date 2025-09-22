@extends('admin.layout')

@section('title', 'Editar Garantía')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-edit"></i> Editar Garantía: {{ $garantia->nombre_garantia }}
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.garantias.update', $garantia->garantia_id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="nombre_garantia">Nombre de la Garantía *</label>
                                    <input type="text" class="form-control" id="nombre_garantia" name="nombre_garantia" 
                                           value="{{ old('nombre_garantia', $garantia->nombre_garantia) }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="duracion_meses">Duración (meses) *</label>
                                    <input type="number" class="form-control" id="duracion_meses" name="duracion_meses" 
                                           value="{{ old('duracion_meses', $garantia->duracion_meses) }}" 
                                           min="1" max="120" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="cobertura">Cobertura *</label>
                            <textarea class="form-control" id="cobertura" name="cobertura" 
                                      rows="4" required>{{ old('cobertura', $garantia->cobertura) }}</textarea>
                            <small class="form-text text-muted">Describa detalladamente qué cubre esta garantía.</small>
                        </div>

                        <div class="form-group">
                            <label for="estado">Estado *</label>
                            <select class="form-control" id="estado" name="estado" required>
                                <option value="1" {{ old('estado', $garantia->estado) == 1 ? 'selected' : '' }}>Activa</option>
                                <option value="0" {{ old('estado', $garantia->estado) == 0 ? 'selected' : '' }}>Inactiva</option>
                            </select>
                        </div>

                        <!-- Información de la Garantía (solo lectura) -->
                        <div class="card mt-4">
                            <div class="card-header bg-light">
                                <h5 class="card-title mb-0">Información de la Garantía</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong>ID:</strong> {{ $garantia->garantia_id }}
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Productos con esta garantía:</strong> 
                                        <span class="badge badge-info">{{ $garantia->productosGarantia->count() }}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Estado actual:</strong> 
                                        <span class="badge badge-{{ $garantia->estado ? 'success' : 'danger' }}">
                                            {{ $garantia->estado ? 'Activa' : 'Inactiva' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Actualizar Garantía
                            </button>
                            <a href="{{ route('admin.garantias.show', $garantia->garantia_id) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i> Ver Detalles
                            </a>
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