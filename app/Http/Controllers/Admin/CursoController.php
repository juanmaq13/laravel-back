<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    public function index()
    {
        $cursos = Curso::withCount('paralelos')->orderBy('grado')->paginate(10);
        return view('admin.cursos.index', compact('cursos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'nivel' => 'required|string|max:50',
            'grado' => 'required|integer|min:1|max:6',
            'descripcion' => 'nullable|string|max:200',
        ]);

        $validated['codigo'] = substr($validated['nivel'], 0, 1) . $validated['grado']; // Ejemplo: P1, S2
        
        Curso::create($validated);

        return redirect()->route('admin.cursos')->with('success', 'Curso creado exitosamente');
    }

    public function update(Request $request, $id)
    {
        $curso = Curso::findOrFail($id);
        
        $validated = $request->validate([
            'nombre' => 'required|string|max:100',
            'nivel' => 'required|string|max:50',
            'grado' => 'required|integer|min:1|max:6',
            'descripcion' => 'nullable|string|max:200',
        ]);

        $curso->update($validated);

        return redirect()->route('admin.cursos')->with('success', 'Curso actualizado exitosamente');
    }

    public function destroy($id)
    {
        $curso = Curso::findOrFail($id);
        $curso->delete();

        return redirect()->route('admin.cursos')->with('success', 'Curso eliminado exitosamente');
    }
}
