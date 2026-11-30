<?php

namespace App\Livewire\Asignador;

use App\Models\Plantilla;
use App\Traits\DataTable;
use App\Traits\Interact;
use Flux\Flux;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

class PlantillasAsignadas extends Component
{
    use DataTable, Interact;

    #[Locked]
    public ?int $plantillaVistaPreviaId = null;

    public array $headers = [
        ['index' => 'id', 'label' => '#'],
        ['index' => 'codigo', 'label' => 'Código'],
        ['index' => 'nombre', 'label' => 'Nombre'],
        ['index' => 'descripcion', 'label' => 'Descripción'],
        ['index' => 'preguntas_count', 'label' => 'Preguntas'],
        ['index' => 'estado', 'label' => 'Estado'],
        [
            'index' => 'created_at',
            'label' => 'Fecha de creación',
            'format' => 'date',
        ],
        ['index' => 'actions', 'label' => 'Acciones'],
    ];

    protected function tableSortableColumns(): array
    {
        return [
            'id',
            'codigo',
            'nombre',
            'preguntas_count',
            'estado',
            'created_at',
        ];
    }

    protected function tableFilterableColumns(): array
    {
        return [
            'id',
            'codigo',
            'nombre',
            'descripcion',
            'estado',
        ];
    }

    private function consultaPlantillas(): Builder
    {
        return Plantilla::query()
            ->whereHas('usuarios', function ($query) {
                $query->where('users.id', auth()->id());
            });
    }

    #[Computed]
    public function rows()
    {
        $query = $this->consultaPlantillas()
            ->withCount('preguntas');

        $query->filterAdvance($this->headers, [
            'search' => $this->search,
            'filters' => $this->processFilters(),
            'sort' => [
                'field' => $this->sortBy,
                'direction' => $this->sortDirection,
            ],
        ]);

        if ($this->sortBy === 'id') {
            $query->reorder()
                ->orderByRaw("
                    CASE
                        WHEN estado = 'publicada' THEN 1
                        WHEN estado = 'borrador' THEN 2
                        WHEN estado = 'inactiva' THEN 3
                        ELSE 4
                    END
                ")
                ->orderBy('id', $this->sortDirection);
        }

        return $query->paginate($this->getPerPage());
    }

    /* VISTA PREVIA DE FORM */
    public function verVistaPrevia(int $id): void
    {
        $plantilla = $this->consultaPlantillas()
            ->findOrFail($id);
        $this->plantillaVistaPreviaId = $plantilla->id;
        unset($this->plantillaVistaPrevia);
        Flux::modal('vista-previa-plantilla')->show();
    }

    /* funcion como si fuera una variable */
    #[Computed]
    public function plantillaVistaPrevia(): ?Plantilla
    {
        if ($this->plantillaVistaPreviaId === null) {
            return null;
        }

        return $this->consultaPlantillas()
            ->with([
                'preguntas.factor',
                'preguntas.configuracionesRespuesta.tipoRespuesta',
                'preguntas.configuracionesRespuesta.opcionesRespuesta',
                'preguntas.configuracionesRespuesta.escala',
            ])
            ->findOrFail($this->plantillaVistaPreviaId);
    }

    public function cerrarVistaPrevia(): void
    {
        $this->plantillaVistaPreviaId = null;
        unset($this->plantillaVistaPrevia);
        Flux::modal('vista-previa-plantilla')->close();
    }

    public function render()
    {
        $estadisticas = $this->consultaPlantillas()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("
                SUM(
                    CASE WHEN estado = 'borrador'
                    THEN 1 ELSE 0 END
                ) as borradores
            ")
            ->selectRaw("
                SUM(
                    CASE WHEN estado = 'publicada'
                    THEN 1 ELSE 0 END
                ) as publicadas
            ")
            ->selectRaw("
                SUM(
                    CASE WHEN estado = 'inactiva'
                    THEN 1 ELSE 0 END
                ) as inactivas
            ")
            ->first();

        return view('livewire.asignador.plantillas-asignadas', [
            'estadisticas' => $estadisticas,
        ]);
    }
}
