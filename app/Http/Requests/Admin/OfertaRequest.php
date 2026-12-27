<?php

namespace App\Http\Requests\Admin;

use App\Models\Categoria;
use App\Models\Feriante;
use App\Models\Producto;
use App\Models\PuntoRetiro;
use App\Support\Numero;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OfertaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Acepta los números como se escriben acá («2.500,50») y las casillas sin marcar cuentan como «no». */
    protected function prepareForValidation(): void
    {
        foreach (['precio', 'cantidad_disponible'] as $campo) {
            if ($this->filled($campo)) {
                $this->merge([$campo => Numero::normalizar($this->input($campo))]);
            }
        }

        $this->merge([
            'promocion' => $this->boolean('promocion'),
            'entrega_domicilio' => $this->boolean('entrega_domicilio'),
        ]);
    }

    public function rules(): array
    {
        return [
            // Solo se cargan ofertas de feriantes validados (RN-01, RN-02).
            'feriante_id' => ['required', 'integer', Rule::exists('feriantes', 'id')->withoutTrashed()->whereNotNull('validado_at')],
            'producto_id' => ['required', 'integer', Rule::exists('productos', 'id')->withoutTrashed()],
            'punto_retiro_id' => [
                'required', 'integer', Rule::exists('puntos_retiro', 'id')->withoutTrashed(),
                // El punto de retiro tiene que ser de la misma feria que el feriante.
                function (string $atributo, mixed $valor, Closure $fallar) {
                    $feriante = Feriante::find($this->input('feriante_id'));
                    $punto = PuntoRetiro::find($valor);

                    if ($feriante && $punto && $punto->feria_id !== $feriante->feria_id) {
                        $fallar('El punto de retiro tiene que ser de la feria del feriante.');
                    }
                },
            ],
            'precio' => ['required', 'numeric', 'gt:0', 'max:99999999'],
            'cantidad_disponible' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'disponible_desde' => ['required', 'date'],
            // RN-05: la oferta vale los días de su categoría; después hay que actualizarla.
            'vigente_hasta' => ['required', 'date', 'after_or_equal:disponible_desde', $this->dentroDeLaVigencia()],
            'promocion' => ['boolean'],
            'entrega_domicilio' => ['boolean'],
            // «image» revisa el contenido del archivo, no solo la extensión. Hasta 2 MB.
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'quitar_imagen' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'feriante_id.exists' => 'El feriante tiene que estar validado para cargarle ofertas.',
            'imagen.mimes' => 'La imagen tiene que ser JPG, PNG o WebP.',
            'imagen.max' => 'La imagen no puede pesar más de 2 MB.',
        ];
    }

    /** Regla «no más días que los de la categoría del producto» (RN-05), contando el primero. */
    private function dentroDeLaVigencia(): Closure
    {
        return function (string $atributo, mixed $valor, Closure $fallar) {
            $desde = strtotime((string) $this->input('disponible_desde'));
            $hasta = strtotime((string) $valor);

            $dias = Producto::find($this->input('producto_id'))?->diasVigencia() ?? Categoria::DIAS_VIGENCIA;

            if ($desde && $hasta && $hasta > strtotime('+'.($dias - 1).' days', $desde)) {
                $fallar("La oferta puede estar vigente como máximo {$dias} días: después hay que actualizarla.");
            }
        };
    }
}
