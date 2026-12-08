<?php

namespace App\Livewire\Asignador;

use App\Models\Plantilla;
use App\Traits\DataTable;
use App\Traits\Interact;
use Flux\Flux;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use App\Services\DesarrolloSocialService;
use Illuminate\Support\Collection;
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
        ['index' => 'cursos_count', 'label' => 'Cursos'],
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
            'cursos_count',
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
            ->withCount([
                'preguntas',
                'cursos',
            ]);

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
        unset(
            $this->plantillaVistaPrevia,
            $this->cursosVistaPrevia
        );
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
                'cursos',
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
        unset(
            $this->plantillaVistaPrevia,
            $this->cursosVistaPrevia
        );
        Flux::modal('vista-previa-plantilla')->close();
    }

    /* Vista previa de los cursos */
    #[Computed]
    public function cursosVistaPrevia(): Collection
    {
        $plantilla = $this->plantillaVistaPrevia;

        if (!$plantilla || $plantilla->cursos->isEmpty()) {
            return collect();
        }

        // IDs guardados en la base de datos local
        $idsVinculados = $plantilla->cursos
            ->pluck('detalle_curso_id')
            ->map(fn($id) => (int) $id);

        try {

            // Consultar los recursos del programa
            $cursosApi = $plantilla->programa_id
                ? app(DesarrolloSocialService::class)
                ->recursos((int) $plantilla->programa_id)
                ->keyBy(fn($detalle) => (int) $detalle['id'])
                : collect();

            // Relacionar los cursos guardados con la API
            return $idsVinculados->map(function ($id) use ($cursosApi) {

                return [
                    'detalle_curso_id' => $id,
                    'informacion' => $cursosApi->get($id),
                ];
            })->values();
        } catch (\Exception $e) {

            report($e);

            return $idsVinculados->map(fn($id) => [
                'detalle_curso_id' => $id,
                'informacion' => null,
            ]);
        }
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
