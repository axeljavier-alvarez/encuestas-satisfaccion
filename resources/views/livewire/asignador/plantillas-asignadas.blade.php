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


    <x-vista-previa-plantilla 
    :plantilla="$this->plantillaVistaPrevia"
    :cursos="$this->cursosVistaPrevia"
    :permitir-configuracion="true"
    />
    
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

            {{-- ESCUELA --}}
            @interact('escuela', $row)
                @if (filled($row->escuela))
                    <div class="flex items-center gap-2">

                        <flux:icon.building-office-2 class="size-4 shrink-0 text-blue-600 dark:text-blue-400" />

                        <p class="text-sm font-medium
                      text-zinc-700 dark:text-zinc-300">

                            {{ $row->escuela }}

                        </p>

                    </div>
                @else
                    <span class="text-xs text-zinc-400 dark:text-zinc-500">

                        Sin escuela

                    </span>
                @endif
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

            {{-- ACCIONES --}}
            @interact('actions', $row)
                <flux:dropdown position="bottom" align="center">

                    <flux:button icon="ellipsis-vertical" variant="ghost" size="sm" aria-label="Acciones" />

                    <flux:menu>

                        <flux:menu.item disabled>
                            Acciones de la plantilla
                        </flux:menu.item>

                        <flux:menu.separator />

                        {{-- CONFIGURACIÓN --}}
                        @if ($row->estado === 'borrador')
                            <flux:menu.item icon="clipboard-document-list"
                                :href="route('asignador.plantillas.preguntas', $row->id)" wire:navigate>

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
                        @else
                            <flux:menu.item icon="lock-closed" disabled>
                                Gestionar preguntas
                            </flux:menu.item>

                            <flux:menu.separator />

                            <flux:menu.item icon="lock-closed" disabled>
                                Configurar cursos
                            </flux:menu.item>
                        @endif

                        <flux:menu.separator />

                        {{-- VISTA PREVIA --}}
                        <flux:menu.item icon="eye" wire:click="verVistaPrevia({{ $row->id }})">

                            Ver vista previa

                        </flux:menu.item>

                        {{-- PUBLICAR ENCUESTA --}}
                        @if ($row->estado === 'borrador')
                            <flux:menu.separator />

                            <flux:menu.item icon="globe-alt" wire:click="confirmarPublicacion({{ $row->id }})">

                                Publicar encuesta

                            </flux:menu.item>
                        @endif

                        {{-- ENLACES DE ENCUESTA --}}
                        @if ($row->estado === 'publicada')
                            <flux:menu.separator />

                            <flux:menu.item icon="link"
                                :href="route('asignador.plantillas.enlaces', [
                                                        'plantilla' => $row->id
                                                    ])"
                                wire:navigate>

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
