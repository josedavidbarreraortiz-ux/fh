@extends('admin.layout')

@section('title', 'Crear Cliente')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-user-plus"></i> Crear Nuevo Cliente
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.clientes.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Nombre Completo *</label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="{{ old('name') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="{{ old('email') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="cliente_tipo_documento">Tipo Documento *</label>
                                    <select class="form-control" id="cliente_tipo_documento" name="cliente_tipo_documento" required>
                                        <option value="C.C.">Cédula de Ciudadanía</option>
                                        <option value="C.E.">Cédula de Extranjería</option>
                                        <option value="PASAPORTE">Pasaporte</option>
                                        <option value="NIT">NIT</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="cliente_numero_documento">Número Documento *</label>
                                    <input type="text" class="form-control" id="cliente_numero_documento" 
                                           name="cliente_numero_documento" value="{{ old('cliente_numero_documento') }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="cliente_telefono">Teléfono *</label>
                                    <input type="text" class="form-control" id="cliente_telefono" 
                                           name="cliente_telefono" value="{{ old('cliente_telefono') }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="cliente_direccion">Dirección *</label>
                            <textarea class="form-control" id="cliente_direccion" name="cliente_direccion" 
                                      rows="3" required>{{ old('cliente_direccion') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password">Contraseña *</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password_confirmation">Confirmar Contraseña *</label>
                                    <input type="password" class="form-control" id="password_confirmation" 
                                           name="password_confirmation" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Crear Cliente
                            </button>
                            <a href="{{ route('admin.clientes.index') }}" class="btn btn-secondary">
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