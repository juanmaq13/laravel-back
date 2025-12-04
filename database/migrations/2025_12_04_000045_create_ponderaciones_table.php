<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ponderaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asignacion_id')->constrained('asignaciones_docente')->onDelete('cascade');
            $table->string('bimestre', 2); // 1, 2, 3, 4
            
            // Descripciones de los 16 items
            for ($i = 1; $i <= 16; $i++) {
                $table->string("item_{$i}_descripcion", 100)->nullable();
            }
            
            $table->timestamps();
            
            $table->unique(['asignacion_id', 'bimestre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ponderaciones');
    }
};
