@extends('layouts.app')

@section('title', $paquete->titulo)

@section('content')

<!-- Breadcrumb -->
<nav class="mb-6 text-sm">
    <a href="{{ route('home') }}" class="text-indigo-600 hover:text-indigo-800">Inicio</a>
    <span class="mx-2 text-gray-400">/</span>
    <a href="{{ route('paquetes.index') }}" class="text-indigo-600 hover:text-indigo-800">Paquetes</a>
    <span class="mx-2 text-gray-400">/</span>
    <span class="text-gray-600">{{ $paquete->titulo }}</span>
</nav>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- Columna Principal -->
    <div class="lg:col-span-2">
        
        <!-- Imagen Principal -->
        <div class="relative h-96 rounded-2xl overflow-hidden shadow-2xl mb-8">
            <img src="{{ $paquete->destino->imagen }}" 
                 class="w-full h-full object-cover" 
                 alt="{{ $paquete->destino->nombre }}">
            
            <!-- Badge de Estado -->
            <div class="absolute top-6 right-6">
                @if($paquete->esCritico())
                    <span class="bg-red-500 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg animate-pulse">
                        <i class="fas fa-exclamation-triangle"></i> ¡Solo {{ $paquete->cupos_disponibles }} cupos disponibles!
                    </span>
                @elseif($paquete->cupos_disponibles == 0)
                    <span class="bg-gray-600 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                        <i class="fas fa-times-circle"></i> Agotado
                    </span>
                @else
                    <span class="bg-green-500 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg">
                        <i class="fas fa-check-circle"></i> Disponible
                    </span>
                @endif
            </div>

            <!-- Overlay con Destino -->
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-6">
                <div class="flex items-center text-white mb-2">
                    <i class="fas fa-map-marker-alt text-2xl mr-3"></i>
                    <div>
                        <p class="text-sm opacity-90">Destino</p>
                        <p class="text-2xl font-bold">{{ $paquete->destino->nombre }}, {{ $paquete->destino->pais }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Título y Descripción -->
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-4">
                {{ $paquete->titulo }}
            </h1>
            
            <div class="flex flex-wrap gap-4 mb-6">
                <span class="bg-indigo-100 text-indigo-800 px-4 py-2 rounded-full text-sm font-semibold">
                    <i class="fas fa-calendar mr-2"></i>
                    {{ $paquete->duracion_dias }} días
                </span>
                <span class="bg-purple-100 text-purple-800 px-4 py-2 rounded-full text-sm font-semibold">
                    <i class="fas fa-plane-departure mr-2"></i>
                    Salida: {{ $paquete->fecha_inicio->format('d/m/Y') }}
                </span>
                <span class="bg-blue-100 text-blue-800 px-4 py-2 rounded-full text-sm font-semibold">
                    <i class="fas fa-plane-arrival mr-2"></i>
                    Regreso: {{ $paquete->fecha_fin->format('d/m/Y') }}
                </span>
            </div>

            <div class="prose max-w-none text-gray-700 leading-relaxed">
                <p class="text-lg">{{ $paquete->descripcion }}</p>
            </div>
        </div>

        <!-- Información Adicional -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <h3 class="text-2xl font-bold text-gray-800 mb-6">
                <i class="fas fa-info-circle text-indigo-600 mr-2"></i>
                Detalles del Paquete
            </h3>
            
            <div class="grid grid-cols-2 gap-6">
                <div class="flex items-start">
                    <div class="bg-indigo-100 rounded-full p-3 mr-4">
                        <i class="fas fa-users text-indigo-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Cupos Totales</p>
                        <p class="text-xl font-bold text-gray-800">{{ $paquete->cupos_totales }} personas</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="bg-green-100 rounded-full p-3 mr-4">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Cupos Disponibles</p>
                        <p class="text-xl font-bold text-gray-800">{{ $paquete->cupos_disponibles }} personas</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="bg-yellow-100 rounded-full p-3 mr-4">
                        <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Alerta cuando queden</p>
                        <p class="text-xl font-bold text-gray-800">{{ $paquete->cupos_minimos_alerta }} cupos o menos</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="bg-purple-100 rounded-full p-3 mr-4">
                        <i class="fas fa-dollar-sign text-purple-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Precio por persona</p>
                        <p class="text-xl font-bold text-gray-800">${{ number_format($paquete->precio_base, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <!-- Barra de Progreso -->
            <div class="mt-8">
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-600 font-medium">Ocupación del Paquete</span>
                    <span class="font-bold {{ $paquete->esCritico() ? 'text-red-600' : 'text-green-600' }}">
                        {{ number_format(($paquete->cupos_disponibles / $paquete->cupos_totales) * 100, 1) }}% disponible
                    </span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-4">
                    @php
                        $porcentaje = ($paquete->cupos_disponibles / $paquete->cupos_totales) * 100;
                        $colorBarra = $porcentaje <= 30 ? 'bg-red-500' : ($porcentaje <= 60 ? 'bg-yellow-500' : 'bg-green-500');
                    @endphp
                    <div class="{{ $colorBarra }} h-4 rounded-full transition-all duration-500" 
                         style="width: {{ $porcentaje }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Columna Lateral - Reserva -->
    <div class="lg:col-span-1">
        <div class="sticky top-8">
            <div class="bg-white rounded-xl shadow-2xl p-8 border-2 border-indigo-100">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-ticket-alt text-indigo-600 mr-2"></i>
                    Realizar Reserva
                </h3>

                @if($paquete->cupos_disponibles > 0)
                    @auth
                    <form action="{{ route('reservas.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="paquete_id" value="{{ $paquete->id }}">
                        
                        <!-- Cantidad de Personas -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-users mr-1"></i> Número de Personas
                            </label>
                            <input type="number" 
                                   name="cantidad_personas" 
                                   min="1" 
                                   max="{{ $paquete->cupos_disponibles }}" 
                                   value="1"
                                   required
                                   class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition"
                                   id="cantidadPersonas">
                            <p class="text-xs text-gray-500 mt-1">Máximo: {{ $paquete->cupos_disponibles }} personas</p>
                        </div>

                        <!-- Resumen de Precio -->
                        <div class="bg-gray-50 rounded-lg p-4 mb-6">
                            <div class="flex justify-between mb-2">
                                <span class="text-gray-600">Precio por persona:</span>
                                <span class="font-semibold">${{ number_format($paquete->precio_base, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between mb-2">
                                <span class="text-gray-600">Cantidad:</span>
                                <span class="font-semibold" id="cantidadDisplay">1</span>
                            </div>
                            <hr class="my-3">
                            <div class="flex justify-between">
                                <span class="text-lg font-bold text-gray-800">Total:</span>
                                <span class="text-2xl font-bold text-indigo-600" id="totalDisplay">
                                    ${{ number_format($paquete->precio_base, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-4 rounded-lg font-bold text-lg hover:from-indigo-700 hover:to-purple-700 transition transform hover:scale-105 shadow-lg">
                            <i class="fas fa-shopping-cart mr-2"></i>
                            Reservar Ahora
                        </button>

                        @if($paquete->esCritico())
                            <div class="mt-4 bg-red-50 border-l-4 border-red-500 p-3 rounded">
                                <p class="text-red-700 text-sm font-semibold">
                                    <i class="fas fa-fire mr-1"></i>
                                    ¡Últimos cupos! Reserva pronto
                                </p>
                            </div>
                        @endif
                    </form>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-lock text-6xl text-gray-300 mb-4"></i>
                            <p class="text-xl font-bold text-gray-700 mb-4">Inicia sesión para reservar</p>
                            <a href="{{ route('login') }}" 
                               class="inline-block bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                                <i class="fas fa-sign-in-alt mr-2"></i>
                                Iniciar Sesión
                            </a>
                        </div>
                    @endauth

                    <script>
                        document.getElementById('cantidadPersonas').addEventListener('input', function() {
                            const cantidad = parseInt(this.value) || 1;
                            const precioBase = {{ $paquete->precio_base }};
                            const total = cantidad * precioBase;
                            
                            document.getElementById('cantidadDisplay').textContent = cantidad;
                            document.getElementById('totalDisplay').textContent = 
                                '$' + total.toLocaleString('es-CO');
                        });
                    </script>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-times-circle text-6xl text-gray-300 mb-4"></i>
                        <p class="text-xl font-bold text-gray-700 mb-2">Paquete Agotado</p>
                        <p class="text-gray-500">Este paquete ya no tiene cupos disponibles</p>
                    </div>
                @endif

                <!-- Botón para Administradores -->
                <div class="mt-6 pt-6 border-t-2 border-gray-100">
                    <a href="{{ route('paquetes.edit', $paquete->id) }}" 
                       class="block w-full bg-yellow-500 text-white text-center py-3 rounded-lg font-semibold hover:bg-yellow-600 transition">
                        <i class="fas fa-edit mr-2"></i>
                        Editar Paquete (Admin)
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection