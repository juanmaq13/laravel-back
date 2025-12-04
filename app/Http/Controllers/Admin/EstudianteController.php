<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use App\Models\InscripcionEst;
use App\Models\Curso;
use App\Models\Paralelo;
use App\Models\AnioAcademico;
use App\Models\Nota;
use App\Models\Asistencia;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class EstudianteController extends Controller
{
    public function index(Request $request)
    {
        $cursos = Curso::where('estado', true)->orderBy('grado')->get();
        $paralelos = Paralelo::where('estado', true)->get();
        
        $query = Estudiante::query();
        
        // Filtros
        if ($request->filled('curso_id')) {
            $query->whereHas('inscripciones', function($q) use ($request) {
                $q->where('estado', 'activo')
                  ->whereHas('paralelo', function($sq) use ($request) {
                      $sq->where('curso_id', $request->curso_id);
                  });
            });
        }
        
        if ($request->filled('paralelo_id')) {
            $query->whereHas('inscripciones', function($q) use ($request) {
                $q->where('estado', 'activo')
                  ->where('paralelo_id', $request->paralelo_id);
            });
        }
        
        if ($request->has('sin_inscribir')) {
            $anioActual = AnioAcademico::where('estado', true)->first();
            $query->whereDoesntHave('inscripciones', function($q) use ($anioActual) {
                $q->where('anio_academico_id', $anioActual->id)
                  ->where('estado', 'activo');
            });
        }
        
        $estudiantes = $query->orderBy('apellido_paterno')->paginate(10)->withQueryString();
        
        return view('admin.estudiantes.index', compact('cursos', 'paralelos', 'estudiantes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombres' => 'required|string|max:50',
            'apellido_paterno' => 'required|string|max:40',
            'apellido_materno' => 'required|string|max:40',
            'ci' => 'required|string|max:20|unique:estudiantes,ci',
            'fecha_nacimiento' => 'required|date',
            'genero' => 'required|in:M,F',
            'direccion' => 'nullable|string|max:200',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|unique:estudiantes,email',
        ]);

        DB::transaction(function () use ($validated) {
            // Generar código de estudiante
            $ultimoEstudiante = Estudiante::latest('id')->first();
            $numero = $ultimoEstudiante ? $ultimoEstudiante->id + 1 : 1;
            $validated['codigo_estudiante'] = 'EST' . str_pad($numero, 6, '0', STR_PAD_LEFT);
            $validated['rude'] = 'RUDE' . str_pad($numero, 8, '0', STR_PAD_LEFT); // Generar RUDE temporal

            // Crear usuario si tiene email
            $userId = null;
            if (!empty($validated['email'])) {
                $estudianteRole = Role::where('nombre', 'estudiante')->first();
                $user = User::create([
                    'email' => $validated['email'],
                    'password' => Hash::make('estudiante123'),
                    'role_id' => $estudianteRole->id,
                ]);
                $userId = $user->id;
            }

            $validated['user_id'] = $userId;
            $estudiante = Estudiante::create($validated);

            if ($userId) {
                $user = User::find($userId);
                $user->update([
                    'userable_type' => Estudiante::class,
                    'userable_id' => $estudiante->id,
                ]);
            }
        });

        return redirect()->route('admin.estudiantes')->with('success', 'Estudiante creado exitosamente');
    }

    public function edit($id)
    {
        $estudiante = Estudiante::findOrFail($id);
        return response()->json($estudiante);
    }

    public function update(Request $request, $id)
    {
        $estudiante = Estudiante::findOrFail($id);
        
        $validated = $request->validate([
            'nombres' => 'required|string|max:50',
            'apellido_paterno' => 'required|string|max:40',
            'apellido_materno' => 'required|string|max:40',
            'ci' => 'required|string|max:20|unique:estudiantes,ci,' . $id,
            'fecha_nacimiento' => 'required|date',
            'genero' => 'required|in:M,F',
            'direccion' => 'nullable|string|max:200',
            'telefono' => 'nullable|string|max:20',
            'email' => 'nullable|email|unique:estudiantes,email,' . $id,
        ]);

        $estudiante->update($validated);

        return redirect()->route('admin.estudiantes')->with('success', 'Estudiante actualizado exitosamente');
    }

    public function destroy($id)
    {
        $estudiante = Estudiante::findOrFail($id);
        $estudiante->delete();

        return redirect()->route('admin.estudiantes')->with('success', 'Estudiante eliminado exitosamente');
    }

    public function getInscripcionData($id)
    {
        $estudiante = Estudiante::findOrFail($id);
        $cursos = Curso::where('estado', true)->with('paralelos')->get();
        
        return response()->json([
            'estudiante' => $estudiante,
            'cursos' => $cursos
        ]);
    }

    public function inscribir(Request $request)
    {
        $validated = $request->validate([
            'estudiante_id' => 'required|exists:estudiantes,id',
            'paralelo_id' => 'required|exists:paralelos,id',
        ]);

        $anioActual = AnioAcademico::where('estado', true)->first();
        $paralelo = Paralelo::findOrFail($validated['paralelo_id']);
        
        // Verificar capacidad
        if ($paralelo->inscritos >= $paralelo->cupo_maximo) {
            return response()->json(['success' => false, 'message' => 'El paralelo ha alcanzado su capacidad máxima.'], 400);
        }

        // Verificar si ya está inscrito
        $existe = InscripcionEst::where('estudiante_id', $validated['estudiante_id'])
            ->where('anio_academico_id', $anioActual->id)
            ->where('estado', 'activo')
            ->exists();

        if ($existe) {
            return response()->json(['success' => false, 'message' => 'El estudiante ya está inscrito en este año académico.'], 400);
        }

        DB::transaction(function () use ($validated, $anioActual, $paralelo) {
            // Generar código de inscripción
            $ultimaInscripcion = InscripcionEst::latest('id')->first();
            $numero = $ultimaInscripcion ? $ultimaInscripcion->id + 1 : 1;
            $codigo = 'INS-' . date('Y') . '-' . str_pad($numero, 6, '0', STR_PAD_LEFT);

            InscripcionEst::create([
                'codigo' => $codigo,
                'estudiante_id' => $validated['estudiante_id'],
                'paralelo_id' => $validated['paralelo_id'],
                'anio_academico_id' => $anioActual->id,
                'fecha_inscripcion' => now(),
                'estado' => 'activo',
            ]);

            // Actualizar contador de inscritos
            $paralelo->increment('inscritos');
        });

        return response()->json(['success' => true, 'message' => 'Estudiante inscrito exitosamente']);
    }

    public function getNotas($id)
    {
        $estudiante = Estudiante::findOrFail($id);
        $anioActual = AnioAcademico::where('estado', true)->first();
        
        $inscripcion = InscripcionEst::where('estudiante_id', $id)
            ->where('anio_academico_id', $anioActual->id)
            ->where('estado', 'activo')
            ->first();
        
        if (!$inscripcion) {
            return response()->json(['error' => 'Estudiante no inscrito'], 404);
        }

        $notas = Nota::where('inscripcion_id', $inscripcion->id)
            ->with(['materia'])
            ->get()
            ->groupBy('materia.nombre');

        return response()->json([
            'estudiante' => $estudiante,
            'notas' => $notas
        ]);
    }

    public function getAsistencia($id)
    {
        $estudiante = Estudiante::findOrFail($id);
        $anioActual = AnioAcademico::where('estado', true)->first();
        
        $inscripcion = InscripcionEst::where('estudiante_id', $id)
            ->where('anio_academico_id', $anioActual->id)
            ->where('estado', 'activo')
            ->first();
        
        if (!$inscripcion) {
            return response()->json(['error' => 'Estudiante no inscrito'], 404);
        }

        $asistencias = Asistencia::where('inscripcion_id', $inscripcion->id)
            ->with(['registradoPor'])
            ->orderBy('fecha', 'desc')
            ->get();

        return response()->json([
            'estudiante' => $estudiante,
            'asistencias' => $asistencias
        ]);
    }

    public function getParaleloCapacidad($id)
    {
        $paralelo = Paralelo::findOrFail($id);
        
        return response()->json([
            'cupo_maximo' => $paralelo->cupo_maximo,
            'inscritos' => $paralelo->inscritos,
            'disponible' => $paralelo->cupo_maximo - $paralelo->inscritos
        ]);
    }
}
