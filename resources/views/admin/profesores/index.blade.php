@extends('layouts.admin-layout')

@section('title', 'Profesores')
@section('page-title', 'Gestión de Profesores')

@section('content')
<div class="table-container">
    <div class="table-header">
        <h2>Lista de Profesores</h2>
        <button class="btn btn-primary" onclick="openModal('createModal')">+ Nuevo Profesor</button>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre Completo</th>
                <th>CI</th>
                <th>Email</th>
                <th>Especialidad</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($profesores as $profesor)
            <tr>
                <td>{{ $profesor->codigo_profesor }}</td>
                <td>{{ $profesor->nombres }} {{ $profesor->apellido_paterno }} {{ $profesor->apellido_materno }}</td>
                <td>{{ $profesor->ci }}</td>
                <td>{{ $profesor->email }}</td>
                <td>{{ $profesor->especialidad ?? 'N/A' }}</td>
                <td>
                    @if($profesor->estado)
                        <span class="badge badge-success">Activo</span>
                    @else
                        <span class="badge badge-danger">Inactivo</span>
                    @endif
                </td>
                <td>
                    <div class="actions">
                        @if($profesor->estado)
                            <button class="btn btn-warning" onclick="editProfesor({{ $profesor->id }})" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-secondary" onclick="showMaterias({{ $profesor->id }})">Materias</button>
                            <form action="{{ route('admin.profesores.destroy', $profesor->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('¿Desactivar este profesor?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.profesores.activate', $profesor->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-success">Activar</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; padding: 40px; color: #666;">
                    No hay profesores registrados
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div style="padding: 20px;">
        {{ $profesores->links() }}
    </div>
</div>

<!-- Create Modal -->
<div id="createModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Nuevo Profesor</h3>
            <button class="modal-close" onclick="closeModal('createModal')">&times;</button>
        </div>
        <form action="{{ route('admin.profesores.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>CI</label>
                        <input type="text" name="ci" required maxlength="15">
                    </div>
                    <div class="form-group">
                        <label>Nombres</label>
                        <input type="text" name="nombres" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Apellido Paterno</label>
                        <input type="text" name="apellido_paterno" required>
                    </div>
                    <div class="form-group">
                        <label>Apellido Materno</label>
                        <input type="text" name="apellido_materno" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Fecha de Ingreso</label>
                        <input type="date" name="fecha_ingreso" required>
                    </div>
                    <div class="form-group">
                        <label>Celular</label>
                        <input type="text" name="celular">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Especialidad</label>
                        <input type="text" name="especialidad">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Dirección</label>
                    <textarea name="direccion" rows="2"></textarea>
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
            <h3>Editar Profesor</h3>
            <button class="modal-close" onclick="closeModal('editModal')">&times;</button>
        </div>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body" id="editFormContent">
                <!-- Content loaded via JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Cancelar</button>
                <button type="submit" class="btn btn-primary">Actualizar</button>
            </div>
        </form>
    </div>
</div>

<!-- Materias Modal -->
<div id="materiasModal" class="modal">
    <div class="modal-content" style="max-width: 800px;">
        <div class="modal-header">
            <h3>Materias Asignadas</h3>
            <button class="modal-close" onclick="closeModal('materiasModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div id="materiasContent">
                <!-- Content loaded via JavaScript -->
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function editProfesor(id) {
    fetch(`/admin/profesores/${id}/edit`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('editForm').action = `/admin/profesores/${id}`;
            document.getElementById('editFormContent').innerHTML = `
                <div class="form-row">
                    <div class="form-group">
                        <label>CI</label>
                        <input type="text" name="ci" value="${data.ci}" required maxlength="15">
                    </div>
                    <div class="form-group">
                        <label>Nombres</label>
                        <input type="text" name="nombres" value="${data.nombres}" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Apellido Paterno</label>
                        <input type="text" name="apellido_paterno" value="${data.apellido_paterno}" required>
                    </div>
                    <div class="form-group">
                        <label>Apellido Materno</label>
                        <input type="text" name="apellido_materno" value="${data.apellido_materno}" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Fecha de Ingreso</label>
                        <input type="date" name="fecha_ingreso" value="${data.fecha_ingreso}" required>
                    </div>
                    <div class="form-group">
                        <label>Celular</label>
                        <input type="text" name="celular" value="${data.celular || ''}">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="${data.email}" required>
                    </div>
                    <div class="form-group">
                        <label>Especialidad</label>
                        <input type="text" name="especialidad" value="${data.especialidad || ''}">
                    </div>
                </div>
                <div class="form-group">
                    <label>Dirección</label>
                    <textarea name="direccion" rows="2">${data.direccion || ''}</textarea>
                </div>
            `;
            openModal('editModal');
        });
}

function showMaterias(profesorId) {
    fetch(`/admin/profesores/${profesorId}/materias`)
        .then(response => response.json())
        .then(data => {
            let html = `
                <div style="margin-bottom: 20px;">
                    <h4 style="margin-bottom: 10px;">Profesor: ${data.profesor.nombres} ${data.profesor.apellido_paterno}</h4>
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>Materia</th>
                            <th>Curso</th>
                            <th>Paralelo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            
            if (data.asignaciones.length > 0) {
                data.asignaciones.forEach(asig => {
                    html += `
                        <tr>
                            <td>${asig.materia.nombre}</td>
                            <td>${asig.paralelo.curso.nombre}</td>
                            <td>${asig.paralelo.nombre}</td>
                            <td>
                                <button class="btn btn-danger" onclick="removeMateria(${asig.id})">Quitar</button>
                            </td>
                        </tr>
                    `;
                });
            } else {
                html += '<tr><td colspan="4" style="text-align: center; padding: 20px;">No tiene materias asignadas</td></tr>';
            }
            
            html += `
                    </tbody>
                </table>
                
                <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e5e5;">
                    <h4 style="margin-bottom: 15px;">Asignar Nueva Materia</h4>
                    <form onsubmit="addMateria(event, ${profesorId})">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Materia</label>
                                <select name="materia_id" required>
                                    <option value="">Seleccionar</option>
                                    ${data.materias.map(m => `<option value="${m.id}">${m.nombre}</option>`).join('')}
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Paralelo</label>
                                <select name="paralelo_id" required>
                                    <option value="">Seleccionar</option>
                                    ${data.paralelos.map(p => `<option value="${p.id}">${p.curso.nombre} - ${p.nombre}</option>`).join('')}
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">Asignar Materia</button>
                    </form>
                </div>
            `;
            
            document.getElementById('materiasContent').innerHTML = html;
            openModal('materiasModal');
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al cargar las materias. Asegúrese de que existe un año académico activo.');
        });
}

function removeMateria(asignacionId) {
    if (!confirm('¿Quitar esta materia?')) return;
    
    fetch('/admin/profesores/materias/remove', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ id_asignacion: asignacionId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const profesorId = document.querySelector('form[onsubmit^="addMateria"]').getAttribute('onsubmit').match(/\d+/)[0];
            showMaterias(profesorId);
        }
    });
}

function addMateria(event, profesorId) {
    event.preventDefault();
    const formData = new FormData(event.target);
    
    fetch('/admin/profesores/materias/add', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            profesor_id: profesorId,
            materia_id: formData.get('materia_id'),
            paralelo_id: formData.get('paralelo_id')
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMaterias(profesorId);
        }
    })
    .catch(error => {
        alert('Error al asignar materia. Verifique que no esté ya asignada.');
    });
}
</script>
@endpush
