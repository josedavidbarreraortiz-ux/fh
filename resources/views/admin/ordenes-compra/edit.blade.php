@extends('admin.layout')

@section('title', 'Editar Orden de Compra')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-edit"></i> Editar Orden de Compra: OC-{{ $orden->order_id }}
                    </h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.ordenes-compra.update', $orden->order_id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="proveedor_id">Proveedor *</label>
                                    <select class="form-control" id="proveedor_id" name="proveedor_id" required>
                                        @foreach($proveedores as $proveedor)
                                        <option value="{{ $proveedor->proveedor_id }}" 
                                            {{ $orden->proveedor_id == $proveedor->proveedor_id ? 'selected' : '' }}>
                                            {{ $proveedor->proveedor_nombre }} - {{ $proveedor->proveedor_contacto }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="estado_order">Estado *</label>
                                    <select class="form-control" id="estado_order" name="estado_order" required>
                                        <option value="1" {{ $orden->estado_order == 1 ? 'selected' : '' }}>Activa</option>
                                        <option value="0" {{ $orden->estado_order == 0 ? 'selected' : '' }}>Recibida</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="observaciones">Observaciones</label>
                            <textarea class="form-control" id="observaciones" name="observaciones" 
                                      rows="3" placeholder="Observaciones adicionales...">{{ old('observaciones', $orden->observaciones) }}</textarea>
                        </div>

                        <!-- Información de la Orden (solo lectura) -->
                        <div class="card mt-4">
                            <div class="card-header bg-light">
                                <h5 class="card-title mb-0">Información de la Orden</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <strong>ID Orden:</strong> OC-{{ $orden->order_id }}
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Fecha:</strong> {{ $orden->fecha_orden->format('d/m/Y') }}
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Total:</strong> ${{ number_format($orden->total_order, 2) }}
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Productos:</strong> {{ $orden->detalles->count() }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Detalles de Productos (solo lectura) -->
                        <div class="card mt-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="card-title mb-0">Productos de la Orden</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Producto</th>
                                                <th>Cantidad</th>
                                                <th>Precio Unitario</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($orden->detalles as $detalle)
                                            <tr>
                                                <td>
                                                    <strong>{{ $detalle->producto->producto_nombre }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $detalle->producto->producto_marca }}</small>
                                                </td>
                                                <td>{{ $detalle->cantidad }}</td>
                                                <td>${{ number_format($detalle->precio_unitario, 2) }}</td>
                                                <td><strong>${{ number_format($detalle->subtotal, 2) }}</strong></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot class="bg-light">
                                            <tr>
                                                <td colspan="3" class="text-right"><strong>Total:</strong></td>
                                                <td><strong>${{ number_format($orden->total_order, 2) }}</strong></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <div class="alert alert-info mt-3">
                                    <i class="fas fa-info-circle"></i>
                                    <strong>Nota:</strong> Los productos de la orden no pueden ser modificados. 
                                    Si necesita cambiar los productos, cree una nueva orden.
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Actualizar Orden
                            </button>
                            <a href="{{ route('admin.ordenes-compra.show', $orden->order_id) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i> Ver Detalles
                            </a>
                            <a href="{{ route('admin.ordenes-compra.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancelar
                            </a>
                            
                            @if($orden->estado_order)
                            <form action="{{ route('admin.ordenes-compra.recibir', $orden->order_id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-primary" 
                                        onclick="return confirm('¿Marcar orden como recibida? Esto actualizará el inventario.')">
                                    <i class="fas fa-check"></i> Recibir Orden
                                </button>
                            </form>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Cambiar estilo del botón de recibir según el estado
        const estadoSelect = document.getElementById('estado_order');
        const recibirBtn = document.querySelector('button[type="submit"][class*="btn-primary"]');
        
        if (estadoSelect && recibirBtn) {
            estadoSelect.addEventListener('change', function() {
                if (this.value == '0') {
                    recibirBtn.classList.add('d-none');
                } else {
                    recibirBtn.classList.remove('d-none');
                }
            });
            
            // Estado inicial
            if (estadoSelect.value == '0') {
                recibirBtn.classList.add('d-none');
            }
        }
    });
</script>
@endsection