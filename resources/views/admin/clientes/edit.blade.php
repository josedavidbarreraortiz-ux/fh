@extends('admin.layout')

@section('title', 'Editar Cliente')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-edit"></i> Editar Cliente: {{ $cliente->user->name ?? 'N/A' }}
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.clientes.update', $cliente->cliente_id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <input type="hidden" name="user_id" value="{{ $cliente->user_id }}">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Nombre Completo *</label>
                                    <input type="text" class="form-control" id="name" name="name" 
                                           value="{{ old('name', $cliente->user->name ?? '') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="{{ old('email', $cliente->cliente_email) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="cliente_tipo_documento">Tipo Documento *</label>
                                    <select class="form-control" id="cliente_tipo_documento" name="cliente_tipo_documento" required>
                                        <option value="C.C." {{ old('cliente_tipo_documento', $cliente->cliente_tipo_documento) == 'C.C.' ? 'selected' : '' }}>Cédula de Ciudadanía</option>
                                        <option value="C.E." {{ old('cliente_tipo_documento', $cliente->cliente_tipo_documento) == 'C.E.' ? 'selected' : '' }}>Cédula de Extranjería</option>
                                        <option value="PASAPORTE" {{ old('cliente_tipo_documento', $cliente->cliente_tipo_documento) == 'PASAPORTE' ? 'selected' : '' }}>Pasaporte</option>
                                        <option value="NIT" {{ old('cliente_tipo_documento', $cliente->cliente_tipo_documento) == 'NIT' ? 'selected' : '' }}>NIT</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="cliente_numero_documento">Número Documento *</label>
                                    <input type="text" class="form-control" id="cliente_numero_documento" 
                                           name="cliente_numero_documento" 
                                           value="{{ old('cliente_numero_documento', $cliente->cliente_numero_documento) }}" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="cliente_telefono">Teléfono *</label>
                                    <input type="text" class="form-control" id="cliente_telefono" 
                                           name="cliente_telefono" 
                                           value="{{ old('cliente_telefono', $cliente->cliente_telefono) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="cliente_direccion">Dirección *</label>
                            <textarea class="form-control" id="cliente_direccion" name="cliente_direccion" 
                                      rows="3" required>{{ old('cliente_direccion', $cliente->cliente_direccion) }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password">Nueva Contraseña (dejar vacío para no cambiar)</label>
                                    <input type="password" class="form-control" id="password" name="password">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="password_confirmation">Confirmar Nueva Contraseña</label>
                                    <input type="password" class="form-control" id="password_confirmation" 
                                           name="password_confirmation">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Actualizar Cliente
                            </button>
                            <a href="{{ route('admin.clientes.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancelar
                            </a>
                            <a href="{{ route('admin.clientes.show', $cliente->cliente_id) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i> Ver Detalles
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection