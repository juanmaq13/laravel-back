<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== DIAGNÓSTICO DE DATOS ===\n\n";

// Verificar año académico activo
$anioActivo = App\Models\AnioAcademico::where('estado', 'activo')->first();
echo "Año académico activo: " . ($anioActivo ? $anioActivo->anio : "NINGUNO") . "\n\n";

// Verificar estudiantes 35 y 36
foreach ([35, 36] as $id) {
    echo "--- Estudiante ID: $id ---\n";
    $estudiante = App\Models\Estudiante::find($id);
    
    if (!$estudiante) {
        echo "NO EXISTE\n\n";
        continue;
    }
    
    echo "Nombre: " . $estudiante->nombres . "\n";
    
    // Verificar matrículas
    $matriculas = $estudiante->matriculas()->where('estado', 1)->get();
    echo "Matrículas activas: " . $matriculas->count() . "\n";
    
    if ($matriculas->count() > 0) {
        foreach ($matriculas as $mat) {
            echo "  - Matrícula ID: " . $mat->id_matricula;
            echo " | Año: " . ($mat->anioAcademico ? $mat->anioAcademico->anio : 'N/A');
            echo " | Estado año: " . ($mat->anioAcademico ? $mat->anioAcademico->estado : 'N/A');
            echo "\n";
        }
    }
    
    // Verificar matrícula actual
    $matriculaActual = $estudiante->matriculaActual()->first();
    echo "Matrícula actual (método): " . ($matriculaActual ? $matriculaActual->id_matricula : "NINGUNA") . "\n";
    
    if ($matriculaActual) {
        // Verificar calificaciones
        $calificaciones = App\Models\Calificacion::where('id_matricula', $matriculaActual->id_matricula)->count();
        echo "Calificaciones: $calificaciones\n";
        
        // Verificar asistencias
        $asistencias = App\Models\Asistencia::where('id_matricula', $matriculaActual->id_matricula)->count();
        echo "Asistencias: $asistencias\n";
    }
    
    echo "\n";
}
