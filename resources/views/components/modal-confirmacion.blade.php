@props([
'name',
'action',
'method' => 'DELETE',
'titulo' => 'Confirmar acción',
'mensaje' => '¿Estás seguro de realizar esta acción?',
'textoConfirmar' => 'Confirmar',
])

{{-- «contents» saca este div del flujo: así el space-x-3 de la celda no le suma margen al modal --}}
<div class="contents">
    <x-modal :name="$name" max-width="md" focusable>

        {{-- text-left y whitespace-normal: el modal vive dentro de una celda con text-right y, a veces,
             whitespace-nowrap; sin esto el texto queda a la derecha y no baja de línea en el celular --}}
        <form
            method="POST"
            action="{{ $action }}"
            class="whitespace-normal break-words p-6 text-left">
            @csrf

            @if (strtoupper($method) !== 'POST')
            @method($method)
            @endif

            <h2 class="text-lg font-medium text-gray-900">
                {{ $titulo }}
            </h2>

            <p class="mt-2 text-sm text-gray-600">
                {{ $mensaje }}
            </p>

            {{-- En el celular los botones van apilados y a todo el ancho; desde 640 px, uno al lado del otro --}}
            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                <x-secondary-button
                    type="button"
                    class="w-full justify-center sm:w-auto"
                    x-on:click="$dispatch('close')">
                    Cancelar
                </x-secondary-button>

                <x-danger-button class="w-full justify-center sm:w-auto">
                    {{ $textoConfirmar }}
                </x-danger-button>

            </div>

        </form>

    </x-modal>
</div>
