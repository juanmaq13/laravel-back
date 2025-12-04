@extends('docente.layouts.app')

@section('title', 'Gestión de Notas')
@section('page-title', 'Gestión de Notas')

@section('content')
<div class="table-container">
    <div class="table-header">
        <h2>Seleccione una Materia</h2>
    </div>
    <table>
        <thead>
            <tr>
                <th>Materia</th>
                <th>Curso</th>
                <th>Paralelo</th>
                <th>Estudiantes</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($asignaciones as $asignacion)
            <tr>
                <td>{{ $asignacion->materia->nombre }}</td>
                <td>{{ $asignacion->paralelo->curso->nombre }}</td>
                <td>{{ $asignacion->paralelo->nombre }}</td>
                <td>{{ $asignacion->paralelo->inscripciones->where('estado', 1)->count() }}</td>
                <td>
                    <a href="{{ route('docente.notas.show', $asignacion->id) }}" class="btn btn-primary">
                        Gestionar Notas
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 40px; color: #666;">
                    No tienes materias asignadas.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
