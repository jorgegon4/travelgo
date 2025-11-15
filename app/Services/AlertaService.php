<?php

namespace App\Services;

use App\Models\Paquete;
use App\Models\Alerta;
use Illuminate\Support\Facades\Log;

class AlertaService
{
    /**
     * Verifica si un paquete necesita una alerta y la crea
     */
    public function verificarYGenerarAlerta(Paquete $paquete)
    {
        // Solo genera alerta si está en nivel crítico
        if (!$paquete->esCritico()) {
            return null;
        }

        // Evitar duplicados: si ya existe una alerta activa (no leída), no crear otra
        $alertaExistente = Alerta::where('paquete_id', $paquete->id)
            ->where('tipo', 'cupo_critico')
            ->where('leida', false)
            ->first();

        if ($alertaExistente) {
            return $alertaExistente;
        }

        // Crear nueva alerta
        $alerta = Alerta::create([
            'paquete_id' => $paquete->id,
            'tipo' => 'cupo_critico',
            'mensaje' => "¡ALERTA! El paquete '{$paquete->titulo}' tiene solo {$paquete->cupos_disponibles} cupos disponibles (mínimo: {$paquete->cupos_minimos_alerta})",
            'leida' => false,
            'fecha_generada' => now()
        ]);

        Log::warning("⚠️ Alerta generada para paquete ID {$paquete->id}: {$alerta->mensaje}");

        return $alerta;
    }

    /**
     * Obtiene todas las alertas activas (no leídas)
     */
    public function obtenerAlertasActivas()
    {
        return Alerta::with('paquete.destino')
            ->noLeidas()
            ->orderBy('fecha_generada', 'desc')
            ->get();
    }

    /**
     * Marca una alerta como leída
     */
    public function marcarComoLeida($alertaId)
    {
        $alerta = Alerta::findOrFail($alertaId);
        $alerta->update(['leida' => true]);
        
        return $alerta;
    }
}