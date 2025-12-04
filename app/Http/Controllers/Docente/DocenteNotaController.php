<?php

namespace App\Http\Controllers\Docente;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AsignacionDocente;
use App\Models\AnioAcademico;
use App\Models\InscripcionEst;
use App\Models\Nota;
use App\Models\Profesor;
use Barryvdh\DomPDF\Facade\Pdf;

class DocenteNotaController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $profesor = Profesor::where('user_id', $user->id)->firstOrFail();
        $anioActual = AnioAcademico::where('estado', true)->first();

        $asignaciones = AsignacionDocente::with(['materia', 'paralelo.curso'])
            ->where('profesor_id', $profesor->id)
            ->where('anio_academico_id', $anioActual->id)
            ->where('estado', true)
            ->get();

        return view('docente.notas.index', compact('asignaciones'));
    }

    public function show($asignacionId)
    {
        $user = Auth::user();
        $profesor = Profesor::where('user_id', $user->id)->firstOrFail();
        
        $asignacion = AsignacionDocente::with(['materia', 'paralelo.curso'])
            ->findOrFail($asignacionId);

        if ($asignacion->profesor_id !== $profesor->id) {
            abort(403);
        }

        $estudiantes = InscripcionEst::where('paralelo_id', $asignacion->paralelo_id)
            ->where('anio_academico_id', $asignacion->anio_academico_id)
            ->where('estado', 'activo')
            ->with('estudiante')
            ->get()
            ->sortBy('estudiante.apellido_paterno');

        return view('docente.notas.estudiantes', compact('asignacion', 'estudiantes'));
    }

    public function registrar($asignacionId, $estudianteId)
    {
        $user = Auth::user();
        $profesor = Profesor::where('user_id', $user->id)->firstOrFail();
        
        $asignacion = AsignacionDocente::with(['materia', 'paralelo.curso'])
            ->findOrFail($asignacionId);

        if ($asignacion->profesor_id !== $profesor->id) {
            abort(403);
        }

        $inscripcion = InscripcionEst::with('estudiante')->findOrFail($estudianteId);
        
        // Obtener notas existentes o crear nueva instancia
        $nota = Nota::firstOrNew([
            'inscripcion_id' => $inscripcion->id,
            'materia_id' => $asignacion->materia_id,
            'bimestre' => '1' // Por defecto 1er bimestre, esto debería ser dinámico
        ]);

        // Simular periodos
        $periodos = [
            (object)['id_periodo' => '1', 'nombre' => '1er Bimestre'],
            (object)['id_periodo' => '2', 'nombre' => '2do Bimestre'],
            (object)['id_periodo' => '3', 'nombre' => '3er Bimestre'],
            (object)['id_periodo' => '4', 'nombre' => '4to Bimestre'],
        ];

        // Obtener todas las notas existentes para este estudiante y materia
        $notasExistentes = Nota::where('inscripcion_id', $inscripcion->id)
            ->where('materia_id', $asignacion->materia_id)
            ->get();

        // Organizar calificaciones por bimestre
        $calificaciones = [];
        foreach ($notasExistentes as $nota) {
            $calificaciones[$nota->bimestre] = $nota;
        }

        return view('docente.notas.registrar', compact('asignacion', 'inscripcion', 'nota', 'periodos', 'calificaciones'));
    }

    public function store(Request $request, $asignacionId, $estudianteId)
    {
        $user = Auth::user();
        $profesor = Profesor::where('user_id', $user->id)->firstOrFail();
        $asignacion = AsignacionDocente::findOrFail($asignacionId);

        if ($asignacion->profesor_id !== $profesor->id) {
            abort(403);
        }

        $validated = $request->validate([
            'bimestre' => 'required|string|in:1,2,3,4',
            'item_1' => 'nullable|integer|min:0|max:100',
            'item_2' => 'nullable|integer|min:0|max:100',
            'item_3' => 'nullable|integer|min:0|max:100',
            'item_4' => 'nullable|integer|min:0|max:100',
            'item_5' => 'nullable|integer|min:0|max:100',
            'item_6' => 'nullable|integer|min:0|max:100',
            'item_7' => 'nullable|integer|min:0|max:100',
            'item_8' => 'nullable|integer|min:0|max:100',
            'item_9' => 'nullable|integer|min:0|max:100',
            'item_10' => 'nullable|integer|min:0|max:100',
            'item_11' => 'nullable|integer|min:0|max:100',
            'item_12' => 'nullable|integer|min:0|max:100',
            'item_13' => 'nullable|integer|min:0|max:100',
            'item_14' => 'nullable|integer|min:0|max:100',
            'item_15' => 'nullable|integer|min:0|max:100',
            'item_16' => 'nullable|integer|min:0|max:100',
            'autoevaluacion_ser' => 'nullable|integer|min:0|max:100',
            'autoevaluacion_decidir' => 'nullable|integer|min:0|max:100',
        ]);

        // Calcular promedios
        $ser = collect([$request->item_1, $request->item_2, $request->item_3, $request->item_4])->avg() ?? 0;
        $saber = collect([$request->item_5, $request->item_6, $request->item_7, $request->item_8, $request->item_9, $request->item_10])->avg() ?? 0;
        $hacer = collect([$request->item_11, $request->item_12, $request->item_13, $request->item_14])->avg() ?? 0;
        $decidir = collect([$request->item_15, $request->item_16])->avg() ?? 0;

        // Calcular nota final (ejemplo de ponderación)
        // Ser: 10%, Saber: 35%, Hacer: 35%, Decidir: 10%, Autoevaluación: 10%
        $notaFinal = ($ser * 0.10) + ($saber * 0.35) + ($hacer * 0.35) + ($decidir * 0.10) + 
                     ((($request->autoevaluacion_ser + $request->autoevaluacion_decidir) / 2) * 0.10);

        // Obtener la inscripción para extraer el estudiante_id
        $inscripcion = InscripcionEst::findOrFail($estudianteId);

        $validated['estudiante_id'] = $inscripcion->estudiante_id;
        $validated['inscripcion_id'] = $estudianteId; // ID de inscripción
        $validated['materia_id'] = $asignacion->materia_id;
        $validated['promedio_ser'] = $ser;
        $validated['promedio_saber'] = $saber;
        $validated['promedio_hacer'] = $hacer;
        $validated['promedio_decidir'] = $decidir;
        $validated['nota_final'] = $notaFinal;
        $validated['literal'] = $this->convertirNumeroALiteral($notaFinal);

        Nota::updateOrCreate(
            [
                'inscripcion_id' => $estudianteId,
                'materia_id' => $asignacion->materia_id,
                'bimestre' => $request->bimestre
            ],
            $validated
        );

        return redirect()->back()->with('success', 'Notas guardadas correctamente');
    }

    private function convertirNumeroALiteral($numero)
    {
        // Implementación simple, se puede mejorar con una librería
        if ($numero >= 51) return 'APROBADO';
        return 'REPROBADO';
    }

    public function descargar($asignacionId, $estudianteId)
    {
        $user = Auth::user();
        $profesor = Profesor::where('user_id', $user->id)->firstOrFail();
        
        $asignacion = AsignacionDocente::with(['materia', 'paralelo.curso'])
            ->findOrFail($asignacionId);

        if ($asignacion->profesor_id !== $profesor->id) {
            abort(403);
        }

        $inscripcion = InscripcionEst::with('estudiante')->findOrFail($estudianteId);
        
        $notas = Nota::where('inscripcion_id', $inscripcion->id)
            ->where('materia_id', $asignacion->materia_id)
            ->get();

        // Simular periodos (esto debería venir de base de datos o configuración)
        $periodos = [
            (object)['id' => '1', 'nombre' => '1er Bimestre'],
            (object)['id' => '2', 'nombre' => '2do Bimestre'],
            (object)['id' => '3', 'nombre' => '3er Bimestre'],
            (object)['id' => '4', 'nombre' => '4to Bimestre'],
        ];

        $pdf = Pdf::loadView('docente.notas.reporte-pdf', compact('asignacion', 'inscripcion', 'notas', 'profesor', 'periodos'));
        return $pdf->download('boletin-' . $inscripcion->estudiante->codigo_estudiante . '.pdf');
    }
}
