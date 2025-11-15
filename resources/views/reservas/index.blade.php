@extends('layouts.app')

@section('title', 'Mis Reservas')

@section('content')

<div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-2">
        <i class="fas fa-ticket-alt text-indigo-600 mr-3"></i>
        Mis Reservas
    </h1>
    <p class="text-gray-600">Historial de tus viajes reservados</p>
</div>

@if($reservas->count() > 0)
    <div class="grid gap-6">
        @foreach($reservas as $reserva)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
                <div class="md:flex">
                    
                    <!-- Imagen -->
                    <div class="md:w-1/3">
                        <div class="h-full relative">
                            <img src="{{ $reserva->paquete->destino->imagen }}" 
                                 class="w-full h-64 md:h-full object-cover" 
                                 alt="{{ $reserva->paquete->destino->nombre }}">
                            <div class="absolute top-3 right-3">
                                @if($reserva->estado === 'pendiente')
                                    <span class="bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                                        <i class="fas fa-hourglass-half"></i> Pendiente
                                    </span>
                                @elseif($reserva->estado === 'confirmada')
                                    <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                                        <i class="fas fa-check-circle"></i> Confirmada
                                    </span>
                                @else
                                    <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                                        <i class="fas fa-times-circle"></i> Cancelada
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Contenido -->
                    <div class="md:w-2/3 p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-800 mb-2">
                                    {{ $reserva->paquete->titulo }}
                                </h3>
                                <p class="text-gray-600">
                                    <i class="fas fa-map-marker-alt text-indigo-600 mr-2"></i>
                                    {{ $reserva->paquete->destino->nombre }}, {{ $reserva->paquete->destino->pais }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-500">Reserva #{{ $reserva->id }}</p>
                                <p class="text-xs text-gray-400">{{ $reserva->created_at->format('d/m/Y') }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-xs text-gray-500 mb-1">Salida</p>
                                <p class="font-semibold text-gray-800">
                                    <i class="fas fa-calendar text-indigo-600 mr-1"></i>
                                    {{ $reserva->paquete->fecha_inicio->format('d/m/Y') }}
                                </p>
                            </div>

                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-xs text-gray-500 mb-1">Duración</p>
                                <p class="font-semibold text-gray-800">
                                    <i class="fas fa-clock text-indigo-600 mr-1"></i>
                                    {{ $reserva->paquete->duracion_dias }} días
                                </p>
                            </div>

                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-xs text-gray-500 mb-1">Personas</p>
                                <p class="font-semibold text-gray-800">
                                    <i class="fas fa-users text-indigo-600 mr-1"></i>
                                    {{ $reserva->cantidad_personas }}
                                </p>
                            </div>

                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-xs text-gray-500 mb-1">Total</p>
                                <p class="font-semibold text-indigo-600 text-lg">
                                    ${{ number_format($reserva->total, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <a href="{{ route('reservas.show', $reserva->id) }}" 
                               class="flex-1 bg-indigo-600 text-white text-center py-2 rounded-lg font-semibold hover:bg-indigo-700 transition">
                                <i class="fas fa-eye mr-2"></i>
                                Ver Detalles
                            </a>
                            
                            @if($reserva->estado === 'pendiente')
                                <form method="POST" action="{{ route('reservas.destroy', $reserva->id) }}" 
                                      onsubmit="return confirm('¿Seguro que quieres cancelar esta reserva? Se devolverán los cupos.')"
                                      class="flex-1">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="w-full bg-red-600 text-white py-2 rounded-lg font-semibold hover:bg-red-700 transition">
                                        <i class="fas fa-times mr-2"></i>
                                        Cancelar Reserva
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        @endforeach
    </div>

    <!-- Paginación -->
    <div class="mt-8 flex justify-center">
        {{ $reservas->links() }}
    </div>

@else
    <div class="bg-white rounded-xl shadow-lg p-12 text-center">
        <i class="fas fa-suitcase text-6xl text-gray-300 mb-6"></i>
        <h2 class="text-2xl font-bold text-gray-700 mb-3">No tienes reservas aún</h2>
        <p class="text-gray-500 mb-6">Explora nuestros paquetes y comienza tu próxima aventura</p>
        <a href="{{ route('paquetes.index') }}" 
           class="inline-block bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
            <i class="fas fa-search mr-2"></i>
            Explorar Paquetes
        </a>
    </div>
@endif

@endsection