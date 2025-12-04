<!-- Modal para Crear Curso -->
<div class="modal fade" id="createCursoModal" tabindex="-1" aria-labelledby="createCursoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="createCursoModalLabel">Nuevo Curso</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.cursos.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre del Curso *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ej: Primero de Primaria" required>
                    </div>
                    <div class="mb-3">
                        <label for="nivel" class="form-label">Nivel *</label>
                        <select class="form-select" id="nivel" name="nivel" required>
                            <option value="">Seleccionar...</option>
                            <option value="Inicial">Inicial</option>
                            <option value="Primaria">Primaria</option>
                            <option value="Secundaria">Secundaria</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-dark">Guardar Curso</button>
                </div>
            </form>
        </div>
    </div>
</div>
