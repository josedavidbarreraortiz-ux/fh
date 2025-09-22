@extends('admin.layout')

@section('title', 'Crear Ubicación')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-map-marker-alt"></i> Crear Nueva Ubicación
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.ubicaciones.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ubicacion_cod">Código de Ubicación *</label>
                                    <input type="text" class="form-control" id="ubicacion_cod" name="ubicacion_cod" 
                                           value="{{ old('ubicacion_cod', $sugerenciaCodigo) }}" required 
                                           placeholder="Ej: BOG-A01-1-1">
                                    <small class="form-text text-muted">Código único para identificar la ubicación.</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ubicacion_nombre">Nombre de la Ubicación *</label>
                                    <input type="text" class="form-control" id="ubicacion_nombre" name="ubicacion_nombre" 
                                           value="{{ old('ubicacion_nombre') }}" required 
                                           placeholder="Ej: Estante Principal de Smartphones">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="ubicacion_bodega">Bodega *</label>
                                    <select class="form-control" id="ubicacion_bodega" name="ubicacion_bodega" required>
                                        <option value="">Seleccionar bodega...</option>
                                        @foreach($bodegas as $bodega)
                                        <option value="{{ $bodega }}" {{ old('ubicacion_bodega') == $bodega ? 'selected' : '' }}>
                                            {{ $bodega }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="ubicacion_tipo">Tipo de Ubicación *</label>
                                    <select class="form-control" id="ubicacion_tipo" name="ubicacion_tipo" required>
                                        <option value="">Seleccionar tipo...</option>
                                        <option value="Estante" {{ old('ubicacion_tipo') == 'Estante' ? 'selected' : '' }}>Estante</option>
                                        <option value="Pallet" {{ old('ubicacion_tipo') == 'Pallet' ? 'selected' : '' }}>Pallet</option>
                                        <option value="Rack" {{ old('ubicacion_tipo') == 'Rack' ? 'selected' : '' }}>Rack</option>
                                        <option value="Gaveta" {{ old('ubicacion_tipo') == 'Gaveta' ? 'selected' : '' }}>Gaveta</option>
                                        <option value="Suelo" {{ old('ubicacion_tipo') == 'Suelo' ? 'selected' : '' }}>Suelo</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="capacidad">Capacidad *</label>
                                    <select class="form-control" id="capacidad" name="capacidad" required>
                                        <option value="">Seleccionar capacidad...</option>
                                        <option value="Pequeña" {{ old('capacidad') == 'Pequeña' ? 'selected' : '' }}>Pequeña</option>
                                        <option value="Mediana" {{ old('capacidad') == 'Mediana' ? 'selected' : '' }}>Mediana</option>
                                        <option value="Grande" {{ old('capacidad') == 'Grande' ? 'selected' : '' }}>Grande</option>
                                        <option value="Extra Grande" {{ old('capacidad') == 'Extra Grande' ? 'selected' : '' }}>Extra Grande</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="pasillo">Pasillo *</label>
                                    <input type="number" class="form-control" id="pasillo" name="pasillo" 
                                           value="{{ old('pasillo') }}" min="1" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="estante">Estante *</label>
                                    <input type="number" class="form-control" id="estante" name="estante" 
                                           value="{{ old('estante') }}" min="1" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="nivel">Nivel *</label>
                                    <input type="number" class="form-control" id="nivel" name="nivel" 
                                           value="{{ old('nivel') }}" min="1" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="ubicacion_descripcion">Descripción</label>
                            <textarea class="form-control" id="ubicacion_descripcion" name="ubicacion_descripcion" 
                                      rows="3" placeholder="Descripción adicional de la ubicación...">{{ old('ubicacion_descripcion') }}</textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Crear Ubicación
                            </button>
                            <a href="{{ route('admin.ubicaciones.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Generar código automáticamente basado en los valores
        const bodegaSelect = document.getElementById('ubicacion_bodega');
        const pasilloInput = document.getElementById('pasillo');
        const estanteInput = document.getElementById('estante');
        const nivelInput = document.getElementById('nivel');
        const codigoInput = document.getElementById('ubicacion_cod');

        function generarCodigo() {
            if (bodegaSelect.value && pasilloInput.value && estanteInput.value && nivelInput.value) {
                const bodega = bodegaSelect.value.substring(0, 3).toUpperCase();
                const pasillo = 'P' + pasilloInput.value.toString().padStart(2, '0');
                const estante = 'E' + estanteInput.value.toString().padStart(2, '0');
                const nivel = 'N' + nivelInput.value.toString().padStart(2, '0');
                
                codigoInput.value = `${bodega}-${pasillo}-${estante}-${nivel}`;
            }
        }

        bodegaSelect.addEventListener('change', generarCodigo);
        pasilloInput.addEventListener('input', generarCodigo);
        estanteInput.addEventListener('input', generarCodigo);
        nivelInput.addEventListener('input', generarCodigo);
    });
</script>
@endsection