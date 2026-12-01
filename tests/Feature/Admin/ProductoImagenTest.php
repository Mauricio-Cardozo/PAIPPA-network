<?php

namespace Tests\Feature\Admin;

use App\Models\Categoria;
use App\Models\Oferta;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/** Imagen opcional de los productos (PAI-153). */
class ProductoImagenTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Disco falso: las pruebas no escriben archivos reales.
        Storage::fake('public');
    }

    private function datos(Categoria $categoria, array $extra = []): array
    {
        return ['categoria_id' => $categoria->id, 'nombre' => 'Mandioca', 'unidad' => 'bolsa'] + $extra;
    }

    #[Test]
    public function el_admin_crea_un_producto_con_imagen_y_se_guarda_solo_la_ruta(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.productos.store'), $this->datos(Categoria::factory()->create(), [
                'imagen' => UploadedFile::fake()->image('mandioca.jpg', 800, 600),
            ]))
            ->assertRedirect(route('admin.productos.index'));

        $producto = Producto::where('nombre', 'Mandioca')->firstOrFail();

        $this->assertStringStartsWith('productos/', $producto->imagen);
        $this->assertStringNotContainsString('mandioca', $producto->imagen, 'El nombre lo genera Laravel, no el usuario.');
        Storage::disk('public')->assertExists($producto->imagen);
    }

    #[Test]
    public function la_imagen_es_opcional(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.productos.store'), $this->datos(Categoria::factory()->create()))
            ->assertSessionHasNoErrors();

        $this->assertNull(Producto::where('nombre', 'Mandioca')->value('imagen'));
    }

    #[Test]
    public function se_rechaza_un_archivo_que_no_es_imagen(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.productos.store'), $this->datos(Categoria::factory()->create(), [
                'imagen' => UploadedFile::fake()->create('lista.pdf', 100, 'application/pdf'),
            ]))
            ->assertSessionHasErrors('imagen');

        $this->assertDatabaseMissing('productos', ['nombre' => 'Mandioca']);
    }

    #[Test]
    public function se_rechaza_una_imagen_de_mas_de_2_mb(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.productos.store'), $this->datos(Categoria::factory()->create(), [
                'imagen' => UploadedFile::fake()->image('grande.jpg')->size(3000),
            ]))
            ->assertSessionHasErrors(['imagen' => 'La imagen no puede pesar más de 2 MB.']);
    }

    #[Test]
    public function reemplazar_la_imagen_borra_el_archivo_anterior(): void
    {
        $admin = User::factory()->admin()->create();
        $producto = Producto::factory()->create(['imagen' => UploadedFile::fake()->image('vieja.jpg')->store('productos', 'public')]);
        $anterior = $producto->imagen;

        $this->actingAs($admin)
            ->put(route('admin.productos.update', $producto), [
                'categoria_id' => $producto->categoria_id,
                'nombre' => $producto->nombre,
                'unidad' => $producto->unidad->value,
                'imagen' => UploadedFile::fake()->image('nueva.png'),
            ])
            ->assertRedirect(route('admin.productos.index'));

        $producto->refresh();
        $this->assertNotSame($anterior, $producto->imagen);
        Storage::disk('public')->assertMissing($anterior);
        Storage::disk('public')->assertExists($producto->imagen);
    }

    #[Test]
    public function editar_sin_elegir_otra_imagen_conserva_la_actual(): void
    {
        $producto = Producto::factory()->create(['imagen' => UploadedFile::fake()->image('foto.jpg')->store('productos', 'public')]);
        $actual = $producto->imagen;

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.productos.update', $producto), [
                'categoria_id' => $producto->categoria_id,
                'nombre' => 'Otro nombre',
                'unidad' => $producto->unidad->value,
            ]);

        $this->assertSame($actual, $producto->refresh()->imagen);
        Storage::disk('public')->assertExists($actual);
    }

    #[Test]
    public function quitar_la_imagen_borra_el_archivo(): void
    {
        $producto = Producto::factory()->create(['imagen' => UploadedFile::fake()->image('foto.jpg')->store('productos', 'public')]);
        $archivo = $producto->imagen;

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.productos.update', $producto), [
                'categoria_id' => $producto->categoria_id,
                'nombre' => $producto->nombre,
                'unidad' => $producto->unidad->value,
                'quitar_imagen' => '1',
            ]);

        $this->assertNull($producto->refresh()->imagen);
        Storage::disk('public')->assertMissing($archivo);
    }

    #[Test]
    public function el_catalogo_muestra_la_foto_si_existe_y_la_inicial_si_no(): void
    {
        $conFoto = Producto::factory()->create(['nombre' => 'Zapallo', 'imagen' => 'productos/zapallo.jpg']);
        $sinFoto = Producto::factory()->create(['nombre' => 'Batata']);
        Oferta::factory()->create(['producto_id' => $conFoto->id]);
        Oferta::factory()->create(['producto_id' => $sinFoto->id]);

        $this->get(route('catalogo'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url('productos/zapallo.jpg'), false)
            ->assertSee('alt="Zapallo"', false)
            ->assertSee('loading="lazy"', false)
            // Batata no tiene foto: su tarjeta muestra la inicial, sin <img>.
            ->assertDontSee('alt="Batata"', false);
    }
}
