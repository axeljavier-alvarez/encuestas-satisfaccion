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


    public function mount(int $plantilla): void
    {
        $this->plantillaId = $plantilla;

        $plantilla = $this->obtenerPlantilla();

        // Validar que la plantilla permita modificaciones.
        $this->validarEdicion($plantilla);

        $preguntasGuardadas = $plantilla->preguntas()->get();

        $predeterminadas = $this->preguntasPredeterminadas;

        // Incorporar primero las preguntas predeterminadas.
        foreach ($predeterminadas as $pregunta) {

            $this->preguntasSeleccionadas[] = $pregunta->id;

            $preguntaGuardada = $preguntasGuardadas
                ->firstWhere('id', $pregunta->id);

            $this->tiposRespuestaSeleccionados[$pregunta->id] =
                $preguntaGuardada?->pivot->tipo_respuesta_id
                ?? $pregunta->tiposRespuesta->first()?->id;
        }

        // Cargar las preguntas adicionales guardadas.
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
        $plantilla = $this->obtenerPlantilla();

        $this->validarEdicion($plantilla);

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
                mensaje: 'La pregunta no tiene tipos de respuesta configurados.',
                tipo: 'error'
            );

            return;
        }

        $this->preguntasSeleccionadas[] = $pregunta->id;

        $this->tiposRespuestaSeleccionados[$pregunta->id] =
            $pregunta->tiposRespuesta->first()->id;

        $this->actualizarVista();
    }


    /* retirar una pregunta adicional */
    public function quitarPregunta(int $id): void
    {
        $plantilla = $this->obtenerPlantilla();

        $this->validarEdicion($plantilla);

        // Impedir retirar preguntas predeterminadas.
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

        $this->actualizarVista();
    }

    /* cambiar orden preguntas adicionales */
    public function moverPregunta(int $id, string $direccion): void
    {
        $plantilla = $this->obtenerPlantilla();

        $this->validarEdicion($plantilla);

        if (!in_array($direccion, ['arriba', 'abajo'])) {
            return;
        }

        $posicion = array_search(
            $id,
            $this->preguntasSeleccionadas
        );

        $cantidadPredeterminadas =
            $this->preguntasPredeterminadas->count();

        // Impedir mover preguntas predeterminadas.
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

    private function validarEdicion(Plantilla $plantilla): void
    {
        abort_unless(
            $plantilla->estado === 'borrador',
            403,
            'No se pueden modificar las preguntas de una encuesta publicada o inactiva.'
        );
    }


    public function guardar(bool $subir = false): void
    {
        $plantilla = $this->obtenerPlantilla();

        // Validar el estado antes de continuar.
        $this->validarEdicion($plantilla);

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
        ], [
            'preguntasSeleccionadas.min' =>
            'La plantilla debe incluir las dos preguntas predeterminadas.',

            'preguntasSeleccionadas.max' =>
            'La plantilla admite un máximo de 10 preguntas.',

            'preguntasSeleccionadas.*.distinct' =>
            'No se permiten preguntas duplicadas.',
        ]);

        $predeterminadas = $this->preguntasPredeterminadas;

        // Verificar que existan las dos preguntas predeterminadas.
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

        // Verificar que las predeterminadas estén incluidas.
        foreach ($idsPredeterminados as $id) {

            if (!in_array($id, $idsSeleccionados, true)) {

                throw ValidationException::withMessages([
                    'preguntasSeleccionadas' =>
                    'No puede retirar las preguntas predeterminadas.',
                ]);
            }
        }

        // Mantener las predeterminadas al inicio.
        $idsOrdenados = array_merge(
            $idsPredeterminados,
            array_values(
                array_diff(
                    $idsSeleccionados,
                    $idsPredeterminados
                )
            )
        );

        // Obtener las preguntas y sus tipos de respuesta.
        $preguntas = Pregunta::query()
            ->with('tiposRespuesta')
            ->whereIn('id', $idsOrdenados)
            ->get()
            ->keyBy('id');

        $datos = [];

        foreach ($idsOrdenados as $indice => $preguntaId) {

            $pregunta = $preguntas->get($preguntaId);

            // Validar que la pregunta exista y esté activa.
            if (!$pregunta || !$pregunta->activo) {

                throw ValidationException::withMessages([
                    'preguntasSeleccionadas' =>
                    'Una de las preguntas seleccionadas ya no está activa.',
                ]);
            }

            $tipoRespuestaId =
                $this->tiposRespuestaSeleccionados[$preguntaId]
                ?? null;

            // Validar que el tipo de respuesta pertenezca a la pregunta.
            if (
                !$tipoRespuestaId
                || !$pregunta->tiposRespuesta
                    ->contains('id', (int) $tipoRespuestaId)
            ) {

                throw ValidationException::withMessages([
                    "tiposRespuestaSeleccionados.{$preguntaId}" =>
                    'Seleccione un tipo de respuesta válido.',
                ]);
            }

            // Preparar los datos de la tabla pivote.
            $datos[$preguntaId] = [
                'orden' => $indice + 1,
                'tipo_respuesta_id' => (int) $tipoRespuestaId,
            ];
        }

        DB::transaction(function () use ($datos) {

            // Obtener y bloquear la plantilla asignada.
            $plantilla = Plantilla::query()
                ->whereHas('usuarios', function ($query) {
                    $query->where('users.id', auth()->id());
                })
                ->lockForUpdate()
                ->findOrFail($this->plantillaId);

            // Verificar nuevamente el estado de la plantilla.
            $this->validarEdicion($plantilla);

            // Sincronizar las preguntas de la plantilla.
            $plantilla->preguntas()->sync($datos);
        });

        // Actualizar las preguntas seleccionadas.
        $this->preguntasSeleccionadas = $idsOrdenados;

        $this->actualizarVista();

        // Mostrar mensaje de confirmación.
        $this->dispatch(
            'mostrar-mensaje',
            mensaje: 'Preguntas de la plantilla guardadas correctamente.',
            tipo: 'success'
        );

        // Desplazar hacia arriba después de guardar.
        if ($subir) {
            $this->dispatch('subir-pagina');
        }
    }

    public function render()
    {
        return view('livewire.asignador.gestionar-preguntas');
    }
}
