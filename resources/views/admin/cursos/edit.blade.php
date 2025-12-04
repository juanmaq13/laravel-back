<!-- Modal para Editar Curso -->
<div class="modal fade" id="editCursoModal{{ $grado->id }}" tabindex="-1" aria-labelledby="editCursoModalLabel{{ $grado->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="editCursoModalLabel{{ $grado->id }}">Editar Curso</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.cursos.update', $grado->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre{{ $grado->id }}" class="form-label">Nombre del Curso *</label>
                        <input type="text" class="form-control" id="nombre{{ $grado->id }}" name="nombre" value="{{ $grado->nombre }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="nivel{{ $grado->id }}" class="form-label">Nivel *</label>
                        <select class="form-select" id="nivel{{ $grado->id }}" name="nivel" required>
                            <option value="Inicial" {{ $grado->nivel == 'Inicial' ? 'selected' : '' }}>Inicial</option>
                            <option value="Primaria" {{ $grado->nivel == 'Primaria' ? 'selected' : '' }}>Primaria</option>
                            <option value="Secundaria" {{ $grado->nivel == 'Secundaria' ? 'selected' : '' }}>Secundaria</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion{{ $grado->id }}" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion{{ $grado->id }}" name="descripcion" rows="2">{{ $grado->descripcion }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-dark">Actualizar Curso</button>
                </div>
            </form>
        </div>
    </div>
</div>
