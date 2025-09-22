@extends('admin.layout')

@section('title', 'Editar Ubicación')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h3 class="mb-0"><i class="bi bi-pencil"></i> Editar Ubicación: {{ $ubicacion->ubicacion_nombre }}</h3>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.ubicaciones.update', $ubicacion) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Código *</label>
                                    <input type="text" name="ubicacion_cod" class="form-control @error('ubicacion_cod') is-invalid @enderror" 
                                           value="{{ old('ubicacion_cod', $ubicacion->ubicacion_cod) }}" required maxlength="45">
                                    @error('ubicacion_cod')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nombre *</label>
                                    <input type="text" name="ubicacion_nombre" class="form-control @error('ubicacion_nombre') is-invalid @enderror" 
                                           value="{{ old('ubicacion_nombre', $ubicacion->ubicacion_nombre) }}" required maxlength="100">
                                    @error('ubicacion_nombre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Tipo *</label>
                                    <select name="ubicacion_tipo" class="form-select @error('ubicacion_tipo') is-invalid @enderror" required>
                                        <option value="">Seleccionar...</option>
                                        <option value="Bodega" {{ old('ubicacion_tipo', $ubicacion->ubicacion_tipo) == 'Bodega' ? 'selected' : '' }}>Bodega</option>
                                        <option value="Estante" {{ old('ubicacion_tipo', $ubicacion->ubicacion_tipo) == 'Estante' ? 'selected' : '' }}>Estante</option>
                                        <option value="Sección" {{ old('ubicacion_tipo', $ubicacion->ubicacion_tipo) == 'Sección' ? 'selected' : '' }}>Sección</option>
                                    </select>
                                    @error('ubicacion_tipo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Bodega *</label>
                                    <input type="text" name="ubicacion_bodega" class="form-control @error('ubicacion_bodega') is-invalid @enderror" 
                                           value="{{ old('ubicacion_bodega', $ubicacion->ubicacion_bodega) }}" required maxlength="50">
                                    @error('ubicacion_bodega')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Capacidad</label>
                                    <select name="capacidad" class="form-select">
                                        <option value="">Seleccionar...</option>
                                        <option value="Grande" {{ old('capacidad', $ubicacion->capacidad) == 'Grande' ? 'selected' : '' }}>Grande</option>
                                        <option value="Mediana" {{ old('capacidad', $ubicacion->capacidad) == 'Mediana' ? 'selected' : '' }}>Mediana</option>
                                        <option value="Pequeña" {{ old('capacidad', $ubicacion->capacidad) == 'Pequeña' ? 'selected' : '' }}>Pequeña</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Pasillo *</label>
                                    <input type="number" name="pasillo" class="form-control @error('pasillo') is-invalid @enderror" 
                                           value="{{ old('pasillo', $ubicacion->pasillo) }}" required min="1" max="999">
                                    @error('pasillo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Estante *</label>
                                    <input type="number" name="estante" class="form-control @error('estante') is-invalid @enderror" 
                                           value="{{ old('estante', $ubicacion->estante) }}" required min="1" max="999">
                                    @error('estante')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Nivel *</label>
                                    <input type="number" name="nivel" class="form-control @error('nivel') is-invalid @enderror" 
                                           value="{{ old('nivel', $ubicacion->nivel) }}" required min="1" max="99">
                                    @error('nivel')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea name="ubicacion_descripcion" class="form-control @error('ubicacion_descripcion') is-invalid @enderror" 
                                      rows="3">{{ old('ubicacion_descripcion', $ubicacion->ubicacion_descripcion) }}</textarea>
                            @error('ubicacion_descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Estado *</label>
                            <select name="ubicacion_estado" class="form-select @error('ubicacion_estado') is-invalid @enderror" required>
                                <option value="1" {{ old('ubicacion_estado', $ubicacion->ubicacion_estado) == 1 ? 'selected' : '' }}>Activa</option>
                                <option value="0" {{ old('ubicacion_estado', $ubicacion->ubicacion_estado) == 0 ? 'selected' : '' }}>Inactiva</option>
                            </select>
                            @error('ubicacion_estado')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex justify-content-end">
                            <a href="{{ route('admin.ubicaciones.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                            <button type="submit" class="btn btn-warning"><i class="bi bi-save"></i> Actualizar Ubicación</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection