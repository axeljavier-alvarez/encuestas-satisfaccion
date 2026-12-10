<?php

namespace App\Livewire\Asignador;

use App\Models\Plantilla;
use App\Services\DesarrolloSocialService;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

class EnlacesEncuesta extends Component
{
    #[Locked]
    public int $plantillaId;

     public function mount(int $plantilla): void
    {
        $this->plantillaId = $plantilla;
        $this->obtenerPlantilla();
    }

    private function obtenerPlantilla(): Plantilla
    {
        return Plantilla::query()
            ->whereHas('usuarios', function ($query) {

                $query->where('users.id', auth()->id());

            })
            ->where('estado', 'publicada')
            ->with('cursos.plantilla')
            ->findOrFail($this->plantillaId);
    }

    #[Computed]
    public function plantilla(): Plantilla
    {
        return $this->obtenerPlantilla();
    }

    #[Computed]
    public function cursos(): Collection
    {
        $plantilla = $this->plantilla;

        $cursosApi = $plantilla->programa_id
            ? app(DesarrolloSocialService::class)
                ->recursos((int) $plantilla->programa_id)
                ->keyBy(fn ($detalle) => (int) $detalle['id'])
            : collect();

        return $plantilla->cursos->map(function ($curso) use ($cursosApi) {

            return [
                'id' => $curso->id,
                'detalle_curso_id' => $curso->detalle_curso_id,
                'enlace' => $curso->enlace_publico,
                'informacion' => $cursosApi->get(
                    $curso->detalle_curso_id
                ),
            ];

        })->values();
    }

    public function render()
    {
        return view('livewire.asignador.enlaces-encuesta');
    }
}
