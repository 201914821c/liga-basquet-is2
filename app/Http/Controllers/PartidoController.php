<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePartidoRequest;
use App\Http\Requests\UpdateMarcadorRequest;
use App\Models\Equipo;
use App\Models\Partido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartidoController extends Controller
{
    public function index(Request $request): View
    {
        $estado = $request->query('estado');

        if (! array_key_exists((string) $estado, Partido::ESTADOS)) {
            $estado = null;
        }

        $equipoId = $request->integer('equipo_id') ?: null;
        $fechaDesde = $request->query('fecha_desde') ?: null;
        $fechaHasta = $request->query('fecha_hasta') ?: null;

        $partidos = Partido::query()
            ->with(['equipoLocal', 'equipoVisitante'])
            ->deEstado($estado)
            ->when($equipoId, fn ($query) => $query->where(function ($q) use ($equipoId) {
                $q->where('equipo_local_id', $equipoId)
                    ->orWhere('equipo_visitante_id', $equipoId);
            }))
            ->when($fechaDesde, fn ($query) => $query->whereDate('fecha', '>=', $fechaDesde))
            ->when($fechaHasta, fn ($query) => $query->whereDate('fecha', '<=', $fechaHasta))
            ->orderByDesc('fecha')
            ->orderByDesc('hora')
            ->get();

        $equipos = Equipo::orderBy('nombre')->get();

        return view('partidos.index', compact('partidos', 'estado', 'equipos', 'equipoId', 'fechaDesde', 'fechaHasta'));
    }

    public function create(): View|RedirectResponse
    {
        $equipos = Equipo::orderBy('nombre')->get();

        if ($equipos->count() < 2) {
            return redirect()
                ->route('partidos.index')
                ->with('error', 'Se necesitan al menos 2 equipos para programar un partido.');
        }

        return view('partidos.create', compact('equipos'));
    }

    public function store(StorePartidoRequest $request): RedirectResponse
    {
        Partido::create([
            ...$request->validated(),
            'puntos_local' => 0,
            'puntos_visitante' => 0,
            'estado' => 'programado',
        ]);

        return redirect()
            ->route('partidos.index')
            ->with('success', 'Partido programado con éxito.');
    }

    public function score(Partido $partido): View
    {
        $partido->load(['equipoLocal', 'equipoVisitante']);

        return view('partidos.score', compact('partido'));
    }

    public function updateScore(UpdateMarcadorRequest $request, Partido $partido): RedirectResponse
    {
        $partido->update($request->validated());

        return redirect()
            ->route('partidos.index')
            ->with('success', 'Resultado y estado del partido actualizados correctamente.');
    }

    public function destroy(Partido $partido): RedirectResponse
    {
        $partido->delete();

        return redirect()
            ->route('partidos.index')
            ->with('success', 'Partido eliminado exitosamente.');
    }
}
