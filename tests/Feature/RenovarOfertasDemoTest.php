<?php

namespace Tests\Feature;

use App\Models\Feriante;
use App\Models\Oferta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/** La versión de demostración renueva sus ofertas de ejemplo, y nada más que esas. */
class RenovarOfertasDemoTest extends TestCase
{
    use RefreshDatabase;

    private Oferta $deEjemplo;

    private Oferta $real;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-11-25 10:00:00');

        $this->deEjemplo = Oferta::factory()->vencida()->create([
            'feriante_id' => Feriante::factory()->create(['telefono_whatsapp' => '5493700000001'])->id,
        ]);
        $this->real = Oferta::factory()->vencida()->create([
            'feriante_id' => Feriante::factory()->create(['telefono_whatsapp' => '5493704999999'])->id,
        ]);
    }

    #[Test]
    public function en_modo_demo_renueva_solo_las_ofertas_de_ejemplo(): void
    {
        config(['services.paippa.modo_demo' => true]);

        $this->artisan('demo:renovar-ofertas')->assertSuccessful();

        $this->assertSame([$this->deEjemplo->id], Oferta::publicadas()->pluck('id')->all());
    }

    #[Test]
    public function con_el_modo_demo_apagado_no_renueva_nada(): void
    {
        config(['services.paippa.modo_demo' => false]);

        $this->artisan('demo:renovar-ofertas')->assertSuccessful();

        $this->assertSame(0, Oferta::publicadas()->count());
    }

    #[Test]
    public function no_reabre_una_oferta_cerrada(): void
    {
        config(['services.paippa.modo_demo' => true]);
        $this->deEjemplo->update(['cerrada_at' => now()]);

        $this->artisan('demo:renovar-ofertas')->assertSuccessful();

        $this->assertSame(0, Oferta::publicadas()->count());
    }
}
