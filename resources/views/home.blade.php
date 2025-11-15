@extends('layouts.app')

@section('title', 'Inicio - TravelGo')

@section('content')

<!-- Hero Section -->
<div class="relative bg-gradient-to-r from-indigo-600 to-purple-600 rounded-2xl overflow-hidden shadow-2xl mb-12">
    <div class="absolute inset-0 opacity-20">
        <img src="https://images.unsplash.com/photo-1488646953014-85cb44e25828" 
             class="w-full h-full object-cover" alt="Viajes">
    </div>
    <div class="relative px-8 py-20 text-center text-white">
        <h1 class="text-5xl font-bold mb-4">
            <i class="fas fa-globe-americas mr-3"></i>
            Descubre el Mundo con TravelGo
        </h1>
        <p class="text-xl mb-8 max-w-2xl mx-auto">
            Los mejores paquetes turísticos con cupos limitados. ¡Reserva ahora y vive experiencias inolvidables!
        </p>
        <a href="{{ route('paquetes.index') }}" 
           class="inline-block bg-white text-indigo-600 px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition shadow-lg">
            Ver Todos los Paquetes <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>
</div>

<!-- Paquetes Destacados -->
<section class="mb-12">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-fire text-orange-500 mr-2"></i>
            Paquetes Destacados
        </h2>
        <a href="{{ route('paquetes.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
            Ver todos <i class="fas fa-chevron-right ml-1"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($paquetesDestacados as $paquete)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="relative h-48 bg-gradient-to-br from-blue-400 to-purple-500">
                    <img src="{{ $paquete->destino->imagen }}" 
                         class="w-full h-full object-cover opacity-80" 
                         alt="{{ $paquete->destino->nombre }}">
                    <div class="absolute top-3 right-3">
                        @if($paquete->esCritico())
                            <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold animate-pulse">
                                <i class="fas fa-exclamation-triangle"></i> ¡Últimos {{ $paquete->cupos_disponibles }} cupos!
                            </span>
                        @else
                            <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                                <i class="fas fa-check-circle"></i> Disponible
                            </span>
                        @endif
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="flex items-center text-sm text-gray-600 mb-2">
                        <i class="fas fa-map-marker-alt mr-2 text-indigo-600"></i>
                        {{ $paquete->destino->nombre }}, {{ $paquete->destino->pais }}
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-800 mb-3">
                        {{ $paquete->titulo }}
                    </h3>
                    
                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                        {{ $paquete->descripcion }}
                    </p>
                    
                    <div class="flex items-center justify-between text-sm text-gray-600 mb-4">
                        <span>
                            <i class="fas fa-calendar mr-1"></i>
                            {{ $paquete->duracion_dias }} días
                        </span>
                        <span>
                            <i class="fas fa-users mr-1"></i>
                            {{ $paquete->cupos_disponibles }}/{{ $paquete->cupos_totales }} cupos
                        </span>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Desde</p>
                            <p class="text-2xl font-bold text-indigo-600">
                                ${{ number_format($paquete->precio_base, 0, ',', '.') }}
                            </p>
                        </div>
                        <a href="{{ route('paquetes.show', $paquete->id) }}" 
                           class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
                            Ver más
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12">
                <i class="fas fa-plane-slash text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">No hay paquetes disponibles en este momento.</p>
            </div>
        @endforelse
    </div>
</section>

<!-- Destinos Populares -->
<section class="mb-12">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">
        <i class="fas fa-star text-yellow-500 mr-2"></i>
        Destinos Populares
    </h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($destinosPopulares as $destino)
            <a href="{{ route('destinos.show', $destino->id) }}" 
               class="group relative h-64 rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300">
                <img src="{{ $destino->imagen }}" 
                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300" 
                     alt="{{ $destino->nombre }}">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                    <h3 class="text-2xl font-bold mb-1">{{ $destino->nombre }}</h3>
                    <p class="text-sm opacity-90">
                        <i class="fas fa-map-pin mr-1"></i>
                        {{ $destino->pais }}
                    </p>
                </div>
            </a>
        @endforeach
    </div>
</section>

<!-- CTA Section -->
<div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-2xl p-12 text-center text-white shadow-2xl">
    <h2 class="text-4xl font-bold mb-4">¿Listo para tu próxima aventura?</h2>
    <p class="text-xl mb-8">Regístrate ahora y recibe ofertas exclusivas</p>
    <div class="flex justify-center gap-4">
        <a href="/register" class="bg-white text-indigo-600 px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition">
            Crear Cuenta
        </a>
        <a href="{{ route('paquetes.index') }}" class="bg-indigo-800 text-white px-8 py-3 rounded-full font-semibold hover:bg-indigo-900 transition">
            Explorar Paquetes
        </a>
    </div>
</div>

@endsection