<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEquipoRequest;
use App\Http\Requests\UpdateEquipoRequest;
use App\Models\Equipo;
use App\Models\Partido;
use App\Services\StandingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EquipoController extends Controller
{
    public function index(): View
    {
        $equipos = Equipo::query()
            ->withCount('jugadores')
            ->orderBy('nombre')
            ->get();

        return view('equipos.index', compact('equipos'));
    }

    public function show(Equipo $equipo, StandingsService $standings): View
    {
        $equipo->load('jugadores');
        $stats = $standings->estadisticasEquipo($equipo->id);
        $ultimosPartidos = Partido::query()
            ->with(['equipoLocal', 'equipoVisitante'])
            ->where(function ($query) use ($equipo) {
                $query->where('equipo_local_id', $equipo->id)
                    ->orWhere('equipo_visitante_id', $equipo->id);
            })
            ->orderByDesc('fecha')
            ->orderByDesc('hora')
            ->limit(10)
            ->get();

        return view('equipos.show', compact('equipo', 'stats', 'ultimosPartidos'));
    }

    public function create(): View
    {
        return view('equipos.create');
    }

    public function store(StoreEquipoRequest $request): RedirectResponse
    {
        Equipo::create($request->validated());

        return redirect()
            ->route('equipos.index')
            ->with('success', 'Equipo registrado correctamente.');
    }

    public function edit(Equipo $equipo): View
    {
        return view('equipos.edit', compact('equipo'));
    }

    public function update(UpdateEquipoRequest $request, Equipo $equipo): RedirectResponse
    {
        $equipo->update($request->validated());

        return redirect()
            ->route('equipos.index')
            ->with('success', 'Equipo actualizado con éxito.');
    }

    public function destroy(Equipo $equipo): RedirectResponse
    {
        $equipo->delete();

        return redirect()
            ->route('equipos.index')
            ->with('success', 'Equipo y sus jugadores asociados eliminados correctamente.');
    }
}
