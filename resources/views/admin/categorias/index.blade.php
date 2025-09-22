@extends('admin.layout')

@section('title', 'Gestión de Categorías')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-tags"></i> Gestión de Categorías
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.categorias.create') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-plus"></i> Nueva Categoría
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="info-box bg-gradient-info">
                <span class="info-box-icon"><i class="fas fa-tag"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Categorías</span>
                    <span class="info-box-number">{{ $categorias->count() }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-gradient-success">
                <span class="info-box-icon"><i class="fas fa-check-circle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Categorías Activas</span>
                    <span class="info-box-number">{{ $categoriasActivas }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="info-box bg-gradient-warning">
                <span class="info-box-icon"><i class="fas fa-box"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Total Productos</span>
                    <span class="info-box-number">{{ $totalProductos }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <!-- Árbol de Categorías -->
                    <div class="categorias-tree">
                        @foreach($categorias->where('parent_id', null) as $categoria)
                            @include('admin.categorias.partials.category-item', ['categoria' => $categoria, 'nivel' => 0])
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .categorias-tree {
        padding-left: 0;
    }
    .category-item {
        margin-bottom: 10px;
        border: 1px solid #dee2e6;
        border-radius: 5px;
        padding: 15px;
        background: #fff;
    }
    .category-item .children {
        padding-left: 40px;
        margin-top: 15px;
    }
    .category-badge {
        font-size: 0.85em;
    }
    .category-actions {
        margin-top: 10px;
    }
</style>
@endsection