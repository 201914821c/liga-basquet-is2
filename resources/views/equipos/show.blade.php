@extends('layouts.app')

@section('title', 'Ficha de equipo')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $equipo->nombre }}</h1>
            <p class="card-subtitle">{{ $equipo->ciudad }}{{ $equipo->entrenador ? ' · Entrenador: '.$equipo->entrenador : '' }}</p>
        </div>
        <div style="display:flex; gap:8px;">
            @can('gestionar')
                <a href="{{ route('equipos.edit', $equipo) }}" class="btn btn-secondary">Editar</a>
            @endcan
            <a href="{{ route('equipos.index') }}" class="btn btn-primary">Volver</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card"><span class="label">PJ</span><span class="value">{{ $stats['pj'] }}</span></div>
        <div class="stat-card"><span class="label">PG</span><span class="value">{{ $stats['pg'] }}</span></div>
        <div class="stat-card"><span class="label">PP</span><span class="value">{{ $stats['pp'] }}</span></div>
        <div class="stat-card"><span class="label">PF</span><span class="value">{{ $stats['pf'] }}</span></div>
        <div class="stat-card"><span class="label">PC</span><span class="value">{{ $stats['pc'] }}</span></div>
        <div class="stat-card"><span class="label">DIF</span><span class="value">{{ $stats['dif'] }}</span></div>
        <div class="stat-card"><span class="label">Puntos</span><span class="value">{{ $stats['puntos'] }}</span></div>
    </div>

    <div class="card">
        <h2 class="card-title">Jugadores</h2>
        <div class="table-responsive">
            <table>
                <thead><tr><th>#</th><th>Nombre</th><th>Posición</th></tr></thead>
                <tbody>
                    @forelse ($equipo->jugadores as $jugador)
                        <tr>
                            <td>{{ $jugador->numero ?? '-' }}</td>
                            <td>{{ $jugador->nombre }}</td>
                            <td>{{ $jugador->posicion ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="empty-state">No hay jugadores registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Historial de partidos</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr><th>Fecha</th><th class="text-right">Local</th><th class="text-center">Marcador</th><th>Visitante</th><th>Estado</th></tr>
                </thead>
                <tbody>
                    @forelse ($ultimosPartidos as $partido)
                        <tr>
                            <td>{{ $partido->fecha->format('d/m/Y') }}<br><span class="text-muted">{{ $partido->hora_corta }} hrs</span></td>
                            <td class="text-right">{{ $partido->equipoLocal->nombre }}</td>
                            <td class="text-center score">{{ $partido->puntos_local }} - {{ $partido->puntos_visitante }}</td>
                            <td>{{ $partido->equipoVisitante->nombre }}</td>
                            <td><span class="badge badge-{{ $partido->estado }}">{{ $partido->estado_etiqueta }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-state">Este equipo aún no tiene partidos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
