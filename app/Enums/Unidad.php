<?php

namespace App\Enums;

/**
 * Unidad en la que se vende un producto. La cantidad y el precio de cada
 * oferta se expresan en la unidad de su producto (por ejemplo, 12 kilos a
 * $ 2.500 el kilo).
 */
enum Unidad: string
{
    case Kilo = 'kilo';
    case Atado = 'atado';
    case Bolsa = 'bolsa';
    case Caja = 'caja';
    case Docena = 'docena';
    case Unidad = 'unidad';
    case Maple = 'maple';
    // Para los elaborados y las artesanías.
    case Frasco = 'frasco';
    case Litro = 'litro';
    case Paquete = 'paquete';
    case Pieza = 'pieza';

    /** Nombre para mostrar en las pantallas. */
    public function etiqueta(): string
    {
        return ucfirst($this->value);
    }

    /** La unidad según la cantidad: «1 caja», «3 cajas», «2,5 kg». */
    public function segunCantidad(float $cantidad): string
    {
        return match (true) {
            $this === self::Kilo => 'kg',
            $cantidad == 1 => $this->value,
            $this === self::Unidad => 'unidades',
            default => $this->value.'s',
        };
    }
}
