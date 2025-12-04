<?php

namespace App\Http\Controllers\Docente;

use App\Http\Controllers\Controller;
use App\Models\Profesor;
use App\Models\AsignacionDocente;
use Illuminate\Support\Facades\Auth;

class DocenteDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Obtener el profesor asociado al usuario
        $profesor = Profesor::where('user_id', $user->id)->firstOrFail();
        
        // Obtener asignaciones activas del profesor
        $asignaciones = AsignacionDocente::where('profesor_id', $profesor->id)
            ->where('estado', true)
            ->with(['materia', 'paralelo.curso', 'anioAcademico'])
            ->get();

        return view('docente.dashboard', compact('profesor', 'asignaciones'));
    }
}
