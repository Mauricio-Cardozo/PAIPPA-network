<?php

namespace App\Http\Requests\Admin;

use App\Enums\Unidad;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'categoria_id' => ['required', 'integer', Rule::exists('categorias', 'id')->withoutTrashed()],
            'nombre' => ['required', 'string', 'max:100'],
            'unidad' => ['required', Rule::enum(Unidad::class)],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            // «image» revisa el contenido del archivo, no solo la extensión. Hasta 2 MB.
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'quitar_imagen' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'imagen.mimes' => 'La imagen tiene que ser JPG, PNG o WebP.',
            'imagen.max' => 'La imagen no puede pesar más de 2 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'imagen' => 'imagen',
            'quitar_imagen' => 'quitar la imagen',
        ];
    }
}
