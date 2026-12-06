<?php

namespace App\Support\Graficas;

/**
 * Colores de las gráficas SVG de los PDF (modo claro, impresión).
 *
 * El orden de SERIES es fijo y validado con dataviz: azul, naranja, verde,
 * violeta, ámbar. No se cicla: una sexta serie con el mismo azul que la primera
 * se leería como la misma cosa, por eso más allá de 5 se devuelve gris.
 */
final class Paleta
{
    public const SERIES = ['#257de0', '#f47230', '#0FA37F', '#6a4ce2', '#f2a600'];

    public const NAVY = '#0E1B2A';
    public const TINTA = '#1A2332';
    public const TENUE = '#64748B';
    public const REJILLA = '#E2E8F0';
    public const SUAVE = '#94A3B8';

    public static function color(int $indice): string
    {
        return self::SERIES[$indice] ?? self::SUAVE;
    }

    /**
     * Mezcla el color con blanco ($factor = proporción de blanco). Se usa en vez
     * de fill-opacity cuando la barra va sobre la rejilla: un tono sólido no deja
     * ver las líneas a través y se imprime igual en cualquier visor.
     */
    public static function aclarar(string $hex, float $factor = 0.55): string
    {
        $hex = ltrim(trim($hex), '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        if (! preg_match('/^[0-9a-fA-F]{6}$/', $hex)) {
            return self::SUAVE;
        }
        $factor = max(0.0, min(1.0, $factor));
        $salida = '#';
        foreach (str_split($hex, 2) as $par) {
            $c = hexdec($par);
            $salida .= sprintf('%02x', (int) round($c + (255 - $c) * $factor));
        }

        return $salida;
    }
}
