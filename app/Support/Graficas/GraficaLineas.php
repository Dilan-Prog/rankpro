<?php

namespace App\Support\Graficas;

/**
 * Piezas comunes de las gráficas de líneas (Tendencia, Continuidad): eje Y con
 * ticks redondos, etiquetas del eje X sin encimarse y etiquetas directas al
 * final de cada línea (en lugar de leyenda, para no ir y venir con la vista).
 */
abstract class GraficaLineas extends Grafica
{
    protected ?string $ejeY = null;

    protected string $formato = Formato::NUMERO;

    public function ejeY(?string $texto): static
    {
        $this->ejeY = $texto;

        return $this;
    }

    public function formato(string $formato): static
    {
        $this->formato = $formato;

        return $this;
    }

    /**
     * Ticks del eje Y a partir de los valores presentes (incluye el 0).
     *
     * @param array<int, float> $valores
     * @return array<int, float>
     */
    protected function ticksY(array $valores): array
    {
        return Escala::ticks(max(0.0, ...$valores), 5, min(0.0, ...$valores));
    }

    /** Margen izquierdo para que quepa la etiqueta más ancha del eje. */
    protected function margenIzquierdo(array $ticks): float
    {
        $max = 0;
        foreach ($ticks as $t) {
            $max = max($max, self::anchoTexto(Formato::eje($t, $this->formato), 9.5));
        }

        return max(34, $max + 12);
    }

    protected function rejilla(array $ticks, float $izq, float $ancho, callable $y): string
    {
        $salida = '';
        foreach ($ticks as $t) {
            $salida .= $this->linea($izq, $y($t), $izq + $ancho, $y($t), Paleta::REJILLA)
                . $this->texto($izq - 6, $y($t) + 3.5, Formato::eje($t, $this->formato), ['anchor' => 'end', 'fill' => Paleta::TENUE, 'size' => 9.5]);
        }

        return $salida;
    }

    /**
     * Etiquetas del eje X: si no caben todas, se muestra una de cada k (siempre
     * la primera y la última), así nunca se enciman.
     *
     * @param array<int, string> $etiquetas
     */
    protected function etiquetasX(array $etiquetas, callable $x, float $y, float $anchoTrazo): string
    {
        $n = count($etiquetas);
        if ($n === 0) {
            return '';
        }
        $mayor = 0;
        foreach ($etiquetas as $e) {
            $mayor = max($mayor, self::anchoTexto($e, 9.5));
        }
        $separacion = $n > 1 ? $anchoTrazo / ($n - 1) : $anchoTrazo;
        $cada = max(1, (int) ceil(($mayor + 10) / max(1, $separacion)));

        $visibles = [];
        for ($i = 0; $i < $n; $i += $cada) {
            $visibles[] = $i;
        }
        if (end($visibles) !== $n - 1) {
            // La última siempre va; si queda demasiado cerca de la anterior, ésta se quita.
            if (count($visibles) > 1 && ($n - 1 - end($visibles)) * $separacion < $mayor + 10) {
                array_pop($visibles);
            }
            $visibles[] = $n - 1;
        }

        $salida = '';
        foreach ($visibles as $i) {
            $salida .= $this->texto($x($i), $y, self::recortar($etiquetas[$i], max(40, $separacion * $cada - 6), 9.5), ['anchor' => 'middle', 'fill' => Paleta::TENUE, 'size' => 9.5]);
        }

        return $salida;
    }

    /**
     * Puntos de una serie partidos en tramos continuos (null corta la línea).
     *
     * @param array<int, float|null> $valores
     * @return array<int, array<int, array{0: int, 1: float}>>
     */
    protected static function tramos(array $valores): array
    {
        $tramos = [];
        $actual = [];
        foreach ($valores as $i => $v) {
            if ($v === null) {
                if ($actual) {
                    $tramos[] = $actual;
                }
                $actual = [];

                continue;
            }
            $actual[] = [$i, $v];
        }
        if ($actual) {
            $tramos[] = $actual;
        }

        return $tramos;
    }

    protected function polilinea(array $tramo, callable $x, callable $y, string $color, float $grosor, ?string $guiones): string
    {
        if (count($tramo) < 2) {
            return '';
        }
        $puntos = [];
        foreach ($tramo as [$i, $v]) {
            $puntos[] = self::n($x($i)) . ',' . self::n($y($v));
        }

        return '<polyline points="' . implode(' ', $puntos) . '" fill="none" stroke="' . $color . '"'
            . ' stroke-width="' . self::n($grosor) . '" stroke-linejoin="round" stroke-linecap="round"'
            . ($guiones ? ' stroke-dasharray="' . $guiones . '"' : '') . '/>';
    }

    /** Ancho del margen derecho para las etiquetas finales (cuadro + 2 líneas de texto). */
    protected static function margenEtiquetas(array $etiquetas): float
    {
        $max = 0;
        foreach ($etiquetas as $e) {
            $max = max($max, self::anchoTexto($e['linea1'], 10.5, $e['negrita'] ?? false), self::anchoTexto($e['linea2'] ?? '', 9.5));
        }

        return min(210, max(90, $max + 34));
    }

    /**
     * Etiquetas directas al final de las líneas, separadas al menos 28px y
     * dentro del área [$arriba, $abajo].
     *
     * @param array<int, array{y: float, color: string, linea1: string, linea2?: string, negrita?: bool}> $etiquetas
     */
    protected function etiquetasFinales(array $etiquetas, float $x, float $arriba, float $abajo): string
    {
        if (! $etiquetas) {
            return '';
        }
        usort($etiquetas, fn ($a, $b) => $a['y'] <=> $b['y']);
        $sep = 28;
        $n = count($etiquetas);
        $etiquetas[0]['y'] = max($etiquetas[0]['y'], $arriba);
        for ($i = 1; $i < $n; $i++) {
            $etiquetas[$i]['y'] = max($etiquetas[$i]['y'], $etiquetas[$i - 1]['y'] + $sep);
        }
        // Si la última se sale por abajo, se empuja el bloque hacia arriba.
        if ($etiquetas[$n - 1]['y'] > $abajo) {
            $etiquetas[$n - 1]['y'] = $abajo;
            for ($i = $n - 2; $i >= 0; $i--) {
                $etiquetas[$i]['y'] = min($etiquetas[$i]['y'], $etiquetas[$i + 1]['y'] - $sep);
            }
        }

        $ancho = self::ANCHO - $x - 18;
        $salida = '';
        foreach ($etiquetas as $e) {
            $negrita = $e['negrita'] ?? false;
            $salida .= $this->cuadro($x, $e['y'] - 9, 10, $e['color'])
                . $this->texto($x + 15, $e['y'], self::recortar($e['linea1'], $ancho, 10.5, $negrita), ['size' => 10.5, 'negrita' => $negrita, 'fill' => $negrita ? Paleta::NAVY : Paleta::TINTA]);
            if (($e['linea2'] ?? '') !== '') {
                $salida .= $this->texto($x + 15, $e['y'] + 13, self::recortar($e['linea2'], $ancho, 9.5), ['size' => 9.5, 'fill' => Paleta::TENUE]);
            }
        }

        return $salida;
    }
}
