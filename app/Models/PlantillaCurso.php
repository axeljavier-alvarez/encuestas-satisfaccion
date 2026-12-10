<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlantillaCurso extends Model
{
    protected $table = 'plantilla_curso';

    protected $fillable = [
        'plantilla_id',
        'detalle_curso_id',
        'token_publico'
    ];

    protected $casts = [
        'plantilla_id' => 'integer',
        'detalle_curso_id' => 'integer',
    ];

    public function plantilla(): BelongsTo
    {
        return $this->belongsTo(Plantilla::class);
    }

    /* obtener enlace publico */
    public function getEnlacePublicoAttribute(): ?string
    {
        if(!$this->token_publico ||
        $this->plantilla->estado !== 'publicada'){
            return null;
        }

        return route('encuesta.publica', [
            'token' => $this->token_publico,
        ]);
    }
}