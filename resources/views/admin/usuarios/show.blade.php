@extends('admin.layout')

@section('title', 'Detalle de Usuario')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-user"></i> Detalle del Usuario
                    </h3>
                </div>
                <div class="card-body">
                    <h4>{{ $user->name }}</h4>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <p><strong>Rol:</strong> {{ implode(', ', $user->getRoleNames()->toArray()) ?: 'Sin rol' }}</p>
                    <p><strong>Estado:</strong> 
                        <span class="badge badge-{{ $user->email_verified_at ? 'success' : 'secondary' }}">
                            {{ $user->email_verified_at ? 'Verificado' : 'Pendiente' }}
                        </span>
                    </p>

                    <hr>
                    <h5>Estadísticas</h5>
                    <ul>
                        <li>Total Ventas: {{ $estadisticas['total_ventas'] }}</li>
                        <li>Total Movimientos: {{ $estadisticas['total_movimientos'] }}</li>
                        <li>Cliente Asociado: {{ $estadisticas['cliente_asociado'] ? 'Sí' : 'No' }}</li>
                    </ul>

                    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary mt-3">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
