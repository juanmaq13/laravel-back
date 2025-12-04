<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Horario;
use App\Models\Curso;
use App\Models\Paralelo;
use App\Models\AsignacionDocente;
use App\Models\AnioAcademico;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class HorarioController extends Controller
{
    public function index(Request $request)
    {
        $cursos = Curso::where('estado', true)->orderBy('grado')->get();
        $paralelos = collect();
        $horarios = collect();
        $asignaciones = collect();
        
        if ($request->filled('curso_id')) {
            $paralelos = Paralelo::where('curso_id', $request->curso_id)
                ->where('estado', true)
                ->get();
        }
        
        if ($request->filled('paralelo_id')) {
            $anioActual = AnioAcademico::where('estado', true)->first();
            
            if (!$anioActual) {
                return back()->with('error', 'No hay año académico activo.');
            }

            $asignaciones = AsignacionDocente::where('paralelo_id', $request->paralelo_id)
                ->where('anio_academico_id', $anioActual->id)
                ->where('estado', true)
                ->with(['horarios', 'materia', 'profesor'])
                ->get();
            
            $horarios = $asignaciones->flatMap(function($asignacion) {
                return $asignacion->horarios->map(function($horario) use ($asignacion) {
                    $horario->materia = $asignacion->materia;
                    $horario->profesor = $asignacion->profesor;
                    return $horario;
                });
            })->groupBy('dia_semana');
        }
        
        return view('admin.horarios.index', compact('cursos', 'paralelos', 'horarios', 'asignaciones'));
    }

    public function descargar(Request $request)
    {
        $paralelo = Paralelo::with('curso')->findOrFail($request->paralelo_id);
        $anioActual = AnioAcademico::where('estado', true)->first();
        
        if (!$anioActual) {
            return back()->with('error', 'No hay año académico activo.');
        }
        
        $asignaciones = AsignacionDocente::where('paralelo_id', $request->paralelo_id)
            ->where('anio_academico_id', $anioActual->id)
            ->where('estado', true)
            ->with(['horarios', 'materia', 'profesor'])
            ->get();
        
        $horarios = $asignaciones->flatMap(function($asignacion) {
            return $asignacion->horarios->map(function($horario) use ($asignacion) {
                $horario->materia = $asignacion->materia;
                $horario->profesor = $asignacion->profesor;
                return $horario;
            });
        })->groupBy('dia_semana');

        $pdf = Pdf::loadView('admin.horarios.pdf', compact('paralelo', 'horarios'));
        return $pdf->download('horario-' . $paralelo->curso->nombre . '-' . $paralelo->nombre . '.pdf');
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'asignacion_id' => 'required|exists:asignaciones_docente,id',
                'dia_semana' => 'required|string',
                'hora_inicio' => 'required',
                'hora_fin' => 'required|after:hora_inicio',
            ]);

            Horario::create($validated);

            return response()->json(['success' => true, 'message' => 'Horario creado correctamente']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al crear horario: ' . $e->getMessage()], 500);
        }
    }

    public function edit($id)
    {
        $horario = Horario::findOrFail($id);
        return response()->json($horario);
    }

    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'asignacion_id' => 'required|exists:asignaciones_docente,id',
                'dia_semana' => 'required|string',
                'hora_inicio' => 'required',
                'hora_fin' => 'required|after:hora_inicio',
            ]);

            $horario = Horario::findOrFail($id);
            $horario->update($validated);

            return response()->json(['success' => true, 'message' => 'Horario actualizado correctamente']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al actualizar horario: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $horario = Horario::findOrFail($id);
            $horario->delete();

            return response()->json(['success' => true, 'message' => 'Horario eliminado correctamente']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al eliminar horario: ' . $e->getMessage()], 500);
        }
    }
}
