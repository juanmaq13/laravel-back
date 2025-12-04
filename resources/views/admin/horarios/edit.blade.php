<!-- Modal para Editar Horario -->
<div class="modal" id="editHorarioModal">
    <div class="modal-content">
        <div class="modal-header" style="background: #1a1a1a; color: white;">
            <h3 class="modal-title" style="color: white; margin: 0;">Editar Horario</h3>
            <button type="button" class="modal-close" onclick="closeModal('editHorarioModal')" style="color: white;">&times;</button>
        </div>
        <form id="editHorarioForm" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" id="edit_horario_id" name="horario_id">
            <input type="hidden" id="edit_id_asignacion" name="id_asignacion">
            
            <div class="modal-body">
                <div class="form-group">
                    <label for="edit_dia_semana">Día de la Semana *</label>
                    <select name="dia_semana" id="edit_dia_semana" required>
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
                        <label for="edit_hora_inicio">Hora Inicio *</label>
                        <input type="time" name="hora_inicio" id="edit_hora_inicio" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_hora_fin">Hora Fin *</label>
                        <input type="time" name="hora_fin" id="edit_hora_fin" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editHorarioModal')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Actualizar Horario</button>
            </div>
        </form>
    </div>
</div>
