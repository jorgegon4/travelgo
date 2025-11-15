<?php

namespace App\Http\Controllers;

use App\Models\Paquete;
use App\Models\Destino;

class HomeController extends Controller
{
    public function index()
    {
        $paquetesDestacados = Paquete::with('destino')
            ->where('activo', true)
            ->where('cupos_disponibles', '>', 0)
            ->orderBy('fecha_inicio')
            ->limit(6)
            ->get();

        $destinosPopulares = Destino::where('activo', true)
            ->limit(4)
            ->get();

        return view('home', compact('paquetesDestacados', 'destinosPopulares'));
    }
}