<?php

namespace App\Console\Commands;

use App\Models\Categoria;
use App\Models\Oferta;
use Illuminate\Console\Command;

/**
 * Renueva las ofertas de ejemplo vencidas, para que la versión de demostración
 * no quede con el catálogo vacío a los pocos días de cargarla.
 *
 * Solo corre con PAIPPA_MODO_DEMO=true y solo toca las ofertas de los
 * feriantes inventados por FeriaSeeder, que se reconocen por su teléfono
 * ficticio. Las ofertas reales vencen siempre (RN-05).
 */
class RenovarOfertasDemo extends Command
{
    /** Comienzo de los teléfonos ficticios de FeriaSeeder. Ningún celular real empieza así. */
    public const TELEFONO_FICTICIO = '549370000';

    protected $signature = 'demo:renovar-ofertas';

    protected $description = 'Renueva las ofertas de ejemplo vencidas (solo en modo demostración)';

    public function handle(): int
    {
        if (! config('services.paippa.modo_demo')) {
            $this->warn('El modo demostración está apagado: no se renovó nada.');

            return self::SUCCESS;
        }

        $vencidas = Oferta::query()
            ->whereNull('cerrada_at')
            ->where('vigente_hasta', '<', today()->toDateString())
            ->whereHas('feriante', fn ($q) => $q->where('telefono_whatsapp', 'like', self::TELEFONO_FICTICIO.'%'))
            ->with('producto.categoria')
            ->get();

        // Una por una y no con un update masivo: así cada cambio queda en el historial (RN-15).
        $vencidas->each(fn (Oferta $oferta) => $oferta->update([
            'disponible_desde' => today(),
            'vigente_hasta' => today()->addDays(($oferta->producto?->diasVigencia() ?? Categoria::DIAS_VIGENCIA) - 1),
        ]));

        $this->info("Ofertas de ejemplo renovadas: {$vencidas->count()}.");

        return self::SUCCESS;
    }
}
