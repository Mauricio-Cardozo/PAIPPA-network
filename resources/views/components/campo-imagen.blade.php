{{-- Campo de foto opcional con vista previa y casilla para quitarla. El formulario necesita enctype multipart. --}}
@props(['url' => null, 'alt' => '', 'etiqueta' => 'Imagen (opcional)', 'ayuda' => 'Se muestra en el catálogo.'])

<div>
    <x-input-label for="imagen" :value="$etiqueta" />

    @if ($url)
        <div class="mt-2 flex items-center gap-4">
            <img src="{{ $url }}" alt="{{ $alt }}" class="h-20 w-20 rounded-md object-cover">
            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="quitar_imagen" value="1"
                       class="rounded border-gray-300 text-paippa-green" @checked(old('quitar_imagen'))>
                Quitar la imagen
            </label>
        </div>
    @endif

    <input id="imagen" name="imagen" type="file" accept="image/jpeg,image/png,image/webp"
           class="mt-2 block w-full text-sm text-gray-700 file:mr-3 file:rounded-md file:border-0 file:bg-green-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-paippa-green">
    <p class="mt-1 text-xs text-gray-500">
        JPG, PNG o WebP de hasta 2 MB. {{ $url ? 'Si elegís otra, reemplaza a la actual.' : $ayuda }}
    </p>
    <x-input-error :messages="$errors->get('imagen')" class="mt-2" />
</div>
