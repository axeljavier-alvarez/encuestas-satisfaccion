<div class="mx-auto w-full max-w-7xl space-y-6 px-4 py-6">

    {{-- ENCABEZADO --}}
    <div class="flex flex-wrap items-center justify-between gap-4">

        <div class="flex items-center gap-3">

            <div class="flex size-12 shrink-0 items-center
                        justify-center rounded-xl bg-blue-50
                        text-[#273385] dark:bg-blue-950">

                <flux:icon.link class="size-6" />

            </div>

            <div>

                <flux:heading size="xl">
                    Enlaces de encuesta
                </flux:heading>

                <flux:text class="mt-1">
                    Consulte y comparta los enlaces de cada curso.
                </flux:text>

            </div>

        </div>

        <flux:button
            variant="outline"
            icon="arrow-left"
            :href="route('asignador.plantillas')"
            wire:navigate
        >
            Regresar
        </flux:button>

    </div>

    {{-- INFORMACIÓN DE LA PLANTILLA --}}
    <div class="rounded-xl border border-zinc-200
                border-t-4 border-t-[#273385]
                bg-white p-5 shadow-sm
                dark:border-zinc-700 dark:bg-zinc-900">

        <div class="flex flex-wrap items-center gap-2">

            <flux:badge color="blue">
                {{ $this->plantilla->codigo }}
            </flux:badge>

            <flux:badge color="green">
                Publicada
            </flux:badge>

            <flux:badge color="zinc">
                {{ $this->cursos->count() }} cursos
            </flux:badge>

        </div>

        <flux:heading size="lg" class="mt-3">
            {{ $this->plantilla->nombre }}
        </flux:heading>

    </div>

    {{-- ENLACES --}}
    <section class="overflow-hidden rounded-xl border
                    border-zinc-200 bg-white shadow-sm
                    dark:border-zinc-700 dark:bg-zinc-900">

        <div class="border-b border-zinc-200 p-5
                    dark:border-zinc-700">

            <flux:heading size="lg">
                Enlaces públicos
            </flux:heading>

            <flux:text class="mt-1">
                Cada curso cuenta con un enlace independiente.
            </flux:text>

        </div>

        <div class="grid grid-cols-1 gap-4 p-4 lg:grid-cols-2">

            @forelse ($this->cursos as $registro)

                @php
                    $detalle = $registro['informacion'];
                @endphp

                <div
                    wire:key="enlace-curso-{{ $registro['id'] }}"
                    class="space-y-4 rounded-xl border
                           border-zinc-200 p-4
                           dark:border-zinc-700"
                    x-data="{ copiado: false }"
                >

                    {{-- IDENTIFICADORES --}}
                    <div class="flex flex-wrap items-center gap-2">

                        <flux:badge color="blue" size="sm">
                            ID: {{ $registro['detalle_curso_id'] }}
                        </flux:badge>

                        <flux:badge color="green" size="sm">
                            Publicada
                        </flux:badge>

                    </div>

                    {{-- NOMBRE --}}
                    <flux:heading>

                        {{ data_get($detalle, 'curso.nombre')
                            ?? 'Curso #' . $registro['detalle_curso_id'] }}

                    </flux:heading>

                    {{-- INFORMACIÓN --}}
                    <div class="space-y-2 rounded-lg bg-zinc-50 p-3
                                dark:bg-zinc-800/60">

                        <div class="flex items-center gap-2">

                            <flux:icon.map-pin
                                class="size-4 shrink-0 text-zinc-400"
                            />

                            <flux:text class="text-xs">

                                {{ data_get($detalle, 'sede.nombre') ?? 'Sin sede' }}

                                -

                                {{ data_get($detalle, 'sede.zona.descripcion') ?? 'Sin zona' }}

                            </flux:text>

                        </div>

                        <flux:text class="text-xs">

                            Modalidad:
                            {{ data_get($detalle, 'modalidad') ?? '—' }}

                            · Sección:
                            {{ data_get($detalle, 'seccion') ?? '—' }}

                        </flux:text>

                    </div>

                    @if ($registro['enlace'])

                        {{-- ENLACE --}}
                        <flux:input
                            label="Enlace público"
                            :value="$registro['enlace']"
                            readonly
                        />

                        {{-- ACCIONES --}}
                        <div class="flex flex-wrap items-center gap-2">

                            <flux:button
                                variant="outline"
                                size="sm"
                                icon="clipboard"
                                x-on:click="
                                    navigator.clipboard
                                        .writeText(@js($registro['enlace']))
                                        .then(() => {
                                            copiado = true;
                                            setTimeout(() => copiado = false, 2000);
                                        })
                                        .catch(() => {
                                            alert('Copie el enlace manualmente.');
                                        });
                                "
                            >
                                <span x-text="copiado
                                    ? 'Enlace copiado'
                                    : 'Copiar enlace'">
                                </span>
                            </flux:button>

                            <flux:button
                                variant="primary"
                                size="sm"
                                icon="arrow-top-right-on-square"
                                :href="$registro['enlace']"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Abrir encuesta
                            </flux:button>

                        </div>

                    @else

                        <flux:text class="text-red-500 text-sm">
                            No se ha generado el enlace de este curso.
                        </flux:text>

                    @endif

                </div>

            @empty

                <div class="col-span-full p-8 text-center">

                    <flux:text>
                        No hay enlaces disponibles.
                    </flux:text>

                </div>

            @endforelse

        </div>

    </section>

</div>