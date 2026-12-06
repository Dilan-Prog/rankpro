<?php

namespace App\Support\Graficas;

/**
 * Tendencia mensual: la serie real en línea sólida oscura, las proyecciones
 * punteadas, una banda "Hoy" y etiquetas directas al final de cada línea.
 *
 * Series: [['nombre', 'valores' (null = sin punto), 'color'?, 'punteada'?, 'destacada'?], ...]
 */
final class Tendencia extends GraficaLineas
{
    protected int $alto = 330;

    private string $textoHoy = 'Hoy';

    private string $textoProyeccion = 'Proyección';

    /**
     * @param array<int, string> $etiquetas
     * @param array<int, array<string, mixed>> $series
     */
    private function __construct(private array $etiquetas, private array $series, ?string $ejeY, private ?int $hoyIndice)
    {
        $this->ejeY = $ejeY;
    }

    public static function make(array $etiquetas, array $series, ?string $ejeY = null, ?int $hoyIndice = 0): self
    {
        return new self(array_values(array_map('strval', $etiquetas)), array_values($series), $ejeY, $hoyIndice);
    }

    public function textoHoy(string $t): static
    {
        $this->textoHoy = $t;

        return $this;
    }

    /** Texto de la muestra punteada de la leyenda ("Proyección (punto medio de la meta)"). */
    public function textoProyeccion(string $t): static
    {
        $this->textoProyeccion = $t;

        return $this;
    }

    public function svg(): string
    {
        $n = count($this->etiquetas);
        $series = [];
        $todos = [];
        $proyecciones = 0;
        foreach ($this->series as $s) {
            if (! is_array($s)) {
                continue;
            }
            $valores = self::numeros((array) ($s['valores'] ?? []), $n);
            $presentes = array_filter($valores, fn ($v) => $v !== null);
            if (! $presentes) {
                continue;
            }
            $punteada = (bool) ($s['punteada'] ?? false);
            $color = $s['color'] ?? null;
            if (! $color) {
                $color = $punteada ? Paleta::color($proyecciones) : Paleta::NAVY;
            }
            $proyecciones += $punteada ? 1 : 0;
            $series[] = [
                'nombre' => (string) ($s['nombre'] ?? ''),
                'valores' => $valores,
                'color' => (string) $color,
                'punteada' => $punteada,
                'destacada' => (bool) ($s['destacada'] ?? false),
            ];
            array_push($todos, ...array_values($presentes));
        }
        if ($n === 0 || ! $series) {
            return $this->estadoVacio();
        }

        $sufijo = $this->ejeY ? ' ' . mb_strtolower($this->ejeY) : '';
        $ultimo = fn (array $v) => array_key_last(array_filter($v, fn ($x) => $x !== null));

        // Etiquetas finales: proyecciones y series que llegan al último mes.
        $finales = [];
        foreach ($series as $k => $s) {
            $i = $ultimo($s['valores']);
            if ($s['punteada'] || $i === $n - 1) {
                $finales[$k] = [
                    'linea1' => $s['nombre'],
                    'linea2' => ($s['punteada'] ? '≈ ' : '') . Formato::valor($s['valores'][$i], $this->formato) . $sufijo,
                    'negrita' => $s['destacada'],
                    'color' => $s['color'],
                ];
            }
        }

        $ticks = $this->ticksY($todos);
        $min = $ticks[0];
        $max = end($ticks);
        $alto = $this->alto;
        $hayLeyenda = true;
        $arriba = $this->ejeY ? 24 : 14;
        $abajo = 46;
        $izq = $this->margenIzquierdo($ticks);
        $der = $finales ? self::margenEtiquetas($finales) : 16;
        $pw = self::ANCHO - $izq - $der;
        $ph = $alto - $arriba - $abajo;
        $x = fn (int|float $i) => $n > 1 ? $izq + $i * $pw / ($n - 1) : $izq + $pw / 2;
        $y = fn (float $v) => $arriba + $ph - ($v - $min) / ($max - $min) * $ph;

        $b = '';
        if ($this->ejeY) {
            $b .= $this->texto(0, 11, $this->ejeY, ['fill' => Paleta::TENUE, 'size' => 9.5]);
        }

        // Banda "Hoy": del mes actual al siguiente (o al anterior si es el último).
        if ($this->hoyIndice !== null && $this->hoyIndice >= 0 && $this->hoyIndice < $n) {
            $h = $this->hoyIndice;
            $paso = $n > 1 ? $pw / ($n - 1) : $pw / 4;
            [$x0, $x1] = $h < $n - 1 ? [$x($h), $x($h + 1)] : [$x($h) - $paso, $x($h)];
            if ($n === 1) {
                [$x0, $x1] = [$x($h) - $paso / 2, $x($h) + $paso / 2];
            }
            $x0 = max($izq, $x0);
            $b .= '<rect x="' . self::n($x0) . '" y="' . self::n($arriba) . '" width="' . self::n(max(1, $x1 - $x0)) . '" height="' . self::n($ph) . '"'
                . ' fill="' . Paleta::REJILLA . '" fill-opacity="0.55"/>';
            $b .= $this->texto($x0 + 4, $arriba + 12, $this->textoHoy, ['size' => 9.5, 'fill' => Paleta::TENUE]);
        }

        $b .= $this->rejilla($ticks, $izq, $pw, $y);
        $b .= $this->etiquetasX($this->etiquetas, $x, $alto - $abajo + 16, $pw);

        // Proyecciones primero; la serie real (sólida) queda encima.
        $orden = array_keys($series);
        usort($orden, fn ($a, $c) => [! $series[$a]['punteada'], $series[$a]['destacada']] <=> [! $series[$c]['punteada'], $series[$c]['destacada']]);
        $puntosReales = '';
        foreach ($orden as $k) {
            $s = $series[$k];
            $grosor = $s['destacada'] || ! $s['punteada'] ? 3 : 2;
            foreach (self::tramos($s['valores']) as $tramo) {
                $b .= $this->polilinea($tramo, $x, $y, $s['color'], $grosor, $s['punteada'] ? '6,4' : null);
            }
            $i = $ultimo($s['valores']);
            if ($s['punteada']) {
                $b .= $this->punto($x($i), $y($s['valores'][$i]), $s['color']);

                continue;
            }
            $presentes = array_filter($s['valores'], fn ($v) => $v !== null);
            foreach ($presentes as $j => $v) {
                if (count($presentes) <= 16 || $j === $i) {
                    $puntosReales .= $this->punto($x($j), $y($v), $s['color'], 4.5);
                }
            }
            if (! isset($finales[$k])) {
                // La serie real termina a media gráfica: su valor va junto al último punto.
                $etiqueta = Formato::valor($s['valores'][$i], $this->formato);
                $ancho = self::anchoTexto($etiqueta, 10.5, true);
                $px = $x($i);
                $anchor = $px - $ancho / 2 < $izq ? 'start' : 'middle';
                $puntosReales .= $this->texto($anchor === 'start' ? max(2, $px - 4) : $px, $y($s['valores'][$i]) - 10, $etiqueta, ['size' => 10.5, 'negrita' => true, 'fill' => Paleta::NAVY, 'anchor' => $anchor]);
            }
        }
        $b .= $puntosReales;

        $etiquetas = [];
        foreach ($finales as $k => $e) {
            $s = $series[$k];
            $e['y'] = $y($s['valores'][$ultimo($s['valores'])]) + 4;
            $etiquetas[] = $e;
        }
        $b .= $this->etiquetasFinales($etiquetas, $izq + $pw + 10, $arriba + 6, $arriba + $ph + 2);

        if ($hayLeyenda) {
            $items = [];
            foreach ($series as $s) {
                if (! $s['punteada']) {
                    $items[] = [$s['nombre'], $s['color'], 'linea'];
                }
            }
            if ($proyecciones > 0) {
                $items[] = [$this->textoProyeccion, Paleta::TENUE, 'punteada'];
            }
            $b .= $this->leyenda($items, $alto - 6, $izq);
        }

        return $this->documento($alto, $b);
    }
}
