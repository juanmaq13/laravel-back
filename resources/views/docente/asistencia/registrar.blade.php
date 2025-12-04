@extends('docente.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Registro de Asistencia: {{ $asignacion->materia->nombre }}</h2>
        <a href="{{ route('docente.asistencia.index') }}" class="btn btn-secondary">Volver</a>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                {{ $asignacion->paralelo->curso->nombre }} - {{ $asignacion->paralelo->nombre }}
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('docente.asistencia.store', $asignacion->id) }}" method="POST">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="fecha" class="form-label">Fecha</label>
                        <input type="date" class="form-control" id="fecha" name="fecha" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Estudiante</th>
                                <th>Estado</th>
                                <th>Observación</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($estudiantes as $matricula)
                            <tr>
                                <td>
                                    {{ $matricula->estudiante->apellido_paterno }} {{ $matricula->estudiante->apellido_materno }} {{ $matricula->estudiante->nombres }}
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <input type="radio" class="btn-check" name="asistencia[{{ $matricula->id }}]" id="presente_{{ $matricula->id }}" value="presente" checked>
                                        <label class="btn btn-outline-success" for="presente_{{ $matricula->id }}">Presente</label>

                                        <input type="radio" class="btn-check" name="asistencia[{{ $matricula->id }}]" id="ausente_{{ $matricula->id }}" value="ausente">
                                        <label class="btn btn-outline-danger" for="ausente_{{ $matricula->id }}">Ausente</label>

                                        <input type="radio" class="btn-check" name="asistencia[{{ $matricula->id }}]" id="tardanza_{{ $matricula->id }}" value="tardanza">
                                        <label class="btn btn-outline-warning" for="tardanza_{{ $matricula->id }}">Tardanza</label>
                                        
                                        <input type="radio" class="btn-check" name="asistencia[{{ $matricula->id }}]" id="licencia_{{ $matricula->id }}" value="justificado">
                                        <label class="btn btn-outline-info" for="licencia_{{ $matricula->id_matricula }}">Licencia</label>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="observacion[{{ $matricula->id }}]" placeholder="Opcional">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Guardar Asistencia</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
