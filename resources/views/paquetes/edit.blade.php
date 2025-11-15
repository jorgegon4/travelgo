@extends('layouts.app')

@section('title', 'Editar Paquete')

@section('content')

<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">
        <i class="fas fa-edit text-indigo-600 mr-2"></i>
        Editar Paquete
    </h1>

    <form action="{{ route('paquetes.update', $paquete->id) }}" method="POST" class="bg-white rounded-xl shadow-lg p-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Destino -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-map-marker-alt mr-1"></i> Destino
                </label>
                <select name="destino_id" required 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                    @foreach($destinos as $destino)
                        <option value="{{ $destino->id }}" {{ $paquete->destino_id == $destino->id ? 'selected' : '' }}>
                            {{ $destino->nombre }}, {{ $destino->pais }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Título -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-tag mr-1"></i> Título del Paquete
                </label>
                <input type="text" name="titulo" value="{{ $paquete->titulo }}" required
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
            </div>

            <!-- Descripción -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-align-left mr-1"></i> Descripción
                </label>
                <textarea name="descripcion" rows="4" required
                          class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">{{ $paquete->descripcion }}</textarea>
            </div>

            <!-- Precio -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-dollar-sign mr-1"></i> Precio por Persona
                </label>
                <input type="number" name="precio_base" value="{{ $paquete->precio_base }}" min="0" step="1000" required
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
            </div>

            <!-- Duración -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-calendar mr-1"></i> Duración (días)
                </label>
                <input type="number" name="duracion_dias" value="{{ $paquete->duracion_dias }}" min="1" required
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
            </div>

            <!-- Fecha Inicio -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-plane-departure mr-1"></i> Fecha de Inicio
                </label>
                <input type="date" name="fecha_inicio" value="{{ $paquete->fecha_inicio->format('Y-m-d') }}" required
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
            </div>

            <!-- Fecha Fin -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-plane-arrival mr-1"></i> Fecha de Fin
                </label>
                <input type="date" name="fecha_fin" value="{{ $paquete->fecha_fin->format('Y-m-d') }}" required
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
            </div>

            <!-- Cupos Disponibles (IMPORTANTE PARA ALERTAS) -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-users mr-1"></i> Cupos Disponibles ⚠️
                </label>
                <input type="number" name="cupos_disponibles" value="{{ $paquete->cupos_disponibles }}" min="0" required
                       class="w-full px-4 py-3 border-2 border-yellow-400 rounded-lg focus:border-yellow-500 focus:ring-2 focus:ring-yellow-200">
                <p class="text-xs text-gray-500 mt-1">Actual: {{ $paquete->cupos_disponibles }} / Total: {{ $paquete->cupos_totales }}</p>
            </div>

            <!-- Cupos Mínimos de Alerta -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-bell mr-1"></i> Alerta cuando queden
                </label>
                <input type="number" name="cupos_minimos_alerta" value="{{ $paquete->cupos_minimos_alerta }}" min="1" required
                       class="w-full px-4 py-3 border-2 border-red-300 rounded-lg focus:border-red-500 focus:ring-2 focus:ring-red-200">
                <p class="text-xs text-red-600 mt-1">Se generará alerta si cupos ≤ este valor</p>
            </div>

        </div>

        <!-- Estado Actual -->
        @if($paquete->esCritico())
            <div class="mt-6 bg-red-50 border-l-4 border-red-500 p-4 rounded">
                <p class="text-red-700 font-semibold">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    ⚠️ Este paquete está en nivel CRÍTICO ({{ $paquete->cupos_disponibles }} cupos disponibles)
                </p>
            </div>
        @endif

        <!-- Botones -->
        <div class="flex gap-4 mt-8">
            <button type="submit" 
                    class="flex-1 bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                <i class="fas fa-save mr-2"></i>
                Guardar Cambios
            </button>
            <a href="{{ route('paquetes.show', $paquete->id) }}" 
               class="flex-1 bg-gray-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-gray-700 transition">
                <i class="fas fa-times mr-2"></i>
                Cancelar
            </a>
        </div>

    </form>
</div>

@endsection