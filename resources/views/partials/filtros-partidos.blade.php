<div class="card filter-card">
    <form method="GET" action="{{ $action ?? route('partidos.index') }}" class="filter-form" style="flex-wrap:wrap; gap:12px; align-items:flex-end;">
        <div>
            <label class="filter-label" for="equipo_id">Equipo</label>
            <select name="equipo_id" id="equipo_id" class="form-control">
                <option value="">Todos los equipos</option>
                @foreach (($equipos ?? collect()) as $equipo)
                    <option value="{{ $equipo->id }}" @selected((string) ($equipoId ?? '') === (string) $equipo->id)>
                        {{ $equipo->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="filter-label" for="fecha_desde">Desde</label>
            <input type="date" name="fecha_desde" id="fecha_desde" class="form-control" value="{{ $fechaDesde ?? '' }}">
        </div>
        <div>
            <label class="filter-label" for="fecha_hasta">Hasta</label>
            <input type="date" name="fecha_hasta" id="fecha_hasta" class="form-control" value="{{ $fechaHasta ?? '' }}">
        </div>
        <div>
            <label class="filter-label" for="estado">Estado</label>
            <select name="estado" id="estado" class="form-control">
                <option value="">Todos</option>
                @foreach (\App\Models\Partido::ESTADOS as $clave => $etiqueta)
                    <option value="{{ $clave }}" @selected(($estado ?? null) === $clave)>{{ $etiqueta }}</option>
                @endforeach
            </select>
        </div>
        <div style="display:flex; gap:8px;">
            <button type="submit" class="btn btn-primary btn-sm">Filtrar</button>
            <a href="{{ $clearUrl ?? route('partidos.index') }}" class="btn btn-secondary btn-sm">Limpiar</a>
        </div>
    </form>
</div>
