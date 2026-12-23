{{-- Datos del instituto a confirmar con el PAIPPA antes de una puesta en marcha real. --}}
<x-layout-publico titulo="Quiénes somos" descripcion="Qué es el PAIPPA, cómo son sus ferias y para qué sirve esta plataforma.">

    <div class="bg-paippa-cielo">
        <div class="mx-auto grid max-w-6xl items-center gap-8 px-4 py-10 sm:px-6 sm:py-14 md:grid-cols-[1fr_auto]">
            <div>
                <h1 class="text-balance font-titulo text-4xl font-extrabold leading-[1.05] text-paippa-marino sm:text-5xl">
                    Detrás de cada puesto hay una familia que produce
                </h1>
                <p class="mt-4 max-w-xl text-lg">
                    Mostramos lo que se consigue en las ferias del PAIPPA para que más gente de Formosa Capital se acerque a comprar.
                </p>
            </div>
            {{-- Logo oficial, tomado de formosa.gob.ar/paippa: el texto es blanco y necesita fondo oscuro --}}
            <img src="{{ asset('images/instituto-paippa.png') }}" alt="Logo del Instituto PAIPPA" width="189" height="230" class="box-content justify-self-start rounded-2xl bg-paippa-marino p-6">
        </div>
    </div>

    <div class="mx-auto grid max-w-6xl gap-10 px-4 pt-12 sm:px-6 md:grid-cols-3">
        <section>
            <h2 class="font-titulo text-xl font-bold text-paippa-marino">El instituto</h2>
            <p class="mt-3">
                El Instituto Provincial de Acción Integral para el Pequeño Productor Agropecuario (PAIPPA) es un organismo de la Provincia de Formosa.
                Nació como programa en 1996 y acompaña a las familias productoras con asistencia técnica, insumos, infraestructura y comercialización.
            </p>
            <p class="mt-3">Su objetivo es el arraigo: que se pueda vivir de la producción sin tener que dejar el campo.</p>
        </section>

        <section>
            <h2 class="font-titulo text-xl font-bold text-paippa-marino">Las ferias</h2>
            <p class="mt-3">
                En la feria comprás directo a quien produce: verduras, frutas, huevos, carnes de granja, elaborados y artesanías.
            </p>
            <p class="mt-3">
                En la capital hay ferias fijas y otras que van cambiando de barrio.
                <a href="{{ route('mapa') }}" class="font-semibold text-paippa-azul underline">Mirá dónde quedan</a>.
            </p>
        </section>

        <section>
            <h2 class="font-titulo text-xl font-bold text-paippa-marino">Esta plataforma</h2>
            <p class="mt-3">
                Es el trabajo final de un grupo de estudiantes de la Tecnicatura Universitaria en Programación de la UTN, Facultad Regional Resistencia,
                hecho a partir de un relevamiento con el PAIPPA.
            </p>
            <p class="mt-3">Acá no se cobra ni se vende: mirás qué hay, consultás y comprás en la feria.</p>
        </section>
    </div>

    <p class="mx-auto mt-12 max-w-6xl px-4 sm:px-6">
        <a href="{{ route('catalogo') }}#ofertas" class="inline-block rounded-lg bg-paippa-green px-5 py-3 font-semibold text-white hover:opacity-90">Ver las ofertas de la semana</a>
    </p>
</x-layout-publico>
