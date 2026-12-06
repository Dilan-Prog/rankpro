<?php

namespace App\Support\Graficas;

/**
 * Formato de cifras en las gráficas: separador de miles con coma (es-MX) y
 * abreviaturas solo donde el espacio lo pide (montos grandes y ejes).
 */
final class Formato
{
    public const NUMERO = 'numero';
    public const MONEDA = 'moneda';
    public const PORCENTAJE = 'porcentaje';

    /** Valor para etiquetas de datos: 23,890 · $9,000 / $140k / $1.2 M · 2.5 %. */
    public static function valor(float $valor, string $formato = self::NUMERO): string
    {
        return match ($formato) {
            self::MONEDA => self::moneda($valor),
            self::PORCENTAJE => self::porcentaje($valor),
            default => self::numero($valor),
        };
    }

    /** Entero con comas; un decimal solo si el valor no es entero. */
    public static function numero(float $valor): string
    {
        $decimales = abs($valor - round($valor)) < 0.05 ? 0 : 1;

        return number_format($valor, $decimales, '.', ',');
    }

    /** $9,000 · $140k desde 100 mil · $1.2 M desde un millón. */
    public static function moneda(float $valor): string
    {
        $signo = $valor < 0 ? '-' : '';
        $abs = abs($valor);

        if ($abs >= 1_000_000) {
            return $signo . '$' . self::recortarDecimales($abs / 1_000_000, 1) . ' M';
        }
        if ($abs >= 100_000) {
            return $signo . '$' . number_format(round($abs / 1000), 0, '.', ',') . 'k';
        }

        return $signo . '$' . number_format(round($abs), 0, '.', ',');
    }

    public static function porcentaje(float $valor): string
    {
        return self::recortarDecimales($valor, 1) . ' %';
    }

    /**
     * Etiqueta de un tick del eje. Los ticks ya son "redondos" (Escala), así que
     * aquí solo se compacta: $250k, $1.25 M, 25k, 40 %.
     */
    public static function eje(float $valor, string $formato = self::NUMERO): string
    {
        $abs = abs($valor);
        $signo = $valor < 0 ? '-' : '';

        if ($formato === self::PORCENTAJE) {
            return self::recortarDecimales($valor, 2) . ' %';
        }
        $prefijo = $formato === self::MONEDA ? '$' : '';
        if ($abs >= 1_000_000) {
            return $signo . $prefijo . self::recortarDecimales($abs / 1_000_000, 2) . ' M';
        }
        if ($abs >= 1000 && ($formato === self::MONEDA || $abs >= 10_000)) {
            return $signo . $prefijo . self::recortarDecimales($abs / 1000, 1) . 'k';
        }

        return $signo . $prefijo . self::recortarDecimales($abs, 2, true);
    }

    /** 1.50 → 1.5, 2.0 → 2; con $miles agrega comas a la parte entera. */
    private static function recortarDecimales(float $valor, int $decimales, bool $miles = false): string
    {
        $texto = number_format($valor, $decimales, '.', $miles ? ',' : '');
        if (str_contains($texto, '.')) {
            $texto = rtrim(rtrim($texto, '0'), '.');
        }

        return $texto === '-0' ? '0' : $texto;
    }
}
