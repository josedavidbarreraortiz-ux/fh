<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard de Cliente - TechStore</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/dashboard-style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .table-container { padding: 2.5rem; margin-top: 2rem; }
        .form-grid { display: grid; grid-template-columns: 1fr; gap: 1.5rem; }
        @media (min-width: 768px) { .form-grid { grid-template-columns: repeat(2, 1fr); } }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 500; color: #4b5563; }
        .form-group input, .form-group select { width: 100%; padding: 0.85rem; border: 1px solid #d1d5db; border-radius: 0.5rem; }
        .form-actions { display: flex; gap: 1rem; margin-top: 1.5rem; justify-content: flex-end; }
        .btn-primary { background-color: #4f46e5; color: white; padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-weight: 600; }
        .btn-primary:hover { background-color: #4338ca; }
        .table-auto th, .table-auto td { padding: 1rem; border-bottom: 1px solid #e5e7eb; text-align: left; }
        .table-auto th { background-color: #f9fafb; font-size: 0.9rem; color: #4b5563; text-transform: uppercase; letter-spacing: 0.05em; }
        .table-auto tbody tr:hover { background-color: #f3f4f6; }
        .purchase-detail-row { background-color: #fcfcfc; border-top: 1px solid #e5e7eb; }
        .purchase-detail-content { padding: 1.5rem; }
        .sidebar nav ul li a.active { background-color: #4a5568; color: white; }
        .message-box { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background-color: #333; color: white; padding: 15px 25px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.3); z-index: 1000; display: none; text-align: center; }
    </style>
</head>
<body class="flex">

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar lg:translate-x-0 transition-transform duration-300 ease-in-out bg-gray-800 text-white min-h-screen p-4">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-bold">Dashboard Cliente</h1>
            <button id="closeSidebar" class="lg:hidden text-xl"><i class="fas fa-times"></i></button>
        </div>
        <nav>
            <ul>
                <li class="mb-4">
                    <a href="#profile-section" id="profileLink" class="flex items-center text-indigo-300 hover:text-white hover:bg-gray-700 px-4 py-2 rounded-lg transition duration-200" onclick="toggleSection('profile-section', this)">
                        <i class="fas fa-user-circle mr-3"></i> Mi Perfil
                    </a>
                </li>
                <li class="mb-4">
                    <a href="#purchases-section" id="purchasesLink" class="flex items-center text-indigo-300 hover:text-white hover:bg-gray-700 px-4 py-2 rounded-lg transition duration-200" onclick="toggleSection('purchases-section', this)">
                        <i class="fas fa-shopping-bag mr-3"></i> Mis Compras
                    </a>
                </li>
                <li class="mb-4">
                    <a href="{{ route('home') }}" class="flex items-center text-indigo-300 hover:text-white hover:bg-gray-700 px-4 py-2 rounded-lg transition duration-200">
                        <i class="fas fa-home mr-3"></i> Volver al Inicio
                    </a>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content flex-1 lg:ml-[280px] p-4">
        <div class="lg:hidden bg-white shadow-md p-4 flex items-center justify-between mb-6 rounded-lg">
            <button id="openSidebar" class="text-gray-700 text-2xl"><i class="fas fa-bars"></i></button>
            <h2 class="text-xl font-semibold text-gray-800">Dashboard Cliente</h2>
            <button class="return-button text-base" onclick="window.location.href='{{ route('home') }}'"><i class="fas fa-undo"></i> Inicio</button>
        </div>

        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Mi Dashboard</h2>
            <button class="return-button" onclick="window.location.href='{{ route('home') }}'"><i class="fas fa-undo"></i> Volver al Inicio</button>
        </div>

        @php
$user = auth()->user();

$ventas = \App\Models\Venta::with('detalles.producto', 'metodoPago')
    ->where('user_id', $user->id) // ⚡ filtrar por user_id
    ->orderBy('venta_fecha', 'desc')
    ->get();
@endphp

        <!-- Profile Section -->
        <div id="profile-section" class="table-container hidden">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Mi Perfil</h3>
            <form id="profileForm" class="form-grid" method="POST" action="{{ route('cliente.profile.update') }}">
                @csrf
                <div class="form-group">
                    <label for="name">Nombre</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $cliente->cliente_nombre ?? $user->name) }}" required>
                </div>
                <div class="form-group">
                    <label for="lastname">Apellido</label>
                    <input type="text" id="lastname" name="lastname" value="{{ old('lastname', $cliente->cliente_apellido ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $cliente->cliente_email ?? $user->email) }}" readonly>
                </div>
                <div class="form-group">
                    <label for="documentNumber">Número de Documento</label>
                    <input type="text" id="documentNumber" name="documentNumber" value="{{ old('documentNumber', $cliente->cliente_numero_documento ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="address">Dirección</label>
                    <input type="text" id="address" name="address" value="{{ old('address', $cliente->cliente_direccion ?? '') }}">
                </div>
                <div class="form-group">
                    <label for="phone">Teléfono</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone', $cliente->cliente_telefono ?? '') }}">
                </div>
                <div class="form-actions col-span-full">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save mr-2"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>

        <!-- Purchase History Section -->
        <div id="purchases-section" class="table-container hidden">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Mis Compras</h3>
            <div class="overflow-x-auto">
                <table class="table-auto w-full">
                    <thead>
                        <tr>
                            <th>Código Venta</th>
                            <th>Fecha</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Método Pago</th>
                            <th>Productos</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ventas as $venta)
                        <tr>
                            <td>{{ $venta->venta_codigo }}</td>
                            <td>{{ $venta->venta_fecha }}</td>
                            <td>${{ number_format($venta->detalles->sum(fn($d) => $d->venta_detalle_precio_venta * $d->venta_detalle_cantidad), 2) }}</td>
                            <td>
                                @php $estado = $venta->venta_estado; @endphp
                                <span class="px-2 py-1 rounded text-white font-semibold
                                    @if($estado=='Completada'||$estado=='Entregada') bg-green-500
                                    @elseif($estado=='En Proceso') bg-yellow-400
                                    @elseif($estado=='Cancelada') bg-red-500
                                    @else bg-blue-400 @endif">{{ $estado }}</span>
                            </td>
                            <td>{{ $venta->metodo_pago_id }}</td>
                            <td>{{ $venta->detalles->count() }} producto(s)</td>
                            <td>
                                <button onclick="togglePurchaseDetails('{{ $venta->venta_codigo }}')" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-2 rounded-full text-xs">Más</button>
                            </td>
                        </tr>

                        <tr id="detail-row-{{ $venta->venta_codigo }}" class="purchase-detail-row hidden">
                            <td colspan="7">
                                <div class="purchase-detail-content">
                                    <h4 class="text-lg font-semibold text-indigo-600 mb-4">Detalles de la Compra: {{ $venta->venta_codigo }}</h4>
                                    <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                                        @foreach($venta->detalles as $detalle)
                                        <div class="bg-white shadow-md rounded-lg p-4 hover:shadow-xl transition duration-300">
                                            <img class="w-full h-32 object-cover rounded-md mb-3" src="{{ $detalle->producto->foto ?? 'https://placehold.co/150x150' }}" alt="{{ $detalle->producto->producto_nombre }}">
                                            <div class="text-gray-700 font-semibold">{{ $detalle->producto->producto_nombre }}</div>
                                            <div class="text-gray-500 text-sm">{{ $detalle->venta_detalle_cantidad }} x ${{ number_format($detalle->venta_detalle_precio_venta, 2) }}</div>
                                            <div class="mt-1 font-semibold text-indigo-600">Total: ${{ number_format($detalle->venta_detalle_cantidad * $detalle->venta_detalle_precio_venta, 2) }}</div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-gray-500">No has realizado compras aún.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="message-box" id="messageBox"></div>

    <script>
        const sidebar = document.getElementById('sidebar');
        document.getElementById('openSidebar').addEventListener('click', () => sidebar.classList.toggle('translate-x-0'));
        document.getElementById('closeSidebar').addEventListener('click', () => sidebar.classList.toggle('translate-x-0'));

        function toggleSection(sectionId, linkElement) {
            document.querySelectorAll('.table-container').forEach(s => s.classList.add('hidden'));
            document.getElementById(sectionId).classList.remove('hidden');

            document.querySelectorAll('.sidebar nav ul li a').forEach(a => a.classList.remove('active'));
            linkElement.classList.add('active');
        }

        function togglePurchaseDetails(ventaCodigo) {
            const row = document.getElementById(`detail-row-${ventaCodigo}`);
            if(row) row.classList.toggle('hidden');
        }

        document.addEventListener('DOMContentLoaded', () => {
            toggleSection('profile-section', document.getElementById('profileLink'));
        });
    </script>
</body>
</html>
