@extends('layouts.admin-layout')

@section('title', 'Tutores')
@section('page-title', 'Gestión de Tutores')

@section('content')
<div class="table-container">
    <div class="table-header">
        <h2>Lista de Tutores</h2>
        <button 
  style="
    background-color: #333;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    margin-left: 8px;
    transition: background-color 0.3s;"
  onclick="openModal('createModal')"
>
  <i class='fas fa-plus'></i> Nuevo Tutor
</button>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Nombre Completo</th>
                <th>CI</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Parentesco</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tutores as $tutor)
            <tr>
                <td>{{ $tutor->nombres }} {{ $tutor->apellido_paterno }} {{ $tutor->apellido_materno }}</td>
                <td>{{ $tutor->ci }}</td>
                <td>{{ $tutor->telefono }}</td>
                <td>{{ $tutor->email ?? 'N/A' }}</td>
                <td>{{ ucfirst($tutor->parentesco) }}</td>
                <td>
                    <div class="actions">
                        <button class="btn btn-secondary" onclick="showEstudiantes({{ $tutor->id }})">Ver Estudiantes</button>
                        <button class="btn btn-warning" onclick="editTutor({{ $tutor->id }})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form action="{{ route('admin.tutores.destroy', $tutor->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('¿Eliminar este tutor?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 40px; color: #666;">
                    No hay tutores registrados
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div style="padding: 20px;">
        {{ $tutores->links() }}
    </div>
</div>

<!-- Create Modal -->
<div id="createModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Nuevo Tutor</h3>
            <button class="modal-close" onclick="closeModal('createModal')">&times;</button>
        </div>
        <form action="{{ route('admin.tutores.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nombres</label>
                        <input type="text" name="nombres" required>
                    </div>
                    <div class="form-group">
                        <label>Apellido Paterno</label>
                        <input type="text" name="apellido_paterno" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Apellido Materno</label>
                        <input type="text" name="apellido_materno" required>
                    </div>
                    <div class="form-group">
                        <label>CI</label>
                        <input type="text" name="ci" required maxlength="15">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Parentesco</label>
                    <select name="parentesco" required>
                        <option value="">Seleccionar</option>
                        <option value="padre">Padre</option>
                        <option value="madre">Madre</option>
                        <option value="abuelo">Abuelo</option>
                        <option value="abuela">Abuela</option>
                        <option value="tio">Tío</option>
                        <option value="tia">Tía</option>
                        <option value="hermano">Hermano</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Ocupación</label>
                    <input type="text" name="ocupacion">
                </div>
                
                <div class="form-group">
                    <label>Dirección</label>
                    <textarea name="direccion" rows="2"></textarea>
                </div>
                
                <div class="form-group">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" name="es_apoderado" value="1" style="margin-right: 10px;">
                        Es apoderado
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('createModal')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Editar Tutor</h3>
            <button class="modal-close" onclick="closeModal('editModal')">&times;</button>
        </div>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body" id="editFormContent"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Actualizar</button>
            </div>
        </form>
    </div>
</div>

<!-- Estudiantes Modal -->
<div id="estudiantesModal" class="modal">
    <div class="modal-content" style="max-width: 800px;">
        <div class="modal-header">
            <h3>Estudiantes del Tutor</h3>
            <button class="modal-close" onclick="closeModal('estudiantesModal')">&times;</button>
        </div>
        <div class="modal-body" id="estudiantesContent"></div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* Estilos para los modales */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    overflow: auto;
}

.modal-content {
    background-color: #fefefe;
    margin: 5% auto;
    padding: 0;
    border-radius: 8px;
    width: 600px;
    max-width: 90%;
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    animation: modalSlideIn 0.3s ease-out;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modal-header {
    padding: 20px;
    border-bottom: 1px solid #e5e5e5;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #f8f9fa;
    border-radius: 8px 8px 0 0;
}

.modal-header h3 {
    margin: 0;
    color: #333;
    font-size: 1.5rem;
}

.modal-close {
    background: none;
    border: none;
    font-size: 28px;
    cursor: pointer;
    color: #666;
    line-height: 1;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-close:hover {
    color: #000;
    background-color: #e9ecef;
    border-radius: 4px;
}

.modal-body {
    padding: 25px 20px;
    max-height: 70vh;
    overflow-y: auto;
}

.modal-footer {
    padding: 20px;
    border-top: 1px solid #e5e5e5;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    background-color: #f8f9fa;
    border-radius: 0 0 8px 8px;
}

/* Estilos para formularios */
.form-row {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
}

.form-row .form-group {
    flex: 1;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
    font-size: 14px;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    box-sizing: border-box;
    transition: all 0.3s ease;
    background-color: #fff;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #007bff;
    box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
}

.form-group textarea {
    resize: vertical;
    min-height: 80px;
}

.form-group input[type="checkbox"] {
    width: auto;
    margin-right: 10px;
}

/* Estilos para botones */
.btn {
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    transition: all 0.3s ease;
    min-height: 36px;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.btn-primary {
    background-color: #007bff;
    color: white;
}

.btn-primary:hover {
    background-color: #0056b3;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background-color: #545b62;
}

.btn-warning {
    background-color: #ffc107;
    color: #212529;
}

.btn-warning:hover {
    background-color: #e0a800;
}

.btn-danger {
    background-color: #dc3545;
    color: white;
}

.btn-danger:hover {
    background-color: #c82333;
}

.btn-success {
    background-color: #28a745;
    color: white;
}

.btn-success:hover {
    background-color: #218838;
}

/* Estilos para badges */
.badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}

.badge-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.badge-danger {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f1b0b7;
}

.badge-warning {
    background-color: #fff3cd;
    color: #856404;
    border: 1px solid #ffeaa7;
}

/* Estilos para la tabla */
.table-container {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    overflow: hidden;
    margin-bottom: 20px;
}

.table-header {
    padding: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #e9ecef;
    background-color: #f8f9fa;
}

.table-header h2 {
    margin: 0;
    color: #333;
    font-size: 1.75rem;
}

table {
    width: 100%;
    border-collapse: collapse;
    background-color: white;
}

th, td {
    padding: 15px 20px;
    text-align: left;
    border-bottom: 1px solid #e9ecef;
}

th {
    background-color: #f8f9fa;
    font-weight: 600;
    color: #495057;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

tbody tr {
    transition: background-color 0.3s ease;
}

tbody tr:hover {
    background-color: #f8f9fa;
}

.actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.actions form {
    margin: 0;
}

/* Responsive */
@media (max-width: 768px) {
    .modal-content {
        width: 95%;
        margin: 10% auto;
    }
    
    .form-row {
        flex-direction: column;
        gap: 0;
    }
    
    .table-header {
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }
    
    .actions {
        flex-direction: column;
    }
    
    .actions .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endpush

@push('scripts')
<script>
// Funciones para abrir/cerrar modales
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Cerrar modal al hacer clic fuera del contenido
window.onclick = function(event) {
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        if (event.target === modal) {
            closeModal(modal.id);
        }
    });
}

// Cerrar modal con tecla ESC
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            if (modal.style.display === 'block') {
                closeModal(modal.id);
            }
        });
    }
});

function editTutor(id) {
    console.log('Editando tutor ID:', id);
    
    // Mostrar loading
    document.getElementById('editFormContent').innerHTML = `
        <div style="text-align: center; padding: 40px;">
            <div style="color: #666; font-size: 16px;">Cargando datos del tutor...</div>
        </div>
    `;
    openModal('editModal');
    
    fetch(`/admin/tutores/${id}/edit`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Error al cargar los datos del tutor');
            }
            return response.json();
        })
        .then(data => {
            console.log('Datos recibidos:', data);
            
            document.getElementById('editForm').action = `/admin/tutores/${id}`;
            document.getElementById('editFormContent').innerHTML = `
                <div class="form-row">
                    <div class="form-group">
                        <label>Nombres</label>
                        <input type="text" name="nombres" value="${data.nombres || ''}" required>
                    </div>
                    <div class="form-group">
                        <label>Apellido Paterno</label>
                        <input type="text" name="apellido_paterno" value="${data.apellido_paterno || ''}" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Apellido Materno</label>
                        <input type="text" name="apellido_materno" value="${data.apellido_materno || ''}" required>
                    </div>
                    <div class="form-group">
                        <label>CI</label>
                        <input type="text" name="ci" value="${data.ci || ''}" required maxlength="15">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="text" name="telefono" value="${data.telefono || ''}" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="${data.email || ''}">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Parentesco</label>
                    <select name="parentesco" required>
                        <option value="padre" ${data.parentesco == 'padre' ? 'selected' : ''}>Padre</option>
                        <option value="madre" ${data.parentesco == 'madre' ? 'selected' : ''}>Madre</option>
                        <option value="abuelo" ${data.parentesco == 'abuelo' ? 'selected' : ''}>Abuelo</option>
                        <option value="abuela" ${data.parentesco == 'abuela' ? 'selected' : ''}>Abuela</option>
                        <option value="tio" ${data.parentesco == 'tio' ? 'selected' : ''}>Tío</option>
                        <option value="tia" ${data.parentesco == 'tia' ? 'selected' : ''}>Tía</option>
                        <option value="hermano" ${data.parentesco == 'hermano' ? 'selected' : ''}>Hermano</option>
                        <option value="otro" ${data.parentesco == 'otro' ? 'selected' : ''}>Otro</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Ocupación</label>
                    <input type="text" name="ocupacion" value="${data.ocupacion || ''}">
                </div>
                
                <div class="form-group">
                    <label>Dirección</label>
                    <textarea name="direccion" rows="2">${data.direccion || ''}</textarea>
                </div>
                
                <div class="form-group">
                    <label style="display: flex; align-items: center; cursor: pointer;">
                        <input type="checkbox" name="es_apoderado" value="1" ${data.es_apoderado ? 'checked' : ''} style="margin-right: 10px;">
                        Es apoderado
                    </label>
                </div>
            `;
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('editFormContent').innerHTML = `
                <div style="text-align: center; padding: 40px; color: #dc3545;">
                    <div style="font-size: 18px; margin-bottom: 10px;"> Error</div>
                    <div>${error.message}</div>
                    <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')" style="margin-top: 15px;">
                        Cerrar
                    </button>
                </div>
            `;
        });
}

function showEstudiantes(tutorId) {
    console.log('Mostrando estudiantes del tutor ID:', tutorId);
    
    // Mostrar loading
    document.getElementById('estudiantesContent').innerHTML = `
        <div style="text-align: center; padding: 40px;">
            <div style="color: #666; font-size: 16px;">Cargando estudiantes...</div>
        </div>
    `;
    openModal('estudiantesModal');
    
    fetch(`/admin/tutores/${tutorId}/estudiantes`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Error al cargar los estudiantes del tutor');
            }
            return response.json();
        })
        .then(data => {
            console.log('Datos recibidos:', data);
            
            let html = `
                <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                    <h4>Tutor: ${data.tutor.nombres} ${data.tutor.apellido_paterno}</h4>
                    <p style="margin: 5px 0 0; color: #666;">Parentesco: ${data.tutor.parentesco}</p>
                </div>
                
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th style="padding: 12px; border: 1px solid #e5e5e5; background: #f8f9fa;">Estudiante</th>
                            <th style="padding: 12px; border: 1px solid #e5e5e5; background: #f8f9fa;">CI</th>
                            <th style="padding: 12px; border: 1px solid #e5e5e5; background: #f8f9fa;">Curso/Paralelo</th>
                            <th style="padding: 12px; border: 1px solid #e5e5e5; background: #f8f9fa;">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            
            if (data.estudiantes && data.estudiantes.length > 0) {
                data.estudiantes.forEach(est => {
                    const inscripcion = est.inscripcion_actual;
                    const cursoParalelo = inscripcion && inscripcion.paralelo && inscripcion.paralelo.curso 
                        ? `${inscripcion.paralelo.curso.nombre} - ${inscripcion.paralelo.nombre}`
                        : '<span class="badge badge-warning">No inscrito</span>';
                    
                    const estadoBadge = est.estado ? 'badge-success' : 'badge-danger';
                    const estadoTexto = est.estado ? 'Activo' : 'Inactivo';
                    
                    html += `
                        <tr>
                            <td style="padding: 12px; border: 1px solid #e5e5e5;">${est.nombres} ${est.apellido_paterno}</td>
                            <td style="padding: 12px; border: 1px solid #e5e5e5;">${est.ci || 'N/A'}</td>
                            <td style="padding: 12px; border: 1px solid #e5e5e5;">${cursoParalelo}</td>
                            <td style="padding: 12px; border: 1px solid #e5e5e5;">
                                <span class="badge ${estadoBadge}">${estadoTexto}</span>
                            </td>
                        </tr>
                    `;
                });
            } else {
                html += `
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 40px; color: #666;">
                            No tiene estudiantes asociados
                        </td>
                    </tr>
                `;
            }
            
            html += '</tbody></table>';
            
            document.getElementById('estudiantesContent').innerHTML = html;
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('estudiantesContent').innerHTML = `
                <div style="text-align: center; padding: 40px; color: #dc3545;">
                    <div style="font-size: 18px; margin-bottom: 10px;"> Error</div>
                    <div>${error.message}</div>
                    <button type="button" class="btn btn-secondary" onclick="closeModal('estudiantesModal')" style="margin-top: 15px;">
                        Cerrar
                    </button>
                </div>
            `;
        });
}
</script>
@endpush