@extends('admin.layout')

@section('title', 'Editar Usuario')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-user-edit"></i> Editar Usuario
                    </h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.usuarios.update', $user->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>Nombre</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="form-group">
                            <label>Rol</label>
                            <select name="rol_id" class="form-control">
                                <option value="">-- Seleccione --</option>
                                @foreach($roles as $id => $rol)
                                    <option value="{{ $id }}" {{ $user->roles->pluck('id')->contains($id) ? 'selected' : '' }}>
                                        {{ $rol }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Nueva Contraseña (opcional)</label>
                            <input type="password" name="password" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Confirmar Nueva Contraseña</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>

                        <button class="btn btn-primary"><i class="fas fa-save"></i> Actualizar</button>
                        <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
