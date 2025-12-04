<!DOCTYPE html>
<html>
<head>
    <title>Boletín de Calificaciones</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .info-box {
            margin-bottom: 20px;
            width: 100%;
        }
        .info-row {
            margin-bottom: 5px;
        }
        .label {
            font-weight: bold;
            display: inline-block;
            width: 120px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
        }
        th {
            background-color: #f0f0f0;
        }
        .dimension-header {
            background-color: #e0e0e0;
            font-weight: bold;
        }
        .total-row {
            font-weight: bold;
            background-color: #f8f8f8;
        }
        .no-print {
            text-align: center;
            margin: 20px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" style="padding: 10px 20px; background: #000; color: white; border: none; cursor: pointer; border-radius: 5px;">
            Imprimir / Guardar como PDF
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #666; color: white; border: none; cursor: pointer; border-radius: 5px; margin-left: 10px;">
            Cerrar
        </button>
    </div>

    <div class="header">
        <h2>COLEGIO SAN SIMÓN DE AYACUCHO</h2>
        <h3>BOLETÍN DE CALIFICACIONES</h3>
        <p>Gestión Académica {{ date('Y') }}</p>
    </div>

    <div class="info-box">
        <div class="info-row">
            <span class="label">Estudiante:</span>
            {{ $inscripcion->estudiante->apellido_paterno }} {{ $inscripcion->estudiante->apellido_materno }} {{ $inscripcion->estudiante->nombres }}
        </div>
        <div class="info-row">
            <span class="label">Código RUDE:</span>
            {{ $inscripcion->estudiante->codigo_estudiante }}
        </div>
        <div class="info-row">
            <span class="label">Curso:</span>
            {{ $asignacion->paralelo->curso->nombre }} "{{ $asignacion->paralelo->nombre }}"
        </div>
        <div class="info-row">
            <span class="label">Materia:</span>
            {{ $asignacion->materia->nombre }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th rowspan="2">Periodo</th>
                <th colspan="4">Dimensiones</th>
                <th rowspan="2">Nota Final</th>
                <th rowspan="2">Observaciones</th>
            </tr>
            <tr>
                <th>SER (10)</th>
                <th>SABER (35)</th>
                <th>HACER (35)</th>
                <th>DECIDIR (10)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($periodos as $periodo)
                @php
                    $notas = $calificaciones[$periodo->id] ?? collect();
                    $ser = $notas->where('tipo_evaluacion', 'SER')->first()->nota ?? 0;
                    $saber = $notas->where('tipo_evaluacion', 'SABER')->first()->nota ?? 0;
                    $hacer = $notas->where('tipo_evaluacion', 'HACER')->first()->nota ?? 0;
                    $decidir = $notas->where('tipo_evaluacion', 'DECIDIR')->first()->nota ?? 0;
                    $total = $ser + $saber + $hacer + $decidir;
                @endphp
                <tr>
                    <td>{{ $periodo->nombre }}</td>
                    <td>{{ $ser }}</td>
                    <td>{{ $saber }}</td>
                    <td>{{ $hacer }}</td>
                    <td>{{ $decidir }}</td>
                    <td style="font-weight: bold;">{{ $total }}</td>
                    <td>
                        @if($total >= 51)
                            Aprobado
                        @else
                            Reprobado
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 50px; text-align: center;">
        <p>_________________________________</p>
        <p>Firma del Docente</p>
        <p>{{ $profesor->nombres }} {{ $profesor->apellido_paterno }} {{ $profesor->apellido_materno }}</p>
    </div>
</body>
</html>
