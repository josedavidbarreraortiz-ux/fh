@extends('admin.layout')

@section('title', 'Crear Proveedor')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-truck-loading"></i> Crear Nuevo Proveedor
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.proveedores.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="proveedor_nombre">Nombre del Proveedor *</label>
                                    <input type="text" class="form-control" id="proveedor_nombre" name="proveedor_nombre" 
                                           value="{{ old('proveedor_nombre') }}" required 
                                           placeholder="Ej: ElectroTech Colombia S.A.S.">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="proveedor_contacto">Persona de Contacto *</label>
                                    <input type="text" class="form-control" id="proveedor_contacto" name="proveedor_contacto" 
                                           value="{{ old('proveedor_contacto') }}" required 
                                           placeholder="Ej: Ana María Rojas">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="proveedor_telefono">Teléfono *</label>
                                    <input type="text" class="form-control" id="proveedor_telefono" name="proveedor_telefono" 
                                           value="{{ old('proveedor_telefono') }}" required 
                                           placeholder="Ej: 6011234567">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="proveedor_email">Email *</label>
                                    <input type="email" class="form-control" id="proveedor_email" name="proveedor_email" 
                                           value="{{ old('proveedor_email') }}" required 
                                           placeholder="Ej: ventas@electrotech.com.co">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="proveedor_direccion">Dirección *</label>
                            <textarea class="form-control" id="proveedor_direccion" name="proveedor_direccion" 
                                      rows="3" required placeholder="Dirección completa del proveedor...">{{ old('proveedor_direccion') }}</textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Crear Proveedor
                            </button>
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