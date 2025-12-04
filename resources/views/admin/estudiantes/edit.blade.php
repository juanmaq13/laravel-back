<!-- Removed @foreach loop - now this is a single form that will be loaded dynamically -->
<form action="{{ route('admin.estudiantes.update', $estudiante->id_estudiante ?? 0) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="modal-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="ci" class="form-label">Cédula de Identidad *</label>
                <input type="text" class="form-control" id="ci" name="ci" value="{{ $estudiante->ci ?? '' }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="nombre" class="form-label">Nombre *</label>
                <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $estudiante->nombre ?? '' }}" required>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="apellido_paterno" class="form-label">Apellido Paterno *</label>
                <input type="text" class="form-control" id="apellido_paterno" name="apellido_paterno" value="{{ $estudiante->apellido_paterno ?? '' }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="apellido_materno" class="form-label">Apellido Materno</label>
                <input type="text" class="form-control" id="apellido_materno" name="apellido_materno" value="{{ $estudiante->apellido_materno ?? '' }}">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento *</label>
                <!-- Convert datetime to date format (yyyy-MM-dd) -->
                <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" value="{{ isset($estudiante->fecha_nacimiento) ? date('Y-m-d', strtotime($estudiante->fecha_nacimiento)) : '' }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="genero" class="form-label">Género *</label>
                <select class="form-select" id="genero" name="genero" required>
                    <option value="M" {{ isset($estudiante->genero) && $estudiante->genero == 'M' ? 'selected' : '' }}>Masculino</option>
                    <option value="F" {{ isset($estudiante->genero) && $estudiante->genero == 'F' ? 'selected' : '' }}>Femenino</option>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="telefono" class="form-label">Teléfono</label>
                <input type="text" class="form-control" id="telefono" name="telefono" value="{{ $estudiante->telefono ?? '' }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ $estudiante->email ?? '' }}">
            </div>
        </div>
        <div class="mb-3">
            <label for="direccion" class="form-label">Dirección</label>
            <textarea class="form-control" id="direccion" name="direccion" rows="2">{{ $estudiante->direccion ?? '' }}</textarea>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-dark">Actualizar Estudiante</button>
    </div>
</form>
