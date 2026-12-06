<?php

namespace App\Support\Graficas;

/**
 * Ticks "redondos" para los ejes: pasos de 1, 2, 2.5 o 5 × 10^n.
 *
 * Un eje que termina en 39k o $489.2k obliga a hacer cuentas para leerlo; con
 * pasos redondos el tope queda en 40k / $500k y la rejilla se lee de un vistazo.
 */
final class Escala
{
    private const PASOS = [1, 2, 2.5, 5, 10];

    /**
     * @return array<int, float> ticks de $minimo (o el múltiplo redondo inferior) hasta ≥ $maximo
     */
    public static function ticks(float $maximo, int $objetivo = 5, float $minimo = 0.0): array
    {
        if (! is_finite($maximo) || ! is_finite($minimo)) {
            return [0.0, 1.0];
        }
        if ($maximo <= $minimo) {
            $maximo = $minimo + ($minimo == 0.0 ? 1.0 : abs($minimo));
        }
        $paso = self::paso(($maximo - $minimo) / max(1, $objetivo));
        $inicio = floor($minimo / $paso + 1e-9) * $paso;
        $fin = ceil($maximo / $paso - 1e-9) * $paso;

        $ticks = [];
        for ($i = 0; $inicio + $i * $paso <= $fin + $paso * 1e-6 && $i < 50; $i++) {
            $ticks[] = round($inicio + $i * $paso, 10);
        }

        return $ticks;
    }

    public static function paso(float $bruto): float
    {
        if ($bruto <= 0) {
            return 1.0;
        }
        $magnitud = 10 ** floor(log10($bruto));
        $normal = $bruto / $magnitud;
        foreach (self::PASOS as $p) {
            if ($p >= $normal - 1e-9) {
                return $p * $magnitud;
            }
        }

        return 10 * $magnitud;
    }
}
