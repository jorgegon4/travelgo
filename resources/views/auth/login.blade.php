<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - TravelGo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 min-h-screen flex items-center justify-center p-4">
    
    <div class="max-w-md w-full">
        
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-block bg-white rounded-full p-4 shadow-2xl mb-4">
                <i class="fas fa-plane-departure text-indigo-600 text-5xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-white mb-2">TravelGo</h1>
            <p class="text-white/80">Tu próxima aventura comienza aquí</p>
        </div>

        <!-- Formulario -->
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Iniciar Sesión</h2>

            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded mb-6">
                    <p class="text-red-700 text-sm">{{ $errors->first() }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <!-- Email -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-envelope mr-1"></i> Correo Electrónico
                    </label>
                    <input type="email" 
                           name="email" 
                           value="{{ old('email') }}"
                           required
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition"
                           placeholder="tu@email.com">
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock mr-1"></i> Contraseña
                    </label>
                    <input type="password" 
                           name="password" 
                           required
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition"
                           placeholder="••••••••">
                </div>

                <!-- Botón -->
                <button type="submit" 
                        class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-lg font-bold hover:from-indigo-700 hover:to-purple-700 transition transform hover:scale-105 shadow-lg mb-4">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Iniciar Sesión
                </button>

                <!-- Link a Registro -->
                <p class="text-center text-gray-600 text-sm">
                    ¿No tienes cuenta? 
                    <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">
                        Regístrate aquí
                    </a>
                </p>
            </form>

            <!-- Usuarios de Prueba -->
            <div class="mt-6 pt-6 border-t-2 border-gray-100">
                <p class="text-xs text-gray-500 text-center mb-3">👨‍💼 Usuarios de prueba:</p>
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="bg-purple-50 p-3 rounded-lg">
                        <p class="font-bold text-purple-800">Admin</p>
                        <p class="text-purple-600">admin@travelgo.com</p>
                        <p class="text-purple-600">12345678</p>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-lg">
                        <p class="font-bold text-blue-800">Cliente</p>
                        <p class="text-blue-600">cliente@gmail.com</p>
                        <p class="text-blue-600">12345678</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Volver -->
        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-white hover:text-white/80 transition">
                <i class="fas fa-arrow-left mr-2"></i>
                Volver al inicio
            </a>
        </div>
    </div>

</body>
</html>