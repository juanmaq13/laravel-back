<?php

namespace App\Http\Controllers\Docente;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AsignacionDocente;
use App\Models\AnioAcademico;
use App\Models\Asistencia;
use App\Models\InscripcionEst;
use App\Models\Profesor;

class DocenteAsistenciaController extends Controller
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

        return view('docente.asistencia.index', compact('asignaciones'));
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

        return view('docente.asistencia.registrar', compact('asignacion', 'estudiantes'));
    }

    public function store(Request $request, $asignacionId)
    {
        $user = Auth::user();
        $profesor = Profesor::where('user_id', $user->id)->firstOrFail();
        $asignacion = AsignacionDocente::findOrFail($asignacionId);

        if ($asignacion->profesor_id !== $profesor->id) {
            abort(403);
        }

        $fecha = $request->input('fecha');
        $asistencias = $request->input('asistencia');
        $observaciones = $request->input('observacion');

        foreach ($asistencias as $inscripcionId => $estado) {
            Asistencia::updateOrCreate(
                [
                    'inscripcion_id' => $inscripcionId,
                    'asignacion_id' => $asignacion->id,
                    'fecha' => $fecha,
                ],
                [
                    'estado' => $estado,
                    'observacion' => $observaciones[$inscripcionId] ?? null,
                ]
            );
        }

        return redirect()->back()->with('success', 'Asistencia registrada correctamente');
    }

    public function uploadData()
    {
        // Aquí iría la lógica para notificar a los tutores
        // Por ahora simularemos que se envió
        
        // TODO: Integrar con Firebase Cloud Messaging
        // $this->notificationService->sendToAllTutors('Nuevas notas y asistencia disponibles');

        return redirect()->back()->with('success', 'Se ha notificado a los tutores que las notas y asistencia han sido actualizadas.');
    }
}
