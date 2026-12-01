<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

/**
 * Categorías y productos del relevamiento con el PAIPPA:
 * - Categorías de la ERS (RF-007): verduras de hoja, hortalizas, frutas,
 *   huevos, elaborados, y carnes y granja (feriantes 2).
 * - Productos más vendidos según el PAIPPA (PAIPPA 4): mandioca, batata,
 *   banana, lechuga, acelga, verdeos y zapallito de tronco, más los que
 *   nombraron los feriantes (huevos, elaborados, pollo casero y cerdo).
 * - Unidades de venta de la encuesta (feriantes 3): kilo, atado, bolsa,
 *   caja, docena y unidad.
 */
class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $catalogo = [
            'Verduras de hoja' => [
                ['Lechuga', 'atado', 'productos/lechuga.webp'],
                ['Acelga', 'atado', 'productos/acelga.webp'],
                ['Cebolla de verdeo', 'atado', 'productos/cebolla-verdeo.webp'],
                ['Rúcula', 'atado', 'productos/rucula.webp'],
            ],

            'Hortalizas' => [
                ['Mandioca', 'kilo', 'productos/mandioca.webp'],
                ['Batata', 'kilo', 'productos/batata.webp'],
                ['Zapallo', 'kilo', 'productos/zapallo.webp'],
                ['Zapallito de tronco', 'kilo', 'productos/zapallito-tronco.webp'],
                ['Tomate', 'caja', 'productos/tomate.webp'],
                ['Pepino', 'kilo', 'productos/pepino.webp'],
                ['Zanahoria', 'kilo', 'productos/zanahoria.webp'],
                ['Morrón', 'kilo', 'productos/morron.webp'],
                ['Choclo', 'unidad', 'productos/choclo.webp'],
            ],

            'Frutas' => [
                ['Banana', 'caja', 'productos/banana.webp'],
                ['Mandarina', 'bolsa', 'productos/mandarina.webp'],
                ['Sandía', 'unidad', 'productos/sandia.webp'],
                ['Melón', 'unidad', 'productos/melon.webp'],
                ['Limón', 'kilo', 'productos/limon.webp'],
                ['Pomelo', 'kilo', 'productos/pomelo.webp'],
            ],

            'Huevos' => [
                ['Huevos de campo', 'docena', 'productos/huevos-campo.webp'],
            ],

            'Elaborados' => [
                ['Dulce de leche casero', 'frasco', 'productos/dulce-leche.webp'],
                ['Queso criollo', 'kilo', 'productos/queso-criollo.webp'],
            ],

            'Carnes y granja' => [
                ['Pollo casero', 'unidad', 'productos/pollo-casero.webp'],
                ['Carne de cerdo', 'kilo', 'productos/carne-cerdo.webp'],
            ],
        ];

        foreach ($catalogo as $nombreCategoria => $productos) {
            $categoria = Categoria::firstOrCreate(['nombre' => $nombreCategoria]);

            foreach ($productos as [$nombre, $unidad, $imagen]) {
                // Si el producto ya existe, no se toca: puede haberlo cambiado el
                // admin. Solo se le pone la foto de ejemplo si todavía no tiene.
                $producto = Producto::firstOrNew(['nombre' => $nombre]);

                if (! $producto->exists) {
                    $producto->categoria_id = $categoria->id;
                    $producto->unidad = $unidad;
                }

                $producto->imagen ??= $imagen;
                $producto->save();
            }
        }
    }
}
