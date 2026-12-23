<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/** Página institucional y aviso de la versión de demostración. */
class QuienesSomosTest extends TestCase
{
    #[Test]
    public function un_visitante_ve_quienes_somos(): void
    {
        $this->get(route('quienes-somos'))
            ->assertOk()
            ->assertSee('Instituto Provincial de Acción Integral para el Pequeño Productor Agropecuario')
            ->assertSee('Provincia de Formosa');
    }

    #[Test]
    public function el_aviso_de_datos_de_ejemplo_solo_aparece_en_modo_demo(): void
    {
        config(['services.paippa.modo_demo' => false]);
        $this->get(route('quienes-somos'))->assertDontSee('Versión de demostración');

        config(['services.paippa.modo_demo' => true]);
        $this->get(route('quienes-somos'))->assertSee('Versión de demostración');
    }
}
