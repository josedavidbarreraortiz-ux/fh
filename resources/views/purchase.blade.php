<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Órdenes de Compra - TechStore</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome for Icons -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <!-- Custom CSS for Dashboard -->
    <link rel="stylesheet" href="dashboard-style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Additional styles specific to Purchase Order management */
        .form-section, .table-section {
            background-color: white;
            border-radius: 0.75rem;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        @media (min-width: 768px) {
            .form-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (min-width: 1024px) {
            .form-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #4b5563; /* Gray-700 */
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db; /* Gray-300 */
            border-radius: 0.5rem;
            font-size: 1rem;
            box-sizing: border-box;
        }
        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
            justify-content: flex-end;
        }
        .form-actions button {
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: background-color 0.2s ease-in-out;
        }
        .btn-primary {
            background-color: #4f46e5; /* Indigo-600 */
            color: white;
        }
        .btn-primary:hover {
            background-color: #4338ca; /* Indigo-700 */
        }
        .btn-secondary {
            background-color: #6b7280; /* Gray-500 */
            color: white;
        }
        .btn-secondary:hover {
            background-color: #4b5563; /* Gray-700 */
        }
        .btn-delete {
            background-color: #ef4444; /* Red-500 */
            color: white;
        }
        .btn-delete:hover {
            background-color: #dc2626; /* Red-600 */
        }
        .table-auto {
            width: 100%;
            border-collapse: collapse;
        }
        .table-auto th, .table-auto td {
            padding: 0.75rem;
            border-bottom: 1px solid #e5e7eb; /* Gray-200 */
            text-align: left;
        }
        .table-auto th {
            background-color: #f9fafb; /* Gray-50 */
            font-size: 0.875rem;
            color: #4b5563; /* Gray-700 */
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .table-auto tbody tr:hover {
            background-color: #f3f4f6; /* Gray-100 */
        }
        .table-actions button {
            background-color: #2563eb; /* Blue-600 */
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            transition: background-color 0.2s ease-in-out;
            margin-right: 0.5rem;
        }
        .table-actions button:hover {
            background-color: #1e40af; /* Blue-700 */
        }
        .table-actions .btn-delete {
             background-color: #ef4444; /* Red-500 */
        }
        .table-actions .btn-delete:hover {
             background-color: #dc2626; /* Red-600 */
        }

        /* Modal Styles (copied from other dashboard pages) */
        .modal {
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .modal-content {
            background-color: #fefefe;
            margin: auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            border-radius: 0.75rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            position: relative;
        }
        .close-button {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }
        .close-button:hover,
        .close-button:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
        .hidden {
            display: none;
        }

        /* Message Box Styles (copied from other dashboard pages) */
        .message-box {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #333;
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            z-index: 1000;
            display: none; /* Hidden by default */
            animation: slideIn 0.3s ease-out;
            text-align: center;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translate(-50%, -70%); }
            to { opacity: 1; transform: translate(-50%, -50%); }
        }
    </style>
</head>
<body class="flex">

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar lg:translate-x-0 transition-transform duration-300 ease-in-out">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-bold text-white">Dashboard FH</h1>
            <button id="closeSidebar" class="lg:hidden text-white text-xl">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <nav>
            <ul>
                <li class="mb-4">
                    <a href="dashboard.html" class="flex items-center text-indigo-300 hover:text-white hover:bg-gray-700 px-4 py-2 rounded-lg transition duration-200">
                        <i class="fas fa-chart-line mr-3"></i> Resumen General
                    </a>
                </li>
                <li class="mb-4">
                    <a href="sales_management.html" class="flex items-center text-indigo-300 hover:text-white hover:bg-gray-700 px-4 py-2 rounded-lg transition duration-200">
                        <i class="fas fa-cash-register mr-3"></i> Ventas
                    </a>
                </li>
                <li class="mb-4">
                    <a href="products-inventory.html" class="flex items-center text-indigo-300 hover:text-white hover:bg-gray-700 px-4 py-2 rounded-lg transition duration-200">
                        <i class="fas fa-boxes mr-3"></i> Productos e Inventario
                    </a>
                </li>
                <li class="mb-4">
                    <a href="client_users.html" class="flex items-center text-indigo-300 hover:text-white hover:bg-gray-700 px-4 py-2 rounded-lg transition duration-200">
                        <i class="fas fa-users mr-3"></i> Clientes y Usuarios
                    </a>
                </li>
                <li class="mb-4">
                    <a href="pqrs_management.html" class="flex items-center text-indigo-300 hover:text-white hover:bg-gray-700 px-4 py-2 rounded-lg transition duration-200">
                        <i class="fas fa-question-circle mr-3"></i> PQRS
                    </a>
                </li>
                <li class="mb-4">
                    <a href="purchase.html" class="flex items-center text-white bg-gray-700 px-4 py-2 rounded-lg transition duration-200">
                        <i class="fas fa-truck-loading mr-3"></i> Órdenes de Compra
                    </a>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content flex-1 lg:ml-[280px]">
        <!-- Top Bar for Mobile -->
        <div class="lg:hidden bg-white shadow-md p-4 flex items-center justify-between mb-6 rounded-lg">
            <button id="openSidebar" class="text-gray-700 text-2xl">
                <i class="fas fa-bars"></i>
            </button>
            <h2 class="text-xl font-semibold text-gray-800">Gestión de Órdenes de Compra</h2>
            <!-- Return button for mobile -->
            <button class="return-button text-base" onclick="history.back()">
                <i class="fas fa-undo"></i> Devolver
            </button>
        </div>

        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Gestión de Órdenes de Compra</h2>
            <!-- Return button for desktop -->
            <button class="return-button" onclick="window.location.href='dashboard.html'">
                <i class="fas fa-undo"></i> Devolver
            </button>
        </div>

        <!-- Purchase Order Form Section -->
        <div class="form-section">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">
                <span id="formTitle">Agregar Nueva Orden de Compra</span>
            </h3>
            <form id="purchaseOrderForm" class="form-grid">
                <div class="form-group">
                    <label for="orderId">ID Orden</label>
                    <input type="text" id="orderId" placeholder="Ej: OC-001" required>
                </div>
                <div class="form-group">
                    <label for="providerId">ID Proveedor</label>
                    <input type="text" id="providerId" placeholder="Ej: PROV-001" required>
                </div>
                <div class="form-group">
                    <label for="totalOrder">Total Orden</label>
                    <input type="number" id="totalOrder" step="0.01" placeholder="Ej: 50000.00" required>
                </div>
                <div class="form-group">
                    <label for="orderStatus">Estado Orden</label>
                    <select id="orderStatus" required>
                        <option value="Pendiente">Pendiente</option>
                        <option value="Procesando">Procesando</option>
                        <option value="Enviada">Enviada</option>
                        <option value="Recibida">Recibida</option>
                        <option value="Cancelada">Cancelada</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="orderDate">Fecha Orden</label>
                    <input type="date" id="orderDate" required readonly>
                </div>
                <div class="form-group col-span-full">
                    <label for="observations">Observaciones</label>
                    <textarea id="observations" rows="4" placeholder="Notas adicionales sobre la orden..."></textarea>
                </div>

                <div class="form-actions col-span-full">
                    <button type="submit" class="btn-primary" id="saveOrderBtn">
                        <i class="fas fa-save mr-2"></i> Guardar Orden
                    </button>
                    <button type="button" class="btn-secondary" id="cancelEditBtn" style="display:none;">
                        <i class="fas fa-times-circle mr-2"></i> Cancelar
                    </button>
                </div>
            </form>
        </div>

        <!-- Purchase Order List Section -->
        <div class="table-section">
            <h3 class="text-xl font-semibold text-gray-800 mb-4">Lista de Órdenes de Compra</h3>
            <div class="overflow-x-auto">
                <table class="table-auto">
                    <thead>
                        <tr>
                            <th>ID Orden</th>
                            <th>ID Proveedor</th>
                            <th>Total Orden</th>
                            <th>Estado</th>
                            <th>Fecha Orden</th>
                            <th>Observaciones (Resumen)</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="purchaseOrdersTableBody">
                        <!-- Purchase Order data will be loaded here -->
                    </tbody>
                </table>
            </div>
            <p id="noOrdersMessage" class="text-center text-gray-500 mt-4 hidden">No hay órdenes de compra registradas.</p>
        </div>

    </div>

    <!-- Confirmation Modal -->
    <div id="confirmationModal" class="modal hidden">
        <div class="modal-content">
            <span class="close-button" onclick="closeModal()">&times;</span>
            <h3 class="text-xl font-bold mb-4">Confirmar Acción</h3>
            <p id="modalMessage" class="mb-6">¿Estás seguro de que quieres realizar esta acción?</p>
            <div class="flex justify-end gap-4">
                <button class="btn-secondary" onclick="closeModal()">Cancelar</button>
                <button class="btn-primary" id="confirmActionButton">Confirmar</button>
            </div>
        </div>
    </div>

    <div id="messageBox" class="message-box"></div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const openSidebarBtn = document.getElementById('openSidebar');
        const closeSidebarBtn = document.getElementById('closeSidebar');
        const mainContent = document.querySelector('.main-content');
        const purchaseOrdersTableBody = document.getElementById('purchaseOrdersTableBody');
        const noOrdersMessage = document.getElementById('noOrdersMessage');
        const purchaseOrderForm = document.getElementById('purchaseOrderForm');
        const formTitle = document.getElementById('formTitle');
        const saveOrderBtn = document.getElementById('saveOrderBtn');
        const cancelEditBtn = document.getElementById('cancelEditBtn');
        const confirmationModal = document.getElementById('confirmationModal');
        const modalMessage = document.getElementById('modalMessage');
        const confirmActionButton = document.getElementById('confirmActionButton');
        const messageBox = document.getElementById('messageBox');

        // Array to store Purchase Order data
        let purchaseOrders = [
            {
                order_id: 'OC-001',
                proveedor_id: 'PROV-001',
                total_order: 50000.00,
                estado_order: 'Recibida',
                fecha_orden: '2024-01-15',
                observaciones: 'Orden de compra mensual de smartphones y laptops.'
            },
            {
                order_id: 'OC-002',
                proveedor_id: 'PROV-002',
                total_order: 25000.00,
                estado_order: 'Enviada',
                fecha_orden: '2024-01-16',
                observaciones: 'Orden de compra de auriculares y Smart TVs.'
            },
            {
                order_id: 'OC-003',
                proveedor_id: 'PROV-003',
                total_order: 10000.00,
                estado_order: 'Pendiente',
                fecha_orden: '2024-01-17',
                observaciones: 'Orden de compra de cámaras y drones.'
            },
            {
                order_id: 'OC-004',
                proveedor_id: 'PROV-004',
                total_order: 15000.00,
                estado_order: 'Procesando',
                fecha_orden: '2024-01-18',
                observaciones: 'Orden de compra de routers y equipos de red.'
            },
            {
                order_id: 'OC-005',
                proveedor_id: 'PROV-005',
                total_order: 30000.00,
                estado_order: 'Cancelada',
                fecha_orden: '2024-01-19',
                observaciones: 'Orden de compra de componentes de PC. Cliente canceló por cambio de requisitos.'
            }
        ]; 
        let editingOrderId = null; // To keep track of the order being edited

        // Sidebar functionality (copied from dashboard.html)
        openSidebarBtn.addEventListener('click', () => {
            sidebar.classList.add('active');
            mainContent.classList.add('lg:ml-0');
        });

        closeSidebarBtn.addEventListener('click', () => {
            sidebar.classList.remove('active');
            mainContent.classList.remove('lg:ml-0');
        });

        document.addEventListener('click', (event) => {
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isClickOnOpenButton = openSidebarBtn.contains(event.target);
            
            if (!isClickInsideSidebar && !isClickOnOpenButton && sidebar.classList.contains('active') && window.innerWidth < 1024) {
                sidebar.classList.remove('active');
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                sidebar.classList.remove('active');
                sidebar.classList.remove('hidden');
                mainContent.style.marginLeft = '280px';
            } else {
                if (!sidebar.classList.contains('active')) {
                     mainContent.style.marginLeft = '0';
                }
            }
        });

        // Message Box Function (reused)
        function showMessageBox(message, type = 'info') {
            messageBox.textContent = message;
            messageBox.className = 'message-box block'; // Reset classes and show
            if (type === 'success') {
                messageBox.style.backgroundColor = '#22c55e'; // Green
            } else if (type === 'error') {
                messageBox.style.backgroundColor = '#ef4444'; // Red
            } else if (type === 'warning') {
                messageBox.style.backgroundColor = '#f59e0b'; // Amber
            }
            else {
                messageBox.style.backgroundColor = '#333'; // Default dark
            }
            messageBox.style.display = 'block';
            setTimeout(() => {
                messageBox.style.display = 'none';
            }, 3000); // Hide after 3 seconds
        }

        // Modal functions (reused)
        function showModal(message, onConfirm) {
            modalMessage.textContent = message;
            confirmActionButton.onclick = () => {
                onConfirm();
                closeModal();
            };
            confirmationModal.classList.remove('hidden');
        }

        function closeModal() {
            confirmationModal.classList.add('hidden');
        }

        // Function to set the current date for 'Fecha Orden'
        function setCurrentOrderDate() {
            const now = new Date();
            const year = now.getFullYear();
            const month = (now.getMonth() + 1).toString().padStart(2, '0');
            const day = now.getDate().toString().padStart(2, '0');
            document.getElementById('orderDate').value = `${year}-${day}-${month}`; // Corrected format to YYYY-MM-DD
        }

        // --- Purchase Order Management Logic ---

        // Function to render the Purchase Orders table
        function renderPurchaseOrders() {
            purchaseOrdersTableBody.innerHTML = ''; // Clear existing rows
            if (purchaseOrders.length === 0) {
                noOrdersMessage.classList.remove('hidden');
                return;
            }
            noOrdersMessage.classList.add('hidden');

            purchaseOrders.forEach(order => {
                const row = purchaseOrdersTableBody.insertRow();
                row.insertCell().textContent = order.order_id;
                row.insertCell().textContent = order.proveedor_id;
                row.insertCell().textContent = `$${parseFloat(order.total_order).toLocaleString('es-CO')}`;
                row.insertCell().textContent = order.estado_order;
                row.insertCell().textContent = order.fecha_orden;
                
                // Truncate observations for table display
                const truncatedObs = order.observaciones.length > 70 ? 
                                     order.observaciones.substring(0, 67) + '...' : 
                                     order.observaciones;
                row.insertCell().textContent = truncatedObs; 
                
                const actionsCell = row.insertCell();
                const editButton = document.createElement('button');
                editButton.innerHTML = '<i class="fas fa-edit"></i>';
                editButton.className = 'table-actions-button';
                editButton.onclick = () => editPurchaseOrder(order.order_id);
                actionsCell.appendChild(editButton);

                const deleteButton = document.createElement('button');
                deleteButton.innerHTML = '<i class="fas fa-trash"></i>';
                deleteButton.className = 'table-actions-button btn-delete';
                deleteButton.onclick = () => showModal(`¿Estás seguro de que quieres eliminar la orden de compra ${order.order_id}?`, () => deletePurchaseOrder(order.order_id));
                actionsCell.appendChild(deleteButton);
            });
        }

        // Function to add/update a Purchase Order
        purchaseOrderForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const newOrder = {
                order_id: document.getElementById('orderId').value,
                proveedor_id: document.getElementById('providerId').value,
                total_order: parseFloat(document.getElementById('totalOrder').value),
                estado_order: document.getElementById('orderStatus').value,
                fecha_orden: document.getElementById('orderDate').value,
                observaciones: document.getElementById('observations').value
            };

            if (editingOrderId) {
                // Update existing Purchase Order
                const index = purchaseOrders.findIndex(o => o.order_id === editingOrderId);
                if (index !== -1) {
                    purchaseOrders[index] = { ...purchaseOrders[index], ...newOrder }; // Merge existing data with new
                    showMessageBox(`Orden de compra con ID ${newOrder.order_id} actualizada exitosamente.`, 'success');
                }
                editingOrderId = null;
                formTitle.textContent = 'Agregar Nueva Orden de Compra';
                saveOrderBtn.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Orden';
                cancelEditBtn.style.display = 'none';
            } else {
                // Add new Purchase Order
                if (purchaseOrders.some(o => o.order_id === newOrder.order_id)) {
                    showMessageBox('Error: Ya existe una orden de compra con este ID.', 'error');
                    return;
                }
                purchaseOrders.push(newOrder);
                showMessageBox(`Orden de compra con ID ${newOrder.order_id} agregada exitosamente.`, 'success');
            }

            purchaseOrderForm.reset(); // Clear form fields
            setCurrentOrderDate(); // Set current date for a new entry
            renderPurchaseOrders(); // Re-render the table
        });

        // Function to populate the form for editing
        function editPurchaseOrder(orderId) {
            const orderToEdit = purchaseOrders.find(o => o.order_id === orderId);
            if (orderToEdit) {
                document.getElementById('orderId').value = orderToEdit.order_id;
                document.getElementById('providerId').value = orderToEdit.proveedor_id;
                document.getElementById('totalOrder').value = orderToEdit.total_order;
                document.getElementById('orderStatus').value = orderToEdit.estado_order;
                document.getElementById('orderDate').value = orderToEdit.fecha_orden;
                document.getElementById('observations').value = orderToEdit.observaciones;

                editingOrderId = orderId;
                formTitle.textContent = 'Editar Orden de Compra Existente';
                saveOrderBtn.innerHTML = '<i class="fas fa-check mr-2"></i> Actualizar Orden';
                cancelEditBtn.style.display = 'inline-flex'; // Show cancel button
            }
        }

        // Functionality to cancel editing
        cancelEditBtn.addEventListener('click', () => {
            purchaseOrderForm.reset();
            editingOrderId = null;
            formTitle.textContent = 'Agregar Nueva Orden de Compra';
            saveOrderBtn.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Orden';
            cancelEditBtn.style.display = 'none';
            setCurrentOrderDate(); // Reset date for new entry
        });

        // Function to delete a Purchase Order
        function deletePurchaseOrder(orderId) {
            purchaseOrders = purchaseOrders.filter(o => o.order_id !== orderId);
            showMessageBox(`Orden de compra con ID ${orderId} eliminada exitosamente.`, 'success');
            renderPurchaseOrders(); // Re-render the table
        }

        // Initial rendering when the page loads
        document.addEventListener('DOMContentLoaded', () => {
            setCurrentOrderDate(); // Set current date on load
            renderPurchaseOrders();
        });
    </script>
</body>
</html>
