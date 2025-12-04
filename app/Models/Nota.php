<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Nota extends Model
{
    protected $table = 'notas';

    protected $fillable = [
        'estudiante_id', 'materia_id', 'inscripcion_id', 'bimestre',
        'item_1', 'item_2', 'item_3', 'item_4', 'item_5', 'item_6', 'item_7', 'item_8',
        'item_9', 'item_10', 'item_11', 'item_12', 'item_13', 'item_14', 'item_15', 'item_16',
        'promedio_ser', 'promedio_saber', 'promedio_hacer', 'promedio_decidir',
        'autoevaluacion_ser', 'autoevaluacion_decidir', 'nota_final', 'literal', 'observaciones',
    ];

    protected $casts = [
        'promedio_ser' => 'decimal:2',
        'promedio_saber' => 'decimal:2',
        'promedio_hacer' => 'decimal:2',
        'promedio_decidir' => 'decimal:2',
        'nota_final' => 'decimal:2',
    ];

    public function estudiante(): BelongsTo { return $this->belongsTo(Estudiante::class); }
    public function materia(): BelongsTo { return $this->belongsTo(Materia::class); }
    public function inscripcion(): BelongsTo { return $this->belongsTo(InscripcionEst::class, 'inscripcion_id'); }
}
