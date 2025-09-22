@extends('admin.layout')

@section('title', 'Crear Orden de Compra')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-file-invoice-dollar"></i> Crear Nueva Orden de Compra
                    </h3>
                </div>
                <div class="card-body">
                    <form id="ordenCompraForm" action="{{ route('admin.ordenes-compra.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="proveedor_id">Proveedor *</label>
                                    <select class="form-control select2" id="proveedor_id" name="proveedor_id" required>
                                        <option value="">Seleccionar proveedor...</option>
                                        @foreach($proveedores as $proveedor)
                                        <option value="{{ $proveedor->proveedor_id }}" 
                                            {{ $proveedorSeleccionado && $proveedorSeleccionado->proveedor_id == $proveedor->proveedor_id ? 'selected' : '' }}>
                                            {{ $proveedor->proveedor_nombre }} - {{ $proveedor->proveedor_contacto }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="producto_search">Buscar Producto</label>
                                    <select class="form-control select2" id="producto_search">
                                        <option value="">Buscar producto para agregar...</option>
                                        @foreach($productos as $producto)
                                        <option value="{{ $producto->producto_id }}" 
                                                data-nombre="{{ $producto->producto_nombre }}"
                                                data-precio="{{ $producto->producto_precio_venta }}"
                                                data-stock="{{ $producto->inventario->inventario_stock_actual ?? 0 }}">
                                            {{ $producto->producto_nombre }} - ${{ number_format($producto->producto_precio_venta, 2) }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Productos seleccionados -->
                        <div class="card mt-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="card-title mb-0">Productos de la Orden</h5>
                            </div>
                            <div class="card-body">
                                <div id="productosContainer">
                                    <div class="alert alert-info" id="emptyMessage">
                                        <i class="fas fa-info-circle"></i> No hay productos agregados. Busque y agregue productos arriba.
                                    </div>
                                    <div id="productosList" class="d-none">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Producto</th>
                                                    <th width="120">Cantidad</th>
                                                    <th width="120">Precio Unitario</th>
                                                    <th width="120">Subtotal</th>
                                                    <th width="80">Acción</th>
                                                </tr>
                                            </thead>
                                            <tbody id="productosTableBody"></tbody>
                                            <tfoot>
                                                <tr class="bg-light">
                                                    <td colspan="3" class="text-right"><strong>Total:</strong></td>
                                                    <td colspan="2">
                                                        <strong id="totalOrden">$0.00</strong>
                                                        <input type="hidden" name="total_order" id="totalOrderInput" value="0">
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-3">
                            <label for="observaciones">Observaciones</label>
                            <textarea class="form-control" id="observaciones" name="observaciones" 
                                      rows="3" placeholder="Observaciones adicionales...">{{ old('observaciones') }}</textarea>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-success" id="submitButton" disabled>
                                <i class="fas fa-save"></i> Crear Orden de Compra
                            </button>
                            <a href="{{ route('admin.ordenes-compra.index') }}" class="btn btn-secondary">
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

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const productos = {};
        let totalOrden = 0;

        // Inicializar Select2
        $('.select2').select2();

        // Agregar producto
        $('#producto_search').on('change', function() {
            const productoId = $(this).val();
            if (productoId && !productos[productoId]) {
                const option = $(this).find('option:selected');
                const nombre = option.data('nombre');
                const precio = option.data('precio');
                const stock = option.data('stock');

                productos[productoId] = {
                    id: productoId,
                    nombre: nombre,
                    precio: precio,
                    cantidad: 1,
                    subtotal: precio
                };

                actualizarTablaProductos();
                $(this).val('').trigger('change');
            }
        });

        // Actualizar tabla de productos
        function actualizarTablaProductos() {
            const tbody = $('#productosTableBody');
            tbody.empty();
            totalOrden = 0;

            if (Object.keys(productos).length === 0) {
                $('#emptyMessage').removeClass('d-none');
                $('#productosList').addClass('d-none');
                $('#submitButton').prop('disabled', true);
                return;
            }

            $('#emptyMessage').addClass('d-none');
            $('#productosList').removeClass('d-none');
            $('#submitButton').prop('disabled', false);

            Object.values(productos).forEach(producto => {
                const subtotal = producto.cantidad * producto.precio;
                totalOrden += subtotal;

                const row = `
                    <tr>
                        <td>
                            ${producto.nombre}
                            <input type="hidden" name="productos[${producto.id}][id]" value="${producto.id}">
                        </td>
                        <td>
                            <input type="number" class="form-control form-control-sm" 
                                   name="productos[${producto.id}][cantidad]" 
                                   value="${producto.cantidad}" min="1" 
                                   onchange="actualizarCantidad(${producto.id}, this.value)">
                        </td>
                        <td>
                            <input type="number" class="form-control form-control-sm" 
                                   name="productos[${producto.id}][precio]" 
                                   value="${producto.precio}" min="0" step="0.01"
                                   onchange="actualizarPrecio(${producto.id}, this.value)">
                        </td>
                        <td>$${subtotal.toFixed(2)}</td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm" 
                                    onclick="eliminarProducto(${producto.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
                tbody.append(row);
            });

            $('#totalOrden').text('$' + totalOrden.toFixed(2));
            $('#totalOrderInput').val(totalOrden);
        }

        // Funciones globales para los eventos
        window.actualizarCantidad = function(productoId, cantidad) {
            if (productos[productoId]) {
                productos[productoId].cantidad = parseInt(cantidad);
                productos[productoId].subtotal = productos[productoId].cantidad * productos[productoId].precio;
                actualizarTablaProductos();
            }
        };

        window.actualizarPrecio = function(productoId, precio) {
            if (productos[productoId]) {
                productos[productoId].precio = parseFloat(precio);
                productos[productoId].subtotal = productos[productoId].cantidad * productos[productoId].precio;
                actualizarTablaProductos();
            }
        };

        window.eliminarProducto = function(productoId) {
            if (productos[productoId]) {
                delete productos[productoId];
                actualizarTablaProductos();
            }
        };
    });
</script>
@endsection