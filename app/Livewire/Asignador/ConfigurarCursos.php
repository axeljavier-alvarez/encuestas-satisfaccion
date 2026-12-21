<?php

namespace App\Livewire\Asignador;

use App\Models\Plantilla;
use App\Models\PlantillaCurso;
use App\Services\DesarrolloSocialService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Illuminate\Support\Carbon;
use Livewire\Component;

class ConfigurarCursos extends Component
{
    #[Locked]
    public int $plantillaId;
    public string $search = '';

    public ?int $anioSeleccionado = null;

    public array $cursosSeleccionados = [];


    public function mount(int $plantilla): void
    {
        $this->plantillaId = $plantilla;

        $plantilla = $this->obtenerPlantilla();

        $this->validarEdicion($plantilla);

        $this->anioSeleccionado = now('America/Guatemala')->year;

        $this->cursosSeleccionados = $plantilla->cursos()
            ->pluck('detalle_curso_id')
            ->map(fn($id) => (int) $id)
            ->toArray();
    }

    private function obtenerPlantilla(): Plantilla
    {
        return Plantilla::query()
            ->whereHas('usuarios', function ($query) {
                $query->where('users.id', auth()->id());
            })
            ->findOrFail($this->plantillaId);
    }

    // configurar cursos solo cuando este en borrador
    private function validarEdicion(Plantilla $plantilla): void
    {
        abort_unless(
            $plantilla->estado === 'borrador',
            403,
            'No se pueden modificar los cursos de una encuesta publicada o inactiva.'
        );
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

        return app(DesarrolloSocialService::class)
            ->recursos($programaId)
            ->unique('id')
            ->map(function ($detalle) {

                $detalle['fecha_inicio'] =
                    $detalle['fecha_inicio']
                    ?? $detalle['fecha inició']
                    ?? null;

                $detalle['fecha_fin'] =
                    $detalle['fecha_fin']
                    ?? $detalle['fecha fin']
                    ?? null;

                $detalle['fecha_inicio_formateada'] =
                    $this->formatearFecha($detalle['fecha_inicio']);

                $detalle['fecha_fin_formateada'] =
                    $this->formatearFecha($detalle['fecha_fin']);

                return $detalle;
            })
            ->sortBy('nombre')
            ->values();
    }

    // años disponibles
    #[Computed]
    public function aniosDisponibles(): Collection
    {
        return $this->cursos
            ->flatMap(function ($detalle) {

                $inicio = data_get(
                    $detalle,
                    'fecha_inicio_formateada'
                );

                $fin = data_get(
                    $detalle,
                    'fecha_fin_formateada'
                );

                $anioInicio = $inicio
                    ? (int) substr($inicio, -4)
                    : null;

                $anioFin = $fin
                    ? (int) substr($fin, -4)
                    : null;

                if (
                    $anioInicio &&
                    $anioFin &&
                    $anioInicio <= $anioFin
                ) {
                    return range($anioInicio, $anioFin);
                }

                return array_filter([
                    $anioInicio,
                    $anioFin,
                ]);
            })
            ->push(now('America/Guatemala')->year)
            ->unique()
            ->sortDesc()
            ->values();
    }


    public function updatedAnioSeleccionado(): void
    {
        unset(
            $this->cursosPorAnio,
            $this->cursosDisponibles,
            $this->totalCursos,
            $this->totalCursosDisponibles,
            $this->totalCursosOcupados
        );
    }


    // cursos por año
    #[Computed]
    public function cursosPorAnio(): Collection
    {
        if ($this->anioSeleccionado === null) {
            return $this->cursos;
        }

        return $this->cursos
            ->filter(function ($detalle) {

                $inicio = data_get(
                    $detalle,
                    'fecha_inicio_formateada'
                );

                $fin = data_get(
                    $detalle,
                    'fecha_fin_formateada'
                );

                $anioInicio = $inicio
                    ? (int) substr($inicio, -4)
                    : null;

                $anioFin = $fin
                    ? (int) substr($fin, -4)
                    : null;

                if ($anioInicio && $anioFin) {

                    return $anioInicio <= $this->anioSeleccionado
                        && $anioFin >= $this->anioSeleccionado;
                }

                return $anioInicio === $this->anioSeleccionado
                    || $anioFin === $this->anioSeleccionado;
            })
            ->values();
    }



    // obtener los cursos utilizados por otras plantillas
    private function cursosOcupados(): Collection
    {
        return PlantillaCurso::query()
            ->where('plantilla_id', '!=', $this->plantillaId)
            ->pluck('detalle_curso_id')
            ->map(fn($id) => (int) $id);
    }
    // metodo para obtener los cursos activos
    private function cursosActivos(): Collection
    {
        return $this->cursos->filter(
            fn($detalle) => ($detalle['estado'] ?? null) === 'A'
        )->values();
    }
    // Cursos disponibles
    private function cursosSinAsignar(): Collection
    {
        $ocupados = $this->cursosOcupados();

        return $this->cursosPorAnio
            ->filter(
                fn($detalle) => ($detalle['estado'] ?? null) === 'A'
            )
            ->reject(
                fn($detalle) =>
                $ocupados->contains((int) $detalle['id'])
                    || in_array(
                        (int) $detalle['id'],
                        $this->cursosSeleccionados,
                        true
                    )
            )
            ->values();
    }


    // Cursos disponibles con filtro de búsqueda.
    #[Computed]
    public function cursosDisponibles(): Collection
    {
        $cursos = $this->cursosSinAsignar();

        if (filled($this->search)) {

            $busqueda = mb_strtolower(trim($this->search));

            $cursos = $cursos->filter(
                function ($detalle) use ($busqueda) {

                    $campos = [
                        data_get($detalle, 'id'),
                        data_get($detalle, 'nombre'),
                        data_get($detalle, 'descripcion'),
                        data_get($detalle, 'programa_id'),
                        data_get($detalle, 'seccion'),
                        data_get($detalle, 'modalidad'),
                        data_get($detalle, 'sede'),
                        data_get($detalle, 'fecha_inicio'),
                        data_get($detalle, 'fecha_fin'),
                        data_get($detalle, 'fecha_inicio_formateada'),
                        data_get($detalle, 'fecha_fin_formateada'),

                        match (data_get($detalle, 'estado')) {
                            'A' => 'Activo',
                            'I' => 'Inactivo',
                            default => 'Sin estado',
                        },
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

        return $cursos->values();
    }

    // Cursos seleccionados.
    #[Computed]
    public function cursosPlantilla(): Collection
    {
        $cursos = $this->cursos->keyBy('id');

        return collect($this->cursosSeleccionados)
            ->map(function ($id) use ($cursos) {

                return $cursos->get($id) ?? [
                    'id' => $id,
                    'nombre' => 'Detalle de curso no disponible',
                    'descripcion' => null,
                    'programa_id' => $this->plantilla->programa_id,
                    'sede' => null,
                    'seccion' => null,
                    'modalidad' => null,
                    'estado' => null,
                    'fecha_inicio' => null,
                    'fecha_fin' => null,
                    'fecha_inicio_formateada' => null,
                    'fecha_fin_formateada' => null,
                ];
            })
            ->values();
    }



    #[Computed]
    public function totalCursos(): int
    {
        return $this->cursosPorAnio
            ->filter(
                fn($detalle) => ($detalle['estado'] ?? null) === 'A'
            )
            ->count();
    }

    #[Computed]
    public function totalCursosDisponibles(): int
    {
        return $this->cursosSinAsignar()->count();
    }


    // total de cursos ocupados por otras plantillas
    #[Computed]
    public function totalCursosOcupados(): int
    {
        $ocupados = $this->cursosOcupados();

        return $this->cursosPorAnio
            ->filter(
                fn($detalle) => ($detalle['estado'] ?? null) === 'A'
                    && $ocupados->contains((int) $detalle['id'])
            )
            ->count();
    }



    // Agregar curso a la selección.
    public function agregarCurso(int $detalleCursoId): void
    {
        $plantilla = $this->obtenerPlantilla();

        $this->validarEdicion($plantilla);

        // Comprobar que el curso no esté ocupado.
        if ($this->cursosOcupados()->contains($detalleCursoId)) {

            $this->sincronizarCursosOcupados();

            $this->addError(
                'cursosSeleccionados',
                "El curso {$detalleCursoId} ya fue asignado a otra plantilla. "
                    . 'Seleccione otro curso.'
            );

            return;
        }

        // Verificar que el curso pertenezca al programa
        // y que se encuentre activo.
        $existe = $this->cursosActivos()->contains(
            fn($detalle) =>
            (int) $detalle['id'] === $detalleCursoId
        );

        if (!$existe) {

            throw ValidationException::withMessages([
                'cursosSeleccionados' =>
                'El curso seleccionado no está activo o no está disponible.',
            ]);
        }

        // Evitar duplicados.
        if (in_array(
            $detalleCursoId,
            $this->cursosSeleccionados,
            true
        )) {
            return;
        }

        $this->cursosSeleccionados[] = $detalleCursoId;

        $this->actualizarListado();
    }


    // Retirar curso de la selección.
    public function quitarCurso(int $detalleCursoId): void
    {
        $plantilla = $this->obtenerPlantilla();

        $this->validarEdicion($plantilla);

        $this->cursosSeleccionados = array_values(
            array_filter(
                $this->cursosSeleccionados,
                fn($id) => (int) $id !== $detalleCursoId
            )
        );

        $this->actualizarListado();
    }

    // Detectar cursos ocupados por otras plantillas.
    private function sincronizarCursosOcupados(): void
    {
        $ocupados = $this->cursosOcupados();

        $conflictos = collect($this->cursosSeleccionados)
            ->map(fn($id) => (int) $id)
            ->intersect($ocupados)
            ->values();

        // Si no existen conflictos, actualizar los contadores.
        if ($conflictos->isEmpty()) {

            unset(
                $this->cursosDisponibles,
                $this->cursosPlantilla,
                $this->totalCursosDisponibles,
                $this->totalCursosOcupados
            );

            return;
        }

        // Retirar de la selección los cursos ocupados.
        $this->cursosSeleccionados = collect(
            $this->cursosSeleccionados
        )
            ->map(fn($id) => (int) $id)
            ->diff($conflictos)
            ->values()
            ->all();

        $this->actualizarListado();

        $ids = $conflictos->implode(', ');

        // Informar al asignador.
        $this->addError(
            'cursosSeleccionados',
            "Los siguientes cursos ya fueron asignados a otra plantilla: {$ids}. "
                . 'Se retiraron de su selección. Seleccione otros cursos.'
        );
    }

    // Sincronización automática mediante polling.
    public function sincronizarDisponibilidad(): void
    {
        $plantilla = $this->obtenerPlantilla();

        // Si la plantilla cambió de estado, regresar al listado.
        if ($plantilla->estado !== 'borrador') {

            $this->redirectRoute(
                'asignador.plantillas',
                navigate: true
            );

            return;
        }

        $this->sincronizarCursosOcupados();
    }


    // Guardar configuración de cursos.
    public function guardar(): void
    {
        $plantilla = $this->obtenerPlantilla();

        $this->validarEdicion($plantilla);

        $this->validate([
            'cursosSeleccionados' => ['present', 'array'],

            'cursosSeleccionados.*' => [
                'required',
                'integer',
                'min:1',
                'distinct',
            ],
        ]);

        $seleccionados = collect($this->cursosSeleccionados)
            ->map(fn($id) => (int) $id)
            ->unique()
            ->values();

        $programaId = $plantilla->programa_id;

        $cursosValidos = $this->cursosActivos()
            ->pluck('id')
            ->map(fn($id) => (int) $id);

        try {

            $guardado = DB::transaction(function () use (
                $seleccionados,
                $cursosValidos,
                $programaId
            ) {

                // Obtener y bloquear la plantilla.
                $plantilla = Plantilla::query()
                    ->whereHas('usuarios', function ($query) {
                        $query->where('users.id', auth()->id());
                    })
                    ->lockForUpdate()
                    ->findOrFail($this->plantillaId);

                // Validar nuevamente el estado.
                $this->validarEdicion($plantilla);

                // Verificar que el programa no haya cambiado.
                if ($plantilla->programa_id !== $programaId) {

                    throw ValidationException::withMessages([
                        'cursosSeleccionados' =>
                        'El programa de la plantilla cambió. '
                            . 'Recargue la página antes de continuar.',
                    ]);
                }

                // Obtener los cursos actualmente guardados.
                $cursosGuardados = $plantilla->cursos()
                    ->pluck('detalle_curso_id')
                    ->map(fn($id) => (int) $id);

                // Identificar los cursos nuevos.
                $cursosNuevos = $seleccionados->diff(
                    $cursosGuardados
                );

                // Validar que los cursos pertenezcan al programa.
                if (
                    $cursosNuevos
                    ->diff($cursosValidos)
                    ->isNotEmpty()
                ) {

                    throw ValidationException::withMessages([
                        'cursosSeleccionados' =>
                        'Uno o varios cursos no pertenecen al programa '
                            . 'están inactivos o no están disponibles.',
                    ]);
                }

                // Comprobar si existen cursos ocupados.
                $conflictos = $seleccionados->intersect(
                    $this->cursosOcupados()
                );

                if ($conflictos->isNotEmpty()) {
                    return false;
                }

                // Eliminar los cursos retirados.
                if ($seleccionados->isEmpty()) {

                    $plantilla->cursos()->delete();
                } else {

                    $plantilla->cursos()
                        ->whereNotIn(
                            'detalle_curso_id',
                            $seleccionados->all()
                        )
                        ->delete();
                }

                // Registrar los cursos seleccionados.
                foreach ($seleccionados->sort() as $detalleCursoId) {

                    $plantilla->cursos()->firstOrCreate([
                        'detalle_curso_id' => $detalleCursoId,
                    ]);
                }

                return true;
            }, 3);
        } catch (UniqueConstraintViolationException $e) {

            // Otra plantilla pudo guardar el curso
            // durante la ejecución de la transacción.
            $this->sincronizarCursosOcupados();

            if (!$this->getErrorBag()->has('cursosSeleccionados')) {

                report($e);

                $this->addError(
                    'cursosSeleccionados',
                    'No se pudo completar la asignación. '
                        . 'Verifique los cursos disponibles e intente nuevamente.'
                );
            }

            return;
        }

        // Si existen conflictos, actualizar la selección.
        if (!$guardado) {

            $this->sincronizarCursosOcupados();

            if (!$this->getErrorBag()->has('cursosSeleccionados')) {

                $this->addError(
                    'cursosSeleccionados',
                    'La disponibilidad de los cursos cambió. '
                        . 'Revise su selección e intente nuevamente.'
                );
            }

            return;
        }

        // Actualizar selección.
        $this->cursosSeleccionados = $seleccionados->all();

        $this->actualizarListado();

        // Mostrar mensaje de confirmación.
        $this->dispatch(
            'mostrar-mensaje',
            mensaje: 'Cursos de la plantilla guardados correctamente.',
            tipo: 'success'
        );
    }


    // ACTUALIZAR PROPIEDADES COMPUTADAS

    private function actualizarListado(): void
    {
        unset(
            $this->cursosDisponibles,
            $this->cursosPlantilla,
            $this->totalCursosDisponibles,
            $this->totalCursosOcupados
        );

        $this->resetValidation();
    }

    // formatear la fecha
    private function formatearFecha(?string $fecha): ?string
    {
        if (blank($fecha)) {
            return null;
        }

        try {
            return Carbon::parse($fecha)
                ->setTimezone('America/Guatemala')
                ->format('d/m/Y');
        } catch (\Exception $e) {
            return null;
        }
    }

    public function render()
    {
        return view('livewire.asignador.configurar-cursos');
    }
}
