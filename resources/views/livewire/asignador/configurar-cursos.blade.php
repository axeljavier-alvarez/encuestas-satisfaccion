<div class="mx-auto w-full max-w-7xl space-y-6 px-2 py-6 sm:px-4">

    {{-- ENCABEZADO --}}
    <div class="flex flex-wrap items-center justify-between gap-4">

        <div class="flex items-center gap-4">

            <flux:button icon="arrow-left" variant="ghost" :href="route('asignador.plantillas')" wire:navigate />

            <div
                class="flex size-12 shrink-0 items-center justify-center
                        rounded-xl bg-blue-50 text-blue-700
                        dark:bg-blue-500/10 dark:text-blue-400">

                <flux:icon.book-open class="size-6" />

            </div>

            <div>

                <flux:heading size="xl">
                    Configurar cursos
                </flux:heading>

                <flux:text class="mt-1">
                    Configure los cursos asociados a la plantilla.
                </flux:text>

            </div>

        </div>

        <flux:button variant="primary" icon="check" wire:click="guardar" wire:loading.attr="disabled"
            wire:target="guardar" :disabled="!$this->plantilla->programa_id">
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

                {{-- TOTAL DE CURSOS --}}
                <div class="indicador-formulario">

                    <div class="icono-estadistica bg-blue-50 dark:bg-blue-500/10">

                        <flux:icon.book-open class="size-5 text-blue-600 dark:text-blue-400" />

                    </div>

                    <div class="contenido-estadistica">

                        <p class="etiqueta-estadistica text-zinc-500 dark:text-zinc-400">
                            Total detalles
                        </p>

                        <p class="valor-estadistica text-blue-600 dark:text-blue-400">
                            {{ $this->totalCursos }}
                        </p>

                    </div>

                </div>

                {{-- SELECCIONADOS --}}
                <div class="indicador-formulario">

                    <div class="icono-estadistica bg-green-50 dark:bg-green-500/10">

                        <flux:icon.check-circle class="size-5 text-green-600 dark:text-green-400" />

                    </div>

                    <div class="contenido-estadistica">

                        <p class="etiqueta-estadistica text-zinc-500 dark:text-zinc-400">
                            Seleccionados
                        </p>

                        <p class="valor-estadistica text-green-600 dark:text-green-400">
                            {{ count($cursosSeleccionados) }}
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
                            {{ $this->totalCursosDisponibles }}
                        </p>

                    </div>

                </div>

            </div>

        </div>

        {{-- INFORMACIÓN ADICIONAL --}}
        <div class="border-t border-zinc-200 px-5 py-4 dark:border-zinc-700">

            <div class="flex items-start gap-3 mt-5">

                <flux:icon.information-circle class="size-5 shrink-0 text-blue-500" />

                <flux:text class="text-sm">
                    Puede asociar uno o varios cursos a esta plantilla.
                    Todos los cursos seleccionados utilizarán las mismas
                    preguntas de satisfacción.
                </flux:text>

            </div>

        </div>

    </div>

    {{-- ALERTAS --}}
    <x-alerta />
    {{-- {{ posibles errores que dara }} --}}
    @error('cursosSeleccionados')
        <div class="rounded-lg border border-red-200
                    bg-red-50 p-3 text-sm text-red-700
                    dark:border-red-800 dark:bg-red-950
                    dark:text-red-300">

            {{ $message }}

        </div>
    @enderror

    @error('cursosSeleccionados.*')
        <div class="rounded-lg border border-red-200
                    bg-red-50 p-3 text-sm text-red-700
                    dark:border-red-800 dark:bg-red-950
                    dark:text-red-300">

            {{ $message }}

        </div>
    @enderror


    @if (!$this->plantilla->programa_id)

        <div
            class="rounded-xl border border-amber-200 bg-amber-50 p-4
                    dark:border-amber-800 dark:bg-amber-950">

            <div class="flex items-center gap-3">

                <flux:icon.exclamation-triangle class="size-6 text-amber-600" />

                <p class="text-sm text-amber-800 dark:text-amber-300">
                    Esta plantilla todavía no tiene un programa asignado.
                </p>

            </div>

        </div>
    @else
        {{-- CONTENIDO PRINCIPAL --}}
        <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-2">

            {{-- CURSOS DISPONIBLES --}}
            <section
                class="overflow-hidden rounded-xl border
                            border-zinc-200 bg-white shadow-sm
                            dark:border-zinc-700 dark:bg-zinc-900">

                {{-- ENCABEZADO --}}
                <div class="space-y-4 border-b border-zinc-200 p-5
                            dark:border-zinc-700">

                    <div class="flex items-center justify-between gap-2">

                        <div>

                            <flux:heading size="lg">
                                Cursos disponibles
                            </flux:heading>

                            <flux:text class="mt-1 text-sm">
                                Cursos asociados al programa de la plantilla.
                            </flux:text>

                        </div>

                        <flux:badge color="blue">
                            {{ $this->cursosDisponibles->count() }}
                        </flux:badge>

                    </div>

                    {{-- BUSCADOR --}}
                    <flux:input wire:model.live.debounce.350ms="search" icon="magnifying-glass"
                        placeholder="Buscar curso, sede o modalidad..." type="search" />

                </div>

                {{-- LISTADO DE CURSOS --}}
                <div class="max-h-[700px] space-y-3 overflow-y-auto p-4">

                    @forelse ($this->cursosDisponibles as $detalle)
                        {{-- @dd($detalle) --}}
                        <div wire:key="curso-disponible-{{ $detalle['id'] }}"
                            class="rounded-xl border border-zinc-200 p-4
                                   transition hover:border-blue-300
                                   dark:border-zinc-700">

                            <div class="flex items-start justify-between gap-3">

                                <div class="flex-1 space-y-3">

                                    {{-- IDENTIFICADORES Y ESTADO --}}
                                    <div class="flex flex-wrap items-center gap-2">

                                        <flux:badge color="blue" size="sm">
                                            ID: {{ $detalle['id'] }}
                                        </flux:badge>

                                        <flux:badge color="zinc" size="sm">
                                            Curso: {{ $detalle['curso_id'] ?? '—' }}
                                        </flux:badge>

                                        <flux:badge size="sm"
                                            :color="($detalle['estado'] ?? '') === 'A'
                                                ?
                                                'green' :
                                                'zinc'">
                                            {{ match ($detalle['estado'] ?? '') {
                                                'A' => 'Activo',
                                                'I' => 'Inactivo',
                                                default => 'Sin estado',
                                            } }}
                                        </flux:badge>

                                    </div>

                                    {{-- NOMBRE DEL CURSO --}}
                                    <p
                                        class="text-sm font-semibold leading-relaxed
                                              text-zinc-800 dark:text-zinc-100">

                                        {{ data_get($detalle, 'curso.nombre', 'Sin nombre') }}

                                    </p>

                                    {{-- DESCRIPCIÓN --}}
                                    <p
                                        class="line-clamp-2 text-xs leading-relaxed
                                              text-zinc-500 dark:text-zinc-400">

                                        {{ data_get($detalle, 'curso.descripcion') ?: 'Sin descripción registrada.' }}

                                    </p>

                                    {{-- MODALIDAD Y SECCIÓN --}}
                                    <div class="flex flex-wrap items-center gap-2">

                                        <flux:badge color="blue" size="sm">
                                            {{ $detalle['modalidad'] ?? '—' }}
                                        </flux:badge>

                                        <flux:badge color="zinc" size="sm">
                                            Sección: {{ $detalle['seccion'] ?? '—' }}
                                        </flux:badge>

                                    </div>

                                    {{-- INFORMACIÓN DEL DETALLE --}}
                                    <div
                                        class="space-y-2 rounded-lg bg-zinc-50 p-3
                                                dark:bg-zinc-800/60">

                                        {{-- SEDE --}}
                                        <div class="flex items-start gap-2">

                                            <flux:icon.map-pin class="size-4 shrink-0 text-zinc-400" />

                                            <p class="text-xs text-zinc-600 dark:text-zinc-400">

                                                {{ data_get($detalle, 'sede.nombre', 'Sin sede') }}

                                                -
                                                {{ data_get($detalle, 'sede.zona.descripcion') ?? 'Sin zona' }}

                                            </p>

                                        </div>

                                        {{-- PERÍODO --}}
                                        <div class="flex items-start gap-2">

                                            <flux:icon.calendar class="size-4 shrink-0 text-zinc-400" />

                                            <p class="text-xs text-zinc-600 dark:text-zinc-400">

                                                {{ $detalle['fecha_inicial'] ?? '—' }}
                                                al
                                                {{ $detalle['fecha_final'] ?? '—' }}

                                            </p>

                                        </div>

                                        {{-- CAPACIDAD --}}
                                        <div class="flex items-start gap-2">

                                            <flux:icon.users class="size-4 shrink-0 text-zinc-400" />

                                            <p class="text-xs text-zinc-600 dark:text-zinc-400">

                                                Capacidad:
                                                {{ $detalle['capacidad'] ?? '—' }}

                                                · Cupos disponibles:
                                                {{ $detalle['cupos_disponibles'] ?? '—' }}

                                            </p>

                                        </div>

                                    </div>

                                </div>

                                {{-- BOTÓN AGREGAR (SOLO VISUAL) --}}
                                <flux:button icon="plus" size="sm" variant="ghost" class="text-blue-600"
                                    wire:click="agregarCurso({{ $detalle['id'] }})" wire:loading.attr="disabled"
                                    aria-label="Agregar curso" />

                            </div>

                        </div>

                    @empty

                        <div
                            class="flex flex-col items-center justify-center
                                    px-4 py-12 text-center">

                            <div
                                class="mb-4 flex size-14 items-center
                                        justify-center rounded-xl bg-zinc-100
                                        dark:bg-zinc-800">

                                <flux:icon.magnifying-glass class="size-7 text-zinc-400" />

                            </div>

                            <flux:heading>
                                Sin cursos disponibles
                            </flux:heading>

                            <flux:text class="mt-2 text-sm">
                                No se encontraron cursos para mostrar.
                            </flux:text>

                        </div>
                    @endforelse

                </div>

            </section>

            {{-- CURSOS SELECCIONADOS --}}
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
                                Cursos seleccionados
                            </flux:heading>

                            <flux:text class="mt-1 text-sm">
                                Cursos que utilizarán esta plantilla.
                            </flux:text>

                        </div>

                        <flux:badge color="blue">
                            {{ count($cursosSeleccionados) }}
                        </flux:badge>

                    </div>

                </div>

                {{-- LISTADO DE CURSOS SELECCIONADOS --}}
                <div class="max-h-[800px] space-y-3 overflow-y-auto p-4">

                    @forelse ($this->cursosPlantilla as $detalle)
                        <div wire:key="curso-seleccionado-{{ $detalle['id'] }}"
                            class="space-y-3 rounded-xl border
                   border-zinc-200 p-4
                   dark:border-zinc-700">

                            {{-- IDENTIFICADORES --}}
                            <div class="flex items-center justify-between gap-2">

                                <div class="flex flex-wrap items-center gap-2">

                                    <span
                                        class="flex size-7 items-center
                                 justify-center rounded-lg
                                 bg-[#273385] text-xs
                                 font-semibold text-white">

                                        {{ $loop->iteration }}

                                    </span>

                                    <flux:badge color="blue" size="sm">
                                        ID: {{ $detalle['id'] }}
                                    </flux:badge>

                                    <flux:badge color="zinc" size="sm">
                                        Curso: {{ $detalle['curso_id'] ?? '—' }}
                                    </flux:badge>

                                </div>

                                {{-- BOTÓN QUITAR CURSO --}}
                                <flux:button icon="trash" variant="ghost" size="sm" class="text-red-500"
                                    wire:click="quitarCurso({{ $detalle['id'] }})" wire:loading.attr="disabled"
                                    aria-label="Retirar curso" />

                            </div>

                            {{-- NOMBRE DEL CURSO --}}
                            <p
                                class="text-sm font-semibold leading-relaxed
                      text-zinc-800 dark:text-zinc-100">

                                {{ data_get($detalle, 'curso.nombre', 'Sin nombre') }}

                            </p>

                            {{-- DESCRIPCIÓN --}}
                            <p
                                class="line-clamp-2 text-xs leading-relaxed
                      text-zinc-500 dark:text-zinc-400">

                                {{ data_get($detalle, 'curso.descripcion') ?: 'Sin descripción registrada.' }}

                            </p>

                            {{-- MODALIDAD Y SECCIÓN --}}
                            <div class="flex flex-wrap items-center gap-2">

                                <flux:badge color="blue" size="sm">
                                    {{ $detalle['modalidad'] ?? '—' }}
                                </flux:badge>

                                <flux:badge color="zinc" size="sm">
                                    Sección: {{ $detalle['seccion'] ?? '—' }}
                                </flux:badge>

                            </div>

                            {{-- INFORMACIÓN DEL DETALLE --}}
                            <div
                                class="space-y-2 rounded-lg bg-zinc-50 p-3
                        dark:bg-zinc-800/60">

                                {{-- SEDE --}}
                                <div class="flex items-start gap-2">

                                    <flux:icon.map-pin class="size-4 shrink-0 text-zinc-400" />

                                    <p class="text-xs text-zinc-600 dark:text-zinc-400">

                                        {{ data_get($detalle, 'sede.nombre', 'Sin sede') }}

                                        -

                                        {{ data_get($detalle, 'sede.zona.descripcion') ?? 'Sin zona' }}

                                    </p>

                                </div>

                                {{-- PERÍODO --}}
                                <div class="flex items-start gap-2">

                                    <flux:icon.calendar class="size-4 shrink-0 text-zinc-400" />

                                    <p class="text-xs text-zinc-600 dark:text-zinc-400">

                                        {{ $detalle['fecha_inicial'] ?? '—' }}

                                        al

                                        {{ $detalle['fecha_final'] ?? '—' }}

                                    </p>

                                </div>

                                {{-- CAPACIDAD --}}
                                <div class="flex items-start gap-2">

                                    <flux:icon.users class="size-4 shrink-0 text-zinc-400" />

                                    <p class="text-xs text-zinc-600 dark:text-zinc-400">

                                        Capacidad:
                                        {{ $detalle['capacidad'] ?? '—' }}

                                        · Cupos disponibles:
                                        {{ $detalle['cupos_disponibles'] ?? '—' }}

                                    </p>

                                </div>

                            </div>

                        </div>

                    @empty

                        <div
                            class="rounded-xl border-2 border-dashed
                    border-zinc-200 p-8 text-center
                    dark:border-zinc-700">

                            <flux:icon.book-open class="mx-auto mb-3 size-8 text-zinc-400" />

                            <p class="text-sm font-medium text-zinc-500">
                                No hay cursos seleccionados.
                            </p>

                            <p class="mt-1 text-xs text-zinc-400">
                                Seleccione uno o varios cursos disponibles.
                            </p>

                        </div>
                    @endforelse

                </div>

                {{-- PIE DEL FORMULARIO --}}
                <div
                    class="flex flex-wrap items-center justify-between
                    gap-3 border-t border-zinc-200 p-4
                    dark:border-zinc-700">

                    <span class="text-sm text-zinc-500">

                        {{ count($cursosSeleccionados) }}
                        cursos seleccionados

                    </span>

                    <flux:button variant="primary" icon="check" wire:click="guardar" wire:loading.attr="disabled"
                        wire:target="guardar"
                        x-on:click="window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    })">
                        Guardar cursos
                    </flux:button>

                </div>
            </section>

        </div>

    @endif

</div>
