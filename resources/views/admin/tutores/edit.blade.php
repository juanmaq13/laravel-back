<!-- Modal para Editar Tutor -->
<div class="modal fade" id="editTutorModal{{ $tutor->id }}" tabindex="-1" aria-labelledby="editTutorModalLabel{{ $tutor->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="editTutorModalLabel{{ $tutor->id }}">Editar Tutor</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.tutores.update', $tutor->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="ci{{ $tutor->id }}" class="form-label">Cédula de Identidad *</label>
                            <input type="text" class="form-control" id="ci{{ $tutor->id }}" name="ci" value="{{ $tutor->ci }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="nombre{{ $tutor->id }}" class="form-label">Nombre *</label>
                            <input type="text" class="form-control" id="nombre{{ $tutor->id }}" name="nombre" value="{{ $tutor->nombre }}" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="apellido_paterno{{ $tutor->id }}" class="form-label">Apellido Paterno *</label>
                            <input type="text" class="form-control" id="apellido_paterno{{ $tutor->id }}" name="apellido_paterno" value="{{ $tutor->apellido_paterno }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="apellido_materno{{ $tutor->id }}" class="form-label">Apellido Materno</label>
                            <input type="text" class="form-control" id="apellido_materno{{ $tutor->id }}" name="apellido_materno" value="{{ $tutor->apellido_materno }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="telefono{{ $tutor->id }}" class="form-label">Teléfono *</label>
                            <input type="text" class="form-control" id="telefono{{ $tutor->id }}" name="telefono" value="{{ $tutor->telefono }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email{{ $tutor->id }}" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email{{ $tutor->id }}" name="email" value="{{ $tutor->email }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="direccion{{ $tutor->id }}" class="form-label">Dirección</label>
                        <textarea class="form-control" id="direccion{{ $tutor->id }}" name="direccion" rows="2">{{ $tutor->direccion }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="relacion{{ $tutor->id }}" class="form-label">Relación con el Estudiante *</label>
                        <select class="form-select" id="relacion{{ $tutor->id }}" name="relacion" required>
                            <option value="Padre" {{ $tutor->relacion == 'Padre' ? 'selected' : '' }}>Padre</option>
                            <option value="Madre" {{ $tutor->relacion == 'Madre' ? 'selected' : '' }}>Madre</option>
                            <option value="Tutor Legal" {{ $tutor->relacion == 'Tutor Legal' ? 'selected' : '' }}>Tutor Legal</option>
                            <option value="Abuelo/a" {{ $tutor->relacion == 'Abuelo/a' ? 'selected' : '' }}>Abuelo/a</option>
                            <option value="Tío/a" {{ $tutor->relacion == 'Tío/a' ? 'selected' : '' }}>Tío/a</option>
                            <option value="Otro" {{ $tutor->relacion == 'Otro' ? 'selected' : '' }}>Otro</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-dark">Actualizar Tutor</button>
                </div>
            </form>
        </div>
    </div>
</div>
