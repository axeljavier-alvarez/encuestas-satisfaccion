
@props(['detalle'])

<div class="min-w-0 space-y-3">

    {{-- IDENTIFICADORES Y ESTADO --}}
    <div class="flex flex-wrap items-center gap-2">

        <flux:badge color="blue" size="sm">
            ID: {{ data_get($detalle, 'id') }}
        </flux:badge>

        <flux:badge color="zinc" size="sm">
            Programa: {{ data_get($detalle, 'programa_id') ?? '—' }}
        </flux:badge>

        <flux:badge size="sm"
            :color="match(data_get($detalle, 'estado')) {
                'A' => 'green',
                'I' => 'zinc',
                default => 'zinc',
            }">

            {{ match (data_get($detalle, 'estado')) {
                'A' => 'Activo',
                'I' => 'Inactivo',
                default => 'Sin estado',
            } }}

        </flux:badge>

    </div>

    {{-- NOMBRE DEL CURSO --}}
    <p class="text-sm font-semibold leading-relaxed
              text-zinc-800 dark:text-zinc-100">

        {{ data_get($detalle, 'nombre') ?: 'Sin nombre' }}

    </p>

    {{-- DESCRIPCIÓN --}}
    <p class="text-xs leading-relaxed
              text-zinc-500 dark:text-zinc-400">

        {{ data_get($detalle, 'descripcion')
            ?: 'Sin descripción registrada.' }}

    </p>

    {{-- MODALIDAD Y SECCIÓN --}}
    <div class="flex flex-wrap items-center gap-2">

        <flux:badge color="blue" size="sm">
            {{ data_get($detalle, 'modalidad') ?: 'Sin modalidad' }}
        </flux:badge>

        <flux:badge color="zinc" size="sm">
            Sección: {{ data_get($detalle, 'seccion') ?? '—' }}
        </flux:badge>

    </div>

    {{-- INFORMACIÓN ADICIONAL --}}
    <div class="space-y-3 rounded-lg bg-zinc-50 p-3
                dark:bg-zinc-800/60">

        {{-- SEDE --}}
        <div class="flex items-start gap-2">

            <flux:icon.map-pin
                class="size-4 shrink-0 text-zinc-400" />

            <div class="min-w-0">

                <p class="text-xs font-medium
                          text-zinc-500 dark:text-zinc-400">
                    Sede
                </p>

                <p class="mt-1 text-xs leading-relaxed
                          text-zinc-700 dark:text-zinc-300">

                    {{ data_get($detalle, 'sede')
                        ?: 'Sin sede registrada' }}

                </p>

            </div>

        </div>

        {{-- SEPARADOR --}}
        <div class="border-t border-zinc-200
                    dark:border-zinc-700">
        </div>

        {{-- FECHAS DEL CURSO --}}
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

            {{-- FECHA DE INICIO --}}
            <div class="flex items-start gap-2">

                <flux:icon.calendar
                    class="size-4 shrink-0 text-blue-500" />

                <div>

                    <p class="text-xs text-zinc-500
                              dark:text-zinc-400">
                        Fecha de inicio
                    </p>

                    <p class="mt-1 text-xs font-semibold
                              text-zinc-700 dark:text-zinc-200">

                        {{ data_get($detalle, 'fecha_inicio_formateada')
                            ?: 'Sin fecha' }}

                    </p>

                </div>

            </div>

            {{-- FECHA DE FINALIZACIÓN --}}
            <div class="flex items-start gap-2">

                <flux:icon.calendar
                    class="size-4 shrink-0 text-green-500" />

                <div>

                    <p class="text-xs text-zinc-500
                              dark:text-zinc-400">
                        Fecha de finalización
                    </p>

                    <p class="mt-1 text-xs font-semibold
                              text-zinc-700 dark:text-zinc-200">

                        {{ data_get($detalle, 'fecha_fin_formateada')
                            ?: 'Sin fecha' }}

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>
