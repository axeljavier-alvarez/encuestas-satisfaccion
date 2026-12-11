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
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

use Livewire\Component;

class PlantillasAsignadas extends Component
{
    use DataTable, Interact;

    #[Locked]
    public ?int $plantillaVistaPreviaId = null;

    #[Locked]
    public ?int $plantillaPublicacionId = null;

    public array $headers = [
        ['index' => 'id', 'label' => '#'],
        ['index' => 'codigo', 'label' => 'Código'],
        ['index' => 'nombre', 'label' => 'Nombre'],
        ['index' => 'escuela', 'label' => 'Escuela'],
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
            'escuela',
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
            'escuela',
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

    /* abrir modal de publicación */
    public function confirmarPublicacion(int $id): void
    {
        $plantilla = $this->consultaPlantillas()
            ->findOrFail($id);
        $this->plantillaPublicacionId = $plantilla->id;
        $this->resetValidation();
        unset($this->plantillaPublicacion);
        Flux::modal('publicar-plantilla')->show();
    }

    /* obtener plantilla a publicar*/
    #[Computed]
    public function plantillaPublicacion(): ?Plantilla
    {
        if ($this->plantillaPublicacionId === null) {
            return null;
        }

        return $this->consultaPlantillas()
            ->withCount([
                'preguntas',
                'cursos',
            ])
            ->findOrFail($this->plantillaPublicacionId);
    }

    /* publicar plantilla */
    public function publicarPlantilla(): void
    {
        DB::transaction(function () {
            /* obtener plantilla asignada */
            $plantilla = $this->consultaPlantillas()
                ->lockForUpdate()
                ->findOrFail($this->plantillaPublicacionId);
            /* validar estado */
            if ($plantilla->estado !== 'borrador') {
                throw ValidationException::withMessages([
                    'publicacion' => 'Solamente se pueden publicar plantillas en borrador.'
                ]);
            }
            /* cargar preguntas y cursos */
            $plantilla->load([
                'preguntas.configuracionesRespuesta',
                'cursos',
            ]);
            /* validar cantidad de preguntas */
            $preguntas = $plantilla->preguntas;

            if($preguntas->count() < 2 || $preguntas->count() > 10){
                throw ValidationException::withMessages([
                    'publicacion' => 'La plantilla debe tener entre 2 y 10 preguntas.'
                ]);
            }
            /* validar preguntas predeterminadas */
            $codigos = $preguntas->pluck('codigo');
            if(
                !$codigos->contains('REC-01') ||
                !$codigos->contains('ATR-01')
            ){
                throw ValidationException::withMessages([
                    'publicacion' => 'La plantilla debe incluir las preguntas predeterminadas'
                ]);
            }
            /* validar configuraciones de respuesta */
            foreach($preguntas as $pregunta){
               $configuracion = $pregunta
                ->configuracionesRespuesta 
                ->firstWhere(
                    'tipo_respuesta_id',
                    $pregunta->pivot->tipo_respuesta_id
                );
                
                if(!$configuracion){
                    throw ValidationException::withMessages([
                        'publicacion' => 'Todas las preguntas deben tener un tipo de respuesta válido',
                    ]);
                }
            }
            /* validar cursos vinculados */
            $cursos = $plantilla->cursos;

            if($cursos->isEmpty()){
                throw ValidationException::withMessages([
                    'publicacion' => 'Debe vincular al menos un curso antes de publicar.'
                ]);
            }
            /* generar un token público por cada curso */
            foreach($cursos as $curso){
                if(!$curso->token_publico){
                    $curso->update([
                        'token_publico' => Str::random(64),
                    ]);
                }
            }
            /* actualizar estado de la plantilla */
            $plantilla->update([
                'estado' => 'publicada'
            ]);
        });
        /* actualizar listado */
        unset(
            $this->rows,
            $this->plantillaVistaPrevia,
            $this->cursosVistaPrevia
        );
        /* cerrar modal */
        $this->cerrarPublicacion();

        /* mostrar mensaje */
        $this->dispatch(
            'mostrar-mensaje',
            mensaje: 'Encuesta publicada correctamente.',
            tipo: 'success'
        );
    }

    /* cerrar modal de publicación */
    public function cerrarPublicacion(): void
    {
        $this->plantillaPublicacionId = null;
        unset($this->plantillaPublicacion);
        $this->resetValidation();
        Flux::modal('publicar-plantilla')->close();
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
