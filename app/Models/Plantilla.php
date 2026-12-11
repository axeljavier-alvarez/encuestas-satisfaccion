<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\Searchable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plantilla extends Model
{
    use Searchable;

    protected $table = 'plantillas';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'dependencia_id',
        'programa_id',
        'escuela',
        'estado',
    ];


    protected $casts = [
        'dependencia_id' => 'integer',
        'programa_id' => 'integer',
    ];



    public function usuarios()
    {
        return $this->belongsToMany(
            User::class,
            'plantilla_usuario',
            'plantilla_id',
            'user_id'
        )->withTimestamps();
    }


    public function preguntas()
    {
        return $this->belongsToMany(
            Pregunta::class,
            'plantilla_pregunta',
            'plantilla_id',
            'pregunta_id'
        )
            ->withPivot('orden', 'tipo_respuesta_id')
            ->withTimestamps()
            ->orderByPivot('orden');
    }

    public function cursos(): HasMany
    {
        return $this->hasMany(
            PlantillaCurso::class,
            'plantilla_id'
        );
    }

}
