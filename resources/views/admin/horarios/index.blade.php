@extends('layouts.admin-layout')

@section('title', 'Horarios')
@section('page-title', 'Gestión de Horarios')

@section('content')
<!-- Filters -->
<div class="filters">
    <form method="GET" action="{{ route('admin.horarios') }}" id="filterForm" style="display: flex; gap: 15px; width: 100%; align-items: flex-end;">
        <div class="form-group" style="flex: 1;">
            <label>Curso</label>
            <select name="curso_id" id="cursoSelect" onchange="this.form.submit()" required>
                <option value="">Seleccionar curso</option>
                @foreach($cursos as $curso)
                    <option value="{{ $curso->id }}" {{ request('curso_id') == $curso->id ? 'selected' : '' }}>
                        {{ $curso->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        
        @if(request('curso_id'))
        <div class="form-group" style="flex: 1;">
            <label>Paralelo</label>
            <select name="paralelo_id" id="paraleloSelect" onchange="this.form.submit()" required>
                <option value="">Seleccionar paralelo</option>
                @foreach($paralelos as $paralelo)
                    <option value="{{ $paralelo->id }}" {{ request('paralelo_id') == $paralelo->id ? 'selected' : '' }}>
                        {{ $paralelo->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        @endif
        
        @if(request('paralelo_id'))
        <div class="form-group">
            <button type="button" class="btn btn-primary" onclick="openModal('createHorarioModal')">
                + Nuevo Horario
            </button>
        </div>
        <div class="form-group">
            <button type="submit" formaction="{{ route('admin.horarios.descargar') }}" class="btn btn-secondary">
                Descargar PDF
            </button>
        </div>
        @endif
    </form>
</div>

@if(request('paralelo_id'))
<div class="table-container">
    <div class="table-header">
        <h2>Horario de Clases</h2>
    </div>
    
    @if($horarios->isNotEmpty())
    <table>
        <thead>
            <tr>
                <th style="width: 120px;">Hora</th>
                <th>Lunes</th>
                <th>Martes</th>
                <th>Miércoles</th>
                <th>Jueves</th>
                <th>Viernes</th>
                <th>Sábado</th>
            </tr>
        </thead>
        <tbody>
            @php
                $horas = [
                    ['inicio' => '08:00', 'fin' => '09:00'],
                    ['inicio' => '09:00', 'fin' => '10:00'],
                    ['inicio' => '10:00', 'fin' => '11:00'],
                    ['inicio' => '11:00', 'fin' => '12:00'],
                    ['inicio' => '12:00', 'fin' => '13:00'],
                    ['inicio' => '14:00', 'fin' => '15:00'],
                    ['inicio' => '15:00', 'fin' => '16:00'],
                    ['inicio' => '16:00', 'fin' => '17:00'],
                ];
                $dias = [
                    1 => 'Lunes', 
                    2 => 'Martes', 
                    3 => 'Miércoles', 
                    4 => 'Jueves', 
                    5 => 'Viernes', 
                    6 => 'Sábado'
                ];
            @endphp
            
            @foreach($horas as $hora)
            <tr>
                <td><strong>{{ $hora['inicio'] }}-{{ $hora['fin'] }}</strong></td>
                @foreach($dias as $numDia => $nombreDia)
                    <td>
                        @php
                            $clase = $horarios->get($numDia)?->first(function($h) use ($hora) {
                                return \Carbon\Carbon::parse($h->hora_inicio)->format('H:i') == $hora['inicio'];
                            });
                        @endphp
                        
                        @if($clase)
                            <div style="padding: 8px 4px; background: #f8f9fa; border-radius: 4px; border-left: 3px solid #1a1a1a; position: relative; font-size: 12px;">
                                <div style="display: flex; align-items: start; gap: 4px;">
                                    <div style="flex: 1; min-width: 0;">
                                        <strong style="display: block; margin-bottom: 2px; line-height: 1.2;">{{ $clase->materia->nombre }}</strong>
                                        <small style="color: #666; display: block; font-size: 10px; line-height: 1.2;">{{ $clase->profesor->nombres }} {{ $clase->profesor->apellido_paterno }}</small>
                                    </div>
                                    <div style="display: flex; gap: 2px; flex-shrink: 0;">
                                        <button type="button" class="btn-icon" onclick="editHorario({{ $clase->id }})" title="Editar" style="padding: 2px;">
                                            <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/>
                                            </svg>
                                        </button>
                                        <button type="button" class="btn-icon btn-icon-danger" onclick="deleteHorario({{ $clase->id }})" title="Eliminar" style="padding: 2px;">
                                            <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                                                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                                                <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @else
                            <span style="color: #ccc; font-size: 12px;">-</span>
                        @endif
                    </td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div style="text-align: center; padding: 60px; color: #666;">
        <svg width="64" height="64" fill="currentColor" viewBox="0 0 16 16" style="opacity: 0.3; margin-bottom: 16px;">
            <path d="M11 6.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm-3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm-5 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1z"/>
            <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
        </svg>
        <p>No hay horarios configurados para este paralelo</p>
        <p style="font-size: 14px; color: #999;">Haz clic en "Nuevo Horario" para comenzar</p>
    </div>
    @endif
</div>
@else
<div class="table-container">
    <div style="text-align: center; padding: 60px; color: #666;">
        <svg width="64" height="64" fill="currentColor" viewBox="0 0 16 16" style="opacity: 0.3; margin-bottom: 16px;">
            <path d="M11 6.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm-3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm-5 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1z"/>
            <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
        </svg>
        <p>Seleccione un curso y paralelo para ver el horario</p>
    </div>
</div>
@endif

<!-- Include create and edit modals -->
@if(request('paralelo_id'))
    @include('admin.horarios.create')
    @include('admin.horarios.edit')
@endif

<style>
.btn-icon {
    background: none;
    border: none;
    padding: 4px;
    cursor: pointer;
    color: #666;
    border-radius: 4px;
    transition: all 0.2s;
}

.btn-icon:hover {
    background: #e9ecef;
    color: #1a1a1a;
}

.btn-icon-danger:hover {
    background: #fee;
    color: #dc3545;
}
</style>

<script>
function editHorario(id) {
    fetch(`/admin/horarios/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit_horario_id').value = data.id;
            document.getElementById('edit_asignacion_id').value = data.asignacion_id;
            document.getElementById('edit_dia_semana').value = data.dia_semana;
            
            // Manejar formato de hora (puede venir como string HH:mm:ss o HH:mm)
            let horaInicio = data.hora_inicio;
            if (typeof horaInicio === 'string' && horaInicio.length > 5) {
                horaInicio = horaInicio.substring(0, 5);
            }
            
            let horaFin = data.hora_fin;
            if (typeof horaFin === 'string' && horaFin.length > 5) {
                horaFin = horaFin.substring(0, 5);
            }
            
            document.getElementById('edit_hora_inicio').value = horaInicio;
            document.getElementById('edit_hora_fin').value = horaFin;
            
            openModal('editHorarioModal');
        })
        .catch(error => {
            console.error('[v0] Error loading horario:', error);
            alert('Error al cargar el horario');
        });
}

function deleteHorario(id) {
    if (!confirm('¿Está seguro de eliminar este horario?')) return;
    
    fetch(`/admin/horarios/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Error al eliminar el horario');
        }
    })
    .catch(error => {
        console.error('[v0] Error deleting horario:', error);
        alert('Error al eliminar el horario');
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const createForm = document.getElementById('createHorarioForm');
    const editForm = document.getElementById('editHorarioForm');
    
    if (createForm) {
        createForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error al crear el horario');
                }
            })
            .catch(error => {
                console.error('[v0] Error creating horario:', error);
                alert('Error al crear el horario');
            });
        });
    }
    
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const horarioId = document.getElementById('edit_horario_id').value;
            const formData = new FormData(this);
            
            fetch(`/admin/horarios/${horarioId}`, {
                method: 'PUT',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message || 'Error al actualizar el horario');
                }
            })
            .catch(error => {
                console.error('[v0] Error updating horario:', error);
                alert('Error al actualizar el horario');
            });
        });
    }
});
</script>
@endsection
