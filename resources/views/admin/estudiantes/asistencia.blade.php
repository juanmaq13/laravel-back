<div style="background:#f9f9f9; padding:20px; border-radius:8px; margin-bottom:20px;">
    <h4>Estudiante: {{ $estudiante->nombre }} {{ $estudiante->apellido_paterno }}</h4>
</div>

<table>
    <thead>
        <tr>
            <th>Fecha</th>
            <th>Materia</th>
            <th>Estado</th>
            <th>Observaciones</th>
        </tr>
    </thead>
    <tbody>
        @if(count($asistencias) > 0)
            @foreach($asistencias as $a)
                @php
                    $badge = $a['estado'] == 'presente' ? 'badge-success' : ($a['estado'] == 'ausente' ? 'badge-danger' : 'badge-warning');
                @endphp
                <tr>
                    <td>{{ $a['fecha'] }}</td>
                    <td>{{ $a['materia']['nombre'] }}</td>
                    <td><span class="badge {{ $badge }}">{{ $a['estado'] }}</span></td>
                    <td>{{ $a['observaciones'] ?? '-' }}</td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="4" style="text-align:center; padding:40px; color:#666;">No hay registros de asistencia</td>
            </tr>
        @endif
    </tbody>
</table>
