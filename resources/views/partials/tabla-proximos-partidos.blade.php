<div class="table-responsive">
    <table>
        <thead>
            <tr>
                <th>Fecha y hora</th>
                <th class="text-right">Local</th>
                <th class="text-center">vs</th>
                <th>Visitante</th>
                <th>Lugar</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ( as )
                <tr>
                    <td>
                        <strong>{{ ->fecha->format('d/m/Y') }}</strong><br>
                        <span class="text-muted">{{ ->hora_corta }} hrs</span>
                    </td>
                    <td class="text-right">{{ ->equipoLocal->nombre }}</td>
                    <td class="text-center text-muted">vs</td>
                    <td>{{ ->equipoVisitante->nombre }}</td>
                    <td>{{ ->lugar }}</td>
                    <td>
                        <span class="badge badge-{{ ->estado }}">
                            {{ ->estado_etiqueta }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-state">
                        No hay próximos partidos programados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
