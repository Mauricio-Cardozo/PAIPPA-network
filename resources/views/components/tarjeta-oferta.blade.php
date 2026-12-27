@props(['oferta'])

@php
    $producto = $oferta->producto;
    $feria = $oferta->feriante->feria;
    $cantidad = (float) $oferta->cantidad_disponible;

    // Sin decimales si es un número entero: «12», «2,5».
    $numero = fn (float $n): string => rtrim(rtrim(number_format($n, 2, ',', '.'), '0'), ',');
    $precio = fn (float $n): string => number_format($n, $n == floor($n) ? 0 : 2, ',', '.');
@endphp

<article class="flex h-full flex-col overflow-hidden rounded-2xl border border-paippa-linea bg-white">

    {{-- Foto de la oferta o, si no tiene, la del producto (PAI-153); si no hay ninguna, la inicial --}}
    @if ($oferta->urlImagen())
        <img src="{{ $oferta->urlImagen() }}" alt="{{ $producto->nombre }}" loading="lazy" class="aspect-[4/3] w-full bg-paippa-cielo object-cover">
    @else
        <div class="flex aspect-[4/3] flex-col justify-end bg-paippa-cielo" aria-hidden="true">
            <p class="my-auto text-center font-titulo text-6xl font-extrabold text-paippa-azul">{{ mb_strtoupper(mb_substr($producto->nombre, 0, 1)) }}</p>
            <x-surcos class="h-10" />
        </div>
    @endif

    <div class="flex flex-1 flex-col p-4">
        <p class="text-sm text-paippa-gris">{{ $producto->categoria?->nombre ?? 'Sin categoría' }}</p>
        <h3 class="font-titulo text-lg font-bold leading-snug text-paippa-marino">{{ $producto->nombre }}</h3>

        <p class="mt-2">
            <span class="text-2xl font-bold text-paippa-marino">${{ $precio((float) $oferta->precio) }}</span>
            <span class="text-sm text-paippa-gris">por {{ $producto->unidad?->value ?? 'unidad' }}, precio estimado</span>
        </p>
        <p class="text-sm text-paippa-gris">Hay {{ $numero($cantidad) }} {{ $producto->unidad?->segunCantidad($cantidad) }}</p>

        {{-- Dónde se retira y cuándo es la feria --}}
        <div class="mt-4 rounded-lg bg-paippa-cielo px-3 py-2.5 text-sm">
            <p class="font-semibold text-paippa-marino">{{ $feria?->nombre ?? 'Sin feria' }}</p>
            @if ($feria?->cuando)
                <p>{{ $feria->cuando }}</p>
            @endif
            <p class="text-paippa-gris">{{ $oferta->puntoRetiro->direccion }}</p>
            <a href="https://www.google.com/maps/search/?api=1&query={{ $oferta->puntoRetiro->latitud }},{{ $oferta->puntoRetiro->longitud }}"
               target="_blank" rel="noopener" class="mt-1 inline-block font-semibold text-paippa-azul hover:underline">Cómo llegar</a>
        </div>

        <p class="mb-4 mt-3 text-sm text-paippa-gris">
            De <a href="{{ route('feriantes.show', $oferta->feriante) }}" class="font-semibold text-paippa-azul hover:underline">{{ $oferta->feriante->nombre }}</a>
            <span class="block">Actualizado el {{ $oferta->updated_at->format('d/m/Y') }}</span>
        </p>

        {{-- PAI-76: botón reutilizable de WhatsApp --}}
        <x-boton-whatsapp :oferta="$oferta" class="mt-auto w-full" />
    </div>
</article>
