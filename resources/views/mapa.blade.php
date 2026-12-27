<x-layout-publico titulo="Mapa" descripcion="Dónde quedan las ferias y los puntos de retiro del PAIPPA en Formosa Capital." :js="['resources/js/mapa.js']">
    <div class="mx-auto max-w-6xl px-4 pt-8 sm:px-6">
        <h1 class="font-titulo text-3xl font-extrabold text-paippa-marino">Dónde quedan las ferias</h1>
        <p class="mt-2 text-paippa-gris">Tocá un punto para ver la dirección, el horario y las ofertas.</p>

        {{-- isolate: el mapa no tapa otros elementos de la página --}}
        <section class="isolate mt-6 overflow-hidden rounded-2xl border border-paippa-linea" aria-label="Mapa de puntos de retiro">
            <div id="mapa" class="h-[65vh] min-h-[420px] w-full"></div>
        </section>
    </div>
</x-layout-publico>
