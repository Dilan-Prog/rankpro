<?php

namespace App\Support\Graficas;

/**
 * Dona con huecos blancos de 2px entre segmentos, cifra al centro y leyenda a
 * la derecha ("Etiqueta" / "41 % · 9,820 · nota").
 *
 * Items: [['etiqueta', 'valor', 'color'?, 'nota'?], ...]. Valores ≤ 0 se omiten.
 */
final class Dona extends Grafica
{
    protected int $alto = 220;

    private string $formato = Formato::NUMERO;

    private function __construct(private array $items, private ?string $centroValor, private ?string $centroLabel)
    {
    }

    public static function make(array $items, ?string $centroValor = null, ?string $centroLabel = null): self
    {
        return new self(array_values($items), $centroValor, $centroLabel);
    }

    /** Formato del valor en la leyenda (numero, moneda, porcentaje). */
    public function formato(string $formato): static
    {
        $this->formato = $formato;

        return $this;
    }

    public function svg(): string
    {
        $items = [];
        foreach ($this->items as $i => $item) {
            $valor = is_array($item) && is_numeric($item['valor'] ?? null) ? (float) $item['valor'] : 0.0;
            if ($valor <= 0 || ! is_finite($valor)) {
                continue;
            }
            $items[] = [
                'etiqueta' => (string) ($item['etiqueta'] ?? ''),
                'valor' => $valor,
                'color' => (string) (($item['color'] ?? null) ?: Paleta::color($i)),
                'nota' => isset($item['nota']) && $item['nota'] !== '' ? (string) $item['nota'] : null,
            ];
        }
        $total = array_sum(array_column($items, 'valor'));
        if (! $items || $total <= 0) {
            return $this->estadoVacio();
        }

        $n = count($items);
        $fila = 34;
        $alto = max($this->alto, $n * $fila + 24);
        $radio = min(90, ($this->alto - 20) / 2);
        $interior = $radio * 0.58;
        $cx = $radio + 24;
        $cy = $alto / 2;

        $b = '';
        $a0 = -M_PI / 2;
        foreach ($items as $item) {
            $barrido = $item['valor'] / $total * 2 * M_PI;
            // Un arco de 360° no se puede dibujar (inicio = fin): se parte en dos mitades.
            $partes = $barrido >= 2 * M_PI - 1e-6 ? [M_PI, M_PI] : [$barrido];
            foreach ($partes as $parte) {
                $b .= '<path d="' . self::sector($cx, $cy, $radio, $interior, $a0, $a0 + $parte) . '" fill="' . $item['color'] . '"' . ($n > 1 ? ' stroke="#ffffff" stroke-width="2"' : '') . '/>';
                $a0 += $parte;
            }
        }

        if ($this->centroValor !== null && $this->centroValor !== '') {
            $tam = self::anchoTexto($this->centroValor, 17, true) > $interior * 2 - 8 ? 13 : 17;
            $b .= $this->texto($cx, $cy + ($this->centroLabel ? -1 : 6), $this->centroValor, ['anchor' => 'middle', 'negrita' => true, 'size' => $tam, 'fill' => Paleta::NAVY]);
        }
        if ($this->centroLabel !== null && $this->centroLabel !== '') {
            $b .= $this->texto($cx, $cy + 14, self::recortar($this->centroLabel, $interior * 2 - 6, 9), ['anchor' => 'middle', 'size' => 9, 'fill' => Paleta::TENUE]);
        }

        $lx = $cx + $radio + 30;
        $disponible = self::ANCHO - $lx - 26;
        foreach ($items as $i => $item) {
            $y = $cy - ($n * $fila) / 2 + $i * $fila + 14;
            $pct = $item['valor'] / $total * 100;
            $pctTexto = $pct > 0 && $pct < 1 ? '<1 %' : Formato::numero(round($pct)) . ' %';
            $detalle = $pctTexto . ' · ' . Formato::valor($item['valor'], $this->formato) . ($item['nota'] ? ' · ' . $item['nota'] : '');
            $b .= $this->cuadro($lx, $y - 10, 12, $item['color'])
                . $this->texto($lx + 20, $y, self::recortar($item['etiqueta'], $disponible, 11, true), ['size' => 11, 'negrita' => true, 'fill' => Paleta::NAVY])
                . $this->texto($lx + 20, $y + 14, self::recortar($detalle, $disponible, 9.5), ['size' => 9.5, 'fill' => Paleta::TENUE]);
        }

        return $this->documento($alto, $b);
    }

    private static function sector(float $cx, float $cy, float $r, float $r0, float $a0, float $a1): string
    {
        $grande = $a1 - $a0 > M_PI ? 1 : 0;
        $p = fn (float $rad, float $a) => self::n($cx + $rad * cos($a)) . ',' . self::n($cy + $rad * sin($a));

        return 'M' . $p($r, $a0)
            . 'A' . self::n($r) . ',' . self::n($r) . ' 0 ' . $grande . ' 1 ' . $p($r, $a1)
            . 'L' . $p($r0, $a1)
            . 'A' . self::n($r0) . ',' . self::n($r0) . ' 0 ' . $grande . ' 0 ' . $p($r0, $a0)
            . 'Z';
    }
}
