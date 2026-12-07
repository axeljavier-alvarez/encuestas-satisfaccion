<?php

namespace App\Livewire\Asignador;

use App\Models\Plantilla;
use App\Services\DesarrolloSocialService;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ConfigurarCursos extends Component
{
    #[Locked]
    public int $plantillaId;
    public string $search = '';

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
        $programaId = $this->plantilla->programa_id;
        if ($programaId === null) {
            return collect();
        }
        $cursos = app(DesarrolloSocialService::class)
            ->recursos($programaId);

        if (filled($this->search)) {

            $busqueda = mb_strtolower(trim($this->search));

            $cursos = $cursos->filter(
                function ($detalle) use ($busqueda) {

                    $campos = [
                        data_get($detalle, 'id'),
                        data_get($detalle, 'curso.nombre'),
                        data_get($detalle, 'seccion'),
                        data_get($detalle, 'modalidad'),
                        data_get($detalle, 'sede.nombre'),
                        data_get($detalle, 'sede.zona.descripcion'),
                    ];

                    return collect($campos)->contains(
                        fn($valor) => str_contains(
                            mb_strtolower((string) $valor),
                            $busqueda
                        )
                    );
                }
            );
        }

        return $cursos
        ->sortBy('curso.nombre')
        ->values();
    }



    public function render()
    {
        return view('livewire.asignador.configurar-cursos');
    }
}
