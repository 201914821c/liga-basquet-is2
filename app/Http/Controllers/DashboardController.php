<?php

namespace App\Http\Controllers;

use App\Models\Partido;
use App\Services\StandingsService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(StandingsService $standings): View
    {
        return view('dashboard', [
            'tabla' => $standings->tabla(),
            'stats' => $standings->estadisticas(),
            'proximosPartidos' => Partido::query()
                ->with(['equipoLocal', 'equipoVisitante'])
                ->where('estado', 'programado')
                ->orderBy('fecha')
                ->orderBy('hora')
                ->get(),
            'partidosRecientes' => Partido::query()
                ->with(['equipoLocal', 'equipoVisitante'])
                ->orderByDesc('fecha')
                ->orderByDesc('hora')
                ->limit(5)
                ->get(),
            'proximosPartidos' => Partido::query()
                ->with(['equipoLocal', 'equipoVisitante'])
                ->where('estado', 'programado')
                ->orderBy('fecha')
                ->orderBy('hora')
                ->limit(5)
                ->get(),
        ]);
    }
}
