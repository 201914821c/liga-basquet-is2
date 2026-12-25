@extends('layouts.app')

@section('title', 'Ficha de jugador')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $jugador->nombre }}</h1>
            <p class="card-subtitle">Ficha del jugador</p>
        </div>
        <div style="display:flex; gap:8px;">
            @can('gestionar')
                <a href="{{ route('jugadores.edit', $jugador) }}" class="btn btn-secondary">Editar</a>
            @endcan
            <a href="{{ route('jugadores.index') }}" class="btn btn-primary">Volver</a>
        </div>
    </div>

    <div class="card">
        <div class="stats-grid">
            <div class="stat-card"><span class="label">Dorsal</span><span class="value">#{{ $jugador->numero }}</span></div>
            <div class="stat-card"><span class="label">Posición</span><span class="value" style="font-size:1.1rem">{{ $jugador->posicion }}</span></div>
            <div class="stat-card"><span class="label">Edad</span><span class="value">{{ $jugador->edad ?? '—' }}</span></div>
            <div class="stat-card"><span class="label">Altura</span><span class="value" style="font-size:1.2rem">{{ $jugador->altura ? number_format((float)$jugador->altura, 2).' m' : '—' }}</span></div>
        </div>

        <p><strong>Equipo:</strong> {{ $jugador->equipo->nombre }}</p>
        <p class="text-muted">Ciudad del equipo: {{ $jugador->equipo->ciudad }}</p>
    </div>
@endsection
