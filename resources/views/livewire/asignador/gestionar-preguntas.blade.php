<div class="mx-auto w-full max-w-7xl space-y-6 px-2 py-6 sm:px-4">

    {{-- ENCABEZADO --}}
    <div class="flex flex-wrap items-center justify-between gap-4">

        <div class="flex items-center gap-4">

            <flux:button icon="arrow-left" variant="ghost" :href="route('asignador.plantillas')" wire:navigate />

            <div
                class="flex size-12 shrink-0 items-center justify-center
                        rounded-xl bg-blue-50 text-blue-700
                        dark:bg-blue-500/10 dark:text-blue-400">

                <flux:icon.clipboard-document-list class="size-6" />

            </div>

            <div>

                <flux:heading size="xl">
                    Gestionar preguntas
                </flux:heading>

                <flux:text class="mt-1">
                    Configure las preguntas de la plantilla.
                </flux:text>

            </div>

        </div>

        <flux:button variant="primary" icon="check" wire:click="guardar" wire:loading.attr="disabled"
            wire:target="guardar">
            Guardar configuración
        </flux:button>

    </div>

    {{-- RESUMEN DE LA PLANTILLA --}}
    <div
        class="resumen-plantilla border border-zinc-200 bg-white
            shadow-sm dark:border-zinc-700 dark:bg-zinc-900">

        <div class="resumen-plantilla-superior">

            {{-- INFORMACIÓN DE LA PLANTILLA --}}
            <div class="informacion-plantilla">

                <div class="flex flex-wrap items-center gap-2">

                    <flux:badge color="blue">
                        {{ $this->plantilla->codigo }}
                    </flux:badge>

                    <flux:badge
                        :color="match($this->plantilla->estado) {
                                                                                                                                                                                                                                                                                                                        'borrador' => 'amber',
                                                                                                                                                                                                                                                                                                                        'publicada' => 'green',
                                                                                                                                                                                                                                                                                                                        'inactiva' => 'red',
                                                                                                                                                                                                                                                                                                                        default => 'zinc',
                                                                                                                                                                                                                                                                                                                    }">
                        {{ ucfirst($this->plantilla->estado) }}
                    </flux:badge>

                </div>

                <flux:heading size="lg" class="mt-3">
                    {{ $this->plantilla->nombre }}
                </flux:heading>

                <flux:text class="mt-1">
                    {{ $this->plantilla->descripcion ?: 'Sin descripción registrada.' }}
                </flux:text>

            </div>

            {{-- INDICADORES --}}
            <div class="indicadores-formulario">

                {{-- SELECCIONADAS --}}
                <div class="indicador-formulario">

                    <div class="icono-estadistica bg-blue-50 dark:bg-blue-500/10">

                        <flux:icon.clipboard-document-list class="size-5 text-blue-600 dark:text-blue-400" />

                    </div>

                    <div class="contenido-estadistica">

                        <p class="etiqueta-estadistica text-zinc-500 dark:text-zinc-400">
                            Seleccionadas
                        </p>

                        <p class="valor-estadistica text-blue-600 dark:text-blue-400">

                            {{ $this->totalPreguntas }}

                            <span class="text-sm font-normal text-zinc-400">
                                / 10
                            </span>

                        </p>

                    </div>

                </div>

                {{-- PREDETERMINADAS --}}
                <div class="indicador-formulario">

                    <div class="icono-estadistica bg-green-50 dark:bg-green-500/10">

                        <flux:icon.lock-closed class="size-5 text-green-600 dark:text-green-400" />

                    </div>

                    <div class="contenido-estadistica">

                        <p class="etiqueta-estadistica text-zinc-500 dark:text-zinc-400">
                            Predeterminadas
                        </p>

                        <p class="valor-estadistica text-green-600 dark:text-green-400">
                            {{ $this->preguntasPredeterminadas->count() }}
                        </p>

                    </div>

                </div>

                {{-- DISPONIBLES --}}
                <div class="indicador-formulario">

                    <div class="icono-estadistica bg-amber-50 dark:bg-amber-500/10">

                        <flux:icon.plus-circle class="size-5 text-amber-600 dark:text-amber-400" />

                    </div>

                    <div class="contenido-estadistica">

                        <p class="etiqueta-estadistica text-zinc-500 dark:text-zinc-400">
                            Disponibles
                        </p>

                        <p class="valor-estadistica text-amber-600 dark:text-amber-400">
                            {{ $this->espaciosDisponibles }}
                        </p>

                    </div>

                </div>

            </div>

        </div>

        {{-- CAPACIDAD DEL FORMULARIO --}}
        <div class="capacidad-formulario border-t border-zinc-200 dark:border-zinc-700">

            <div class="capacidad-formulario-encabezado">

                <span class="text-sm font-medium text-zinc-700 dark:text-zinc-200">
                    Capacidad del formulario
                </span>

                <span class="text-sm text-zinc-500 dark:text-zinc-400">
                    {{ $this->totalPreguntas }} de 10 preguntas
                </span>

            </div>

            <div class="barra-capacidad bg-zinc-100 dark:bg-zinc-800">

                <div class="barra-capacidad-progreso" style="width: {{ min(100, $this->totalPreguntas * 10) }}%"></div>

            </div>

            <p class="mt-3 text-xs text-zinc-500 dark:text-zinc-400">

                Las dos preguntas predeterminadas son obligatorias.
                Puede agregar hasta ocho preguntas adicionales.

            </p>

        </div>

    </div>

    {{-- ALERTAS --}}
    <x-alerta />
    {{-- CONTENIDO PRINCIPAL --}}
    <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-2">

        {{-- BANCO DE PREGUNTAS --}}
        <section
            class="overflow-hidden rounded-xl border
                        border-zinc-200 bg-white shadow-sm
                        dark:border-zinc-700 dark:bg-zinc-900">

            {{-- ENCABEZADO DEL BANCO --}}
            <div class="space-y-4 border-b border-zinc-200 p-5
                        dark:border-zinc-700">

                <div class="flex items-center justify-between gap-2">

                    <div>

                        <flux:heading size="lg">
                            Banco de preguntas
                        </flux:heading>

                        <flux:text class="mt-1 text-sm">
                            Seleccione las preguntas que desea incorporar.
                        </flux:text>

                    </div>

                    <flux:badge color="blue">
                        {{ $this->bancoPreguntas->count() }}
                    </flux:badge>

                </div>

                {{-- BUSCADOR --}}
                <flux:input wire:model.live.debounce.350ms="search" icon="magnifying-glass"
                    placeholder="Buscar por código o pregunta..." type="search" />

                {{-- FILTRO DE FACTORES --}}
                <flux:select wire:model.live="factorSeleccionado" label="Factor">

                    <flux:select.option value="">
                        Todos los factores
                    </flux:select.option>

                    @foreach ($this->factores as $factor)
                        <flux:select.option :value="$factor->id" wire:key="factor-{{ $factor->id }}">
                            {{ $factor->nombre }}
                        </flux:select.option>
                    @endforeach

                </flux:select>

            </div>

            {{-- LISTADO DE PREGUNTAS --}}
            <div class="max-h-[700px] space-y-3 overflow-y-auto p-4">

                @forelse ($this->bancoPreguntas as $pregunta)

                    <div wire:key="banco-pregunta-{{ $pregunta->id }}"
                        class="rounded-xl border border-zinc-200 p-4
                               transition hover:border-blue-300
                               dark:border-zinc-700">

                        <div class="flex items-start justify-between gap-3">

                            <div class="flex-1 space-y-3">

                                {{-- CÓDIGO Y FACTOR --}}
                                <div class="flex flex-wrap items-center gap-2">

                                    <flux:badge color="blue" size="sm">
                                        {{ $pregunta->codigo }}
                                    </flux:badge>

                                    <span class="text-xs text-zinc-500">
                                        {{ $pregunta->factor?->nombre }}
                                    </span>

                                </div>

                                {{-- TEXTO --}}
                                <p
                                    class="text-sm font-medium leading-relaxed
                                          text-zinc-800 dark:text-zinc-100">

                                    {{ $pregunta->texto }}

                                </p>

                                {{-- TIPOS DE RESPUESTA --}}
                                <div class="flex flex-wrap gap-1">

                                    @foreach ($pregunta->tiposRespuesta as $tipo)
                                        <flux:badge color="zinc" size="sm">
                                            {{ $tipo->nombre }}
                                        </flux:badge>
                                    @endforeach

                                </div>

                            </div>

                            {{-- AGREGAR --}}
                            <flux:button icon="plus" size="sm" variant="ghost"
                                wire:click="agregarPregunta({{ $pregunta->id }})"
                                :disabled="$this->espaciosDisponibles === 0" wire:loading.attr="disabled"
                                aria-label="Agregar pregunta" />

                        </div>

                    </div>

                @empty

                    <div
                        class="flex flex-col items-center
                                justify-center px-4 py-12 text-center">

                        <div
                            class="mb-4 flex size-14 items-center
                                    justify-center rounded-xl bg-zinc-100
                                    dark:bg-zinc-800">

                            <flux:icon.magnifying-glass class="size-7 text-zinc-400" />

                        </div>

                        <flux:heading>
                            Sin preguntas disponibles
                        </flux:heading>

                        <flux:text class="mt-2 text-sm">
                            Intente modificar la búsqueda o el factor.
                        </flux:text>

                    </div>

                @endforelse

            </div>

        </section>

        {{-- PREGUNTAS DEL FORMULARIO --}}
        <section
            class="overflow-hidden rounded-xl border
                        border-zinc-200 bg-white shadow-sm
                        dark:border-zinc-700 dark:bg-zinc-900">

            {{-- ENCABEZADO --}}
            <div class="border-b border-zinc-200 p-5
                        dark:border-zinc-700">

                <div class="flex items-center justify-between gap-2">

                    <div>

                        <flux:heading size="lg">
                            Preguntas del formulario
                        </flux:heading>

                        <flux:text class="mt-1 text-sm">
                            Configure el orden, tipo de respuesta y experiencia.
                        </flux:text>

                    </div>

                    <flux:badge color="blue">
                        {{ $this->totalPreguntas }} / 10
                    </flux:badge>

                </div>

            </div>

            {{-- LISTADO SELECCIONADO --}}
            <div class="max-h-[800px] space-y-3 overflow-y-auto p-4">

                @foreach ($this->preguntasFormulario as $indice => $pregunta)
                    @php
                        $predeterminada = $this->preguntasPredeterminadas->contains('id', $pregunta->id);
                    @endphp

                    <div wire:key="formulario-pregunta-{{ $pregunta->id }}" @class([
                        'rounded-xl border p-4 space-y-3',
                        'border-blue-200 bg-blue-50/40
                                                                                                                                                                                                                                                                             dark:border-blue-900 dark:bg-blue-950/20' => $predeterminada,
                        'border-zinc-200 dark:border-zinc-700' => !$predeterminada,
                    ])>

                        {{-- ENCABEZADO DE LA PREGUNTA --}}
                        <div class="flex items-center justify-between gap-2">

                            <div class="flex flex-wrap items-center gap-2">

                                <span
                                    class="flex size-7 items-center
                                             justify-center rounded-lg
                                             bg-[#273385] text-xs
                                             font-semibold text-white">

                                    {{ $indice + 1 }}

                                </span>

                                <flux:badge color="blue" size="sm">
                                    {{ $pregunta->codigo }}
                                </flux:badge>

                                @if ($predeterminada)
                                    <flux:badge color="green" size="sm">
                                        Predeterminada
                                    </flux:badge>
                                @endif

                            </div>

                            {{-- ACCIONES --}}
                            @if ($predeterminada)
                                <flux:icon.lock-closed class="size-4 text-zinc-400" />
                            @else
                                <div class="flex items-center gap-1">

                                    {{-- SUBIR --}}
                                    <flux:button icon="chevron-up" variant="ghost" size="sm"
                                        wire:click="moverPregunta(
                                            {{ $pregunta->id }},
                                            'arriba'
                                        )"
                                        :disabled="$indice <= 2" aria-label="Subir pregunta" />

                                    {{-- BAJAR --}}
                                    <flux:button icon="chevron-down" variant="ghost" size="sm"
                                        wire:click="moverPregunta(
                                            {{ $pregunta->id }},
                                            'abajo'
                                        )"
                                        :disabled="$loop->last" aria-label="Bajar pregunta" />

                                    {{-- RETIRAR --}}
                                    <flux:button icon="trash" variant="ghost" size="sm" class="text-red-500"
                                        wire:click="quitarPregunta(
                                            {{ $pregunta->id }}
                                        )"
                                        aria-label="Retirar pregunta" />

                                </div>
                            @endif

                        </div>

                        {{-- FACTOR --}}
                        <p class="text-xs text-zinc-500">
                            {{ $pregunta->factor?->nombre }}
                        </p>

                        {{-- TEXTO --}}
                        <p
                            class="text-sm font-medium leading-relaxed
                                  text-zinc-800 dark:text-zinc-100">

                            {{ $pregunta->texto }}

                        </p>

                        @if (!$pregunta->activo)
                            <flux:badge color="red" size="sm">
                                Pregunta inactiva
                            </flux:badge>
                        @endif

                        {{-- TIPO DE RESPUESTA --}}
                        @if ($pregunta->tiposRespuesta->count() === 1)
                            {{-- ÚNICO TIPO DE RESPUESTA --}}
                            <flux:input label="Tipo de respuesta" size="sm"
                                :value="$pregunta->tiposRespuesta->first()->nombre" readonly class="cursor-default" />
                        @else
                            {{-- MÚLTIPLES TIPOS DE RESPUESTA --}}
                            <flux:select wire:model="tiposRespuestaSeleccionados.{{ $pregunta->id }}"
                                label="Tipo de respuesta" size="sm">

                                <flux:select.option value="">
                                    Seleccione un tipo de respuesta
                                </flux:select.option>

                                @foreach ($pregunta->tiposRespuesta as $tipo)
                                    <flux:select.option :value="$tipo->id">
                                        {{ $tipo->nombre }}
                                    </flux:select.option>
                                @endforeach

                            </flux:select>
                        @endif

                        {{-- TIPO DE EXPERIENCIA --}}
                        @if ($predeterminada)
                            <div
                                class="space-y-3 rounded-lg border
                border-violet-200 bg-violet-50/50 p-3
                dark:border-violet-900
                dark:bg-violet-950/20">

                                {{-- ENCABEZADO --}}
                                <div class="flex items-center gap-2">

                                    <flux:icon.rectangle-stack
                                        class="size-4 text-violet-600
                       dark:text-violet-400" />

                                    <span
                                        class="text-sm font-medium
                         text-violet-700
                         dark:text-violet-300">

                                        Tipo de experiencia
                                        <span class="text-red-500">*</span>

                                    </span>

                                </div>

                                {{-- SELECTOR --}}
                                <flux:select wire:model.live="tiposExperienciaSeleccionados.{{ $pregunta->id }}"
                                    size="sm" required>

                                    <flux:select.option value="">
                                        Seleccione un tipo de experiencia
                                    </flux:select.option>

                                    @foreach ($pregunta->tiposExperiencia as $experiencia)
                                        <flux:select.option :value="$experiencia->id">
                                            {{ $experiencia->nombre }}
                                        </flux:select.option>
                                    @endforeach

                                </flux:select>

                                {{-- MENSAJE DE VALIDACIÓN --}}
                                @error('tiposExperienciaSeleccionados.' . $pregunta->id)
                                    <p class="text-xs font-medium text-red-500">
                                        {{ $message }}
                                    </p>
                                @enderror

                                {{-- MENSAJE INFORMATIVO --}}
                                @if ($pregunta->tiposExperiencia->isEmpty())
                                    <p class="text-xs text-amber-600">
                                        Esta pregunta no tiene tipos de experiencia configurados.
                                    </p>
                                @endif

                            </div>
                        @endif

                    </div>
                @endforeach

                {{-- ESPACIOS DISPONIBLES --}}
                @if ($this->espaciosDisponibles > 0)
                    <div
                        class="rounded-xl border-2 border-dashed
                                border-zinc-200 p-5 text-center
                                dark:border-zinc-700">

                        <flux:icon.plus-circle class="mx-auto mb-2 size-7 text-zinc-400" />

                        <p class="text-sm font-medium text-zinc-500">

                            Puede agregar
                            {{ $this->espaciosDisponibles }}
                            preguntas más.

                        </p>

                        <p class="mt-1 text-xs text-zinc-400">
                            Seleccione preguntas del banco disponible.
                        </p>

                    </div>
                @endif

            </div>

            {{-- PIE DEL FORMULARIO --}}
            <div
                class="flex flex-wrap items-center justify-between
                        gap-3 border-t border-zinc-200 p-4
                        dark:border-zinc-700">

                <span class="text-sm text-zinc-500">
                    {{ $this->totalPreguntas }} preguntas seleccionadas
                </span>

                <flux:button variant="primary" icon="check" wire:click="guardar"
                    x-on:click="window.scrollTo({ top: 0, behavior: 'smooth' })" wire:loading.attr="disabled"
                    wire:target="guardar">

                    Guardar preguntas

                </flux:button>

            </div>

        </section>

    </div>

</div>
