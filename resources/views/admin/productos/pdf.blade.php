<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Listado de Productos</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 18px; text-align: center; flex: 1; }
        .logo { width: 100px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; font-size: 12px; }
        th { background: #007BFF; color: white; text-align: center; }
        tr:nth-child(even) { background: #f9f9f9; }
        .footer { margin-top: 20px; text-align: right; font-size: 10px; color: #555; }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ $empresa_logo }}" alt="Logo" class="logo">
        <h1>{{ $empresa_nombre }} - Listado de Productos</h1>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Categoría</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $producto)
                <tr>
                    <td>{{ $producto->producto_id }}</td>
                    <td>{{ $producto->producto_nombre }}</td>
                    <td>${{ number_format($producto->producto_precio_venta, 2, ',', '.') }}</td>
                    <td>{{ $producto->categoria->categoria_nombre ?? 'N/A' }}</td>
                    <td style="text-align: center;">{{ $producto->inventario->inventario_stock_actual ?? 0 }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Generado el {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
