<x-layout-publico :titulo="$feriante->nombre">
    <div class="mx-auto max-w-6xl px-4 pt-6 sm:px-6">

        <a href="{{ route('catalogo') }}#ofertas" class="text-sm font-semibold text-paippa-azul hover:underline">Volver a las ofertas</a>

        <section class="mt-4 grid gap-8 rounded-2xl bg-paippa-cielo p-5 sm:p-8 md:grid-cols-2">
            <div>
                <h1 class="font-titulo text-3xl font-extrabold text-paippa-marino">{{ $feriante->nombre }}</h1>
                <p class="mt-1 font-semibold text-paippa-green">Feriante validado por el PAIPPA</p>
                @if ($feriante->procedencia)
                    <p class="mt-1 text-paippa-gris">Producción de {{ $feriante->procedencia }}</p>
                @endif
                @if ($feriante->descripcion)
                    <p class="mt-4 max-w-prose">{{ $feriante->descripcion }}</p>
                @endif

                {{-- Contacto por WhatsApp --}}
                @if ($ofertas->isNotEmpty())
                    <x-boton-whatsapp :oferta="$ofertas->first()" class="mt-6 w-full sm:inline-block sm:w-auto" />
                @endif
            </div>

            <div class="rounded-xl border border-paippa-linea bg-white p-5">
                <h2 class="font-titulo text-lg font-bold text-paippa-marino">Dónde encontrarlo</h2>
                <p class="mt-2 font-semibold">{{ $feriante->feria?->nombre ?? 'Sin feria' }}</p>
                <p class="text-paippa-gris">{{ $feriante->feria?->cuando ?: 'Días y horario sin informar' }}</p>

                <ul class="mt-3 divide-y divide-paippa-linea border-t border-paippa-linea text-sm">
                    @forelse ($feriante->feria?->puntosRetiro ?? [] as $punto)
                        <li class="py-3">
                            <p class="font-semibold">{{ $punto->nombre }}</p>
                            <p class="text-paippa-gris">{{ $punto->direccion }}</p>
                            <p class="text-paippa-gris">{{ $punto->horario ?: 'Sin horario informado' }}</p>
                        </li>
                    @empty
                        <li class="py-3 text-paippa-gris">No hay puntos de retiro informados.</li>
                    @endforelse
                </ul>
            </div>
        </section>

        <section class="mt-10">
            <h2 class="mb-4 font-titulo text-2xl font-bold text-paippa-marino">Qué tiene esta semana</h2>

            @if ($ofertas->isEmpty())
                <p class="rounded-2xl border border-paippa-linea px-6 py-10 text-center text-paippa-gris">
                    No tiene ofertas cargadas por ahora. Podés encontrarlo en su feria.
                </p>
            @else
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($ofertas as $oferta)
                        <x-tarjeta-oferta :oferta="$oferta" />
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-layout-publico>
