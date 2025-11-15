<?php

namespace App\Http\Controllers;

use App\Models\Paquete;
use App\Models\Destino;
use App\Services\AlertaService;
use Illuminate\Http\Request;

class PaqueteController extends Controller
{
    protected $alertaService;

    // Inyección de dependencias del Service
    public function __construct(AlertaService $alertaService)
    {
        $this->alertaService = $alertaService;
    }

    public function index()
    {
        $paquetes = Paquete::with('destino')
            ->where('activo', true)
            ->orderBy('fecha_inicio')
            ->paginate(9);

        return view('paquetes.index', compact('paquetes'));
    }

    public function show($id)
    {
        $paquete = Paquete::with('destino')->findOrFail($id);
        
        return view('paquetes.show', compact('paquete'));
    }

    public function create()
    {
        // Solo admin puede crear paquetes
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('paquetes.index')
                ->with('error', 'No tienes permisos para crear paquetes.');
        }

        $destinos = Destino::where('activo', true)->get();
        return view('paquetes.create', compact('destinos'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('paquetes.index')
                ->with('error', 'No tienes permisos.');
        }

        $validated = $request->validate([
            'destino_id' => 'required|exists:destinos,id',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio_base' => 'required|numeric|min:0',
            'duracion_dias' => 'required|integer|min:1',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'cupos_totales' => 'required|integer|min:1',
            'cupos_minimos_alerta' => 'required|integer|min:1'
        ]);

        $validated['cupos_disponibles'] = $validated['cupos_totales'];
        $validated['activo'] = true;

        $paquete = Paquete::create($validated);

        // Verificar si se debe generar alerta inmediatamente
        $this->alertaService->verificarYGenerarAlerta($paquete);

        return redirect()->route('paquetes.index')
            ->with('success', 'Paquete creado exitosamente.');
    }

    public function edit($id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('paquetes.index')
                ->with('error', 'No tienes permisos.');
        }

        $paquete = Paquete::findOrFail($id);
        $destinos = Destino::where('activo', true)->get();
        
        return view('paquetes.edit', compact('paquete', 'destinos'));
    }

    public function update(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('paquetes.index')
                ->with('error', 'No tienes permisos.');
        }

        $paquete = Paquete::findOrFail($id);

        $validated = $request->validate([
            'destino_id' => 'required|exists:destinos,id',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio_base' => 'required|numeric|min:0',
            'duracion_dias' => 'required|integer|min:1',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'cupos_disponibles' => 'required|integer|min:0',
            'cupos_minimos_alerta' => 'required|integer|min:1'
        ]);

        $paquete->update($validated);

        // ⚠️ IMPORTANTE: Verificar alertas después de actualizar
        $this->alertaService->verificarYGenerarAlerta($paquete);

        return redirect()->route('paquetes.show', $paquete)
            ->with('success', 'Paquete actualizado exitosamente.');
    }

    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('paquetes.index')
                ->with('error', 'No tienes permisos.');
        }

        $paquete = Paquete::findOrFail($id);
        $paquete->delete();

        return redirect()->route('paquetes.index')
            ->with('success', 'Paquete eliminado exitosamente.');
    }
}