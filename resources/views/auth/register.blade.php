<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - TravelGo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-500 via-teal-500 to-green-500 min-h-screen flex items-center justify-center p-4">
    
    <div class="max-w-md w-full">
        
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-block bg-white rounded-full p-4 shadow-2xl mb-4">
                <i class="fas fa-user-plus text-teal-600 text-5xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-white mb-2">Únete a TravelGo</h1>
            <p class="text-white/80">Crea tu cuenta y empieza a viajar</p>
        </div>

        <!-- Formulario -->
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Crear Cuenta</h2>

            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded mb-6">
                    @foreach($errors->all() as $error)
                        <p class="text-red-700 text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}">
                @csrf

                <!-- Nombre -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-user mr-1"></i> Nombre Completo
                    </label>
                    <input type="text" 
                           name="name" 
                           value="{{ old('name') }}"
                           required
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition"
                           placeholder="Juan Pérez">
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-envelope mr-1"></i> Correo Electrónico
                    </label>
                    <input type="email" 
                           name="email" 
                           value="{{ old('email') }}"
                           required
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition"
                           placeholder="tu@email.com">
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock mr-1"></i> Contraseña
                    </label>
                    <input type="password" 
                           name="password" 
                           required
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition"
                           placeholder="Mínimo 8 caracteres">
                </div>

                <!-- Confirmar Password -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock mr-1"></i> Confirmar Contraseña
                    </label>
                    <input type="password" 
                           name="password_confirmation" 
                           required
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition"
                           placeholder="Repite tu contraseña">
                </div>

                <!-- Botón -->
                <button type="submit" 
                        class="w-full bg-gradient-to-r from-teal-600 to-green-600 text-white py-3 rounded-lg font-bold hover:from-teal-700 hover:to-green-700 transition transform hover:scale-105 shadow-lg mb-4">
                    <i class="fas fa-user-plus mr-2"></i>
                    Crear Cuenta
                </button>

                <!-- Link a Login -->
                <p class="text-center text-gray-600 text-sm">
                    ¿Ya tienes cuenta? 
                    <a href="{{ route('login') }}" class="text-teal-600 hover:text-teal-800 font-semibold">
                        Inicia sesión aquí
                    </a>
                </p>
            </form>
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