<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paralelo;
use App\Models\Curso;
use App\Models\AnioAcademico;
use Illuminate\Http\Request;

class ParaleloController extends Controller
{
    public function index()
    {
        $paralelos = Paralelo::with(['curso', 'anioAcademico'])->paginate(10);
        $cursos = Curso::where('estado', true)->get();
        return view('admin.paralelos.index', compact('paralelos', 'cursos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:50',
            'curso_id' => 'required|exists:cursos,id',
            'cupo_maximo' => 'required|integer|min:1',
            'turno' => 'required|string|in:mañana,tarde,noche',
            'aula' => 'nullable|string|max:40',
        ]);

        $anioActual = AnioAcademico::where('estado', true)->first();
        $curso = Curso::findOrFail($validated['curso_id']);
        
        $validated['anio_academico_id'] = $anioActual->id;
        $validated['codigo'] = $curso->codigo . '-' . $validated['nombre']; // Ejemplo: 1P-A

        Paralelo::create($validated);

        return redirect()->route('admin.paralelos')->with('success', 'Paralelo creado exitosamente');
    }

    public function update(Request $request, $id)
    {
        $paralelo = Paralelo::findOrFail($id);
        
        $validated = $request->validate([
            'nombre' => 'required|string|max:50',
            'curso_id' => 'required|exists:cursos,id',
            'cupo_maximo' => 'required|integer|min:1',
            'turno' => 'required|string|in:mañana,tarde,noche',
            'aula' => 'nullable|string|max:40',
        ]);

        $paralelo->update($validated);

        return redirect()->route('admin.paralelos')->with('success', 'Paralelo actualizado exitosamente');
    }

    public function destroy($id)
    {
        $paralelo = Paralelo::findOrFail($id);
        $paralelo->delete();

        return redirect()->route('admin.paralelos')->with('success', 'Paralelo eliminado exitosamente');
    }
}
