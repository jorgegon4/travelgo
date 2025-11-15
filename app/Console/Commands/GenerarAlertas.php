<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Paquete;
use App\Services\AlertaService;

class GenerarAlertas extends Command
{
    protected $signature = 'alertas:generar';
    protected $description = 'Genera alertas para todos los paquetes con cupos críticos';

    protected $alertaService;

    public function __construct(AlertaService $alertaService)
    {
        parent::__construct();
        $this->alertaService = $alertaService;
    }

    public function handle()
    {
        $this->info('🔍 Buscando paquetes con cupos críticos...');

        $paquetes = Paquete::where('activo', true)
            ->where('cupos_disponibles', '>', 0)
            ->get();

        $alertasGeneradas = 0;

        foreach ($paquetes as $paquete) {
            if ($paquete->esCritico()) {
                $alerta = $this->alertaService->verificarYGenerarAlerta($paquete);
                
                if ($alerta && $alerta->wasRecentlyCreated) {
                    $alertasGeneradas++;
                    $this->warn("⚠️  Alerta generada: {$paquete->titulo} ({$paquete->cupos_disponibles} cupos)");
                }
            }
        }

        if ($alertasGeneradas > 0) {
            $this->info("✅ Se generaron {$alertasGeneradas} nuevas alertas");
        } else {
            $this->info("✅ No hay nuevos paquetes críticos o las alertas ya existen");
        }

        return 0;
    }
}