<!-- Modal para Crear Horario -->
<div class="modal" id="createHorarioModal">
    <div class="modal-content">
        <div class="modal-header" style="background: #1a1a1a; color: white;">
            <h3 class="modal-title" style="color: white; margin: 0;">Nuevo Horario</h3>
            <button type="button" class="modal-close" onclick="closeModal('createHorarioModal')" style="color: white;">&times;</button>
        </div>
        <form id="createHorarioForm" action="{{ route('admin.horarios.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label for="id_asignacion">Materia y Docente *</label>
                    <select name="id_asignacion" id="id_asignacion" required>
                        <option value="">Seleccionar...</option>
                        @foreach($asignaciones as $asignacion)
                            <option value="{{ $asignacion->id_asignacion }}">
                                {{ $asignacion->materia->nombre }} - {{ $asignacion->docente->nombreCompleto() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                    <div class="form-group">
                        <label for="dia_semana">Día de la Semana *</label>
                        <select name="dia_semana" id="dia_semana" required>
                            <option value="">Seleccionar día...</option>
                            <option value="1">Lunes</option>
                            <option value="2">Martes</option>
                            <option value="3">Miércoles</option>
                            <option value="4">Jueves</option>
                            <option value="5">Viernes</option>
                            <option value="6">Sábado</option>
                        </select>
                    </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label for="hora_inicio">Hora Inicio *</label>
                        <input type="time" name="hora_inicio" id="hora_inicio" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="hora_fin">Hora Fin *</label>
                        <input type="time" name="hora_fin" id="hora_fin" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('createHorarioModal')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar Horario</button>
            </div>
        </form>
    </div>
</div>
