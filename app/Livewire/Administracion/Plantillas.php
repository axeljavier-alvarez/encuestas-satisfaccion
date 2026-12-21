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
use Livewire\Attributes\Locked;

use Flux\Flux;

class Plantillas extends Component
{
    use DataTable, Interact;

    #[Locked]
    public ?int $plantillaVistaPreviaId = null;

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
        2  => ['serie' => 3, 'prefijo' => 'DSB'],
        8  => ['serie' => 4, 'prefijo' => 'SAS'],
        41 => ['serie' => 5, 'prefijo' => 'Convivencia Social'],
        6  => ['serie' => 6, 'prefijo' => 'DMM'],
        21 => ['serie' => 9, 'prefijo' => 'UME'],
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
        ['index' => 'escuela', 'label' => 'Escuela'],
        ['index' => 'descripcion', 'label' => 'Descripción'],
        ['index' => 'usuarios.name', 'label' => 'Asignador'],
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

    // Columnas que permiten ordenamiento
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
            'escuela',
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
        unset($this->programaSeleccionado);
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
        $inicio = $serie * 1000;
        $fin = $inicio + 999;

        $ultimoNumero = Plantilla::query()
            ->where('codigo', 'like', "SB-{$serie}%")
            ->pluck('codigo')
            ->filter(function ($codigo) use ($serie) {
                return preg_match(
                    "/^SB-{$serie}[0-9]{3}$/",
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

        // Verificar plantilla antes de editar
        if ($this->plantillaId !== null) {

            $plantilla = Plantilla::findOrFail(
                $this->plantillaId
            );

            if ($plantilla->estado !== 'borrador') {

                $this->cerrarNuevaPlantilla();

                $this->dispatch(
                    'mostrar-mensaje',
                    mensaje: 'Solo se pueden editar plantillas en borrador.',
                    tipo: 'error'
                );

                return;
            }

            // Conservar la dependencia original
            $this->dependenciaId = $plantilla->dependencia_id;
        }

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

        // verificar que el programa tenga cursos asociados
        if ($servicio->recursos($this->programaId)->isEmpty()) {

            throw ValidationException::withMessages([
                'programaId' =>
                'El programa seleccionado no tiene cursos disponibles o no fue posible consultarlos.',
            ]);
        }

        // Obtener la serie institucional
        $configuracion = self::SERIES[$this->dependenciaId] ?? null;

        if ($configuracion === null) {

            throw ValidationException::withMessages([
                'dependenciaId' =>
                'Esta dependencia todavía no tiene una serie institucional configurada.',
            ]);
        }

        $mensaje = DB::transaction(function () use (
            $programa,
            $configuracion
        ) {

            $datos = [
                'programa_id' => $this->programaId,

                'escuela' => filled($programa->escuela ?? null)
                    ? trim($programa->escuela)
                    : null,

                'descripcion' => trim($this->descripcion) ?: null,
            ];

            if ($this->plantillaId !== null) {

                // Obtener y bloquear la plantilla durante la actualización
                $plantilla = Plantilla::query()
                    ->lockForUpdate()
                    ->findOrFail($this->plantillaId);

                // Verificar nuevamente el estado
                if ($plantilla->estado !== 'borrador') {

                    throw ValidationException::withMessages([
                        'programaId' =>
                        'Solo se pueden editar plantillas en borrador.',
                    ]);
                }

                // Verificar que la dependencia no haya cambiado
                if ((int) $plantilla->dependencia_id !== $this->dependenciaId) {

                    throw ValidationException::withMessages([
                        'programaId' =>
                        'La dependencia de la plantilla no puede modificarse.',
                    ]);
                }

                // Verificar si se está cambiando el programa
                if ((int) $plantilla->programa_id !== $this->programaId) {

                    // Evitar inconsistencias con los cursos vinculados
                    if ($plantilla->cursos()->exists()) {

                        throw ValidationException::withMessages([
                            'programaId' =>
                            'Debe retirar los cursos vinculados antes de cambiar el programa.',
                        ]);
                    }

                    // Actualizar nombre conservando el código original
                    $nombre = implode('-', [
                        $plantilla->codigo,
                        $configuracion['prefijo'],
                        trim($programa->nombre),
                    ]);

                    if (mb_strlen($nombre) > 150) {

                        throw ValidationException::withMessages([
                            'programaId' =>
                            'El nombre generado supera los 150 caracteres.',
                        ]);
                    }

                    $datos['nombre'] = $nombre;
                }

                // Actualizar plantilla existente
                $plantilla->update($datos);

                $mensaje = 'Plantilla actualizada correctamente';
            } else {

                // Generar código consecutivo
                $codigo = $this->generarCodigo(
                    $configuracion['serie']
                );

                // Generar nombre utilizando el programa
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
                    'dependencia_id' => $this->dependenciaId,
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

        // Solo permitir editar plantillas en borrador
        if ($plantilla->estado !== 'borrador') {

            $mensaje = match ($plantilla->estado) {
                'publicada' => 'No se puede editar una plantilla publicada.',
                'inactiva' => 'No se puede editar una plantilla inactiva.',
                default => 'Solo se pueden editar plantillas en borrador.',
            };

            $this->dispatch(
                'mostrar-mensaje',
                mensaje: $mensaje,
                tipo: 'error'
            );

            return;
        }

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
            ->dependencias();
    }

    /* obtener los programas de la dependencia seleccionada */
    #[Computed]
    public function programasDisponibles(): Collection
    {
        if ($this->dependenciaId === null) {
            return collect();
        }

        return app(DesarrolloSocialService::class)
            ->programasConCursos($this->dependenciaId);
    }
    /* Obtener información del programa seleccionado */
    #[Computed]
    public function programaSeleccionado(): ?object
    {
        if ($this->programaId === null) {
            return null;
        }

        return $this->programasDisponibles
            ->firstWhere('id', $this->programaId);
    }

    /* limpiar el programa al cambiar de dependencia */
    public function updatedDependenciaId(): void
    {
        $this->programaId = null;

        unset($this->programasDisponibles);
        unset($this->programaSeleccionado);

        $this->resetValidation();
    }
    /* actualizar información al seleccionar un programa */
    public function updatedProgramaId(): void
    {
        unset($this->programaSeleccionado);

        $this->resetValidation('programaId');
    }
    // abrir la vista previa
    public function verVistaPrevia(int $id): void
    {
        $plantilla = Plantilla::query()->findOrFail($id);

        $this->plantillaVistaPreviaId = $plantilla->id;

        unset(
            $this->plantillaVistaPrevia,
            $this->cursosVistaPrevia
        );

        Flux::modal('vista-previa-plantilla')->show();
    }
    // obtener la plantilla y sus preguntas
    #[Computed]
    public function plantillaVistaPrevia(): ?Plantilla
    {
        if ($this->plantillaVistaPreviaId === null) {
            return null;
        }

        return Plantilla::query()
            ->with([
                'preguntas.factor',
                'preguntas.configuracionesRespuesta.tipoRespuesta',
                'preguntas.configuracionesRespuesta.opcionesRespuesta',
                'preguntas.configuracionesRespuesta.escala',
                'cursos',
            ])
            ->findOrFail($this->plantillaVistaPreviaId);
    }
    // obtener los cursos vinculados
    #[Computed]
    public function cursosVistaPrevia(): Collection
    {
        $plantilla = $this->plantillaVistaPrevia;

        if (!$plantilla || $plantilla->cursos->isEmpty()) {
            return collect();
        }

        $cursosApi = $plantilla->programa_id
            ? app(DesarrolloSocialService::class)
            ->recursos((int) $plantilla->programa_id)
            ->keyBy(fn($detalle) => (int) $detalle['id'])
            : collect();

        return $plantilla->cursos
            ->map(function ($curso) use ($cursosApi) {

                return [
                    'detalle_curso_id' => $curso->detalle_curso_id,

                    'informacion' => $cursosApi->get(
                        (int) $curso->detalle_curso_id
                    ),
                ];
            })
            ->values();
    }
    // limpiar la vista previa
    public function cerrarVistaPrevia(): void
    {
        $this->plantillaVistaPreviaId = null;

        unset(
            $this->plantillaVistaPrevia,
            $this->cursosVistaPrevia
        );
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
