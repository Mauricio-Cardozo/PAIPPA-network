<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\GuardaImagen;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CerrarOfertaRequest;
use App\Http\Requests\Admin\OfertaRequest;
use App\Http\Requests\Admin\StockOfertaRequest;
use App\Models\Categoria;
use App\Models\Feria;
use App\Models\Feriante;
use App\Models\Oferta;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * ABM de ofertas. El admin carga la oferta de cada feriante con los datos que
 * le pasa el feriante: precio estimado, cantidad en la unidad del producto,
 * desde cuándo está disponible y hasta cuándo es válida.
 */
class OfertaController extends Controller
{
    use GuardaImagen;

    public function index(Request $request): View
    {
        $ofertas = Oferta::query()
            // Se cargan las relaciones juntas: el estado las usa y así no hay N+1.
            ->with(['feriante', 'producto', 'puntoRetiro'])
            ->when($request->filled('buscar'), fn ($q) => $q->whereHas('producto', fn ($p) => $p->where('nombre', 'like', '%'.$request->input('buscar').'%')))
            ->when($request->filled('feriante'), fn ($q) => $q->where('feriante_id', $request->integer('feriante')))
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.ofertas.index', [
            'ofertas' => $ofertas,
            'feriantes' => Feriante::orderBy('nombre')->get(['id', 'nombre']),
        ]);
    }

    public function create(): View
    {
        // Por defecto, disponible desde hoy y válida por una semana (RN-05). Al elegir
        // el producto, el formulario ajusta la fecha a los días de su categoría.
        return view('admin.ofertas.form', $this->datosFormulario(new Oferta([
            'disponible_desde' => today(),
            'vigente_hasta' => today()->addDays(Categoria::DIAS_VIGENCIA - 1),
        ])));
    }

    public function store(OfertaRequest $request): RedirectResponse
    {
        $oferta = new Oferta($request->safe()->except(['imagen', 'quitar_imagen']));
        $this->guardarImagen($request, $oferta, 'ofertas');
        $oferta->save();

        return redirect()->route('admin.ofertas.index')->with('exito', 'Oferta creada.');
    }

    public function edit(Oferta $oferta): View|RedirectResponse
    {
        if ($oferta->cerrada_at !== null) {
            return $this->ofertaCerrada();
        }

        return view('admin.ofertas.form', $this->datosFormulario($oferta));
    }

    public function update(OfertaRequest $request, Oferta $oferta): RedirectResponse
    {
        if ($oferta->cerrada_at !== null) {
            return $this->ofertaCerrada();
        }

        $oferta->fill($request->safe()->except(['imagen', 'quitar_imagen']));
        $this->guardarImagen($request, $oferta, 'ofertas');
        $oferta->save();

        return redirect()->route('admin.ofertas.index')->with('exito', 'Oferta actualizada.');
    }

    /** Baja lógica: la oferta se conserva para el historial (RN-08). */
    public function destroy(Oferta $oferta): RedirectResponse
    {
        $oferta->delete();

        return redirect()->route('admin.ofertas.index')->with('exito', 'Oferta dada de baja.');
    }

    /** PAI-58: acción rápida para cambiar la cantidad y la fecha «hasta» sin abrir el formulario. */
    public function stock(StockOfertaRequest $request, Oferta $oferta): RedirectResponse
    {
        if ($oferta->cerrada_at !== null) {
            return $this->ofertaCerrada();
        }

        $oferta->update($request->validated());

        return back()->with('exito', 'Cantidad y vigencia actualizadas.');
    }

    /**
     * PAI-150 (RN-17): cierra la oferta y, si se sabe, guarda cuánto se vendió.
     * Una oferta cerrada deja de estar publicada (ver Oferta::vigentes()).
     */
    public function cerrar(CerrarOfertaRequest $request, Oferta $oferta): RedirectResponse
    {
        if ($oferta->cerrada_at !== null) {
            return back()->with('error', 'Esta oferta ya está cerrada.');
        }

        $oferta->cantidad_vendida = $request->validated('cantidad_vendida');
        $oferta->cerrada_at = now();
        $oferta->save();

        return back()->with('exito', 'Oferta cerrada.');
    }

    /**
     * PAI-150: una oferta cerrada ya no se modifica (ni el formulario ni la
     * acción rápida), así lo vendido queda como se informó. Sí se puede dar de baja.
     */
    private function ofertaCerrada(): RedirectResponse
    {
        return redirect()->route('admin.ofertas.index')->with('error', 'Una oferta cerrada no se puede modificar.');
    }

    /** Listas para los selectores: solo feriantes validados y puntos agrupados por feria. */
    private function datosFormulario(Oferta $oferta): array
    {
        return [
            'oferta' => $oferta,
            'feriantes' => Feriante::validados()->with('feria')->orderBy('nombre')->get(),
            'productos' => Producto::with('categoria')->orderBy('nombre')->get(),
            'ferias' => Feria::with(['puntosRetiro' => fn ($q) => $q->orderBy('nombre')])->orderBy('nombre')->get(),
        ];
    }
}
