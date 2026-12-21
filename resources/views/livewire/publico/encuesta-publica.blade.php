<div class="mx-auto w-full max-w-3xl space-y-4 px-4 py-8">

    {{-- ENCABEZADO DE LA ENCUESTA --}}
    <section
        class="overflow-hidden rounded-xl border
                    border-zinc-200 bg-white shadow-sm
                    dark:border-zinc-700 dark:bg-zinc-900">

        <div class="h-2 bg-[#273385]"></div>

        <div class="space-y-4 p-6">

            <div class="flex items-center gap-3">

                <div class="flex size-14 shrink-0 items-center justify-center">

                    <img src="{{ asset('images/icono_muni.png') }}" alt="Municipalidad de Guatemala"
                        class="size-12 object-contain" />

                </div>
                <div>
                    <flux:heading size="xl">
                        Encuesta de satisfacción
                    </flux:heading>
                    <flux:text class="mt-1">
                        Municipalidad de Guatemala
                    </flux:text>
                </div>

            </div>

            <div class="border-t border-zinc-200
                        dark:border-zinc-700">
            </div>

            {{-- INFORMACIÓN DEL CURSO --}}
            @php
                $curso = $this->curso;

                $nombreCurso = data_get($curso, 'nombre') ?: $this->plantilla->nombre;

                $sede = data_get($curso, 'sede');
                $modalidad = data_get($curso, 'modalidad');
                $seccion = data_get($curso, 'seccion');

                $fechaInicio = data_get($curso, 'fecha_inicio');
                $fechaFin = data_get($curso, 'fecha_fin');
            @endphp

            <div
                class="space-y-3 rounded-xl border
            border-zinc-200 bg-slate-50 p-4
            dark:border-zinc-700 dark:bg-zinc-800">
                {{-- NOMBRE DEL CURSO --}}
                <div>

                    <p
                        class="mb-1 text-xs font-semibold uppercase
                  tracking-wide text-zinc-500
                  dark:text-zinc-400">

                        Curso a evaluar

                    </p>

                    <flux:heading size="xl" class="break-words text-[#273385] dark:text-blue-300">

                        {{ $nombreCurso }}

                    </flux:heading>

                </div>

                {{-- sede --}}
                @if (filled($sede))
                    <div class="flex items-start gap-2">
                        <flux:icon.map-pin class="mt-0.5 size-4 shrink-0 text-zinc-400" />
                        <flux:text class="text-sm leading-relaxed">
                            {{ $sede }}
                        </flux:text>
                    </div>
                @endif

                {{-- modalidad y seccion --}}
                <div class="flex flex-wrap items-center gap-2">
                    @if (filled($modalidad))
                        <flux:badge color="blue" size="sm">

                            {{ ucfirst(mb_strtolower($modalidad)) }}

                        </flux:badge>
                    @endif
                    @if (filled($seccion))
                        <flux:badge color="zinc" size="sm" icon="users">
                            Sección {{ $seccion }}
                        </flux:badge>
                    @endif
                </div>
                {{-- periodo el curso --}}
                @if (filled($fechaInicio) && filled($fechaFin))
                    <div
                        class="flex items-center gap-3 border-t
                    border-zinc-200 pt-3
                    dark:border-zinc-700">
                        <flux:icon.calendar-days class="size-5 shrink-0 text-zinc-400" />
                        <div>
                            <flux:text class="text-xs">
                                Período del curso
                            </flux:text>

                            <p class="text-sm font-medium
                          text-zinc-700 dark:text-zinc-200">

                                {{ \Carbon\Carbon::parse($fechaInicio)->setTimezone('America/Guatemala')->format('d/m/Y') }}

                                al

                                {{ \Carbon\Carbon::parse($fechaFin)->setTimezone('America/Guatemala')->format('d/m/Y') }}

                            </p>


                        </div>
                    </div>
                @endif
            </div>


            <p class="text-sm leading-relaxed
                      text-zinc-600 dark:text-zinc-400">

                Su opinión es importante para mejorar nuestros
                servicios. Le invitamos a responder las siguientes
                preguntas.

            </p>

            <p class="text-xs text-red-500">
                * Preguntas obligatorias
            </p>

        </div>

    </section>

    {{-- PREGUNTAS --}}
    @foreach ($this->plantilla->preguntas as $pregunta)

        @php
            $configuracion = $pregunta->configuracionesRespuesta->firstWhere(
                'tipo_respuesta_id',
                $pregunta->pivot->tipo_respuesta_id,
            );

            $tipo = $configuracion?->tipoRespuesta?->nombre;

            $opciones = $configuracion?->opcionesRespuesta ?? collect();
        @endphp

        <section wire:key="pregunta-publica-{{ $pregunta->id }}"
            class="space-y-5 rounded-xl border
                   border-zinc-200 bg-white p-5 shadow-sm
                   dark:border-zinc-700 dark:bg-zinc-900">

            {{-- TEXTO DE LA PREGUNTA --}}
            <div class="flex items-start gap-2">

                <span class="shrink-0 font-bold
                             text-[#273385] dark:text-blue-400">

                    {{ $loop->iteration }}.

                </span>

                <p
                    class="text-sm font-semibold leading-relaxed
                          text-zinc-800 dark:text-zinc-100">

                    {{ $pregunta->texto }}

                    @if ($pregunta->obligatoria)
                        <span class="text-red-500">*</span>
                    @endif

                </p>

            </div>

            {{-- ESCALA DE 0 A 10 --}}
            @if ($tipo === 'Escala de 0 a 10')
                <div class="space-y-4">

                    <div class="flex justify-between gap-2
                                text-xs text-zinc-500">

                        <span>Nada probable</span>

                        <span>Extremadamente probable</span>

                    </div>

                    <div class="flex flex-wrap gap-2">

                        @foreach (range(0, 10) as $numero)
                            <label class="relative cursor-pointer">

                                <input type="radio" wire:model="respuestas.{{ $pregunta->id }}"
                                    name="pregunta_{{ $pregunta->id }}" value="{{ $numero }}"
                                    class="peer sr-only">

                                <span
                                    class="flex size-10 items-center
                                             justify-center rounded-lg border
                                             border-blue-200 bg-blue-50
                                             text-sm font-medium text-[#273385]
                                             transition-colors
                                             hover:bg-blue-100
                                             peer-checked:border-[#273385]
                                             peer-checked:bg-[#273385]
                                             peer-checked:text-white
                                             peer-focus-visible:ring-2
                                             peer-focus-visible:ring-blue-400
                                             dark:border-blue-800
                                             dark:bg-blue-950
                                             dark:text-blue-300">

                                    {{ $numero }}

                                </span>

                            </label>
                        @endforeach

                    </div>

                    {{-- OPCIONES ADICIONALES --}}
                    @if ($configuracion?->escala?->nombre === 'Escala de 0 a 10 con opciones adicionales')
                        <div class="flex flex-wrap gap-2">

                            @foreach ([
        'no_sabe' => 'No sabe',
        'no_aplica' => 'No aplica',
    ] as $valor => $etiqueta)
                                <label class="cursor-pointer">

                                    <input type="radio" name="pregunta_{{ $pregunta->id }}"
                                        wire:model="respuestas.{{ $pregunta->id }}" value="{{ $valor }}"
                                        class="peer sr-only">

                                    <span
                                        class="inline-flex rounded-lg border
                                                 border-zinc-200 px-3 py-2
                                                 text-xs font-medium
                                                 peer-checked:border-[#273385]
                                                 peer-checked:bg-blue-50
                                                 peer-focus-visible:ring-2
                                                 peer-focus-visible:ring-blue-400
                                                 dark:border-zinc-700
                                                 dark:peer-checked:bg-blue-950">

                                        {{ $etiqueta }}

                                    </span>

                                </label>
                            @endforeach

                        </div>
                    @endif

                </div>

                {{-- SELECCIÓN ÚNICA --}}
            @elseif ($tipo === 'Selección única')
                <div class="space-y-2">

                    @foreach ($opciones as $opcion)
                        <label
                            class="flex cursor-pointer items-center
                                      gap-3 rounded-lg border
                                      border-zinc-200 p-3 text-sm
                                      has-[:checked]:border-blue-500
                                      has-[:checked]:bg-blue-50
                                      dark:border-zinc-700
                                      dark:has-[:checked]:bg-blue-950">

                            <input type="radio" name="pregunta_{{ $pregunta->id }}"
                                wire:model.live="respuestas.{{ $pregunta->id }}" value="{{ $opcion->id }}"
                                class="size-4 shrink-0 accent-[#273385]">

                            {{ $opcion->etiqueta }}

                        </label>

                        @if ($opcion->habilita_texto && (string) ($respuestas[$pregunta->id] ?? '') === (string) $opcion->id)
                            <div class="ml-7">

                                <flux:input wire:model="respuestasAdicionales.{{ $pregunta->id }}.{{ $opcion->id }}"
                                    :placeholder="$opcion->etiqueta_texto_adicional
                                                                                                                                                                                                                                                                                                                                        ?: 'Especifique su respuesta'" />

                            </div>
                        @endif
                    @endforeach

                </div>

                {{-- SELECCIÓN MÚLTIPLE --}}
            @elseif ($tipo === 'Selección múltiple')
                <div class="space-y-2" x-data="{
                    seleccion: $wire.entangle('respuestas.{{ $pregunta->id }}'),
                    excluyentes: @js($opciones->filter(fn($opcion) => $opcion->es_excluyente)->pluck('id')->map(fn($id) => (string) $id)->values()->all()),
                
                    seleccionar(id, marcado) {
                
                        let valores = Array.isArray(this.seleccion) ?
                            this.seleccion.map(String) : [];
                
                        if (marcado) {
                
                            if (this.excluyentes.includes(id)) {
                
                                valores = [id];
                
                            } else {
                
                                valores = valores.filter(
                                    valor => !this.excluyentes.includes(valor)
                                );
                
                                if (!valores.includes(id)) {
                                    valores.push(id);
                                }
                
                            }
                
                        } else {
                
                            valores = valores.filter(
                                valor => valor !== id
                            );
                
                        }
                
                        this.seleccion = valores;
                    }
                }">

                    @foreach ($opciones as $opcion)
                        <label
                            class="flex cursor-pointer items-center
                                      gap-3 rounded-lg border
                                      border-zinc-200 p-3 text-sm
                                      has-[:checked]:border-blue-500
                                      has-[:checked]:bg-blue-50
                                      dark:border-zinc-700
                                      dark:has-[:checked]:bg-blue-950">

                            <input type="checkbox"
                                :checked="(seleccion || [])
                                .map(String)
                                    .includes('{{ $opcion->id }}')"
                                x-on:change="seleccionar(
                                    '{{ $opcion->id }}',
                                    $event.target.checked
                                )"
                                class="size-4 shrink-0 rounded
                                       accent-[#273385]">

                            {{ $opcion->etiqueta }}

                        </label>

                        @if ($opcion->habilita_texto)
                            <div class="ml-7"
                                x-show="(seleccion || [])
                                    .map(String)
                                    .includes('{{ $opcion->id }}')"
                                x-cloak>

                                <flux:input wire:model="respuestasAdicionales.{{ $pregunta->id }}.{{ $opcion->id }}"
                                    :placeholder="$opcion->etiqueta_texto_adicional
                                                                                                                                                                                                                                                                                                                                        ?: 'Especifique su respuesta'" />

                            </div>
                        @endif
                    @endforeach

                </div>

                {{-- TEXTO ABIERTO --}}
            @elseif ($tipo === 'Texto abierto')
                <flux:textarea wire:model="respuestas.{{ $pregunta->id }}" placeholder="Escriba su respuesta..."
                    rows="3" resize="vertical" />
            @else
                <flux:text class="text-red-500">
                    El tipo de respuesta no está configurado.
                </flux:text>
            @endif

        </section>

    @endforeach

    {{-- PIE DEL FORMULARIO --}}
    <div class="space-y-3">

        <flux:button variant="primary" icon="paper-airplane" disabled>
            Enviar respuestas
        </flux:button>

        <flux:text class="text-xs">
            El envío de respuestas todavía no está habilitado.
        </flux:text>

    </div>

    <div class="py-4 text-center">

        <flux:text class="text-xs">
            Encuesta de satisfacción · Municipalidad de Guatemala
        </flux:text>

    </div>

</div>
