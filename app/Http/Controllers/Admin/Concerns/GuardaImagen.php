<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Storage;

/** Foto opcional de un registro: la usan los productos (PAI-153) y las ofertas. */
trait GuardaImagen
{
    /**
     * Guarda la foto nueva (o la quita) y borra el archivo anterior.
     * El archivo va al disco «public» con un nombre que genera Laravel;
     * en la base queda solo la ruta. Después hay que guardar el modelo.
     */
    private function guardarImagen(FormRequest $request, Model $modelo, string $carpeta): void
    {
        $anterior = $modelo->imagen;

        if ($request->hasFile('imagen')) {
            $modelo->imagen = $request->file('imagen')->store($carpeta, 'public');
        } elseif ($request->boolean('quitar_imagen')) {
            $modelo->imagen = null;
        }

        if ($anterior && $anterior !== $modelo->imagen) {
            Storage::disk('public')->delete($anterior);
        }
    }
}
