@extends('layouts.admin-layout')

@section('title', 'Paralelos')
@section('page-title', 'Gestión de Paralelos')

@section('content')
<div class="table-container">
    <div class="table-header">
        <h2>Lista de Paralelos</h2>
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
  <i class='fas fa-plus'></i> Nuevo Paralelo
</button>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Curso</th>
                <th>Paralelo</th>
                <th>Capacidad Máxima</th>
                <th>Estudiantes Inscritos</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($paralelos as $paralelo)
            <tr>
                <td>{{ $paralelo->curso->nombre }}</td>
                <td>{{ $paralelo->nombre }}</td>
                <td>{{ $paralelo->capacidad_maxima }}</td>
                <td>{{ $paralelo->inscripciones_count ?? 0 }}</td>
                <td>
                    @if($paralelo->estado)
                        <span class="badge badge-success">Activo</span>
                    @else
                        <span class="badge badge-danger">Inactivo</span>
                    @endif
                </td>
                <td>
                    <div class="actions">
                        @if($paralelo->estado)
                            <button class="btn btn-warning btn-sm" onclick="editParalelo({{ $paralelo->id }})" title="Editar">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form action="{{ route('admin.paralelos.destroy', $paralelo->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Desactivar este paralelo?')" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.paralelos.activate', $paralelo->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm" title="Activar">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 40px; color: #666;">
                    No hay paralelos registrados
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div style="padding: 20px;">
        {{ $paralelos->links() }}
    </div>
</div>

<!-- Create Modal -->
<div id="createModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Nuevo Paralelo</h3>
            <button class="modal-close" onclick="closeModal('createModal')">&times;</button>
        </div>
        <form action="{{ route('admin.paralelos.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label>Curso</label>
                    <select name="curso_id" required>
                        <option value="">Seleccionar curso</option>
                        @foreach($cursos as $curso)
                            <option value="{{ $curso->id }}">{{ $curso->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Nombre del Paralelo</label>
                    <input type="text" name="nombre" required maxlength="10" placeholder="Ej: A, B, C">
                    <small style="color: #666; display: block; margin-top: 5px;">Ejemplo: A, B, C, 1A, 1B</small>
                </div>
                
                <div class="form-group">
                    <label>Capacidad Máxima</label>
                    <input type="number" name="capacidad_maxima" min="1" max="50" value="30" required>
                    <small style="color: #666; display: block; margin-top: 5px;">Número máximo de estudiantes</small>
                </div>

                <div class="form-group">
                    <label>Estado</label>
                    <select name="estado" required>
                        <option value="1">Activo</option>
                        <option value="0">Inactivo</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('createModal')">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Guardar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Editar Paralelo</h3>
            <button class="modal-close" onclick="closeModal('editModal')">&times;</button>
        </div>
        <form id="editForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body" id="editFormContent"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Actualizar
                </button>
            </div>
        </form>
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
    width: 500px;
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
.form-group {
    margin-bottom: 20px;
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

.form-group small {
    color: #666;
    font-size: 12px;
    margin-top: 5px;
    display: block;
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

.btn-sm {
    padding: 6px 12px;
    font-size: 12px;
    min-height: 32px;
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
    gap: 5px;
    flex-wrap: wrap;
}

.actions form {
    margin: 0;
}

/* Iconos */
.fas {
    font-size: 12px;
}

.btn-sm .fas {
    font-size: 11px;
}

/* Responsive */
@media (max-width: 768px) {
    .modal-content {
        width: 95%;
        margin: 10% auto;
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
    
    .btn-sm {
        padding: 8px 12px;
        font-size: 13px;
    }
    
    table {
        font-size: 14px;
    }
    
    th, td {
        padding: 10px 12px;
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

function editParalelo(id) {
    console.log('Editando paralelo ID:', id);
    
    // Mostrar loading
    document.getElementById('editFormContent').innerHTML = `
        <div style="text-align: center; padding: 40px;">
            <div style="color: #666; font-size: 16px;">Cargando datos del paralelo...</div>
        </div>
    `;
    openModal('editModal');
    
    fetch(`/admin/paralelos/${id}/edit`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Error al cargar los datos del paralelo');
            }
            return response.json();
        })
        .then(data => {
            console.log('Datos recibidos:', data);
            
            document.getElementById('editForm').action = `/admin/paralelos/${id}`;
            document.getElementById('editFormContent').innerHTML = `
                <div class="form-group">
                    <label>Curso</label>
                    <select name="curso_id" required>
                        <option value="">Seleccionar curso</option>
                        @foreach($cursos as $curso)
                            <option value="{{ $curso->id }}" ${data.curso_id == {{ $curso->id }} ? 'selected' : ''}>
                                {{ $curso->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Nombre del Paralelo</label>
                    <input type="text" name="nombre" value="${data.nombre || ''}" required maxlength="10" placeholder="Ej: A, B, C">
                    <small style="color: #666; display: block; margin-top: 5px;">Ejemplo: A, B, C, 1A, 1B</small>
                </div>
                
                <div class="form-group">
                    <label>Capacidad Máxima</label>
                    <input type="number" name="capacidad_maxima" value="${data.capacidad_maxima || ''}" min="1" max="50" required>
                    <small style="color: #666; display: block; margin-top: 5px;">Número máximo de estudiantes</small>
                </div>

                <div class="form-group">
                    <label>Estado</label>
                    <select name="estado" required>
                        <option value="1" ${data.estado ? 'selected' : ''}>Activo</option>
                        <option value="0" ${!data.estado ? 'selected' : ''}>Inactivo</option>
                    </select>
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
                        <i class="fas fa-times"></i> Cerrar
                    </button>
                </div>
            `;
        });
}
</script>
@endpush