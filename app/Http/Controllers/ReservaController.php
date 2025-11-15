<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Paquete;
use App\Services\AlertaService;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    protected $alertaService;

    public function __construct(AlertaService $alertaService)
    {
        $this->alertaService = $alertaService;
    }

    public function index()
    {
        // Mostrar solo las reservas del usuario logueado
        $reservas = Reserva::with(['paquete.destino', 'usuario'])
            ->where('usuario_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('reservas.index', compact('reservas'));
    }

    public function show($id)
    {
        $reserva = Reserva::with(['paquete.destino', 'usuario'])->findOrFail($id);
        return view('reservas.show', compact('reserva'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'paquete_id' => 'required|exists:paquetes,id',
            'cantidad_personas' => 'required|integer|min:1'
        ]);

        $paquete = Paquete::findOrFail($validated['paquete_id']);

        // Verificar disponibilidad
        if ($paquete->cupos_disponibles < $validated['cantidad_personas']) {
            return redirect()->back()
                ->with('error', 'No hay suficientes cupos disponibles.');
        }

        // Calcular total
        $total = $paquete->precio_base * $validated['cantidad_personas'];

        // Crear reserva con el usuario logueado
        $reserva = Reserva::create([
            'usuario_id' => auth()->id(),
            'paquete_id' => $paquete->id,
            'cantidad_personas' => $validated['cantidad_personas'],
            'total' => $total,
            'estado' => 'pendiente'
        ]);

        // Reducir cupos disponibles
        $paquete->cupos_disponibles -= $validated['cantidad_personas'];
        $paquete->save();

        // ⚠️ IMPORTANTE: Verificar si se debe generar alerta
        $this->alertaService->verificarYGenerarAlerta($paquete);

        return redirect()->route('reservas.show', $reserva)
            ->with('success', '¡Reserva creada exitosamente!');
    }

    public function destroy($id)
    {
        $reserva = Reserva::findOrFail($id);
        
        // Devolver cupos al paquete
        $paquete = $reserva->paquete;
        $paquete->cupos_disponibles += $reserva->cantidad_personas;
        $paquete->save();

        $reserva->delete();

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva cancelada y cupos devueltos.');
    }
}