{{--
    Dónde y cuándo son las ferias: es lo más importante de la portada, porque
    el objetivo del PAIPPA es que la gente vaya. PAI-151 pedía días y horarios.
    $ferias: ferias fijas y las itinerantes que todavía no pasaron.
--}}
@props(['ferias'])

<section aria-labelledby="ferias" class="rounded-2xl border border-paippa-linea bg-white p-5 sm:p-6">

    <h2 id="ferias" class="font-titulo text-xl font-bold text-paippa-marino">Dónde y cuándo</h2>

    @if ($ferias->isEmpty())
        <p class="mt-3 text-paippa-gris">Por ahora no hay ferias cargadas.</p>
    @else
        <ul class="mt-2 divide-y divide-paippa-linea">
            @foreach ($ferias as $feria)
                <li class="flex items-start justify-between gap-4 py-3">
                    <div>
                        <p class="font-semibold text-paippa-marino">{{ $feria->nombre }}</p>
                        <p class="text-sm text-paippa-gris">{{ $feria->direccion }}</p>
                        <a href="{{ route('catalogo', ['feria' => $feria->id]) }}#ofertas" class="text-sm font-semibold text-paippa-azul hover:underline">
                            Ver qué hay<span class="sr-only"> en {{ $feria->nombre }}</span>
                        </a>
                    </div>
                    @if ($feria->cuando)
                        <p class="max-w-[45%] shrink-0 rounded-lg bg-paippa-cielo px-3 py-1.5 text-right text-sm font-semibold text-paippa-marino">{{ $feria->cuando }}</p>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</section>
