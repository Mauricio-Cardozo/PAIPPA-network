{{-- Encabezado y pie de las páginas públicas: catálogo, mapa, perfil del feriante y «Quiénes somos». --}}
@props(['titulo', 'descripcion' => 'Qué se consigue esta semana en las ferias del PAIPPA, en Formosa Capital.', 'js' => []])

@php
    $enlaces = [
        'catalogo' => 'Ofertas',
        'mapa' => 'Mapa',
        'quienes-somos' => 'Quiénes somos',
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth motion-reduce:scroll-auto">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $descripcion }}">

    <title>{{ $titulo }} | {{ config('app.name', 'PAIPPA Network') }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/paippa-v1-icono.svg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=archivo:700,800|figtree:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js', ...$js])
</head>

<body class="bg-white font-sans text-paippa-tinta antialiased">

    <div class="flex min-h-screen flex-col">

        @if (config('services.paippa.modo_demo'))
            <p class="bg-paippa-marino px-4 py-2 text-center text-sm text-white">
                Versión de demostración: los feriantes, los precios y las ofertas son de ejemplo.
            </p>
        @endif

        <header class="border-b border-paippa-linea bg-white">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-6 px-4 sm:px-6">

                <a href="{{ route('catalogo') }}" class="flex items-center gap-2.5 py-3">
                    <img src="{{ asset('images/paippa-v1-icono.svg') }}" alt="" class="h-9 w-9">
                    <span class="font-titulo text-lg font-extrabold leading-none text-paippa-marino">
                        PAIPPA <span class="font-bold text-paippa-azul">network</span>
                    </span>
                </a>

                {{-- En el celular el menú baja a un segundo renglón, siempre a la vista --}}
                <nav aria-label="Principal" class="order-last -mx-4 flex w-screen gap-6 border-t border-paippa-linea px-4 text-sm font-semibold sm:order-none sm:mx-0 sm:w-auto sm:flex-1 sm:border-0 sm:px-0">
                    @foreach ($enlaces as $ruta => $texto)
                        <a href="{{ route($ruta) }}"
                           @if (request()->routeIs($ruta)) aria-current="page" @endif
                           @class([
                               'border-b-2 py-3 sm:py-5',
                               'border-paippa-azul text-paippa-marino' => request()->routeIs($ruta),
                               'border-transparent text-paippa-gris hover:text-paippa-marino' => ! request()->routeIs($ruta),
                           ])>{{ $texto }}</a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-4 text-sm font-semibold">
                    @guest
                        <a href="{{ route('login') }}" class="text-paippa-marino hover:underline">Ingresar</a>
                        <a href="{{ route('register') }}" class="hidden rounded-lg bg-paippa-marino px-4 py-2 text-white hover:opacity-90 min-[380px]:block">Registrarse</a>
                    @else
                        @if (auth()->user()->esAdmin())
                            <a href="{{ route('admin.inicio') }}" class="text-paippa-marino hover:underline">Administración</a>
                        @endif
                        <a href="{{ route('profile.edit') }}" class="text-paippa-marino hover:underline">Mi perfil</a>
                    @endguest
                </div>
            </div>
        </header>

        <main class="flex-1">
            {{ $slot }}
        </main>

        <footer class="mt-16">
            <x-surcos class="h-14 sm:h-20" />
            <div class="bg-paippa-marino text-white">
                <div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 py-8 text-sm sm:px-6 md:flex-row md:items-center md:justify-between">
                    <div>
                        {{-- Escudo y firma oficiales, tomados de formosa.gob.ar --}}
                        <img src="{{ asset('images/gobierno-formosa.png') }}" alt="Gobierno de Formosa" width="140" height="42">
                        <p class="mt-4 max-w-md text-white/85">
                            Ferias del Instituto Provincial de Acción Integral para el Pequeño Productor Agropecuario.
                            <span class="mt-1 block font-semibold text-white">Provincia de Formosa, Argentina</span>
                        </p>
                    </div>
                    <p class="max-w-xs text-white/85">
                        Trabajo final de estudiantes de la UTN, Facultad Regional Resistencia.
                        <a href="{{ route('quienes-somos') }}" class="font-semibold text-white underline">Quiénes somos</a>
                    </p>
                </div>
            </div>
        </footer>
    </div>

</body>

</html>
