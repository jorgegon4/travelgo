<?php

namespace App\Http\Controllers;

use App\Services\AlertaService;
use Illuminate\Http\Request;

class AlertaController extends Controller
{
    protected $alertaService;

    public function __construct(AlertaService $alertaService)
    {
        $this->alertaService = $alertaService;
    }

    public function index()
    {
        // Solo admin puede ver alertas
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('home')
                ->with('error', 'No tienes permisos para ver alertas.');
        }

        $alertas = $this->alertaService->obtenerAlertasActivas();

        return view('alertas.index', compact('alertas'));
    }

    public function marcarLeida($id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->back()
                ->with('error', 'No tienes permisos.');
        }

        $this->alertaService->marcarComoLeida($id);

        return redirect()->back()
            ->with('success', 'Alerta marcada como leída.');
    }
}
