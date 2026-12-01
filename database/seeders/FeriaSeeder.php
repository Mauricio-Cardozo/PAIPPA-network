<?php

namespace Database\Seeders;

use App\Enums\TipoFeria;
use App\Models\Feria;
use App\Models\Feriante;
use App\Models\Oferta;
use App\Models\Producto;
use App\Models\PuntoRetiro;
use Illuminate\Database\Seeder;

class FeriaSeeder extends Seeder
{
    public function run(): void
    {
        $ferias = [
            [
                'nombre' => 'Feria Centro',
                'tipo' => TipoFeria::Fija,
                'direccion' => 'Centro',
                'barrio' => 'Centro',
                'dias' => 'Viernes',
                'puntos' => [
                    [
                        'Galpón Centro',
                        'Belgrano 450',
                        'Viernes (horario a confirmar)',
                        -26.1834,
                        -58.1730,
                    ],
                    [
                        'Plaza San Martín',
                        'Av. 25 de Mayo y Moreno',
                        'Viernes (horario a confirmar)',
                        -26.1857,
                        -58.1756,
                    ],
                ],
            ],

            [
                'nombre' => 'Feria Barrio San Miguel',
                'tipo' => TipoFeria::Fija,
                'direccion' => 'B° San Miguel',
                'barrio' => 'San Miguel',
                'dias' => 'Viernes',
                'puntos' => [
                    [
                        'Playón San Miguel',
                        'Av. Kirchner 2800',
                        'Viernes (horario a confirmar)',
                        -26.1950,
                        -58.1960,
                    ],
                    [
                        'Salón vecinal San Miguel',
                        'Calle 10 y 23',
                        'Viernes (horario a confirmar)',
                        -26.1985,
                        -58.2010,
                    ],
                ],
            ],

            [
                'nombre' => 'Feria Barrio Guadalupe',
                'tipo' => TipoFeria::Fija,
                'direccion' => 'B° Guadalupe',
                'barrio' => 'Guadalupe',
                'dias' => 'Viernes',
                'puntos' => [
                    [
                        'Plaza Guadalupe',
                        'Av. Italia 1500',
                        'Viernes (horario a confirmar)',
                        -26.1700,
                        -58.1880,
                    ],
                    [
                        'Polideportivo Guadalupe',
                        'Av. Gutnisky 3100',
                        'Viernes (horario a confirmar)',
                        -26.1660,
                        -58.1950,
                    ],
                ],
            ],
        ];

        /*
         * Orden fijo: así no elegimos productos al azar y garantizamos
         * que todos terminen teniendo al menos una oferta publicada.
         */
        $productos = Producto::orderBy('id')->get();

        $productoIndice = 0;

        foreach ($ferias as $i => $datos) {
            $feria = Feria::create(
                collect($datos)->except('puntos')->all()
            );

            $puntos = collect($datos['puntos'])
                ->map(fn($p) => PuntoRetiro::create([
                    'feria_id' => $feria->id,
                    'nombre' => $p[0],
                    'direccion' => $p[1],
                    'horario' => $p[2],
                    'latitud' => $p[3],
                    'longitud' => $p[4],
                ]))
                ->values();

            /*
             * 10 feriantes de ejemplo:
             * Centro: 4
             * San Miguel: 3
             * Guadalupe: 3
             */
            $cantidad = match ($i) {
                0 => 4,
                1 => 3,
                2 => 3,
            };

            for ($n = 1; $n <= $cantidad; $n++) {
                $numero = Feriante::count() + 1;

                $feriante = Feriante::factory()->create([
                    'feria_id' => $feria->id,
                    'nombre' => 'Feriante de ejemplo ' . $numero,
                    'telefono_whatsapp' =>
                    '549370000' . str_pad(
                        (string) $numero,
                        4,
                        '0',
                        STR_PAD_LEFT
                    ),

                    // 8 validados y 2 pendientes.
                    'validado_at' => $numero <= 8 ? now() : null,
                ]);

                /*
                 * Solo generamos ofertas publicables para feriantes validados.
                 *
                 * 8 feriantes × 4 ofertas = 32 ofertas.
                 * Es suficiente para recorrer todos los productos del
                 * CategoriaSeeder y que aparezcan en el catálogo.
                 */
                if ($feriante->validado_at !== null) {
                    for ($j = 0; $j < 4; $j++) {
                        $producto =
                            $productos[$productoIndice % $productos->count()];

                        /*
                         * Alternamos los dos puntos de retiro de cada feria,
                         * para que ambos tengan ofertas.
                         */
                        $punto =
                            $puntos[($n + $j - 1) % $puntos->count()];

                        $productoIndice++;

                        Oferta::create([
                            'feriante_id' => $feriante->id,
                            'producto_id' => $producto->id,
                            'punto_retiro_id' => $punto->id,

                            'precio' => fake()->randomElement([
                                800,
                                1500,
                                2500,
                                3500,
                                5000,
                                7500,
                                12000,
                            ]),

                            // Nunca 0, para que la oferta se publique.
                            'cantidad_disponible' =>
                            fake()->numberBetween(5, 30),

                            'disponible_desde' => today(),

                            // Máximo permitido: 7 días.
                            'vigente_hasta' => today()->addDays(6),

                            'promocion' => false,
                            'entrega_domicilio' => false,
                        ]);
                    }
                }
            }
        }
    }
}
