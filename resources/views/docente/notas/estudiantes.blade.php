@extends('docente.layouts.app')

@section('title', 'Estudiantes - ' . $asignacion->materia->nombre)
@section('page-title', 'Notas: ' . $asignacion->materia->nombre)

@section('content')
<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>{{ $asignacion->paralelo->curso->nombre }} "{{ $asignacion->paralelo->nombre }}"</h1>
            <p>Listado de estudiantes</p>
        </div>
        <a href="{{ route('docente.notas.index') }}" class="btn btn-secondary">Volver</a>
    </div>
</div>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Apellidos y Nombres</th>
                <th>Código</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($estudiantes as $index => $matricula)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $matricula->estudiante->apellido_paterno }} {{ $matricula->estudiante->apellido_materno }} {{ $matricula->estudiante->nombres }}</td>
                <td>{{ $matricula->estudiante->codigo_estudiante }}</td>
                <td><span class="badge badge-success">Matriculado</span></td>
                <td>
                    <div class="actions">
                        <a href="{{ route('docente.notas.registrar', [$asignacion->id, $matricula->id]) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Calificar
                        </a>
                        <a href="{{ route('docente.notas.descargar', [$asignacion->id, $matricula->id]) }}" class="btn btn-secondary" target="_blank">
                            <i class="fas fa-download"></i> Boletín
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 40px; color: #666;">
                    No hay estudiantes matriculados en esta sección.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
