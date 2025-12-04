@extends('docente.layouts.app')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Registro de Asistencia</h2>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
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
                                <a href="{{ route('docente.asistencia.show', $asignacion->id) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-list"></i> Ver Registro Asistencia
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">No tienes materias asignadas.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
