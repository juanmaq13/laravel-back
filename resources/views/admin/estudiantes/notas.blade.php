<div style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
    <h4>Estudiante: {{ $estudiante->nombre }} {{ $estudiante->apellido_paterno }}</h4>
</div>

@if(count($calificaciones) > 0)
    @foreach($calificaciones as $materia => $notas)
        <div style="margin-bottom: 30px;">
            <h4 style="margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #000;">{{ $materia }}</h4>
            <table>
                <thead>
                    <tr>
                        <th>Periodo</th>
                        <th>Tipo</th>
                        <th>Nota</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($notas as $nota)
                        <tr>
                            <td>{{ $nota['periodo']['nombre'] }}</td>
                            <td>{{ $nota['tipo_evaluacion'] }}</td>
                            <td><strong>{{ $nota['nota'] }}</strong></td>
                            <td>{{ $nota['fecha_evaluacion'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
@else
    <p style="text-align:center; padding:40px; color:#666;">No hay calificaciones registradas</p>
@endif
