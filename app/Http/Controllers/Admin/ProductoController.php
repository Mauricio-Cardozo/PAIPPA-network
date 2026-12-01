<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductoRequest;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/** ABM de productos (misma estructura que CategoriaController). */
class ProductoController extends Controller
{
    public function index(Request $request): View
    {
        $productos = Producto::query()
            ->with('categoria')
            ->when($request->filled('buscar'), fn ($q) => $q->where('nombre', 'like', '%'.$request->input('buscar').'%'))
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('admin.productos.index', compact('productos'));
    }

    public function create(): View
    {
        return view('admin.productos.form', [
            'producto' => new Producto(['unidad' => 'caja']),
            'categorias' => Categoria::orderBy('nombre')->get(),
        ]);
    }

    public function store(ProductoRequest $request): RedirectResponse
    {
        $producto = new Producto($request->safe()->except(['imagen', 'quitar_imagen']));
        $this->guardarImagen($request, $producto);
        $producto->save();

        return redirect()->route('admin.productos.index')->with('exito', 'Producto creado.');
    }

    public function edit(Producto $producto): View
    {
        return view('admin.productos.form', [
            'producto' => $producto,
            'categorias' => Categoria::orderBy('nombre')->get(),
        ]);
    }

    public function update(ProductoRequest $request, Producto $producto): RedirectResponse
    {
        $producto->fill($request->safe()->except(['imagen', 'quitar_imagen']));
        $this->guardarImagen($request, $producto);
        $producto->save();

        return redirect()->route('admin.productos.index')->with('exito', 'Producto actualizado.');
    }

    /**
     * Guarda la foto nueva (o la quita) y borra el archivo anterior.
     * El archivo va al disco «public» con un nombre que genera Laravel;
     * en la base queda solo la ruta (PAI-153).
     */
    private function guardarImagen(ProductoRequest $request, Producto $producto): void
    {
        $anterior = $producto->imagen;

        if ($request->hasFile('imagen')) {
            $producto->imagen = $request->file('imagen')->store('productos', 'public');
        } elseif ($request->boolean('quitar_imagen')) {
            $producto->imagen = null;
        }

        if ($anterior && $anterior !== $producto->imagen) {
            Storage::disk('public')->delete($anterior);
        }
    }

    /** Baja lógica: no se permite si el producto tiene ofertas activas. */
    public function destroy(Producto $producto): RedirectResponse
    {
        if ($producto->ofertas()->exists()) {
            return back()->with('error', 'No se puede dar de baja: el producto tiene ofertas cargadas.');
        }

        $producto->delete();

        return redirect()->route('admin.productos.index')->with('exito', 'Producto dado de baja.');
    }
}
