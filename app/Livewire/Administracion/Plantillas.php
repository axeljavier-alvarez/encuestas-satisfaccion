<?php

namespace App\Livewire\Administracion;

use App\Models\{Plantilla, User};
use App\Traits\{DataTable, Interact};
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
// para la api
use App\Services\DesarrolloSocialService;
use Illuminate\Support\Collection;


use Flux\Flux;

class Plantillas extends Component
{
    use DataTable, Interact;

    public ?int $plantillaId = null;
    public string $nombre = '';
    public string $descripcion = '';
    public ?int $asignadorId = null;

    // Dependencia y programa seleccionados
    public ?int $dependenciaId = null;
    public ?int $programaId = null;

    // Configuración de las series institucionales
    private const SERIES = [
        4  => ['serie' => 1, 'prefijo' => 'DDS'],
        5  => ['serie' => 2, 'prefijo' => 'DEC'],
        8  => ['serie' => 4, 'prefijo' => 'SAS'],
        41 => ['serie' => 5, 'prefijo' => 'Convivencia Social'],
        6  => ['serie' => 6, 'prefijo' => 'DMM'],
    ];

    // Propiedades para cambiar el estado
    public ?int $plantillaEstadoId = null;
    public string $nombrePlantillaEstado = '';
    public string $estadoActualPlantilla = '';
    public string $nuevoEstadoPlantilla = '';



    public array $estadosDisponibles = [
        'borrador' => 'Borrador',
        'publicada' => 'Publicada',
        'inactiva' => 'Inactiva',
    ];

    // Contenido de la tabla
    public array $headers = [
        ['index' => 'id', 'label' => '#'],
        ['index' => 'codigo', 'label' => 'Código'],
        ['index' => 'nombre', 'label' => 'Nombre'],
        ['index' => 'descripcion', 'label' => 'Descripción'],
        ['index' => 'usuarios.name', 'label' => 'Asignador'],
        ['index' => 'preguntas_count', 'label' => 'Preguntas'],
        ['index' => 'estado', 'label' => 'Estado'],
        [
            'index' => 'created_at',
            'label' => 'Fecha de creación',
            'format' => 'date',
        ],
        ['index' => 'actions', 'label' => 'Acciones'],
    ];

    // Columnas que permiten ordenamiento
    protected function tableSortableColumns(): array
    {
        return [
            'id',
            'codigo',
            'nombre',
            'estado',
            'created_at'
        ];
    }

    // Columnas disponibles para filtros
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

    /**
     * Obtener las plantillas para la tabla.
     */
    #[Computed]
    public function rows()
    {
        $query = Plantilla::query()->with('usuarios')->withCount('preguntas');

        $query->filterAdvance($this->headers, [
            'search' => $this->search,
            'filters' => $this->processFilters(),
            'sort' => [
                'field' => $this->sortBy,
                'direction' => $this->sortDirection,
            ],
        ]);

        // Priorizar las plantillas publicadas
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

    /**
     * Limpiar los datos del formulario.
     */
    public function resetData(): void
    {
        $this->reset([
            'plantillaId',
            'nombre',
            'descripcion',
            'asignadorId',
            'dependenciaId',
            'programaId',
        ]);

        unset($this->programasDisponibles);
        $this->resetValidation();
    }

    /**
     * Abrir el modal para crear una plantilla.
     */
    public function abrirNuevaPlantilla(): void
    {
        $this->resetData();

        Flux::modal('nueva-plantilla')->show();
    }

    /**
     * Cerrar el modal de plantillas.
     */
    public function cerrarNuevaPlantilla(): void
    {
        $this->resetData();

        Flux::modal('nueva-plantilla')->close();
    }

    /**
     * Generar un código consecutivo según la serie.
     *
     * Ejemplo: SB-112, SB-113, SB-114.
     */
    private function generarCodigo(int $serie): string
    {
        $inicio = $serie * 100;
        $fin = $inicio + 99;

        $ultimoNumero = Plantilla::query()
            ->where('codigo', 'like', "SB-{$serie}%")
            ->pluck('codigo')
            ->filter(function ($codigo) use ($serie) {
                return preg_match(
                    "/^SB-{$serie}[0-9]{2}$/",
                    $codigo
                );
            })
            ->map(
                fn($codigo) =>
                (int) substr($codigo, 3)
            )
            ->max();

        $siguiente = $ultimoNumero === null
            ? $inicio
            : $ultimoNumero + 1;

        if ($siguiente > $fin) {
            throw ValidationException::withMessages([
                'dependenciaId' =>
                'La dependencia no tiene códigos disponibles.',
            ]);
        }

        return 'SB-' . $siguiente;
    }

    /**
     * Guardar o actualizar una plantilla.
     */
    public function guardar(): void
    {
        $this->asignadorId = filled($this->asignadorId)
            ? $this->asignadorId
            : null;

        $this->validate([
            'descripcion' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'dependenciaId' => [
                'required',
                'integer',
                'min:1',
            ],

            'programaId' => [
                'required',
                'integer',
                'min:1',
            ],

            'asignadorId' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')
                    ->where('rol', 'asignador')
                    ->where('activo', true),
            ],

        ], [
            'dependenciaId.required' =>
            'Seleccione una dependencia.',

            'programaId.required' =>
            'Seleccione un programa.',

            'asignadorId.exists' =>
            'El asignador seleccionado no está disponible.',
        ]);

        // Consultar los datos de la API
        $servicio = app(DesarrolloSocialService::class);

        // Verificar que exista la dependencia
        $dependencia = $servicio->dependencia(
            $this->dependenciaId
        );

        if (!$dependencia) {
            throw ValidationException::withMessages([
                'dependenciaId' =>
                'La dependencia seleccionada no está disponible.',
            ]);
        }

        // Verificar que el programa pertenezca a la dependencia
        $programa = $servicio
            ->programas($this->dependenciaId)
            ->firstWhere('id', $this->programaId);

        if (!$programa) {
            throw ValidationException::withMessages([
                'programaId' =>
                'El programa seleccionado no pertenece a la dependencia o no está activo.',
            ]);
        }

        $mensaje = DB::transaction(function () use ($programa) {

            $datos = [
                'dependencia_id' => $this->dependenciaId,
                'programa_id' => $this->programaId,
                'descripcion' => trim($this->descripcion) ?: null,
            ];

            if ($this->plantillaId !== null) {

                // Actualizar plantilla existente
                $plantilla = Plantilla::findOrFail(
                    $this->plantillaId
                );

                $plantilla->update($datos);

                $mensaje = 'Plantilla actualizada correctamente';
            } else {

                // Obtener la serie institucional
                $configuracion = self::SERIES[$this->dependenciaId] ?? null;

                if ($configuracion === null) {
                    throw ValidationException::withMessages([
                        'dependenciaId' =>
                        'Esta dependencia todavía no tiene una serie institucional configurada.',
                    ]);
                }

                // Generar código consecutivo
                $codigo = $this->generarCodigo(
                    $configuracion['serie']
                );

                // Generar nombre utilizando el programa de la API
                $nombre = implode('-', [
                    $codigo,
                    $configuracion['prefijo'],
                    trim($programa->nombre),
                ]);

                if (mb_strlen($nombre) > 150) {
                    throw ValidationException::withMessages([
                        'programaId' =>
                        'El nombre generado supera los 150 caracteres.',
                    ]);
                }

                // Crear plantilla
                $plantilla = Plantilla::create([
                    ...$datos,
                    'codigo' => $codigo,
                    'nombre' => $nombre,
                    'estado' => 'borrador',
                ]);

                $mensaje = 'Plantilla guardada correctamente';
            }

            // Asociar o retirar el asignador
            $plantilla->usuarios()->sync(
                filled($this->asignadorId)
                    ? [$this->asignadorId]
                    : []
            );

            return $mensaje;
        });

        unset($this->rows);

        Flux::modal('nueva-plantilla')->close();

        $this->resetData();

        $this->dispatch(
            'mostrar-mensaje',
            mensaje: $mensaje,
            tipo: 'success'
        );
    }


    /**
     * Cargar los datos de una plantilla existente.
     */
    public function editar(int $id): void
    {
        $this->resetData();

        $plantilla = Plantilla::query()
            ->with('usuarios')
            ->findOrFail($id);

        $this->plantillaId = $plantilla->id;
        $this->nombre = $plantilla->nombre;
        $this->descripcion = $plantilla->descripcion ?? '';

        // Cargar identificadores externos
        $this->dependenciaId = $plantilla->dependencia_id;
        $this->programaId = $plantilla->programa_id;

        $this->asignadorId = $plantilla->usuarios
            ->firstWhere('rol', 'asignador')
            ?->id;

        Flux::modal('nueva-plantilla')->show();
    }

    /**
     * Abrir el modal para cambiar el estado.
     */
    public function confirmarCambioEstado(int $id): void
    {
        $this->resetValidation();

        $plantilla = Plantilla::findOrFail($id);

        $this->plantillaEstadoId = $plantilla->id;
        $this->nombrePlantillaEstado = $plantilla->nombre;
        $this->estadoActualPlantilla = $plantilla->estado;
        $this->nuevoEstadoPlantilla = $plantilla->estado;

        Flux::modal('cambiar-estado-plantilla')->show();
    }

    /**
     * Actualizar el estado de una plantilla.
     */
    public function cambiarEstadoPlantilla(): void
    {
        if ($this->plantillaEstadoId === null) {
            return;
        }

        $this->validate([
            'nuevoEstadoPlantilla' => [
                'required',
                Rule::in([
                    'borrador',
                    'publicada',
                    'inactiva',
                ]),
            ],
        ], [], [
            'nuevoEstadoPlantilla' =>
            'estado de la plantilla',
        ]);

        $plantilla = Plantilla::findOrFail(
            $this->plantillaEstadoId
        );

        $plantilla->update([
            'estado' => $this->nuevoEstadoPlantilla,
        ]);

        unset($this->rows);

        $this->cerrarCambioEstado();

        $this->dispatch(
            'mostrar-mensaje',
            mensaje: 'Estado de la plantilla actualizado correctamente',
            tipo: 'success'
        );
    }

    /**
     * Cerrar el modal de cambio de estado.
     */
    public function cerrarCambioEstado(): void
    {
        $this->reset([
            'plantillaEstadoId',
            'nombrePlantillaEstado',
            'estadoActualPlantilla',
            'nuevoEstadoPlantilla',
        ]);

        $this->resetValidation();

        Flux::modal('cambiar-estado-plantilla')->close();
    }

    /* FUNCIONES PARA LA API */
    /* obtener las dependencias disponibles desde la api */
    #[Computed]
    public function dependenciasDisponibles(): Collection
    {
        return app(DesarrolloSocialService::class)
            ->dependencias()
            ->filter(function ($dependencia) {

                return collect($dependencia->programas ?? [])
                    ->where('estado', 'A')
                    ->isNotEmpty();
            })
            ->sortBy('nombre')
            ->values();
    }

    /* obtener los programas de la dependencia seleccionada */
    #[Computed]
    public function programasDisponibles(): Collection
    {
        if ($this->dependenciaId === null) {
            return collect();
        }

        return app(DesarrolloSocialService::class)
            ->programas($this->dependenciaId);
    }
    /* limpiar el programa al cambiar de dependencia */
    public function updatedDependenciaId(): void
    {
        $this->programaId = null;

        unset($this->programasDisponibles);

        $this->resetValidation();
    }
    /**
     * Renderizar la vista.
     */
    public function render()
    {
        $estadisticas = Plantilla::query()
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

        $asignadores = User::query()
            ->where('rol', 'asignador')
            ->where('activo', true)
            ->orderBy('name')
            ->get();

        return view('livewire.administracion.plantillas', [
            'estadisticas' => $estadisticas,
            'asignadores' => $asignadores,
        ]);
    }
}
