<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión / Registrarse</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('form-style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">

    <div class="min-h-screen flex items-center justify-center">
        <div class="w-full max-w-md bg-white rounded-lg shadow-md p-6">

            <h2 id="formTitle" class="text-2xl font-bold text-center text-gray-800 mb-6">
                Iniciar Sesión
            </h2>

            <!-- ✅ Mensajes de éxito -->
            @if (session('success'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-700">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <!-- ⚠️ Mensajes de error -->
            @if ($errors->any())
                <div class="mb-4 p-3 rounded bg-red-100 text-red-700">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>⚠️ {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Login Form -->
            <form id="loginForm" method="POST" action="{{ route('login.post') }}" class="space-y-4 mb-6">
                @csrf
                <input type="email" name="email" placeholder="Correo"
                    class="w-full p-2 border rounded" required>
                <input type="password" name="password" placeholder="Contraseña"
                    class="w-full p-2 border rounded" required>
                <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 transition">
                    Ingresar
                </button>
            </form>

            <!-- Register Form -->
            <form id="registerForm" method="POST" action="{{ route('register.post') }}" class="space-y-4">
                @csrf
                <input type="text" name="name" placeholder="Nombre"
                    class="w-full p-2 border rounded" required>
                <input type="email" name="email" placeholder="Correo"
                    class="w-full p-2 border rounded" required>
                <input type="password" name="password" placeholder="Contraseña"
                    class="w-full p-2 border rounded" required>
                <input type="password" name="password_confirmation" placeholder="Confirmar contraseña"
                    class="w-full p-2 border rounded" required>
                <button type="submit"
                    class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 transition">
                    Registrarse
                </button>
            </form>

        </div>
    </div>

</body>
</html>
