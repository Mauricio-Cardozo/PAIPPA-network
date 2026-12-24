@props([
    'categorias' => collect(),
    'ferias' => collect(),
])

@php
    // PAI-64: si alguien manda un arreglo en la URL (?categoria[]=1), se toma como vacío
    // en lugar de romper la vista con un error 500.
    $filtro = fn (string $campo): string => is_string(request($campo)) ? request($campo) : '';

    // Los rubros son enlaces: conservan los demás filtros y vuelven a la primera página.
    $enlaceRubro = fn (?int $id): string => route('catalogo', array_filter([
        'q' => $filtro('q'),
        'feria' => $filtro('feria'),
        'precio_max' => $filtro('precio_max'),
        'categoria' => $id,
    ])).'#ofertas';

    $campo = 'w-full rounded-lg border-paippa-linea bg-white py-2.5 text-base text-paippa-tinta placeholder:text-paippa-gris focus:border-paippa-azul focus:ring-paippa-azul sm:text-sm';
@endphp

{{-- Rubros: en el celular se deslizan de costado --}}
<nav aria-label="Rubros" class="-mx-4 overflow-x-auto px-4 sm:mx-0 sm:px-0">
    <ul class="flex w-max gap-2 pb-2 sm:w-auto sm:flex-wrap">
        @foreach ([null, ...$categorias] as $categoria)
            @php($elegida = $filtro('categoria') === (string) $categoria?->id)
            <li>
                <a href="{{ $enlaceRubro($categoria?->id) }}"
                   @if ($elegida) aria-current="true" @endif
                   @class([
                       'block whitespace-nowrap rounded-full border px-4 py-2 text-sm font-semibold',
                       'border-paippa-marino bg-paippa-marino text-white' => $elegida,
                       'border-paippa-linea bg-white text-paippa-marino hover:border-paippa-azul' => ! $elegida,
                   ])>{{ $categoria?->nombre ?? 'Todo' }}</a>
            </li>
        @endforeach
    </ul>
</nav>

<form method="GET" action="{{ route('catalogo') }}#ofertas" class="mb-6 mt-3"
      x-data="{ abierto: {{ $filtro('feria') !== '' || $filtro('precio_max') !== '' ? 'true' : 'false' }} }">

    @if ($filtro('categoria') !== '')
        <input type="hidden" name="categoria" value="{{ $filtro('categoria') }}">
    @endif

    <div class="flex flex-wrap items-end gap-3">
        <div class="min-w-0 flex-1 md:min-w-[16rem]">
            <label for="q" class="mb-1 block text-sm font-medium text-paippa-gris">Buscar producto</label>
            <input id="q" type="search" name="q" value="{{ $filtro('q') }}" placeholder="Mandioca, miel…" class="{{ $campo }}">
        </div>

        {{-- Solo en el celular: los otros filtros quedan plegados --}}
        <button type="button" @click="abierto = ! abierto" :aria-expanded="abierto.toString()" aria-controls="mas-filtros"
                class="rounded-lg border border-paippa-linea px-4 py-2.5 text-base font-semibold text-paippa-marino md:hidden sm:text-sm">
            Filtros
        </button>

        <div id="mas-filtros" class="w-full gap-3 sm:grid-cols-2 md:flex md:w-auto" :class="abierto ? 'grid' : 'hidden'">
            <div class="md:w-52">
                <label for="feria" class="mb-1 block text-sm font-medium text-paippa-gris">Feria</label>
                <select id="feria" name="feria" class="{{ $campo }}">
                    <option value="">Todas</option>
                    @foreach ($ferias as $feria)
                        <option value="{{ $feria->id }}" @selected($filtro('feria') === (string) $feria->id)>{{ $feria->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:w-36">
                <label for="precio_max" class="mb-1 block text-sm font-medium text-paippa-gris">Precio máximo</label>
                <input id="precio_max" type="text" inputmode="decimal" name="precio_max" value="{{ $filtro('precio_max') }}" placeholder="$ 2.500" class="{{ $campo }}">
            </div>
        </div>

        <button type="submit" class="w-full rounded-lg bg-paippa-marino px-5 py-2.5 text-base font-semibold text-white hover:opacity-90 sm:w-auto sm:text-sm">Buscar</button>
    </div>
</form>
