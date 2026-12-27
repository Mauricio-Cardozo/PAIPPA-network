<?php

namespace App\Support;

/**
 * Pasa a formato de base de datos un número escrito como en la Argentina.
 *
 * - «2.500» y «$ 2.500» son dos mil quinientos: el punto separa los miles.
 * - «2.500,50» y «2500,50» llevan coma decimal.
 * - «2500.50» también se acepta: es como el formulario muestra lo ya guardado.
 */
class Numero
{
    /** Si no es un texto (por ejemplo, un arreglo), lo devuelve igual y lo rechaza la validación. */
    public static function normalizar(mixed $valor): mixed
    {
        if (! is_string($valor)) {
            return $valor;
        }

        // Saca el signo pesos y los espacios.
        $numero = preg_replace('/[\s$]/u', '', $valor);

        if (str_contains($numero, ',')) {
            // Con coma decimal, los puntos solo pueden ser de miles: «2.500,50».
            // «2.5,0» no es un número: queda como está y lo rechaza la validación.
            return preg_match('/^(\d+|\d{1,3}(\.\d{3})+),\d+$/', $numero)
                ? str_replace(['.', ','], ['', '.'], $numero)
                : $valor;
        }

        // Sin coma: grupos de tres cifras después del punto son miles («2.500», «1.250.000»).
        // «0.500» no: un número de miles no empieza con cero.
        return preg_match('/^[1-9]\d{0,2}(\.\d{3})+$/', $numero)
            ? str_replace('.', '', $numero)
            : $numero;
    }
}
