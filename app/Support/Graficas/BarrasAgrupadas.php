<?php

namespace App\Support\Graficas;

/**
 * Barras verticales agrupadas por categoría (p. ej. planes) con el valor sobre
 * cada barra y leyenda de series.
 *
 * Series: [['nombre', 'valores' (por categoría; null = sin barra), 'color'?, 'tono'? => solido|claro], ...]
 * Con coloresPorCategoria() el color sale de la categoría (el color del plan) y
 * las series se distinguen por tono; una serie con 'color' propio lo conserva
 * (p. ej. la inversión en gris frente a los ingresos en el color del plan).
 */
final class BarrasAgrupadas extends Grafica
{
    protected int $alto = 240;

    /** @var array<int, string>|null */
    private ?array $coloresCategoria = null;

    private function __construct(private array $categorias, private array $series, private ?string $ejeY, private string $formato)
    {
    }

    public static function make(array $categorias, array $series, ?string $ejeY = null, string $formato = 'numero'): self
    {
        return new self(array_values(array_map('strval', $categorias)), array_values($series), $ejeY, $formato);
    }

    /** @param array<int, string> $hex un color por categoría, en el mismo orden */
    public function coloresPorCategoria(array $hex): static
    {
        $this->coloresCategoria = array_values($hex);

        return $this;
    }

    public function svg(): string
    {
        $nc = count($this->categorias);
        $series = [];
        $todos = [];
        foreach ($this->series as $j => $s) {
            if (! is_array($s)) {
                continue;
            }
            $valores = array_map(fn ($v) => $v === null ? null : max(0.0, $v), self::numeros((array) ($s['valores'] ?? []), $nc));
            $series[] = [
                'nombre' => (string) ($s['nombre'] ?? ''),
                'valores' => $valores,
                'color' => ($s['color'] ?? null) ?: null,
                'claro' => ($s['tono'] ?? 'solido') === 'claro',
                'indice' => $j,
            ];
            array_push($todos, ...array_values(array_filter($valores, fn ($v) => $v !== null)));
        }
        if ($nc === 0 || ! $series || ! $todos) {
            return $this->estadoVacio();
        }
        $ns = count($series);

        $ticks = Escala::ticks(max($todos), 5);
        $max = end($ticks);
        $alto = $this->alto;
        $hayLeyenda = $ns > 1;
        $abajo = $hayLeyenda ? 50 : 36;
        $izq = 0;
        foreach ($ticks as $t) {
            $izq = max($izq, self::anchoTexto(Formato::eje($t, $this->formato), 9));
        }
        $izq = max(34, $izq + 12);
        $pw = self::ANCHO - $izq - 6;
        $anchoGrupo = $pw / $nc;
        $relleno = min(34, $anchoGrupo * 0.24);
        $anchoBarra = ($anchoGrupo - $relleno) / $ns;

        // Montos: si alguno pasa de $100k todos van compactos ($49k junto a $108k, no $49,000).
        $compacto = $this->formato === Formato::MONEDA && max($todos) >= 100_000;
        $etiquetaValor = fn (float $v) => $compacto ? Formato::eje($v, Formato::MONEDA) : Formato::valor($v, $this->formato);

        // Etiquetas de valor: si no caben sobre la barra se achican y, como último recurso, se escalonan.
        $mayor = 0;
        foreach ($todos as $v) {
            $mayor = max($mayor, self::anchoTexto($etiquetaValor($v), 9.5, true));
        }
        $tamValor = 9.5;
        $escalonar = false;
        if ($mayor > $anchoBarra - 2) {
            $tamValor = 8.5;
            $escalonar = $mayor * 8.5 / 9.5 > $anchoBarra - 2 && $ns > 1;
        }
        $arriba = ($this->ejeY ? 26 : 16) + ($escalonar ? 12 : 0);
        $ph = $alto - $arriba - $abajo;
        $y0 = $arriba + $ph;
        $escala = fn (float $v) => $v / $max * $ph;

        $b = '';
        if ($this->ejeY) {
            $b .= $this->texto(0, 11, $this->ejeY, ['fill' => Paleta::TENUE, 'size' => 9.5]);
        }
        foreach ($ticks as $t) {
            $yt = $y0 - $escala($t);
            $b .= $this->linea($izq, $yt, $izq + $pw, $yt, $t == 0 ? Paleta::SUAVE : Paleta::REJILLA)
                . $this->texto($izq - 6, $yt + 3.5, Formato::eje($t, $this->formato), ['anchor' => 'end', 'fill' => Paleta::TENUE, 'size' => 9]);
        }

        foreach ($this->categorias as $g => $categoria) {
            $base = $this->coloresCategoria !== null ? ($this->coloresCategoria[$g] ?? Paleta::color($g)) : null;
            $colocadas = [];
            foreach ($series as $j => $s) {
                $v = $s['valores'][$g];
                if ($v === null) {
                    continue;
                }
                $color = $s['color'] ?? $base ?? Paleta::color($s['indice']);
                if ($s['claro']) {
                    $color = Paleta::aclarar($color);
                }
                $xb = $izq + $g * $anchoGrupo + $relleno / 2 + $j * $anchoBarra;
                $h = $escala($v);
                if ($h > 0) {
                    $b .= '<path d="' . self::barraV($xb + 1, $y0, max(1, $anchoBarra - 2), $h) . '" fill="' . $color . '"/>';
                }
                $texto = $etiquetaValor($v);
                $cx = $xb + $anchoBarra / 2;
                $medio = self::anchoTexto($texto, $tamValor, true) / 2;
                $yv = $y0 - $h - 5;
                $vueltas = 0;
                // Si choca con una etiqueta vecina del mismo grupo, sube por encima de ella.
                do {
                    $movida = false;
                    foreach ($colocadas as [$x1, $x2, $yo]) {
                        if ($cx - $medio < $x2 + 2 && $cx + $medio > $x1 - 2 && abs($yv - $yo) < 12) {
                            $yv = max(9, $yo - 12);
                            $movida = $yv > 9;
                        }
                    }
                } while ($movida && ++$vueltas < 10);
                $colocadas[] = [$cx - $medio, $cx + $medio, $yv];
                $b .= $this->texto($cx, $yv, $texto, ['anchor' => 'middle', 'negrita' => true, 'size' => $tamValor, 'fill' => Paleta::NAVY]);
            }
            $b .= $this->etiquetaCategoria($categoria, $izq + $g * $anchoGrupo + $anchoGrupo / 2, $y0 + 15, $anchoGrupo - 6);
        }

        if ($hayLeyenda) {
            $items = [];
            foreach ($series as $s) {
                $color = $s['color'] ?? ($this->coloresCategoria !== null ? ($this->coloresCategoria[0] ?? Paleta::color(0)) : Paleta::color($s['indice']));
                $items[] = [$s['nombre'], $s['claro'] ? Paleta::aclarar($color) : $color];
            }
            $b .= $this->leyenda($items, $alto - 6, $izq);
        }

        return $this->documento($alto, $b);
    }

    /** Nombre de la categoría bajo el grupo; si no cabe en una línea se parte en dos. */
    private function etiquetaCategoria(string $texto, float $x, float $y, float $ancho): string
    {
        $o = ['anchor' => 'middle', 'size' => 10, 'fill' => Paleta::TINTA];
        if (self::anchoTexto($texto, 10) <= $ancho || ! str_contains($texto, ' ')) {
            return $this->texto($x, $y, self::recortar($texto, $ancho, 10), $o);
        }
        $palabras = explode(' ', $texto);
        $primera = '';
        while ($palabras && self::anchoTexto(trim($primera . ' ' . $palabras[0]), 10) <= $ancho) {
            $primera = trim($primera . ' ' . array_shift($palabras));
        }
        if ($primera === '') {
            $primera = array_shift($palabras);
        }

        return $this->texto($x, $y, self::recortar($primera, $ancho, 10), $o)
            . $this->texto($x, $y + 12, self::recortar(implode(' ', $palabras), $ancho, 10), $o);
    }
}
