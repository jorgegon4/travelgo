@extends('layouts.app')

@section('title', 'Confirmación de Reserva')

@section('content')

<div class="max-w-3xl mx-auto">
    
    <!-- Mensaje de Éxito -->
    <div class="bg-green-50 border-l-4 border-green-500 p-6 rounded-lg shadow-lg mb-8 animate-pulse">
        <div class="flex items-center">
            <i class="fas fa-check-circle text-green-500 text-4xl mr-4"></i>
            <div>
                <h2 class="text-2xl font-bold text-green-800 mb-1">¡Reserva Confirmada!</h2>
                <p class="text-green-700">Tu reserva ha sido procesada exitosamente</p>
            </div>
        </div>
    </div>

    <!-- Detalles de la Reserva -->
    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
        
        <!-- Header con Imagen -->
        <div class="relative h-48 bg-gradient-to-br from-indigo-500 to-purple-600">
            <img src="{{ $reserva->paquete->destino->imagen }}" 
                 class="w-full h-full object-cover opacity-40" 
                 alt="{{ $reserva->paquete->destino->nombre }}">
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="text-center text-white">
                    <i class="fas fa-ticket-alt text-6xl mb-3"></i>
                    <h3 class="text-3xl font-bold">Reserva #{{ $reserva->id }}</h3>
                </div>
            </div>
        </div>

        <!-- Información de la Reserva -->
        <div class="p-8">
            
            <div class="mb-8">
                <h4 class="text-2xl font-bold text-gray-800 mb-4">Información del Viaje</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-500 mb-1">Paquete</p>
                        <p class="text-lg font-bold text-gray-800">{{ $reserva->paquete->titulo }}</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-500 mb-1">Destino</p>
                        <p class="text-lg font-bold text-gray-800">
                            <i class="fas fa-map-marker-alt text-indigo-600 mr-1"></i>
                            {{ $reserva->paquete->destino->nombre }}, {{ $reserva->paquete->destino->pais }}
                        </p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-500 mb-1">Fecha de Salida</p>
                        <p class="text-lg font-bold text-gray-800">
                            <i class="fas fa-calendar text-indigo-600 mr-1"></i>
                            {{ $reserva->paquete->fecha_inicio->format('d/m/Y') }}
                        </p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-500 mb-1">Duración</p>
                        <p class="text-lg font-bold text-gray-800">
                            <i class="fas fa-clock text-indigo-600 mr-1"></i>
                            {{ $reserva->paquete->duracion_dias }} días
                        </p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-500 mb-1">Número de Personas</p>
                        <p class="text-lg font-bold text-gray-800">
                            <i class="fas fa-users text-indigo-600 mr-1"></i>
                            {{ $reserva->cantidad_personas }} {{ $reserva->cantidad_personas == 1 ? 'persona' : 'personas' }}
                        </p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-500 mb-1">Estado</p>
                        <span class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-bold">
                            <i class="fas fa-hourglass-half mr-1"></i>
                            {{ ucfirst($reserva->estado) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Resumen de Pago -->
            <div class="bg-gradient-to-r from-indigo-50 to-purple-50 rounded-xl p-6 mb-8">
                <h4 class="text-xl font-bold text-gray-800 mb-4">Resumen de Pago</h4>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-700">Precio por persona:</span>
                        <span class="font-semibold">${{ number_format($reserva->paquete->precio_base, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-700">Cantidad de personas:</span>
                        <span class="font-semibold">{{ $reserva->cantidad_personas }}</span>
                    </div>
                    <hr class="border-gray-300">
                    <div class="flex justify-between text-2xl">
                        <span class="font-bold text-gray-800">Total:</span>
                        <span class="font-bold text-indigo-600">${{ number_format($reserva->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Información del Cliente -->
            <div class="bg-gray-50 rounded-lg p-4 mb-8">
                <h4 class="text-lg font-bold text-gray-800 mb-2">Cliente</h4>
                <p class="text-gray-700">
                    <i class="fas fa-user mr-2 text-indigo-600"></i>
                    {{ $reserva->usuario->name }} ({{ $reserva->usuario->email }})
                </p>
            </div>

            <!-- Información sobre Cupos Restantes -->
            @if($reserva->paquete->esCritico())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded mb-8">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-triangle text-red-500 text-xl mr-3 mt-1"></i>
                        <div>
                            <h5 class="font-bold text-red-800 mb-1">¡Alerta Generada!</h5>
                            <p class="text-red-700 text-sm">
                                Este paquete ahora tiene solo <strong>{{ $reserva->paquete->cupos_disponibles }} cupos disponibles</strong>. 
                                Se ha generado una alerta automática para el administrador.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Acciones -->
            <div class="flex gap-4">
                <a href="{{ route('paquetes.index') }}" 
                   class="flex-1 bg-indigo-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                    <i class="fas fa-search mr-2"></i>
                    Ver Más Paquetes
                </a>
                <a href="{{ route('home') }}" 
                   class="flex-1 bg-gray-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-gray-700 transition">
                    <i class="fas fa-home mr-2"></i>
                    Volver al Inicio
                </a>
            </div>

            <!-- Link a Alertas (Solo para Admin) -->
            <div class="mt-6 pt-6 border-t-2 border-gray-100">
                <a href="{{ route('alertas.index') }}" 
                   class="block text-center text-indigo-600 hover:text-indigo-800 font-medium">
                    <i class="fas fa-bell mr-2"></i>
                    Ver Panel de Alertas (Admin)
                </a>
            </div>

        </div>
    </div>

</div>

@endsection