<?php

namespace App\Support\Graficas;

/**
 * Qué pasa después del plan: con continuidad (línea verde sólida que sigue
 * subiendo) frente a sin continuidad (gris punteada que cae), bifurcadas en
 * $corteIndice con un marcador vertical "Fin del plan".
 */
final class Continuidad extends GraficaLineas
{
    protected int $alto = 300;

    private string $textoCorte = 'Fin del plan';

    private string $colorCon = '#0FA37F';

    private string $colorSin = Paleta::SUAVE;

    /**
     * @param array<int, string> $etiquetas
     */
    private function __construct(
        private array $etiquetas,
        private array $serieCon,
        private array $serieSin,
        private string $labelCon,
        private string $labelSin,
        private ?int $corteIndice,
    ) {
    }

    public static function make(array $etiquetas, array $serieCon, array $serieSin, string $labelCon = 'Con continuidad', string $labelSin = 'Sin continuidad', ?int $corteIndice = null): self
    {
        return new self(array_values(array_map('strval', $etiquetas)), $serieCon, $serieSin, $labelCon, $labelSin, $corteIndice);
    }

    public function textoCorte(string $t): static
    {
        $this->textoCorte = $t;

        return $this;
    }

    public function colores(string $con, string $sin = Paleta::SUAVE): static
    {
        $this->colorCon = $con;
        $this->colorSin = $sin;

        return $this;
    }

    public function svg(): string
    {
        $n = count($this->etiquetas);
        $con = self::numeros($this->serieCon, $n);
        $sin = self::numeros($this->serieSin, $n);
        $corte = $this->corteIndice !== null && $this->corteIndice >= 0 && $this->corteIndice < $n ? $this->corteIndice : null;
        // Antes del corte ambas son el mismo tronco: la gris solo se dibuja desde la bifurcación.
        $sinVisible = $corte === null ? $sin : array_map(fn ($v, $i) => $i >= $corte ? $v : null, $sin, array_keys($sin));
        $todos = array_values(array_filter(array_merge($con, $sinVisible), fn ($v) => $v !== null));
        if ($n === 0 || ! $todos) {
            return $this->estadoVacio();
        }

        $ultimo = fn (array $v) => array_key_last(array_filter($v, fn ($x) => $x !== null));
        $sufijo = $this->ejeY ? ' ' . mb_strtolower($this->ejeY) : '';
        $finales = [];
        if (($i = $ultimo($con)) !== null) {
            $finales[] = ['serie' => $con, 'i' => $i, 'color' => $this->colorCon, 'linea1' => $this->labelCon, 'linea2' => '≈ ' . Formato::valor($con[$i], $this->formato) . $sufijo, 'negrita' => true];
        }
        if (($i = $ultimo($sinVisible)) !== null) {
            $finales[] = ['serie' => $sinVisible, 'i' => $i, 'color' => $this->colorSin, 'linea1' => $this->labelSin, 'linea2' => '≈ ' . Formato::valor($sinVisible[$i], $this->formato) . $sufijo, 'negrita' => false];
        }

        $ticks = $this->ticksY($todos);
        $min = $ticks[0];
        $max = end($ticks);
        $alto = $this->alto;
        $arriba = $this->ejeY ? 24 : 16;
        $abajo = 30;
        $izq = $this->margenIzquierdo($ticks);
        $der = self::margenEtiquetas($finales);
        $pw = self::ANCHO - $izq - $der;
        $ph = $alto - $arriba - $abajo;
        $x = fn (int|float $i) => $n > 1 ? $izq + $i * $pw / ($n - 1) : $izq + $pw / 2;
        $y = fn (float $v) => $arriba + $ph - ($v - $min) / ($max - $min) * $ph;

        $b = '';
        if ($this->ejeY) {
            $b .= $this->texto(0, 11, $this->ejeY, ['fill' => Paleta::TENUE, 'size' => 9.5]);
        }
        $b .= $this->rejilla($ticks, $izq, $pw, $y);
        $b .= $this->etiquetasX($this->etiquetas, $x, $alto - $abajo + 16, $pw);

        if ($corte !== null) {
            $xc = $x($corte);
            $b .= $this->linea($xc, $arriba, $xc, $arriba + $ph, Paleta::SUAVE, 1, '3,3');
            $ancho = self::anchoTexto($this->textoCorte, 9.5);
            $derecha = $xc + 4 + $ancho <= $izq + $pw;
            $b .= $this->texto($derecha ? $xc + 4 : $xc - 4, $arriba + 10, $this->textoCorte, ['size' => 9.5, 'fill' => Paleta::TENUE, 'anchor' => $derecha ? 'start' : 'end']);
        }

        foreach (self::tramos($sinVisible) as $tramo) {
            $b .= $this->polilinea($tramo, $x, $y, $this->colorSin, 2, '6,4');
        }
        foreach (self::tramos($con) as $tramo) {
            $b .= $this->polilinea($tramo, $x, $y, $this->colorCon, 3, null);
        }

        if ($corte !== null && $con[$corte] !== null) {
            $b .= $this->punto($x($corte), $y($con[$corte]), $this->colorCon, 5);
            $b .= $this->texto($x($corte) - 7, $y($con[$corte]) - 9, Formato::valor($con[$corte], $this->formato), ['anchor' => 'end', 'size' => 10.5, 'negrita' => true, 'fill' => Paleta::NAVY]);
        }

        $etiquetas = [];
        foreach ($finales as $f) {
            $b .= $this->punto($x($f['i']), $y($f['serie'][$f['i']]), $f['color']);
            $etiquetas[] = ['y' => $y($f['serie'][$f['i']]) + 4, 'color' => $f['color'], 'linea1' => $f['linea1'], 'linea2' => $f['linea2'], 'negrita' => $f['negrita']];
        }
        $b .= $this->etiquetasFinales($etiquetas, $izq + $pw + 10, $arriba + 6, $arriba + $ph + 2);

        return $this->documento($alto, $b);
    }
}
