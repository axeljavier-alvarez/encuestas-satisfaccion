<?php

namespace App\Livewire\Publico;


use App\Models\PlantillaCurso;
use App\Services\DesarrolloSocialService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.encuesta-publica')]
class EncuestaPublica extends Component
{
    #[Locked]
    public string $token;

    public array $respuestas = [];

    public array $respuestasAdicionales = [];

    public function mount(string $token): void
    {
        $this->token = $token;
        $this->obtenerEncuesta();
    }

     /* OBTENER ENCUESTA PUBLICADA */
    private function obtenerEncuesta(): PlantillaCurso
    {
        return PlantillaCurso::query()
            ->where('token_publico', $this->token)
            ->whereHas('plantilla', function ($query) {

                $query->where('estado', 'publicada');

            })
            ->with([
                'plantilla.preguntas.factor',
                'plantilla.preguntas.configuracionesRespuesta.tipoRespuesta',
                'plantilla.preguntas.configuracionesRespuesta.opcionesRespuesta',
                'plantilla.preguntas.configuracionesRespuesta.escala',
            ])
            ->firstOrFail();
    }

    public function render()
    {
        return view('livewire.publico.encuesta-publica');
    }
}
