@extends('docente.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Panel Profesor')

@section('content')
<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>Bienvenido, {{ $profesor->nombres }}</h1>
            <p>Gestión académica del periodo actual</p>
        </div>
        <form action="{{ route('docente.upload.data') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-success btn-lg">
                <i class="fas fa-cloud-upload-alt"></i> Subir Asistencia y Notas
            </button>
        </form>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Materias Asignadas</h3>
        <div class="number">{{ $asignaciones->count() }}</div>
    </div>
    <div class="stat-card">
        <h3>Estudiantes Total</h3>
        <div class="number">
            {{ $asignaciones->sum(function($asig) { return $asig->paralelo->inscripciones->where('estado', 1)->count(); }) }}
        </div>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <h2>Mis Materias Asignadas</h2>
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
                    <div class="actions">
                        <a href="{{ route('docente.notas.show', $asignacion->id) }}" class="btn btn-primary">
                            <i class="fas fa-star"></i> Notas
                        </a>
                        <a href="{{ route('docente.asistencia.show', $asignacion->id) }}" class="btn btn-secondary">
                            <i class="fas fa-calendar-check"></i> Asistencia
                        </a>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 40px; color: #666;">
                    No tienes materias asignadas para este periodo académico.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
