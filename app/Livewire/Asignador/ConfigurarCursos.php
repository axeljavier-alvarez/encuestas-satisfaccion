<?php

namespace App\Livewire\Asignador;

use App\Models\Plantilla;
use App\Services\DesarrolloSocialService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ConfigurarCursos extends Component
{
    #[Locked]
    public int $plantillaId;
    public string $search = '';
    public array $cursosSeleccionados = [];

    public function mount(int $plantilla): void
    {
        $this->plantillaId = $plantilla;
        $plantilla = $this->obtenerPlantilla();

        $this->validarEdicion($plantilla);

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

    #[Computed]
    public function plantilla(): Plantilla
    {
        return $this->obtenerPlantilla();
    }

    // mostrar todos los cursos del programa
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
            ->sortBy('nombre')
            ->values();
    }

    // Cursos disponibles
    #[Computed]
    public function cursosDisponibles(): Collection
    {
        $cursos = $this->cursos->reject(
            fn($detalle) => in_array(
                (int) $detalle['id'],
                $this->cursosSeleccionados,
                true
            )
        );

        if (filled($this->search)) {

            $busqueda = mb_strtolower(trim($this->search));

            $cursos = $cursos->filter(
                function ($detalle) use ($busqueda) {

                    $campos = [
                        data_get($detalle, 'id'),
                        data_get($detalle, 'nombre'),
                        data_get($detalle, 'descripcion'),
                        data_get($detalle, 'seccion'),
                        data_get($detalle, 'modalidad'),
                        data_get($detalle, 'sede'),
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


    // cursos seleccionados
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
                    'sede' => null,
                    'seccion' => null,
                    'modalidad' => null,
                    'estado' => null,
                ];
            })
            ->values();
    }


    // estadisticas
    #[Computed]
    public function totalCursos(): int
    {
        return $this->cursos->count();
    }

    #[Computed]
    public function totalCursosDisponibles(): int
    {
        return $this->cursos->reject(
            fn($detalle) => in_array(
                (int) $detalle['id'],
                $this->cursosSeleccionados,
                true
            )
        )->count();
    }

    // agregar curso
    public function agregarCurso(int $detalleCursoId): void
    {
        // validacion para configurar cursos solo en borrador
        $plantilla = $this->obtenerPlantilla();

        $this->validarEdicion($plantilla);

        // inicio funcion
        $this->obtenerPlantilla();
        $existe = $this->cursos->contains(
            fn($detalle) => (int) $detalle['id'] === $detalleCursoId
        );
        if (!$existe) {
            throw ValidationException::withMessages([
                'cursosSeleccionados' =>
                'El curso seleccionado no está disponible.',
            ]);
        }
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

    // quitar curso
    public function quitarCurso(int $detalleCursoId): void
    {
        // validacion para configurar cursos solo en borrador
        $plantilla = $this->obtenerPlantilla();

        $this->validarEdicion($plantilla);

        $this->obtenerPlantilla();
        $this->cursosSeleccionados = array_values(
            array_filter(
                $this->cursosSeleccionados,
                fn($id) => (int) $id !== $detalleCursoId
            )
        );
        $this->actualizarListado();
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

    public function guardar(): void
    {
        $plantilla = $this->obtenerPlantilla();

        // Validar que la plantilla permita modificaciones.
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

        $cursosValidos = $this->cursos
            ->pluck('id')
            ->map(fn($id) => (int) $id);

        DB::transaction(function () use ($seleccionados, $cursosValidos) {

            // Obtener y bloquear la plantilla.
            $plantilla = Plantilla::query()
                ->whereHas('usuarios', function ($query) {
                    $query->where('users.id', auth()->id());
                })
                ->lockForUpdate()
                ->findOrFail($this->plantillaId);

            // Verificar nuevamente el estado de la plantilla.
            $this->validarEdicion($plantilla);

            // Obtener los cursos actualmente guardados.
            $cursosGuardados = $plantilla->cursos()
                ->pluck('detalle_curso_id')
                ->map(fn($id) => (int) $id);

            // Identificar los nuevos cursos que se desean asociar.
            $cursosNuevos = $seleccionados->diff($cursosGuardados);

            // Validar que los nuevos cursos pertenezcan al programa.
            if ($cursosNuevos->diff($cursosValidos)->isNotEmpty()) {

                throw ValidationException::withMessages([
                    'cursosSeleccionados' =>
                    'Uno o varios cursos no pertenecen al programa o no están disponibles.',
                ]);
            }

            // Eliminar los cursos que fueron retirados.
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
            foreach ($seleccionados as $detalleCursoId) {

                $plantilla->cursos()->firstOrCreate([
                    'detalle_curso_id' => $detalleCursoId,
                ]);
            }
        });

        $this->cursosSeleccionados = $seleccionados->all();

        $this->actualizarListado();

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
            $this->totalCursosDisponibles
        );

        $this->resetValidation();
    }



    // nuevos metodos para cursos ocupados por otras plantillas
    private function cursosOcupadosPorOtrasPlantillas(Plantilla $plantilla): Collection
    {
        return Plantilla::query()
            ->where('programa_id', $plantilla->programa_id)
            ->whereKeyNot($plantilla->getKey())
            ->with('cursos')
            ->get()
            ->flatMap(fn (Plantilla $otra) => $otra->cursos->pluck('detalle_curso_id'))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();
    }

    private function cursosSinAsignar(): Collection
    {
        $excluidos = $this->cursosOcupadosPorOtrasPlantillas($this->plantilla)
            ->merge($this->cursosSeleccionados)
            ->map(fn ($id) => (int) $id)
            ->flip();

        return $this->cursos->reject(
            fn ($detalle) => $excluidos->has((int) $detalle['id'])
        );
    }




    public function render()
    {
        return view('livewire.asignador.configurar-cursos');
    }
}
