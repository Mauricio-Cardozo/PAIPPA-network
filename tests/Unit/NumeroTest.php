<?php

namespace Tests\Unit;

use App\Support\Numero;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/** Números escritos como en la Argentina: punto de miles y coma decimal. */
class NumeroTest extends TestCase
{
    public static function numeros(): array
    {
        return [
            'miles con punto' => ['2.500', '2500'],
            'millones' => ['1.250.000', '1250000'],
            'miles y centavos' => ['2.500,50', '2500.50'],
            'coma decimal' => ['2500,50', '2500.50'],
            'con signo pesos' => ['$ 2.500', '2500'],
            'como se guarda en la base' => ['2500.50', '2500.50'],
            'medio kilo' => ['0.500', '0.500'],
            'sin separadores' => [' 900 ', '900'],
            'texto' => ['mucho', 'mucho'],
            'puntos mal puestos' => ['2.5,0', '2.5,0'],
            'arreglo' => [['x'], ['x']],
        ];
    }

    #[Test]
    #[DataProvider('numeros')]
    public function normaliza_el_numero(mixed $escrito, mixed $esperado): void
    {
        $this->assertSame($esperado, Numero::normalizar($escrito));
    }
}
