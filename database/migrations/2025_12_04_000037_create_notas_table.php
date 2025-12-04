<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estudiante_id')->constrained('estudiantes')->onDelete('cascade');
            $table->foreignId('materia_id')->constrained('materias')->onDelete('cascade');
            $table->foreignId('inscripcion_id')->constrained('inscripcion_est')->onDelete('cascade');
            $table->string('bimestre', 2); // 1, 2, 3, 4
            
            // Items de evaluación (16 items)
            for ($i = 1; $i <= 16; $i++) {
                $table->tinyInteger("item_$i")->nullable();
            }
            
            // Promedios
            $table->decimal('promedio_ser', 5, 2)->default(0);
            $table->decimal('promedio_saber', 5, 2)->default(0);
            $table->decimal('promedio_hacer', 5, 2)->default(0);
            $table->decimal('promedio_decidir', 5, 2)->default(0);
            
            // Autoevaluaciones
            $table->tinyInteger('autoevaluacion_ser')->nullable();
            $table->tinyInteger('autoevaluacion_decidir')->nullable();
            
            // Nota final
            $table->decimal('nota_final', 5, 2)->default(0);
            $table->string('literal', 20)->nullable();
            $table->text('observaciones')->nullable();
            
            $table->timestamps();
            
            $table->index(['estudiante_id', 'bimestre']);
            $table->unique(['estudiante_id', 'materia_id', 'inscripcion_id', 'bimestre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notas');
    }
};
