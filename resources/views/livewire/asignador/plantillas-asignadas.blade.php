<div class="mx-auto w-full max-w-7xl space-y-6 px-4 py-6">
    {{-- Encabezado --}}
    <div class="encabezado-preguntas">

        <div class="titulo-preguntas">

            <div
                class="flex size-12 shrink-0 items-center justify-center
                        rounded-xl bg-blue-50 text-blue-700
                        dark:bg-blue-950 dark:text-blue-400">

                <flux:icon.document-text class="size-6" />

            </div>

            <div>
                <flux:heading size="xl">
                    Plantillas asignadas
                </flux:heading>

                <flux:text class="mt-1">
                    Consulta y gestiona las plantillas que te han sido asignadas.
                </flux:text>
            </div>

        </div>

        {{-- Indicadores --}}
        <div class="indicadores-preguntas cuatro-indicadores">

            {{-- Total --}}
            <div
                class="tarjeta-estadistica border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">


                <div class="icono-estadistica bg-blue-50 text-blue-600">
                    <flux:icon.document-text class="size-5" />
                </div>

                <div class="contenido-estadistica">
                    <span class="etiqueta-estadistica">
                        Total asignadas
                    </span>

                    <span class="valor-estadistica">
                        {{ $estadisticas->total ?? 0 }}
                    </span>
                </div>

            </div>

            {{-- Borradores --}}
            <div
                class="tarjeta-estadistica border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">


                <div class="icono-estadistica bg-amber-50 text-amber-600">
                    <flux:icon.pencil-square class="size-5" />
                </div>

                <div class="contenido-estadistica">
                    <span class="etiqueta-estadistica">
                        Borradores
                    </span>

                    <span class="valor-estadistica">
                        {{ $estadisticas->borradores ?? 0 }}
                    </span>
                </div>

            </div>

            {{-- Publicadas --}}
            <div
                class="tarjeta-estadistica border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">

                <div class="icono-estadistica bg-green-50 text-green-600">
                    <flux:icon.check-circle class="size-5" />
                </div>

                <div class="contenido-estadistica">
                    <span class="etiqueta-estadistica">
                        Publicadas
                    </span>

                    <span class="valor-estadistica">
                        {{ $estadisticas->publicadas ?? 0 }}
                    </span>
                </div>

            </div>

            {{-- Inactivas --}}
            <div
                class="tarjeta-estadistica border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">

                <div class="icono-estadistica bg-red-50 text-red-600">
                    <flux:icon.no-symbol class="size-5" />
                </div>

                <div class="contenido-estadistica">
                    <span class="etiqueta-estadistica">
                        Inactivas
                    </span>

                    <span class="valor-estadistica">
                        {{ $estadisticas->inactivas ?? 0 }}
                    </span>
                </div>

            </div>

        </div>

    </div>
    {{-- modal --}}
    {{-- MODAL VISTA PREVIA --}}
    <flux:modal name="vista-previa-plantilla" class="w-full max-w-3xl h-[90dvh]! overflow-hidden! p-6!"
        @close="cerrarVistaPrevia">

        @if ($this->plantillaVistaPrevia)

            @php
                $plantilla = $this->plantillaVistaPrevia;
            @endphp

            <div class="flex h-full min-h-0 flex-col gap-4 overflow-hidden">
                {{-- ENCABEZADO --}}
                <div class="flex shrink-0 items-center gap-4 pr-6">

                    <div
                        class="flex size-12 shrink-0 items-center
                            justify-center rounded-xl bg-blue-50
                            text-blue-700 dark:bg-blue-950
                            dark:text-blue-400">

                        <flux:icon.eye class="size-6" />

                    </div>

                    <div>

                        <flux:heading size="xl">
                            Vista previa de la encuesta
                        </flux:heading>

                        <flux:text class="mt-1">
                            Visualice el formulario configurado.
                        </flux:text>

                    </div>

                </div>

                {{-- INFORMACIÓN DE LA PLANTILLA --}}
                <div
                    class="shrink-0 rounded-xl border border-zinc-200
                        border-t-4 border-t-[#273385] bg-zinc-50 p-4
                        dark:border-zinc-700 dark:bg-zinc-800">

                    <div class="flex flex-wrap items-center gap-2">

                        <flux:badge color="blue">
                            {{ $plantilla->codigo }}
                        </flux:badge>

                        <flux:badge
                            :color="match($plantilla->estado) {
                                                                                                                                                                                                                                                                                    'borrador' => 'amber',
                                                                                                                                                                                                                                                                                    'publicada' => 'green',
                                                                                                                                                                                                                                                                                    'inactiva' => 'red',
                                                                                                                                                                                                                                                                                    default => 'zinc',
                                                                                                                                                                                                                                                                                }">
                            {{ ucfirst($plantilla->estado) }}
                        </flux:badge>

                        <flux:badge color="zinc">
                            {{ $plantilla->preguntas->count() }} preguntas
                        </flux:badge>

                    </div>

                    <flux:heading size="lg" class="mt-3 break-words">
                        {{ $plantilla->nombre }}
                    </flux:heading>

                    <flux:text class="mt-1">
                        {{ $plantilla->descripcion ?: 'Sin descripción registrada.' }}
                    </flux:text>

                </div>

                {{-- PREGUNTAS DEL FORMULARIO --}}
                {{-- ÚNICO CONTENEDOR CON SCROLL --}}
                <div class="relative min-h-0 flex-1 space-y-4
                    overflow-y-auto! overflow-x-hidden
                    p-1 pr-3"
                    style="touch-action: pan-y;" wire:key="vista-previa-{{ $plantilla->id }}">


                    {{-- CURSOS VINCULADOS --}}
                    {{-- CURSOS VINCULADOS --}}
                    <section
                        class="overflow-hidden rounded-xl border
           border-zinc-200 bg-white
           dark:border-zinc-700 dark:bg-zinc-900">

                        {{-- ENCABEZADO --}}
                        <div
                            class="flex items-center justify-between gap-3
                border-b border-zinc-200 px-4 py-3
                dark:border-zinc-700">

                            <div class="flex items-center gap-2">

                                <flux:icon.book-open class="size-5 text-[#273385] dark:text-blue-400" />

                                <flux:heading size="lg">
                                    Cursos vinculados
                                </flux:heading>

                            </div>

                            <flux:badge color="blue" size="sm">
                                {{ $plantilla->cursos->count() }}
                                {{ $plantilla->cursos->count() === 1 ? 'curso' : 'cursos' }}
                            </flux:badge>

                        </div>

                        @if ($this->cursosVistaPrevia->isNotEmpty())

                            {{-- TABLA DE CURSOS --}}
                            <div class="overflow-x-auto">

                                <table class="w-full text-left text-xs">

                                    {{-- ENCABEZADOS --}}
                                    <thead
                                        class="border-b border-zinc-200
                           bg-zinc-50 text-zinc-500
                           dark:border-zinc-700
                           dark:bg-zinc-800 dark:text-zinc-400">

                                        <tr>

                                            <th class="px-3 py-2 font-medium">
                                                ID
                                            </th>

                                            <th class="px-3 py-2 font-medium">
                                                Curso
                                            </th>

                                            <th class="px-3 py-2 font-medium">
                                                Sede
                                            </th>

                                            <th class="px-3 py-2 font-medium">
                                                Período
                                            </th>

                                            <th class="px-3 py-2 font-medium">
                                                Cupos
                                            </th>

                                        </tr>

                                    </thead>

                                    {{-- CONTENIDO --}}
                                    <tbody
                                        class="divide-y divide-zinc-200
                              dark:divide-zinc-700">

                                        @foreach ($this->cursosVistaPrevia as $registro)
                                            @php
                                                $detalle = $registro['informacion'];
                                            @endphp

                                            <tr wire:key="preview-curso-{{ $plantilla->id }}-{{ $registro['detalle_curso_id'] }}"
                                                class="align-top transition-colors
                                   hover:bg-zinc-50
                                   dark:hover:bg-zinc-800/50">

                                                {{-- IDENTIFICADORES --}}
                                                <td class="whitespace-nowrap px-3 py-3">

                                                    <flux:badge color="blue" size="sm">
                                                        {{ $registro['detalle_curso_id'] }}
                                                    </flux:badge>

                                                    @if ($detalle)
                                                        <p class="mt-1 text-[11px] text-zinc-500">

                                                            Curso:
                                                            {{ data_get($detalle, 'curso_id') ?? '—' }}

                                                        </p>
                                                    @endif

                                                </td>

                                                @if ($detalle)
                                                    {{-- CURSO --}}
                                                    <td class="min-w-[150px] px-3 py-3">

                                                        <p
                                                            class="font-semibold leading-relaxed
                                              text-zinc-800 dark:text-zinc-100">

                                                            {{ data_get($detalle, 'curso.nombre') ?: 'Sin nombre' }}

                                                        </p>

                                                        <p
                                                            class="mt-1 text-[11px]
                                              text-zinc-500 dark:text-zinc-400">

                                                            {{ data_get($detalle, 'modalidad') ?? '—' }}

                                                            · Sec.
                                                            {{ data_get($detalle, 'seccion') ?? '—' }}

                                                        </p>

                                                        <p @class([
                                                            'mt-1 text-[11px]',
                                                            'text-green-600 dark:text-green-400' =>
                                                                data_get($detalle, 'estado') === 'A',
                                                            'text-zinc-500' => data_get($detalle, 'estado') !== 'A',
                                                        ])>

                                                            {{ match (data_get($detalle, 'estado')) {
                                                                'A' => 'Activo',
                                                                'I' => 'Inactivo',
                                                                default => 'Sin estado',
                                                            } }}

                                                        </p>

                                                    </td>

                                                    {{-- SEDE --}}
                                                    <td class="min-w-[130px] px-3 py-3">

                                                        <p
                                                            class="font-medium leading-relaxed
                                              text-zinc-700 dark:text-zinc-200">

                                                            {{ data_get($detalle, 'sede.nombre') ?? 'Sin sede' }}

                                                        </p>

                                                        <p
                                                            class="mt-1 text-[11px]
                                              text-zinc-500 dark:text-zinc-400">

                                                            {{ data_get($detalle, 'sede.zona.descripcion') ?? 'Sin zona' }}

                                                            @if (data_get($detalle, 'sede.distrito.nombre'))
                                                                · {{ data_get($detalle, 'sede.distrito.nombre') }}
                                                            @endif

                                                        </p>

                                                    </td>

                                                    {{-- PERÍODO --}}
                                                    <td class="whitespace-nowrap px-3 py-3">

                                                        <p class="text-zinc-700 dark:text-zinc-200">

                                                            {{ data_get($detalle, 'fecha_inicial')
                                                                ? \Illuminate\Support\Carbon::parse(data_get($detalle, 'fecha_inicial'))->format('d/m/Y')
                                                                : '—' }}

                                                        </p>

                                                        <p class="mt-1 text-zinc-500 dark:text-zinc-400">

                                                            {{ data_get($detalle, 'fecha_final')
                                                                ? \Illuminate\Support\Carbon::parse(data_get($detalle, 'fecha_final'))->format('d/m/Y')
                                                                : '—' }}

                                                        </p>

                                                    </td>

                                                    {{-- CAPACIDAD Y CUPOS --}}
                                                    <td class="whitespace-nowrap px-3 py-3">

                                                        <p
                                                            class="font-medium text-zinc-700
                                              dark:text-zinc-200">

                                                            {{ data_get($detalle, 'capacidad') ?? '—' }}
                                                            total

                                                        </p>

                                                        @php
                                                            $cupos = data_get($detalle, 'cupos_disponibles');
                                                        @endphp

                                                        <p @class([
                                                            'mt-1 text-[11px]',
                                                            'text-green-600 dark:text-green-400' => is_numeric($cupos) && $cupos > 0,
                                                            'text-red-500' => is_numeric($cupos) && $cupos <= 0,
                                                            'text-zinc-500' => !is_numeric($cupos),
                                                        ])>

                                                            {{ $cupos ?? '—' }} disp.

                                                        </p>

                                                    </td>
                                                @else
                                                    {{-- INFORMACIÓN NO DISPONIBLE --}}
                                                    <td colspan="4" class="px-3 py-3">

                                                        <div
                                                            class="flex items-center gap-2
                                                text-amber-600
                                                dark:text-amber-400">

                                                            <flux:icon.exclamation-triangle class="size-4 shrink-0" />

                                                            <span>
                                                                Información del curso no disponible.
                                                            </span>

                                                        </div>

                                                    </td>
                                                @endif

                                            </tr>
                                        @endforeach

                                    </tbody>

                                </table>

                            </div>
                        @else
                            {{-- SIN CURSOS VINCULADOS --}}
                            <div
                                class="flex flex-col items-center justify-center
                                    px-4 py-6 text-center">

                                <div
                                    class="mb-3 flex size-12 items-center
                                        justify-center rounded-xl bg-zinc-100
                                        text-zinc-400 dark:bg-zinc-800">

                                    <flux:icon.book-open class="size-6" />

                                </div>

                                <flux:heading>
                                    No hay cursos vinculados
                                </flux:heading>

                                <flux:text class="mt-1 text-sm">
                                    Esta plantilla todavía no tiene cursos asociados.
                                </flux:text>

                                <flux:button class="mt-4" size="sm" variant="primary" icon="book-open"
                                    :href="route('asignador.plantillas.cursos', [
                                                                                                            'plantilla' => $plantilla->id
                                                                                                        ])"
                                    wire:navigate>
                                    Configurar cursos
                                </flux:button>

                            </div>

                        @endif

                    </section>



                    @forelse ($plantilla->preguntas as $pregunta)

                        @php
                            $configuracion = $pregunta->configuracionesRespuesta->firstWhere(
                                'tipo_respuesta_id',
                                $pregunta->pivot->tipo_respuesta_id,
                            );

                            $tipo = $configuracion?->tipoRespuesta?->nombre;

                            $opciones = $configuracion?->opcionesRespuesta ?? collect();
                        @endphp

                        {{-- TARJETA DE LA PREGUNTA --}}
                        <div class="space-y-4 rounded-xl border
                               border-zinc-200 bg-white p-5
                               dark:border-zinc-700 dark:bg-zinc-900"
                            wire:key="preview-pregunta-{{ $plantilla->id }}-{{ $pregunta->id }}">

                            {{-- TEXTO DE LA PREGUNTA --}}
                            <div class="flex items-start gap-2">

                                <span
                                    class="shrink-0 font-bold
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

                            {{-- RESPUESTAS --}}
                            <div class="space-y-3">

                                {{-- ESCALA DE 0 A 10 --}}
                                @if ($tipo === 'Escala de 0 a 10')
                                    @if ($configuracion->escala)
                                        <div
                                            class="rounded-xl border
                                                border-blue-200 bg-slate-50 p-4
                                                dark:border-blue-900
                                                dark:bg-zinc-800">

                                            <div
                                                class="space-y-3 rounded-xl
                                                    border border-zinc-200
                                                    bg-white p-4
                                                    dark:border-zinc-700
                                                    dark:bg-zinc-900">

                                                <p
                                                    class="text-sm font-semibold
                                                      text-zinc-800
                                                      dark:text-zinc-100">

                                                    Vista previa de la escala

                                                </p>

                                                {{-- NÚMEROS DE LA ESCALA --}}
                                                <div class="flex flex-wrap items-center gap-3">

                                                    @foreach (range(0, 10) as $numero)
                                                        <label class="relative cursor-pointer">

                                                            <input type="radio" name="preview_{{ $pregunta->id }}"
                                                                value="{{ $numero }}" class="peer sr-only">

                                                            <span
                                                                class="flex size-8
                                                                     items-center
                                                                     justify-center
                                                                     rounded-lg border
                                                                     border-blue-200
                                                                     bg-blue-50
                                                                     text-xs font-medium
                                                                     text-[#273385]
                                                                     shadow-sm
                                                                     transition-colors
                                                                     hover:border-blue-400
                                                                     hover:bg-blue-100
                                                                     peer-checked:border-[#273385]
                                                                     peer-checked:bg-[#273385]
                                                                     peer-checked:text-white
                                                                     peer-focus-visible:ring-2
                                                                     peer-focus-visible:ring-blue-400
                                                                     dark:border-blue-800
                                                                     dark:bg-blue-950
                                                                     dark:text-blue-300
                                                                     dark:peer-checked:bg-[#273385]
                                                                     dark:peer-checked:text-white">

                                                                {{ $numero }}

                                                            </span>

                                                        </label>
                                                    @endforeach

                                                </div>

                                                {{-- OPCIONES ADICIONALES --}}
                                                @if ($configuracion->escala->nombre === 'Escala de 0 a 10 con opciones adicionales')
                                                    <div class="flex flex-wrap items-center gap-2">

                                                        @foreach ([
        'no_sabe' => 'No sabe',
        'no_aplica' => 'No aplica',
    ] as $valor => $etiqueta)
                                                            <label class="relative cursor-pointer">

                                                                <input type="radio"
                                                                    name="preview_{{ $pregunta->id }}"
                                                                    value="{{ $valor }}" class="peer sr-only">

                                                                <span
                                                                    class="inline-flex h-8
                                                                         items-center
                                                                         justify-center
                                                                         rounded-lg border
                                                                         border-zinc-200
                                                                         bg-white px-3
                                                                         text-xs font-medium
                                                                         text-zinc-700
                                                                         shadow-sm
                                                                         transition-colors
                                                                         hover:border-blue-300
                                                                         hover:bg-blue-50
                                                                         peer-checked:border-[#273385]
                                                                         peer-checked:bg-[#273385]
                                                                         peer-checked:text-white
                                                                         peer-focus-visible:ring-2
                                                                         peer-focus-visible:ring-blue-400
                                                                         dark:border-zinc-700
                                                                         dark:bg-zinc-800
                                                                         dark:text-zinc-200
                                                                         dark:peer-checked:bg-[#273385]
                                                                         dark:peer-checked:text-white">

                                                                    {{ $etiqueta }}

                                                                </span>

                                                            </label>
                                                        @endforeach

                                                    </div>
                                                @endif

                                            </div>

                                        </div>
                                    @else
                                        <flux:text class="text-red-500">
                                            La escala no está configurada.
                                        </flux:text>
                                    @endif
                                    {{-- SELECCIÓN ÚNICA Y MÚLTIPLE --}}
                                @elseif (in_array($tipo, ['Selección única', 'Selección múltiple'], true))
                                    <div class="space-y-2" x-data="{
                                        unica: '',
                                        multiples: [],
                                        excluyente: null,
                                    
                                        seleccionarOpcion(id, esExcluyente, marcado) {
                                    
                                            if (marcado) {
                                    
                                                if (esExcluyente) {
                                                    this.multiples = [id];
                                                    this.excluyente = id;
                                                } else {
                                                    if (this.excluyente !== null) return;
                                    
                                                    if (!this.multiples.includes(id)) {
                                                        this.multiples.push(id);
                                                    }
                                                }
                                    
                                            } else {
                                    
                                                this.multiples = this.multiples.filter(
                                                    opcion => opcion !== id
                                                );
                                    
                                                if (this.excluyente === id) {
                                                    this.excluyente = null;
                                                }
                                            }
                                        }
                                    }">

                                        @forelse ($opciones as $opcion)
                                            <div>

                                                <label
                                                    class="flex cursor-pointer items-center gap-3
                        rounded-lg border border-zinc-200 p-3
                        text-sm transition-colors
                        hover:bg-zinc-50
                        has-[:checked]:border-blue-500
                        has-[:checked]:bg-blue-50
                        dark:border-zinc-700
                        dark:hover:bg-zinc-800
                        dark:has-[:checked]:bg-blue-950"
                                                    :class="{
                                                        'opacity-50 cursor-not-allowed!': excluyente !== null &&
                                                            excluyente !== '{{ $opcion->id }}'
                                                    }">

                                                    {{-- SELECCIÓN ÚNICA --}}
                                                    @if ($tipo === 'Selección única')
                                                        <input type="radio" name="preview_{{ $pregunta->id }}"
                                                            value="{{ $opcion->id }}" x-model="unica"
                                                            class="size-4 shrink-0 accent-[#273385]">

                                                        {{-- SELECCIÓN MÚLTIPLE --}}
                                                    @else
                                                        <input type="checkbox" value="{{ $opcion->id }}"
                                                            :checked="multiples.includes(
                                                                '{{ $opcion->id }}'
                                                            )"
                                                            :disabled="excluyente !== null &&
                                                                excluyente !== '{{ $opcion->id }}'"
                                                            @change="seleccionarOpcion(
                                '{{ $opcion->id }}',
                                @js((bool) $opcion->es_excluyente),
                                $event.target.checked
                            )"
                                                            class="size-4 shrink-0 rounded
                                accent-[#273385]
                                disabled:cursor-not-allowed">
                                                    @endif

                                                    <span class="flex-1 leading-relaxed">
                                                        {{ $opcion->etiqueta }}
                                                    </span>

                                                </label>

                                                {{-- TEXTO ADICIONAL --}}
                                                @if ($opcion->habilita_texto)
                                                    <template
                                                        x-if="{{ $tipo === 'Selección única'
                                                            ? 'unica === \'' . $opcion->id . '\''
                                                            : 'multiples.includes(\'' . $opcion->id . '\')' }}">

                                                        <div class="ml-7 mt-2">

                                                            <flux:input
                                                                :placeholder="$opcion->etiqueta_texto_adicional
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    ?: 'Especifique su respuesta'" />

                                                        </div>

                                                    </template>
                                                @endif

                                            </div>

                                        @empty

                                            <flux:text class="text-red-500">
                                                No hay opciones configuradas.
                                            </flux:text>
                                        @endforelse

                                    </div>

                                    {{-- TEXTO ABIERTO --}}
                                @elseif ($tipo === 'Texto abierto')
                                    <flux:textarea placeholder="Escriba su respuesta..." rows="3"
                                        resize="vertical" />
                                @else
                                    <flux:text class="text-red-500">
                                        El tipo de respuesta no está configurado.
                                    </flux:text>
                                @endif

                            </div>

                        </div>

                    @empty

                        {{-- PLANTILLA SIN PREGUNTAS --}}
                        <div
                            class="flex flex-col items-center
                                justify-center rounded-xl border-2
                                border-dashed border-zinc-200
                                px-6 py-12 text-center
                                dark:border-zinc-700">

                            <div
                                class="mb-4 flex size-16 items-center
                                    justify-center rounded-2xl
                                    bg-zinc-100 text-zinc-400
                                    dark:bg-zinc-800">

                                <flux:icon.clipboard-document-list class="size-8" />

                            </div>

                            <flux:heading size="lg">
                                No hay preguntas agregadas
                            </flux:heading>

                            <flux:text class="mt-2 max-w-sm">
                                Esta plantilla todavía no tiene preguntas
                                configuradas. Agregue preguntas para
                                visualizar el formulario.
                            </flux:text>

                            <flux:button class="mt-5" variant="primary" icon="clipboard-document-list"
                                :href="route(
                                                                                                                                                                                                                                                                                                                                'asignador.plantillas.preguntas',
                                                                                                                                                                                                                                                                                                                                $plantilla->id
                                                                                                                                                                                                                                                                                                                            )"
                                wire:navigate>
                                Gestionar preguntas
                            </flux:button>

                        </div>

                    @endforelse

                </div>

                {{-- PIE DEL MODAL --}}
                <div
                    class="flex shrink-0 flex-wrap items-center
                        justify-between gap-3 border-t
                        border-zinc-200 pt-4 dark:border-zinc-700">

                    <div class="flex items-center gap-2">

                        <flux:icon.information-circle class="size-4 shrink-0 text-zinc-400" />

                        <flux:text class="text-xs">
                            Modo de vista previa. Las respuestas no serán almacenadas.
                        </flux:text>

                    </div>

                    <flux:button variant="ghost" wire:click="cerrarVistaPrevia">
                        Cerrar
                    </flux:button>

                </div>

            </div>

        @endif

    </flux:modal>

    <x-alerta />
    {{-- tabla de plantillas asignadas --}}
    <div
        class="overflow-hidden rounded-xl border border-zinc-200
                bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">

        <x-data-table :headers="$headers" :rows="$this->rows" :advance-filter="true"
            empty-message="Actualmente no tienes plantillas asignadas.">
            {{-- ID --}}
            @interact('id', $row)
                <span class="font-medium text-zinc-500">
                    {{ $row->id }}
                </span>
            @endinteract
            {{-- Código --}}
            @interact('codigo', $row)
                <flux:badge color="blue" size="sm">
                    {{ $row->codigo }}
                </flux:badge>
            @endinteract
            {{-- nombre --}}
            @interact('nombre', $row)
                <div class="max-w-sm whitespace-normal">
                    <span class="font-medium text-zinc-800
                                 dark:text-zinc-100">
                        {{ $row->nombre }}
                    </span>
                </div>
            @endinteract
            {{-- descripcion --}}
            @interact('descripcion', $row)
                <div class="max-w-xs whitespace-normal">

                    @if ($row->descripcion)
                        <span class="text-sm text-zinc-600
                                     dark:text-zinc-400">
                            {{ $row->descripcion }}
                        </span>
                    @else
                        <span class="text-sm italic text-zinc-400">
                            Sin descripción
                        </span>
                    @endif

                </div>
            @endinteract
            {{-- Cantidad de preguntas --}}
            @interact('preguntas_count', $row)
                <flux:badge :color="$row->preguntas_count > 0 ? 'blue' : 'zinc'" size="sm">
                    {{ $row->preguntas_count }}
                    {{ $row->preguntas_count === 1 ? 'pregunta' : 'preguntas' }}
                </flux:badge>
            @endinteract

            {{-- Cantidad de cursos vinculados --}}
            @interact('cursos_count', $row)
                <flux:badge :color="$row->cursos_count > 0 ? 'green' : 'zinc'" size="sm" icon="book-open">
                    {{ $row->cursos_count }}
                    {{ $row->cursos_count == 1 ? 'curso' : 'cursos' }}
                </flux:badge>
            @endinteract


            {{-- Estado --}}
            @interact('estado', $row)
                @switch($row->estado)
                    @case('borrador')
                        <flux:badge color="amber" size="sm">
                            Borrador
                        </flux:badge>
                    @break

                    @case('publicada')
                        <flux:badge color="green" size="sm">
                            Publicada
                        </flux:badge>
                    @break

                    @case('inactiva')
                        <flux:badge color="red" size="sm">
                            Inactiva
                        </flux:badge>
                    @break

                    @default
                        <flux:badge color="zinc" size="sm">
                            {{ ucfirst($row->estado) }}
                        </flux:badge>
                @endswitch
            @endinteract

            {{-- acciones --}}
            @interact('actions', $row)
                <flux:dropdown position="bottom" align="center">

                    <flux:button icon="ellipsis-vertical" variant="ghost" size="sm" aria-label="Acciones" />

                    <flux:menu>

                        <flux:menu.item disabled>
                            Acciones de la plantilla
                        </flux:menu.item>

                        <flux:menu.separator />

                        <flux:menu.item icon="clipboard-document-list"
                            :href="route(
                                                                                                                                                                                                        'asignador.plantillas.preguntas',
                                                                                                                                                                                                        $row->id
                                                                                                                                                                                                    )"
                            wire:navigate>
                            Gestionar preguntas
                        </flux:menu.item>

                        <flux:menu.separator />

                        <flux:menu.item icon="book-open"
                            :href="route('asignador.plantillas.cursos', [
                                                                                                                                                                                                        'plantilla' => $row->id
                                                                                                                                                                              ])"
                            wire:navigate>
                            Configurar cursos
                        </flux:menu.item>

                        <flux:menu.separator />
                        {{-- VISTA PREVIA --}}
                        <flux:menu.item icon="eye" wire:click="verVistaPrevia({{ $row->id }})">
                            Ver vista previa
                        </flux:menu.item>

                        {{-- publicar encuesta --}}
                        @if ($row->estado === 'borrador')
                            <flux:menu.separator />
                            <flux:menu.item icon="globe-alt" wire:click="confirmarPublicacion({{ $row->id }})">
                                Publicar encuesta
                            </flux:menu.item>
                        @endif

                        {{-- si el estado esta publicado --}}
                        @if ($row->estado === 'publicada')

                            <flux:menu.separator />

                            <flux:menu.item
                                icon="link"
                                :href="route('asignador.plantillas.enlaces', [
                                    'plantilla' => $row->id
                                ])"
                                wire:navigate
                            >
                                Enlaces de encuesta
                            </flux:menu.item>

                        @endif

                    </flux:menu>

                </flux:dropdown>
            @endinteract
        </x-data-table>
    </div>
    {{-- MODAL PUBLICAR PLANTILLA --}}
    <flux:modal name="publicar-plantilla" class="w-full max-w-lg" @close="cerrarPublicacion">

        @if ($this->plantillaPublicacion)
            @php
                $plantilla = $this->plantillaPublicacion;
            @endphp

            <div class="space-y-5">

                <div class="flex items-center gap-3">

                    <div
                        class="flex size-12 shrink-0 items-center
                            justify-center rounded-xl bg-blue-50
                            text-[#273385] dark:bg-blue-950">

                        <flux:icon.globe-alt class="size-6" />

                    </div>

                    <div>

                        <flux:heading size="xl">
                            Publicar encuesta
                        </flux:heading>

                        <flux:text class="mt-1">
                            Confirme la publicación de la plantilla.
                        </flux:text>

                    </div>

                </div>

                {{-- INFORMACIÓN --}}
                <div
                    class="space-y-3 rounded-xl border
                        border-zinc-200 bg-zinc-50 p-4
                        dark:border-zinc-700 dark:bg-zinc-800">

                    <flux:badge color="blue">
                        {{ $plantilla->codigo }}
                    </flux:badge>

                    <flux:heading>
                        {{ $plantilla->nombre }}
                    </flux:heading>

                    <div class="grid grid-cols-2 gap-3">

                        <div>

                            <flux:text class="text-xs">
                                Preguntas configuradas
                            </flux:text>

                            <p class="text-xl font-semibold">
                                {{ $plantilla->preguntas_count }}
                            </p>

                        </div>

                        <div>

                            <flux:text class="text-xs">
                                Cursos vinculados
                            </flux:text>

                            <p class="text-xl font-semibold">
                                {{ $plantilla->cursos_count }}
                            </p>

                        </div>

                    </div>

                </div>

                {{-- INFORMACIÓN DE PUBLICACIÓN --}}
                <div
                    class="flex items-start gap-2 rounded-lg
                        bg-blue-50 p-3 text-blue-700
                        dark:bg-blue-950 dark:text-blue-400">

                    <flux:icon.information-circle class="size-5 shrink-0" />

                    <p class="text-sm">
                        Al publicar la plantilla se generará un enlace
                        público independiente para cada curso vinculado.
                    </p>

                </div>

                @error('publicacion')
                    <p class="text-sm text-red-500">
                        {{ $message }}
                    </p>
                @enderror

                {{-- BOTONES --}}
                <div class="flex justify-end gap-2">

                    <flux:button variant="ghost" wire:click="cerrarPublicacion">
                        Cancelar
                    </flux:button>

                    <flux:button variant="primary" icon="globe-alt" wire:click="publicarPlantilla"
                        wire:loading.attr="disabled" wire:target="publicarPlantilla">
                        Publicar encuesta
                    </flux:button>

                </div>

            </div>
        @endif

    </flux:modal>



</div>
