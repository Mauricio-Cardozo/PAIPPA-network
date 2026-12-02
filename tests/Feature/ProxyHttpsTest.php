<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * PAI-98: detrás del proxy del hosting, los enlaces tienen que salir con https
 * y las respuestas por HTTPS llevan HSTS.
 */
class ProxyHttpsTest extends TestCase
{
    #[Test]
    public function los_enlaces_salen_con_https_cuando_el_proxy_avisa_que_la_visita_es_https(): void
    {
        $respuesta = $this->withHeaders([
            'X-Forwarded-Proto' => 'https',
            'X-Forwarded-Host' => 'paippa.example.com',
            'X-Forwarded-Port' => '443',
        ])->get('http://paippa.example.com/login');

        $respuesta->assertOk();
        $respuesta->assertSee('https://paippa.example.com/login', false);
        $respuesta->assertDontSee('http://paippa.example.com/login', false);
    }

    #[Test]
    public function sin_proxy_los_enlaces_mantienen_el_esquema_de_la_peticion(): void
    {
        $this->get('http://paippa.example.com/login')
            ->assertOk()
            ->assertSee('http://paippa.example.com/login', false);
    }

    #[Test]
    public function por_https_se_manda_hsts(): void
    {
        $this->withHeaders(['X-Forwarded-Proto' => 'https'])
            ->get('http://paippa.example.com/login')
            ->assertHeader('Strict-Transport-Security', 'max-age=31536000');
    }

    #[Test]
    public function por_http_no_se_manda_hsts(): void
    {
        $this->get('http://paippa.example.com/login')
            ->assertHeaderMissing('Strict-Transport-Security');
    }

    #[Test]
    public function el_host_que_manda_un_cliente_no_cambia_los_enlaces(): void
    {
        $this->withHeaders(['X-Forwarded-Proto' => 'https', 'X-Forwarded-Host' => 'sitio-falso.example'])
            ->get('http://paippa.example.com/forgot-password')
            ->assertOk()
            ->assertSee('https://paippa.example.com/forgot-password', false)
            ->assertDontSee('sitio-falso.example', false);
    }
}
