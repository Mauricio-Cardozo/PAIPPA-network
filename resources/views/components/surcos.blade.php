{{-- El campo con surcos del logo del instituto. Es decorativo. --}}
@php($id = 'campo-'.uniqid())
<svg {{ $attributes->merge(['class' => 'block w-full']) }} viewBox="0 0 1440 150" preserveAspectRatio="xMidYMin slice" aria-hidden="true">
    <defs>
        <clipPath id="{{ $id }}"><path d="M0 62Q720-34 1440 62V150H0Z" /></clipPath>
    </defs>
    <g clip-path="url(#{{ $id }})">
        <rect width="1440" height="150" fill="#2F7D32" />
        @for ($x = -1680; $x <= 3120; $x += 160)
            {{-- Todos los surcos salen del mismo punto, atrás del horizonte. --}}
            <path d="M720-60L{{ $x - 26 }} 150H{{ $x + 26 }}Z" fill="#5BA544" />
        @endfor
    </g>
</svg>
