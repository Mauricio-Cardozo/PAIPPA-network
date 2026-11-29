@props([
'name',
'action',
'method' => 'DELETE',
'titulo' => 'Confirmar acción',
'mensaje' => '¿Estás seguro de realizar esta acción?',
'textoConfirmar' => 'Confirmar',
])

<x-modal :name="$name" focusable>

    <form
        method="POST"
        action="{{ $action }}"
        class="p-6">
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

        <div class="mt-6 flex justify-end gap-3">

            <x-secondary-button
                type="button"
                x-on:click="$dispatch('close')">
                Cancelar
            </x-secondary-button>

            <x-danger-button>
                {{ $textoConfirmar }}
            </x-danger-button>

        </div>

    </form>

</x-modal>