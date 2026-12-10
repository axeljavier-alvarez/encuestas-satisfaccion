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

    /* obtener encuesta publicada */
    // private function obtenerEncuesta(): PlantillaCurso
    // {
    //     return PlantillaCurso::query()
    //     ->where('token_publico', $this->token)
    //     ->whereHas('')

    // }

    public function render()
    {
        return view('livewire.publico.encuesta-publica');
    }
}
