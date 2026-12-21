<div class="mx-auto w-full max-w-7xl space-y-6 px-4 py-6">

    {{-- ENCABEZADO --}}
    <div class="flex flex-wrap items-center justify-between gap-4">

        <div class="flex items-center gap-3">

            <div
                class="flex size-12 shrink-0 items-center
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

        <flux:button variant="outline" icon="arrow-left" :href="route('asignador.plantillas')" wire:navigate>
            Regresar
        </flux:button>

    </div>

    {{-- INFORMACIÓN DE LA PLANTILLA --}}
    <div
        class="rounded-xl border border-zinc-200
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
    <section
        class="overflow-hidden rounded-xl border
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

                <div wire:key="enlace-curso-{{ $registro['id'] }}"
                    class="space-y-4 rounded-xl border
           border-zinc-200 p-4
           dark:border-zinc-700"
                    x-data="{ copiado: false }">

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

                        {{ data_get($detalle, 'nombre') ?? 'Curso #' . $registro['detalle_curso_id'] }}

                    </flux:heading>

                    {{-- DESCRIPCIÓN --}}
                    @if (filled(data_get($detalle, 'descripcion')))
                        <flux:text class="text-xs leading-relaxed">

                            {{ data_get($detalle, 'descripcion') }}

                        </flux:text>
                    @endif

                    {{-- INFORMACIÓN DEL CURSO --}}
                    <div class="space-y-3 rounded-lg bg-zinc-50 p-3
                        dark:bg-zinc-800/60">

                        {{-- SEDE --}}
                        <div class="flex items-start gap-2">

                            <flux:icon.map-pin class="size-4 shrink-0 text-zinc-400" />

                            <flux:text class="text-xs">

                                {{ data_get($detalle, 'sede') ?? 'Sin sede' }}

                            </flux:text>

                        </div>

                        {{-- MODALIDAD Y SECCIÓN --}}
                        <div class="grid grid-cols-2 gap-3">

                            <div>
                                <flux:text class="text-xs">
                                    Modalidad
                                </flux:text>

                                <p class="text-sm font-medium">
                                    {{ data_get($detalle, 'modalidad') ?? '—' }}
                                </p>
                            </div>

                            <div>
                                <flux:text class="text-xs">
                                    Sección
                                </flux:text>

                                <p class="text-sm font-medium">
                                    {{ data_get($detalle, 'seccion') ?? '—' }}
                                </p>
                            </div>

                        </div>

                        {{-- FECHAS --}}
                        <div class="grid grid-cols-2 gap-3">

                            <div>
                                <flux:text class="text-xs">
                                    Fecha de inicio
                                </flux:text>

                                <p class="text-sm font-medium">

                                    {{ filled(data_get($detalle, 'fecha_inicio'))
                                        ? \Carbon\Carbon::parse(data_get($detalle, 'fecha_inicio'))->setTimezone('America/Guatemala')->format('d/m/Y')
                                        : '—' }}

                                </p>
                            </div>

                            <div>
                                <flux:text class="text-xs">
                                    Fecha de finalización
                                </flux:text>

                                <p class="text-sm font-medium">

                                    {{ filled(data_get($detalle, 'fecha_fin'))
                                        ? \Carbon\Carbon::parse(data_get($detalle, 'fecha_fin'))->setTimezone('America/Guatemala')->format('d/m/Y')
                                        : '—' }}

                                </p>
                            </div>

                        </div>

                        {{-- ESTADO DEL CURSO --}}
                        <div class="flex items-center gap-2">

                            <flux:text class="text-xs">
                                Estado del curso:
                            </flux:text>

                            @switch(data_get($detalle, 'estado'))
                                @case('A')
                                    <flux:badge color="green" size="sm">
                                        Activo
                                    </flux:badge>
                                @break

                                @case('I')
                                    <flux:badge color="red" size="sm">
                                        Inactivo
                                    </flux:badge>
                                @break

                                @default
                                    <flux:badge color="zinc" size="sm">
                                        Sin estado
                                    </flux:badge>
                            @endswitch

                        </div>

                    </div>

                    @if ($registro['enlace'])
                        {{-- ENLACE --}}
                        <div x-ref="contenedorEnlace">
                            <flux:input label="Enlace público" :value="$registro['enlace']" readonly />
                        </div>

                        {{-- ACCIONES --}}
                        <div class="flex flex-wrap items-center gap-2">
                            {{-- COPIAR ENLACE --}}
                            <flux:button type="button" variant="outline" size="sm"
                                x-on:click="
                const input = $refs.contenedorEnlace.querySelector('input');

                if (!input || !input.value) {
                    alert('No se encontró el enlace.');
                    return;
                }

                const copiar = async () => {

                    if (navigator.clipboard && window.isSecureContext) {
                        try {
                            await navigator.clipboard.writeText(input.value);
                            return true;
                        } catch (error) {
                            console.warn(error);
                        }
                    }

                    input.focus();
                    input.select();
                    input.setSelectionRange(0, input.value.length);

                    return document.execCommand('copy');
                };

                copiar()
                    .then(resultado => {

                        if (!resultado) {
                            throw new Error('No se pudo copiar');
                        }

                        copiado = true;

                        setTimeout(() => {
                            copiado = false;
                        }, 2000);

                    })
                    .catch(error => {
                        console.error(error);
                        alert('Copie el enlace manualmente.');
                    });
            ">
                                <span x-show="!copiado" class="flex items-center gap-2">
                                    <flux:icon.clipboard class="size-4" />
                                    Copiar enlace

                                </span>
                                <span x-show="copiado" x-cloak
                                    class="flex items-center gap-2
                       text-green-600 dark:text-green-400">
                                    <flux:icon.check-circle class="size-4" />
                                    Enlace copiado
                                </span>
                            </flux:button>
                            {{-- ABRIR ENCUESTA --}}
                            <flux:button variant="primary" size="sm" icon="arrow-top-right-on-square"
                                :href="$registro['enlace']" target="_blank" rel="noopener noreferrer">
                                Abrir encuesta
                            </flux:button>

                            {{-- CÓDIGO QR --}}
                            <flux:button type="button" variant="outline" size="sm" icon="qr-code"
                                wire:click="mostrarQr({{ $registro['id'] }})" wire:loading.attr="disabled"
                                wire:target="mostrarQr">
                                Código QR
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
        {{-- MODAL CÓDIGO QR --}}
        <flux:modal name="codigo-qr" class="md:w-[450px]" @close="cerrarQr">
            <div class="space-y-5">
                {{-- ENCABEZADO --}}
                <div class="flex items-center gap-3">
                    <div
                        class="flex size-12 shrink-0 items-center
                        justify-center rounded-xl bg-blue-50
                        text-[#273385] dark:bg-blue-950
                        dark:text-blue-300">

                        <flux:icon.qr-code class="size-6" />

                    </div>
                    <div>

                        <flux:heading size="lg">
                            Código QR de encuesta
                        </flux:heading>

                        <flux:text class="mt-1">
                            Escanee el código para acceder a la encuesta.
                        </flux:text>
                    </div>
                </div>
                @if ($this->cursoQr)
                    {{-- INFORMACIÓN DEL CURSO --}}
                    <div
                        class="space-y-2 rounded-lg
                        bg-zinc-50 p-4 text-center
                        dark:bg-zinc-800">
                        <flux:badge color="blue" size="sm">
                            Curso #{{ $this->cursoQr['detalle_curso_id'] }}
                        </flux:badge>
                        <flux:heading>

                            {{ data_get($this->cursoQr, 'informacion.nombre') ?? 'Curso #' . $this->cursoQr['detalle_curso_id'] }}

                        </flux:heading>
                        <flux:text class="text-xs">

                            Sección:
                            {{ data_get($this->cursoQr, 'informacion.seccion') ?? '—' }}

                            · Modalidad:
                            {{ data_get($this->cursoQr, 'informacion.modalidad') ?? '—' }}

                        </flux:text>
                    </div>

                    {{-- CÓDIGO QR --}}
                    @if ($this->codigoQr)
                        <div class="flex justify-center">

                            <div
                                class="rounded-xl border border-zinc-200
                                bg-white p-4 shadow-sm">

                                <img src="data:image/svg+xml;base64,{{ base64_encode($this->codigoQr) }}"
                                    alt="Código QR de la encuesta" class="h-auto w-72 max-w-full" />

                            </div>

                        </div>
                    @endif
                    {{-- INDICACIONES --}}
                    <flux:text class="text-center text-sm">

                        Utilice la cámara de su dispositivo móvil
                        para acceder a la encuesta de satisfacción.

                    </flux:text>

                    {{-- ACCIONES --}}
                    <div
                        class="flex flex-wrap justify-end gap-2
                    border-t border-zinc-200 pt-4
                    dark:border-zinc-700">

                        <flux:modal.close>

                            <flux:button variant="outline">
                                Cerrar
                            </flux:button>

                        </flux:modal.close>

                        <flux:button type="button" variant="primary" icon="arrow-down-tray" wire:click="descargarQr"
                            wire:loading.attr="disabled" wire:target="descargarQr">

                            Descargar QR

                        </flux:button>

                    </div>


                @endif
            </div>
        </flux:modal>

    </div>
