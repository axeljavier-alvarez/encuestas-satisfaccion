<?php

namespace App\Livewire\Asignador;

use App\Models\Factor;
use App\Models\Plantilla;
use App\Models\Pregunta;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class GestionarPreguntas extends Component
{
    private const MAXIMO_PREGUNTAS = 10;

    private const CODIGOS_PREDETERMINADOS = [
        'REC-01',
        'ATR-01',
    ];

    #[Locked]
    public int $plantillaId;

    public string $search = '';

    public ?int $factorSeleccionado = null;

    public array $preguntasSeleccionadas = [];

    public array $tiposRespuestaSeleccionados = [];

    public array $tiposExperienciaSeleccionados = [];

    public function mount(int $plantilla): void
    {
        $this->plantillaId = $plantilla;

        $plantilla = $this->obtenerPlantilla();

        $preguntasGuardadas = $plantilla->preguntas()->get();

        $predeterminadas = $this->preguntasPredeterminadas;

        // Incorporar primero las preguntas predeterminadas
        foreach ($predeterminadas as $pregunta) {

            $this->preguntasSeleccionadas[] = $pregunta->id;

            $preguntaGuardada = $preguntasGuardadas
                ->firstWhere('id', $pregunta->id);

            $this->tiposRespuestaSeleccionados[$pregunta->id] =
                $preguntaGuardada?->pivot->tipo_respuesta_id
                ?? $pregunta->tiposRespuesta->first()?->id;

            $this->tiposExperienciaSeleccionados[$pregunta->id] =
                $preguntaGuardada?->pivot->tipo_experiencia_id
                ?? null;
        }

        // Cargar preguntas adicionales guardadas
        foreach ($preguntasGuardadas as $pregunta) {

            if (in_array(
                $pregunta->id,
                $this->preguntasSeleccionadas
            )) {
                continue;
            }

            $this->preguntasSeleccionadas[] = $pregunta->id;

            $this->tiposRespuestaSeleccionados[$pregunta->id] =
                $pregunta->pivot->tipo_respuesta_id;

            $this->tiposExperienciaSeleccionados[$pregunta->id] =
                $pregunta->pivot->tipo_experiencia_id;
        }
    }

    /**
     * Verificar que la plantilla pertenezca al asignador.
     */
    private function obtenerPlantilla(): Plantilla
    {
        return Plantilla::query()
            ->whereHas('usuarios', function ($query) {
                $query->where('users.id', auth()->id());
            })
            ->findOrFail($this->plantillaId);
    }

    /* información de la plantilla */
    #[Computed]
    public function plantilla(): Plantilla
    {
        return $this->obtenerPlantilla();
    }

    /* obtener preguntas predeterminadas */
    /* obtener preguntas predeterminadas */
    #[Computed]
    public function preguntasPredeterminadas()
    {
        return Pregunta::query()
            ->with([
                'factor',
                'tiposRespuesta',
                'tiposExperiencia' => fn($query) =>
                $query->where('tipos_experiencia.activo', true),
            ])
            ->whereIn(
                'codigo',
                self::CODIGOS_PREDETERMINADOS
            )
            ->get()
            ->sortBy(function ($pregunta) {
                return array_search(
                    $pregunta->codigo,
                    self::CODIGOS_PREDETERMINADOS
                );
            })
            ->values();
    }

    /* obtener factores con preguntas activas */
    #[Computed]
    public function factores()
    {
        return Factor::query()
            ->whereHas('preguntas', function ($query) {
                $query->where('activo', true);
            })
            ->orderBy('id')
            ->get();
    }

    /* obtener banco de preguntas disponibles */
    #[Computed]
    public function bancoPreguntas()
    {
        return Pregunta::query()
            ->with([
                'factor',
                'tiposRespuesta',
                'tiposExperiencia' => fn($query) =>
                $query->where('tipos_experiencia.activo', true),
            ])
            ->where('activo', true)
            ->whereNotIn(
                'id',
                $this->preguntasSeleccionadas
            )
            ->whereNotIn(
                'codigo',
                self::CODIGOS_PREDETERMINADOS
            )
            ->when(
                $this->factorSeleccionado,
                function ($query) {
                    $query->where(
                        'factor_id',
                        $this->factorSeleccionado
                    );
                }
            )
            ->when(
                filled($this->search),
                function ($query) {
                    $busqueda = trim($this->search);
                    $query->where(function ($query) use ($busqueda) {
                        $query->where(
                            'texto',
                            'like',
                            "%{$busqueda}%"
                        )->orWhere(
                            'codigo',
                            'like',
                            "%{$busqueda}%"
                        );
                    });
                }
            )
            ->orderBy('factor_id')
            ->orderBy('id')
            ->get();
    }

    /* obtener preguntas seleccionadas en su orden */
    #[Computed]
    public function preguntasFormulario()
    {
        $preguntas = Pregunta::query()
            ->with([
                'factor',
                'tiposRespuesta',
                'tiposExperiencia' => fn($query) =>
                $query->where('tipos_experiencia.activo', true),
            ])
            ->whereIn('id', $this->preguntasSeleccionadas)
            ->get()
            ->keyBy('id');

        return collect($this->preguntasSeleccionadas)
            ->map(fn($id) => $preguntas->get($id))
            ->filter()
            ->values();
    }


    /* total de preguntas seleccionadas */
    #[Computed]
    public function totalPreguntas(): int
    {
        return count($this->preguntasSeleccionadas);
    }

    /* espacios disponibles */
    #[Computed]
    public function espaciosDisponibles(): int
    {
        return max(
            0,
            self::MAXIMO_PREGUNTAS - $this->totalPreguntas
        );
    }

    /* agregar pregunta al formulario */
    public function agregarPregunta(int $id): void
    {
        $this->obtenerPlantilla();
        if (in_array($id, $this->preguntasSeleccionadas)) {
            return;
        }
        if (
            count($this->preguntasSeleccionadas)
            >= self::MAXIMO_PREGUNTAS
        ) {
            $this->dispatch(
                'mostrar-mensaje',
                mensaje: 'La plantilla admite un máximo de 10 preguntas.',
                tipo: 'error'
            );

            return;
        }

        $pregunta = Pregunta::query()
            ->with('tiposRespuesta')
            ->where('activo', true)
            ->findOrFail($id);

        if ($pregunta->tiposRespuesta->isEmpty()) {
            $this->dispatch(
                'mostrar-mensaje',
                mensaje: 'La pregunta no tiene tipos de respuesta aconfigurados',
                tipo: 'error'
            );

            return;
        }
        $this->preguntasSeleccionadas[] = $pregunta->id;
        $this->tiposRespuestaSeleccionados[$pregunta->id]
            = $pregunta->tiposRespuesta->first()->id;
        // inicializar tipo de experiencia
        $this->tiposExperienciaSeleccionados[$pregunta->id] = null;
        $this->actualizarVista();
    }

    /* retirar una pregunta adicional */
    public function quitarPregunta(int $id): void
    {
        $this->obtenerPlantilla();
        if (
            $this->preguntasPredeterminadas
            ->contains('id', $id)
        ) {
            return;
        }
        $this->preguntasSeleccionadas = array_values(
            array_filter(
                $this->preguntasSeleccionadas,
                fn($preguntaId) => (int) $preguntaId !== $id
            )
        );
        unset($this->tiposRespuestaSeleccionados[$id]);
        unset($this->tiposExperienciaSeleccionados[$id]);
        $this->actualizarVista();
    }

    /* cambiar orden preguntas adicionales */
    public function moverPregunta(int $id, string $direccion): void
    {
        $this->obtenerPlantilla();
        if (! in_array($direccion, ['arriba', 'abajo'])) {
            return;
        }
        $posicion = array_search(
            $id,
            $this->preguntasSeleccionadas
        );

        $cantidadPredeterminadas =
            $this->preguntasPredeterminadas->count();

        if (
            $posicion === false
            || $posicion < $cantidadPredeterminadas
        ) {
            return;
        }

        $nuevaPosicion = $direccion === 'arriba'
            ? $posicion - 1
            : $posicion + 1;

        if (
            $nuevaPosicion < $cantidadPredeterminadas
            || $nuevaPosicion >= count(
                $this->preguntasSeleccionadas
            )
        ) {
            return;
        }

        [
            $this->preguntasSeleccionadas[$posicion],
            $this->preguntasSeleccionadas[$nuevaPosicion]
        ] = [
            $this->preguntasSeleccionadas[$nuevaPosicion],
            $this->preguntasSeleccionadas[$posicion],
        ];
        $this->actualizarVista();
    }

    private function actualizarVista(): void
    {
        unset($this->bancoPreguntas);
        unset($this->preguntasFormulario);
        unset($this->totalPreguntas);
        unset($this->espaciosDisponibles);
        $this->resetValidation();
    }

    public function guardar(): void
    {
        $plantilla = $this->obtenerPlantilla();

        $this->validate([
            'preguntasSeleccionadas' => [
                'required',
                'array',
                'min:2',
                'max:10',
            ],

            'preguntasSeleccionadas.*' => [
                'required',
                'integer',
                'distinct',
                'exists:preguntas,id',
            ],

            'tiposRespuestaSeleccionados' => [
                'required',
                'array',
            ],

            'tiposRespuestaSeleccionados.*' => [
                'required',
                'integer',
                'exists:tipos_respuesta,id',
            ],
            'tiposExperienciaSeleccionados' => [
                'array',
            ],
            'tiposExperienciaSeleccionados.*' => [
                'nullable',
                'integer',
                'exists:tipos_experiencia,id',
            ],
        ], [
            'preguntasSeleccionadas.min' =>
            'La plantilla debe incluir las dos preguntas predeterminadas.',

            'preguntasSeleccionadas.max' =>
            'La plantilla admite un máximo de 10 preguntas.',

            'preguntasSeleccionadas.*.distinct' =>
            'No se permiten preguntas duplicadas.',

            'tiposExperienciaSeleccionados.*.exists' =>
            'El tipo de experiencia seleccionado no existe.',
        ]);

        $predeterminadas = $this->preguntasPredeterminadas;

        if ($predeterminadas->count() !== 2) {

            throw ValidationException::withMessages([
                'preguntasSeleccionadas' =>
                'No se encontraron las dos preguntas predeterminadas.',
            ]);
        }

        $idsPredeterminados = $predeterminadas
            ->pluck('id')
            ->map(fn($id) => (int) $id)
            ->all();

        $idsSeleccionados = array_map(
            'intval',
            $this->preguntasSeleccionadas
        );

        // Verificar que las predeterminadas estén incluidas
        foreach ($idsPredeterminados as $id) {

            if (! in_array($id, $idsSeleccionados, true)) {

                throw ValidationException::withMessages([
                    'preguntasSeleccionadas' =>
                    'No puede retirar las preguntas predeterminadas.',
                ]);
            }
        }

        // Mantener las predeterminadas al inicio
        $idsOrdenados = array_merge(
            $idsPredeterminados,
            array_values(
                array_diff(
                    $idsSeleccionados,
                    $idsPredeterminados
                )
            )
        );

        $preguntas = Pregunta::query()
            ->with([
                'tiposRespuesta',
                'tiposExperiencia' => fn($query) =>
                $query->where('tipos_experiencia.activo', true),
            ])
            ->whereIn('id', $idsOrdenados)
            ->get()
            ->keyBy('id');

        $datos = [];

        foreach ($idsOrdenados as $indice => $preguntaId) {

            $pregunta = $preguntas->get($preguntaId);

            if (! $pregunta || ! $pregunta->activo) {

                throw ValidationException::withMessages([
                    'preguntasSeleccionadas' =>
                    'Una de las preguntas seleccionadas ya no está activa.',
                ]);
            }

            $tipoRespuestaId =
                $this->tiposRespuestaSeleccionados[$preguntaId]
                ?? null;

            // Validar que el tipo de respuesta pertenezca
            // a la pregunta seleccionada
            if (
                ! $tipoRespuestaId
                || ! $pregunta->tiposRespuesta
                    ->contains('id', (int) $tipoRespuestaId)
            ) {

                throw ValidationException::withMessages([
                    "tiposRespuestaSeleccionados.{$preguntaId}" =>
                    'Seleccione un tipo de respuesta válido.',
                ]);
            }


            // Obtener el tipo de experiencia seleccionado
            $tipoExperienciaId =
                $this->tiposExperienciaSeleccionados[$preguntaId]
                ?? null;

            // Normalizar cuando no existe una selección
            $tipoExperienciaId = $tipoExperienciaId === ''
                ? null
                : $tipoExperienciaId;

            // El tipo de experiencia es obligatorio
            // únicamente para las preguntas predeterminadas
            if (
                in_array($preguntaId, $idsPredeterminados, true)
                && $tipoExperienciaId === null
            ) {
                throw ValidationException::withMessages([
                    "tiposExperienciaSeleccionados.{$preguntaId}" =>
                    'El tipo de experiencia es obligatorio.',
                ]);
            }

            // Validar que la experiencia pertenezca a la pregunta
            if (
                $tipoExperienciaId !== null
                && ! $pregunta->tiposExperiencia
                    ->contains('id', (int) $tipoExperienciaId)
            ) {
                throw ValidationException::withMessages([
                    "tiposExperienciaSeleccionados.{$preguntaId}" =>
                    'Seleccione un tipo de experiencia válido.',
                ]);
            }

            $datos[$preguntaId] = [
                'orden' => $indice + 1,
                'tipo_respuesta_id' => (int) $tipoRespuestaId,
                'tipo_experiencia_id' => $tipoExperienciaId !== null
                    ? (int) $tipoExperienciaId
                    : null,
            ];
        }

        DB::transaction(function () use ($plantilla, $datos) {

            $plantilla->preguntas()->sync($datos);
        });

        $this->preguntasSeleccionadas = $idsOrdenados;

        $this->actualizarVista();

        $this->dispatch(
            'mostrar-mensaje',
            mensaje: 'Preguntas de la plantilla guardadas correctamente.',
            tipo: 'success'
        );
    }

    public function render()
    {
        return view('livewire.asignador.gestionar-preguntas');
    }
}
