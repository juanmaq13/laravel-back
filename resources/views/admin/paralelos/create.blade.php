<!-- Modal para Crear Paralelo -->
<div class="modal fade" id="createParaleloModal" tabindex="-1" aria-labelledby="createParaleloModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="createParaleloModalLabel">Nuevo Paralelo</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.paralelos.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="grado_id" class="form-label">Curso *</label>
                        <select class="form-select" id="grado_id" name="grado_id" required>
                            <option value="">Seleccionar curso...</option>
                            @foreach($grados as $grado)
                                <option value="{{ $grado->id }}">{{ $grado->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre del Paralelo *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ej: A, B, C" required>
                    </div>
                    <div class="mb-3">
                        <label for="capacidad_maxima" class="form-label">Capacidad Máxima *</label>
                        <input type="number" class="form-control" id="capacidad_maxima" name="capacidad_maxima" value="30" min="1" max="50" required>
                        <small class="text-muted">Número máximo de estudiantes permitidos</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-dark">Guardar Paralelo</button>
                </div>
            </form>
        </div>
    </div>
</div>
