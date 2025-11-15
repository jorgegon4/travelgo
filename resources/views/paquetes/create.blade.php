@extends('layouts.app')

@section('title', 'Crear Nuevo Paquete')

@section('content')

<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-plus-circle text-indigo-600 mr-2"></i>
            Crear Nuevo Paquete Turístico
        </h1>
        <p class="text-gray-600 mt-2">Completa la información del paquete</p>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mb-6">
            <h3 class="font-bold text-red-800 mb-2">Errores de validación:</h3>
            <ul class="list-disc list-inside text-red-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('paquetes.store') }}" method="POST" class="bg-white rounded-xl shadow-lg p-8">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Destino -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-map-marker-alt text-indigo-600 mr-1"></i> 
                    Destino <span class="text-red-500">*</span>
                </label>
                <select name="destino_id" required 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">
                    <option value="">Selecciona un destino</option>
                    @foreach($destinos as $destino)
                        <option value="{{ $destino->id }}" {{ old('destino_id') == $destino->id ? 'selected' : '' }}>
                            {{ $destino->nombre }}, {{ $destino->pais }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Título -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-tag text-indigo-600 mr-1"></i> 
                    Título del Paquete <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       name="titulo" 
                       value="{{ old('titulo') }}" 
                       required
                       placeholder="Ej: París Romántico 7 días"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">
            </div>

            <!-- Descripción -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-align-left text-indigo-600 mr-1"></i> 
                    Descripción <span class="text-red-500">*</span>
                </label>
                <textarea name="descripcion" 
                          rows="4" 
                          required
                          placeholder="Describe qué incluye el paquete, actividades, hoteles, etc."
                          class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">{{ old('descripcion') }}</textarea>
            </div>

            <!-- Precio -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-dollar-sign text-green-600 mr-1"></i> 
                    Precio por Persona <span class="text-red-500">*</span>
                </label>
                <input type="number" 
                       name="precio_base" 
                       value="{{ old('precio_base') }}" 
                       min="0" 
                       step="1000" 
                       required
                       placeholder="2500000"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">
                <p class="text-xs text-gray-500 mt-1">En pesos colombianos (COP)</p>
            </div>

            <!-- Duración -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-clock text-blue-600 mr-1"></i> 
                    Duración (días) <span class="text-red-500">*</span>
                </label>
                <input type="number" 
                       name="duracion_dias" 
                       value="{{ old('duracion_dias') }}" 
                       min="1" 
                       required
                       placeholder="7"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">
            </div>

            <!-- Fecha Inicio -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-plane-departure text-purple-600 mr-1"></i> 
                    Fecha de Salida <span class="text-red-500">*</span>
                </label>
                <input type="date" 
                       name="fecha_inicio" 
                       value="{{ old('fecha_inicio', now()->addDays(30)->format('Y-m-d')) }}" 
                       required
                       min="{{ now()->format('Y-m-d') }}"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">
            </div>

            <!-- Fecha Fin -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-plane-arrival text-purple-600 mr-1"></i> 
                    Fecha de Regreso <span class="text-red-500">*</span>
                </label>
                <input type="date" 
                       name="fecha_fin" 
                       value="{{ old('fecha_fin', now()->addDays(37)->format('Y-m-d')) }}" 
                       required
                       min="{{ now()->format('Y-m-d') }}"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">
            </div>

            <!-- Cupos Totales -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-users text-indigo-600 mr-1"></i> 
                    Cupos Totales <span class="text-red-500">*</span>
                </label>
                <input type="number" 
                       name="cupos_totales" 
                       value="{{ old('cupos_totales', 50) }}" 
                       min="1" 
                       required
                       placeholder="50"
                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">
                <p class="text-xs text-gray-500 mt-1">Capacidad máxima del paquete</p>
            </div>

            <!-- Cupos Mínimos de Alerta -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-exclamation-triangle text-red-600 mr-1"></i> 
                    Umbral de Alerta <span class="text-red-500">*</span>
                </label>
                <input type="number" 
                       name="cupos_minimos_alerta" 
                       value="{{ old('cupos_minimos_alerta', 10) }}" 
                       min="1" 
                       required
                       placeholder="10"
                       class="w-full px-4 py-3 border-2 border-red-300 rounded-lg focus:border-red-500 focus:ring-2 focus:ring-red-200 transition">
                <p class="text-xs text-red-600 mt-1">
                    ⚠️ Se generará alerta cuando los cupos disponibles sean ≤ este número
                </p>
            </div>

        </div>

        <!-- Información Importante -->
        <div class="mt-8 bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
            <div class="flex items-start">
                <i class="fas fa-info-circle text-blue-500 text-xl mr-3 mt-1"></i>
                <div class="text-sm text-blue-800">
                    <p class="font-bold mb-1">Nota importante:</p>
                    <ul class="list-disc list-inside space-y-1">
                        <li>Los cupos disponibles inicialmente serán iguales a los cupos totales</li>
                        <li>Las alertas se generarán automáticamente cuando se hagan reservas</li>
                        <li>Puedes editar el umbral de alerta en cualquier momento</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Botones -->
        <div class="flex gap-4 mt-8">
            <button type="submit" 
                    class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-indigo-700 hover:to-purple-700 transition transform hover:scale-105 shadow-lg">
                <i class="fas fa-save mr-2"></i>
                Crear Paquete
            </button>
            <a href="{{ route('paquetes.index') }}" 
               class="flex-1 bg-gray-600 text-white text-center py-3 rounded-lg font-semibold hover:bg-gray-700 transition">
                <i class="fas fa-times mr-2"></i>
                Cancelar
            </a>
        </div>

    </form>
</div>

@endsection