@extends('docente.layouts.app')

@section('title', 'Registrar Notas')
@section('page-title', 'Registrar Calificaciones')

@section('content')
<div class="page-header">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1>{{ $inscripcion->estudiante->apellido_paterno }} {{ $inscripcion->estudiante->apellido_materno }} {{ $inscripcion->estudiante->nombres }}</h1>
            <p>{{ $asignacion->materia->nombre }} - {{ $asignacion->paralelo->curso->nombre }} "{{ $asignacion->paralelo->nombre }}"</p>
        </div>
        <a href="{{ route('docente.notas.show', $asignacion->id) }}" class="btn btn-secondary">Volver</a>
    </div>
</div>

<div class="table-container" style="padding: 30px;">
    <form action="{{ route('docente.notas.store', [$asignacion->id, $inscripcion->id]) }}" method="POST">
        @csrf
        
        <div class="form-group" style="max-width: 300px;">
            <label>Periodo Académico</label>
            <select name="bimestre" id="periodoSelect" onchange="updateForm()" required>
                @foreach($periodos as $periodo)
                    <option value="{{ $periodo->id_periodo }}" {{ request('bimestre') == $periodo->id_periodo ? 'selected' : '' }}>
                        {{ $periodo->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div id="calificacionesContainer">
            <!-- Content populated by JS -->
        </div>

        <div style="margin-top: 30px; text-align: right;">
            <button type="submit" class="btn btn-primary">Guardar Calificaciones</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const calificaciones = @json($calificaciones);
    const periodos = @json($periodos);

    function updateForm() {
        const periodoId = document.getElementById('periodoSelect').value;
        const notasPeriodo = calificaciones[periodoId] || [];
        
        const getNota = (field) => {
            const nota = calificaciones[periodoId];
            return nota ? (nota[field] || '') : '';
        };

        const html = `
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
                <div class="stat-card" style="border-left: 4px solid #3b82f6;">
                    <h3>SER (4 items)</h3>
                    <div class="form-group">
                        <label>Item 1</label>
                        <input type="number" name="item_1" value="${getNota('item_1')}" min="0" max="100" placeholder="0-100">
                    </div>
                    <div class="form-group">
                        <label>Item 2</label>
                        <input type="number" name="item_2" value="${getNota('item_2')}" min="0" max="100" placeholder="0-100">
                    </div>
                    <div class="form-group">
                        <label>Item 3</label>
                        <input type="number" name="item_3" value="${getNota('item_3')}" min="0" max="100" placeholder="0-100">
                    </div>
                    <div class="form-group">
                        <label>Item 4</label>
                        <input type="number" name="item_4" value="${getNota('item_4')}" min="0" max="100" placeholder="0-100">
                    </div>
                </div>
                
                <div class="stat-card" style="border-left: 4px solid #10b981;">
                    <h3>SABER (6 items)</h3>
                    <div class="form-group">
                        <label>Item 5</label>
                        <input type="number" name="item_5" value="${getNota('item_5')}" min="0" max="100" placeholder="0-100">
                    </div>
                    <div class="form-group">
                        <label>Item 6</label>
                        <input type="number" name="item_6" value="${getNota('item_6')}" min="0" max="100" placeholder="0-100">
                    </div>
                    <div class="form-group">
                        <label>Item 7</label>
                        <input type="number" name="item_7" value="${getNota('item_7')}" min="0" max="100" placeholder="0-100">
                    </div>
                    <div class="form-group">
                        <label>Item 8</label>
                        <input type="number" name="item_8" value="${getNota('item_8')}" min="0" max="100" placeholder="0-100">
                    </div>
                    <div class="form-group">
                        <label>Item 9</label>
                        <input type="number" name="item_9" value="${getNota('item_9')}" min="0" max="100" placeholder="0-100">
                    </div>
                    <div class="form-group">
                        <label>Item 10</label>
                        <input type="number" name="item_10" value="${getNota('item_10')}" min="0" max="100" placeholder="0-100">
                    </div>
                </div>
                
                <div class="stat-card" style="border-left: 4px solid #f59e0b;">
                    <h3>HACER (4 items)</h3>
                    <div class="form-group">
                        <label>Item 11</label>
                        <input type="number" name="item_11" value="${getNota('item_11')}" min="0" max="100" placeholder="0-100">
                    </div>
                    <div class="form-group">
                        <label>Item 12</label>
                        <input type="number" name="item_12" value="${getNota('item_12')}" min="0" max="100" placeholder="0-100">
                    </div>
                    <div class="form-group">
                        <label>Item 13</label>
                        <input type="number" name="item_13" value="${getNota('item_13')}" min="0" max="100" placeholder="0-100">
                    </div>
                    <div class="form-group">
                        <label>Item 14</label>
                        <input type="number" name="item_14" value="${getNota('item_14')}" min="0" max="100" placeholder="0-100">
                    </div>
                </div>
                
                <div class="stat-card" style="border-left: 4px solid #ef4444;">
                    <h3>DECIDIR (2 items)</h3>
                    <div class="form-group">
                        <label>Item 15</label>
                        <input type="number" name="item_15" value="${getNota('item_15')}" min="0" max="100" placeholder="0-100">
                    </div>
                    <div class="form-group">
                        <label>Item 16</label>
                        <input type="number" name="item_16" value="${getNota('item_16')}" min="0" max="100" placeholder="0-100">
                    </div>
                </div>
            </div>
            
            <div style="margin-top: 20px; padding: 20px; background-color: #f8fafc; border-radius: 8px;">
                <h3 style="margin-bottom: 10px; font-size: 16px;">Autoevaluación (Estudiante)</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>SER (Autoevaluación)</label>
                        <input type="number" name="autoevaluacion_ser" value="${getNota('autoevaluacion_ser') || ''}" min="0" max="100" placeholder="0-100">
                    </div>
                    <div class="form-group">
                        <label>DECIDIR (Autoevaluación)</label>
                        <input type="number" name="autoevaluacion_decidir" value="${getNota('autoevaluacion_decidir') || ''}" min="0" max="100" placeholder="0-100">
                    </div>
                </div>
            </div>
        `;
        
        document.getElementById('calificacionesContainer').innerHTML = html;
    }

    // Initialize
    updateForm();
</script>
@endpush
