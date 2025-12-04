<!-- Modal para Editar Materia -->
<div class="modal fade" id="editMateriaModal{{ $materia->id }}" tabindex="-1" aria-labelledby="editMateriaModalLabel{{ $materia->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="editMateriaModalLabel{{ $materia->id }}">Editar Materia</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.materias.update', $materia->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre{{ $materia->id }}" class="form-label">Nombre de la Materia *</label>
                        <input type="text" class="form-control" id="nombre{{ $materia->id }}" name="nombre" value="{{ $materia->nombre }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion{{ $materia->id }}" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion{{ $materia->id }}" name="descripcion" rows="3">{{ $materia->descripcion }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-dark">Actualizar Materia</button>
                </div>
            </form>
        </div>
    </div>
</div>
