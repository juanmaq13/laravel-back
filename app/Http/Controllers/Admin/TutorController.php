<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tutor;
use App\Models\User;
use App\Models\Role;
use App\Models\Parentesco;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TutorController extends Controller
{
    public function index()
    {
        $tutores = Tutor::with('estudiantes')->orderBy('apellido_paterno')->paginate(15);
        return view('admin.tutores.index', compact('tutores'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombres' => 'required|string|max:50',
            'apellido_paterno' => 'required|string|max:40',
            'apellido_materno' => 'required|string|max:40',
            'ci' => 'required|string|max:20|unique:tutores,ci',
            'celular' => 'nullable|string|max:20',
            'email' => 'nullable|email|unique:tutores,email',
            'direccion' => 'nullable|string|max:200',
            'ocupacion' => 'nullable|string|max:80',
        ]);

        DB::transaction(function () use ($validated) {
            // Crear usuario si tiene email
            $userId = null;
            if (!empty($validated['email'])) {
                $tutorRole = Role::where('nombre', 'tutor')->first();
                $user = User::create([
                    'email' => $validated['email'],
                    'password' => Hash::make('tutor123'), // Password por defecto
                    'role_id' => $tutorRole->id,
                ]);
                $userId = $user->id;
            }

            $validated['user_id'] = $userId;
            $tutor = Tutor::create($validated);

            if ($userId) {
                $user = User::find($userId);
                $user->update([
                    'userable_type' => Tutor::class,
                    'userable_id' => $tutor->id,
                ]);
            }
        });

        return redirect()->route('admin.tutores')->with('success', 'Tutor creado exitosamente');
    }

    public function edit($id)
    {
        $tutor = Tutor::findOrFail($id);
        return response()->json($tutor);
    }

    public function update(Request $request, $id)
    {
        $tutor = Tutor::findOrFail($id);
        
        $validated = $request->validate([
            'nombres' => 'required|string|max:50',
            'apellido_paterno' => 'required|string|max:40',
            'apellido_materno' => 'required|string|max:40',
            'ci' => 'required|string|max:20|unique:tutores,ci,' . $id,
            'celular' => 'nullable|string|max:20',
            'email' => 'nullable|email|unique:tutores,email,' . $id,
            'direccion' => 'nullable|string|max:200',
            'ocupacion' => 'nullable|string|max:80',
        ]);

        $tutor->update($validated);

        return redirect()->route('admin.tutores')->with('success', 'Tutor actualizado exitosamente');
    }

    public function destroy($id)
    {
        $tutor = Tutor::findOrFail($id);
        $tutor->delete();

        return redirect()->route('admin.tutores')->with('success', 'Tutor eliminado exitosamente');
    }

    public function getEstudiantes($id)
    {
        $tutor = Tutor::with(['estudiantes' => function($query) {
            $query->with(['inscripciones' => function($q) {
                $q->where('estado', 'activo')->with('paralelo.curso');
            }]);
        }])->findOrFail($id);

        return response()->json([
            'tutor' => $tutor,
            'estudiantes' => $tutor->estudiantes
        ]);
    }
}
