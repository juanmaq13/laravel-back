<!-- Modal para Editar Paralelo -->
<div class="modal fade" id="editParaleloModal{{ $seccion->id }}" tabindex="-1" aria-labelledby="editParaleloModalLabel{{ $seccion->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="editParaleloModalLabel{{ $seccion->id }}">Editar Paralelo</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.paralelos.update', $seccion->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="grado_id{{ $seccion->id }}" class="form-label">Curso *</label>
                        <select class="form-select" id="grado_id{{ $seccion->id }}" name="grado_id" required>
                            @foreach($grados as $grado)
                                <option value="{{ $grado->id }}" {{ $seccion->grado_id == $grado->id ? 'selected' : '' }}>
                                    {{ $grado->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="nombre{{ $seccion->id }}" class="form-label">Nombre del Paralelo *</label>
                        <input type="text" class="form-control" id="nombre{{ $seccion->id }}" name="nombre" value="{{ $seccion->nombre }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="capacidad_maxima{{ $seccion->id }}" class="form-label">Capacidad Máxima *</label>
                        <input type="number" class="form-control" id="capacidad_maxima{{ $seccion->id }}" name="capacidad_maxima" value="{{ $seccion->capacidad_maxima }}" min="1" max="50" required>
                        <small class="text-muted">Número máximo de estudiantes permitidos</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-dark">Actualizar Paralelo</button>
                </div>
            </form>
        </div>
    </div>
</div>
