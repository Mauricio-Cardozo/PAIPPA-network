<?php

namespace Tests\Feature\Admin;

use App\Models\Oferta;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/** Foto propia de cada oferta, para artesanías y elaborados. */
class OfertaImagenTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Disco falso: las pruebas no escriben archivos reales.
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());
    }

    /** Los datos del formulario de una oferta que ya existe. */
    private function datos(Oferta $oferta, array $cambios = []): array
    {
        return $cambios + [
            'feriante_id' => $oferta->feriante_id,
            'producto_id' => $oferta->producto_id,
            'punto_retiro_id' => $oferta->punto_retiro_id,
            'precio' => '2500',
            'cantidad_disponible' => '3',
            'disponible_desde' => today()->toDateString(),
            'vigente_hasta' => today()->toDateString(),
        ];
    }

    #[Test]
    public function el_admin_carga_una_oferta_con_foto_y_el_catalogo_la_muestra(): void
    {
        $modelo = Oferta::factory()->sinStock()->create();

        $this->post(route('admin.ofertas.store'), $this->datos($modelo, ['imagen' => UploadedFile::fake()->image('canasto.jpg')]))
            ->assertSessionHasNoErrors();

        $oferta = Oferta::latest('id')->firstOrFail();
        $this->assertStringStartsWith('ofertas/', $oferta->imagen);
        Storage::disk('public')->assertExists($oferta->imagen);
        $this->get(route('catalogo'))->assertSee($oferta->urlImagen(), false);
    }

    #[Test]
    public function sin_foto_propia_usa_la_del_producto(): void
    {
        $oferta = Oferta::factory()->create([
            'producto_id' => Producto::factory()->create(['imagen' => 'productos/miel.jpg'])->id,
        ]);

        $this->assertSame(Storage::disk('public')->url('productos/miel.jpg'), $oferta->urlImagen());
    }

    #[Test]
    public function quitar_la_foto_borra_el_archivo_de_la_oferta(): void
    {
        $oferta = Oferta::factory()->create(['imagen' => UploadedFile::fake()->image('mate.jpg')->store('ofertas', 'public')]);
        $archivo = $oferta->imagen;

        $this->put(route('admin.ofertas.update', $oferta), $this->datos($oferta, ['quitar_imagen' => '1']))
            ->assertSessionHasNoErrors();

        $this->assertNull($oferta->refresh()->imagen);
        Storage::disk('public')->assertMissing($archivo);
    }

    #[Test]
    public function se_rechaza_un_archivo_que_no_es_imagen(): void
    {
        $oferta = Oferta::factory()->create();

        $this->put(route('admin.ofertas.update', $oferta), $this->datos($oferta, [
            'imagen' => UploadedFile::fake()->create('lista.pdf', 100, 'application/pdf'),
        ]))->assertSessionHasErrors('imagen');
    }
}
