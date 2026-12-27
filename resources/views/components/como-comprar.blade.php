{{--
    PAI-151 (RF-009, pantalla P07): cómo comprar.
    Texto simple y letra grande, pensado también para usuarios mayores.
    $whatsapp: número del área de Comercialización del PAIPPA, o null si no está cargado.
--}}
@props(['whatsapp' => null])

<section class="mt-14" aria-labelledby="como-comprar">

    <h2 id="como-comprar" class="font-titulo text-2xl font-bold text-paippa-marino">¿Cómo comprar?</h2>

    <ol class="mt-5 grid gap-6 text-base sm:grid-cols-3">
        @foreach ([
            ['Elegí la oferta', 'Mirá qué hay esta semana y en qué feria está.'],
            ['Escribile por WhatsApp', 'Consultale al feriante si le queda y pedile que te lo guarde.'],
            ['Retirá en la feria', 'Acercate el día de la feria, o al punto de retiro que figura en la oferta.'],
        ] as [$paso, $detalle])
            <li class="flex gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-paippa-azul text-lg font-bold text-white">{{ $loop->iteration }}</span>
                <p>
                    <strong class="block text-paippa-marino">{{ $paso }}</strong>
                    <span class="text-paippa-gris">{{ $detalle }}</span>
                </p>
            </li>
        @endforeach
    </ol>

    <div class="mt-6 space-y-1 text-base text-paippa-gris">
        <p>Para escribirle a un feriante te pedimos una cuenta: así cuidamos su teléfono.</p>
        <p>Algunos feriantes hacen entrega a domicilio: consultalo cuando le escribas.</p>
        {{-- Contacto del PAIPPA (área de Comercialización, RN-06) --}}
        <p>
            ¿Tenés dudas?
            @if ($whatsapp)
                <a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener"
                   class="font-semibold text-paippa-azul underline">Escribile al PAIPPA por WhatsApp</a>.
            @else
                Consultá en el PAIPPA.
            @endif
        </p>
    </div>
</section>
