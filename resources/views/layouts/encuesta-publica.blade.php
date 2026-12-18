<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="robots" content="noindex, nofollow">

    <title>Encuesta de satisfacción</title>

    <link rel="icon" type="image/png" 
    href="{{ asset('images/icono_muni.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles

    @fluxAppearance

</head>

<body class="min-h-screen bg-slate-100
             text-zinc-800 dark:bg-zinc-950 dark:text-zinc-100">

    {{ $slot }}

    @livewireScripts

    @fluxScripts

</body>

</html>