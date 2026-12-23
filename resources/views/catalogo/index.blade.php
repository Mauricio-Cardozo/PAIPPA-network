<x-layout-publico titulo="Ofertas de la semana">

    {{-- Portada: qué es y, sobre todo, dónde y cuándo es la feria --}}
    <div class="bg-paippa-cielo">
        <div class="mx-auto grid max-w-6xl items-center gap-8 px-4 pt-8 sm:px-6 sm:pt-12 lg:grid-cols-2">
            <div>
                <h1 class="text-balance font-titulo text-4xl font-extrabold leading-[1.05] text-paippa-marino sm:text-5xl">
                    Lo que produce Formosa, en la feria de tu barrio
                </h1>
                <p class="mt-4 max-w-md text-lg text-paippa-tinta">
                    Mirá qué llevan esta semana las familias productoras del PAIPPA y acercate a comprarles.
                </p>
                <div class="mt-6 flex flex-wrap gap-3 font-semibold">
                    <a href="#ofertas" class="rounded-lg bg-paippa-green px-5 py-3 text-white hover:opacity-90">Ver las ofertas</a>
                    <a href="{{ route('mapa') }}" class="rounded-lg border border-paippa-azul bg-white px-5 py-3 text-paippa-marino hover:bg-paippa-cielo">Ver el mapa</a>
                </div>
            </div>
            {{-- La tarjeta pisa el campo --}}
            <div class="relative z-10 -mb-10 sm:-mb-14">
                <x-ferias-semana :ferias="$feriasHorarios" />
            </div>
        </div>
        <x-surcos class="h-24 sm:h-32" />
    </div>

    <div class="mx-auto max-w-6xl px-4 sm:px-6">

        <section id="ofertas" class="scroll-mt-4 pt-10" aria-labelledby="titulo-ofertas">
            <h2 id="titulo-ofertas" class="mb-4 font-titulo text-2xl font-bold text-paippa-marino">Ofertas de esta semana</h2>

            <x-filtros-catalogo :categorias="$categorias" :ferias="$ferias" />

            @if ($ofertas->isNotEmpty())
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($ofertas as $oferta)
                        <x-tarjeta-oferta :oferta="$oferta" />
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-paippa-linea px-6 py-12 text-center">
                    @if ($hayFiltros)
                        <h3 class="font-titulo text-lg font-bold text-paippa-marino">No encontramos ofertas</h3>
                        <p class="mx-auto mt-2 max-w-sm text-paippa-gris">Probá con otra palabra, otro rubro u otra feria.</p>
                        <a href="{{ route('catalogo') }}#ofertas" class="mt-4 inline-block font-semibold text-paippa-azul underline">Ver todas las ofertas</a>
                    @else
                        <h3 class="font-titulo text-lg font-bold text-paippa-marino">Todavía no hay ofertas cargadas esta semana</h3>
                        <p class="mx-auto mt-2 max-w-sm text-paippa-gris">Las ferias se hacen igual: fijate los días y lugares, y acercate.</p>
                        <a href="{{ route('mapa') }}" class="mt-4 inline-block font-semibold text-paippa-azul underline">Ver dónde son las ferias</a>
                    @endif
                </div>
            @endif

            @if ($ofertas->hasPages())
                <div class="mt-6">{{ $ofertas->fragment('ofertas')->links() }}</div>
            @endif
        </section>

        {{-- PAI-151: cómo comprar (pantalla P07) --}}
        <x-como-comprar :whatsapp="$whatsappPaippa" />
    </div>
</x-layout-publico>
