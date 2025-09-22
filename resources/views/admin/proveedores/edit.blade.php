@extends('admin.layout')

@section('title', 'Editar Proveedor')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-edit"></i> Editar Proveedor: {{ $proveedor->proveedor_nombre }}
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.proveedores.update', $proveedor->proveedor_id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="proveedor_nombre">Nombre del Proveedor *</label>
                                    <input type="text" class="form-control" id="proveedor_nombre" name="proveedor_nombre" 
                                           value="{{ old('proveedor_nombre', $proveedor->proveedor_nombre) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="proveedor_contacto">Persona de Contacto *</label>
                                    <input type="text" class="form-control" id="proveedor_contacto" name="proveedor_contacto" 
                                           value="{{ old('proveedor_contacto', $proveedor->proveedor_contacto) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="proveedor_telefono">Teléfono *</label>
                                    <input type="text" class="form-control" id="proveedor_telefono" name="proveedor_telefono" 
                                           value="{{ old('proveedor_telefono', $proveedor->proveedor_telefono) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="proveedor_email">Email *</label>
                                    <input type="email" class="form-control" id="proveedor_email" name="proveedor_email" 
                                           value="{{ old('proveedor_email', $proveedor->proveedor_email) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="proveedor_direccion">Dirección *</label>
                            <textarea class="form-control" id="proveedor_direccion" name="proveedor_direccion" 
                                      rows="3" required>{{ old('proveedor_direccion', $proveedor->proveedor_direccion) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="estado">Estado *</label>
                            <select class="form-control" id="estado" name="estado" required>
                                <option value="1" {{ old('estado', $proveedor->estado) == 1 ? 'selected' : '' }}>Activo</option>
                                <option value="0" {{ old('estado', $proveedor->estado) == 0 ? 'selected' : '' }}>Inactivo</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Actualizar Proveedor
                            </button>
                            <a href="{{ route('admin.proveedores.show', $proveedor->proveedor_id) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i> Ver Detalles
                            </a>
                            <a href="{{ route('admin.proveedores.index') }}" class="btn btn-secondary">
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