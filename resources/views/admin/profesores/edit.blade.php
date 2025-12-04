<!-- Modal para Editar Profesor -->
<div class="modal fade" id="editDocenteModal{{ $docente->id }}" tabindex="-1" aria-labelledby="editDocenteModalLabel{{ $docente->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="editDocenteModalLabel{{ $docente->id }}">Editar Profesor</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.profesores.update', $docente->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="ci{{ $docente->id }}" class="form-label">Cédula de Identidad *</label>
                            <input type="text" class="form-control" id="ci{{ $docente->id }}" name="ci" value="{{ $docente->ci }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nombre{{ $docente->id }}" class="form-label">Nombre *</label>
                            <input type="text" class="form-control" id="nombre{{ $docente->id }}" name="nombre" value="{{ $docente->nombre }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="apellido_paterno{{ $docente->id }}" class="form-label">Apellido Paterno *</label>
                            <input type="text" class="form-control" id="apellido_paterno{{ $docente->id }}" name="apellido_paterno" value="{{ $docente->apellido_paterno }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="apellido_materno{{ $docente->id }}" class="form-label">Apellido Materno</label>
                            <input type="text" class="form-control" id="apellido_materno{{ $docente->id }}" name="apellido_materno" value="{{ $docente->apellido_materno }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="fecha_nacimiento{{ $docente->id }}" class="form-label">Fecha de Nacimiento *</label>
                            <input type="date" class="form-control" id="fecha_nacimiento{{ $docente->id }}" name="fecha_nacimiento" value="{{ $docente->fecha_nacimiento }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="genero{{ $docente->id }}" class="form-label">Género *</label>
                            <select class="form-select" id="genero{{ $docente->id }}" name="genero" required>
                                <option value="M" {{ $docente->genero == 'M' ? 'selected' : '' }}>Masculino</option>
                                <option value="F" {{ $docente->genero == 'F' ? 'selected' : '' }}>Femenino</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="telefono{{ $docente->id }}" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="telefono{{ $docente->id }}" name="telefono" value="{{ $docente->telefono }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email{{ $docente->id }}" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email{{ $docente->id }}" name="email" value="{{ $docente->email }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="direccion{{ $docente->id }}" class="form-label">Dirección</label>
                        <textarea class="form-control" id="direccion{{ $docente->id }}" name="direccion" rows="2">{{ $docente->direccion }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="especialidad{{ $docente->id }}" class="form-label">Especialidad</label>
                            <input type="text" class="form-control" id="especialidad{{ $docente->id }}" name="especialidad" value="{{ $docente->especialidad }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="fecha_contratacion{{ $docente->id }}" class="form-label">Fecha de Contratación *</label>
                            <input type="date" class="form-control" id="fecha_contratacion{{ $docente->id }}" name="fecha_contratacion" value="{{ $docente->fecha_contratacion }}" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-dark">Actualizar Profesor</button>
                </div>
            </form>
        </div>
    </div>
</div>
