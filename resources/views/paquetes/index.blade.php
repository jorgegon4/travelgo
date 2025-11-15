@extends('layouts.app')

@section('title', 'Paquetes Turísticos')

@section('content')
<div class="container mx-auto px-4 py-10">
    <h1 class="text-4xl font-bold text-gray-800 mb-10 text-center">
        ✈️ Explora Nuestros Paquetes Turísticos
    </h1>

    @if($paquetes->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($paquetes as $paquete)
                <div class="bg-white shadow-lg rounded-2xl overflow-hidden hover:shadow-2xl transition transform hover:-translate-y-1">
                    <a href="{{ route('paquetes.show', $paquete->id) }}">
                        <img src="{{ $paquete->destino->imagen ?? 'https://via.placeholder.com/400x250?text=Sin+imagen' }}" 
                             alt="{{ $paquete->destino->nombre ?? 'Destino' }}"
                             class="w-full h-56 object-cover">

                        <div class="p-6">
                            <h2 class="text-2xl font-bold text-gray-800 mb-3">
                                {{ $paquete->titulo }}
                            </h2>

                            <p class="text-gray-600 mb-4 line-clamp-3">
                                {{ $paquete->descripcion }}
                            </p>

                            <div class="flex items-center justify-between text-sm mb-3">
                                <span class="text-indigo-600 font-semibold">
                                    <i class="fas fa-map-marker-alt mr-1"></i>
                                    {{ $paquete->destino->nombre ?? 'Sin destino' }}
                                </span>

                                <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full font-semibold">
                                    {{ $paquete->duracion_dias }} días
                                </span>
                            </div>

                            <div class="flex items-center justify-between">
                                <span class="text-xl font-bold text-indigo-700">
                                    ${{ number_format($paquete->precio_base, 0, ',', '.') }}
                                </span>

                                @if($paquete->cupos_disponibles == 0)
                                    <span class="bg-gray-400 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                        Agotado
                                    </span>
                                @elseif($paquete->esCritico())
                                    <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold animate-pulse">
                                        ¡Últimos cupos!
                                    </span>
                                @else
                                    <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                        Disponible
                                    </span>
                                @endif
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $paquetes->links() }}
        </div>
    @else
        <div class="text-center py-20">
            <i class="fas fa-suitcase-rolling text-6xl text-gray-300 mb-6"></i>
            <h2 class="text-2xl font-semibold text-gray-700 mb-2">No hay paquetes disponibles</h2>
            <p class="text-gray-500">Vuelve pronto, estamos preparando nuevas aventuras.</p>
        </div>
    @endif
</div>
@endsection
