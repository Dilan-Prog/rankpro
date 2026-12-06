<?php

namespace App\Support\Graficas;

/**
 * Barras horizontales: etiqueta a la izquierda, barra con el extremo redondeado
 * y el valor (más una nota opcional) al final de la barra.
 *
 * Items: [['etiqueta', 'valor', 'color'?, 'nota'?, 'destacado'?], ...]
 * La altura sale del número de filas; alto() solo la aumenta.
 */
final class BarrasHorizontales extends Grafica
{
    protected int $alto = 0;

    private ?string $notaEje = null;

    private function __construct(private array $items, private string $formato)
    {
    }

    public static function make(array $items, string $formato = 'numero'): self
    {
        return new self(array_values($items), $formato);
    }

    /** Línea de nota bajo las barras (fuente, unidades: "MXN sin IVA · ★ recomendado"). */
    public function notaEje(?string $texto): static
    {
        $this->notaEje = $texto;

        return $this;
    }

    public function svg(): string
    {
        $filas = [];
        foreach ($this->items as $i => $item) {
            if (! is_array($item) || ! is_numeric($item['valor'] ?? null)) {
                continue;
            }
            $filas[] = [
                'etiqueta' => (string) ($item['etiqueta'] ?? ''),
                'valor' => max(0.0, (float) $item['valor']),
                'color' => (string) (($item['color'] ?? null) ?: Paleta::color(0)),
                'nota' => isset($item['nota']) && $item['nota'] !== '' ? (string) $item['nota'] : null,
                'destacado' => (bool) ($item['destacado'] ?? false),
            ];
        }
        if (! $filas) {
            return $this->estadoVacio();
        }

        $n = count($filas);
        $grosor = $n > 8 ? 15 : 20;
        $hueco = $n > 8 ? 8 : 12;
        $arriba = 8;
        $alto = max($this->alto, $arriba + $n * ($grosor + $hueco) - $hueco + 8 + ($this->notaEje ? 20 : 0));

        $anchoEtiqueta = 0;
        foreach ($filas as $f) {
            $anchoEtiqueta = max($anchoEtiqueta, self::anchoTexto($f['etiqueta'], 11, $f['destacado']));
        }
        $izq = min(240, max(80, $anchoEtiqueta + 14));
        $max = max(array_column($filas, 'valor')) ?: 1.0;

        // Ancho de trazo tal que valor + nota de cada fila quepan a la derecha de su barra.
        $pw = self::ANCHO - $izq - 10;
        foreach ($filas as $k => $f) {
            // Montos completos ($90,000 y $203,000), no mezclados con $203k: en
            // barras horizontales sobra ancho y un mismo formato se compara mejor.
            $filas[$k]['texto'] = $this->formato === Formato::MONEDA && abs($f['valor']) < 1_000_000
                ? '$'.number_format(round($f['valor']), 0, '.', ',')
                : Formato::valor($f['valor'], $this->formato);
            $ancho = 8 + self::anchoTexto($filas[$k]['texto'], 11, true) + ($f['nota'] ? 6 + self::anchoTexto($f['nota'], 9.5) : 0) + 4;
            if ($f['valor'] > 0) {
                $pw = min($pw, (self::ANCHO - $izq - $ancho) / ($f['valor'] / $max));
            }
        }
        $pw = max(160, $pw);

        $b = '';
        foreach ($filas as $i => $f) {
            $y = $arriba + $i * ($grosor + $hueco);
            $medio = $y + $grosor / 2 + 4;
            $w = max(2, $f['valor'] / $max * $pw);
            $b .= $this->texto($izq - 10, $medio, self::recortar($f['etiqueta'], $izq - 14, 11, $f['destacado']), ['anchor' => 'end', 'size' => 11, 'negrita' => $f['destacado'], 'fill' => $f['destacado'] ? Paleta::NAVY : Paleta::TINTA]);
            $b .= '<path d="' . self::barraH($izq, $y, $w, $grosor) . '" fill="' . $f['color'] . '"/>';
            $xv = $izq + $w + 8;
            $b .= $this->texto($xv, $medio, $f['texto'], ['size' => 11, 'negrita' => true, 'fill' => Paleta::NAVY]);
            if ($f['nota']) {
                $xn = $xv + self::anchoTexto($f['texto'], 11, true) + 6;
                $b .= $this->texto($xn, $medio, self::recortar($f['nota'], self::ANCHO - $xn - 4, 9.5), ['size' => 9.5, 'fill' => Paleta::TENUE]);
            }
        }
        $fin = $arriba + $n * ($grosor + $hueco) - $hueco;
        $b .= $this->linea($izq, $arriba - 4, $izq, $fin + 4, Paleta::SUAVE);
        if ($this->notaEje) {
            $b .= $this->texto($izq, $alto - 4, $this->notaEje, ['size' => 9.5, 'fill' => Paleta::TENUE]);
        }

        return $this->documento($alto, $b);
    }
}
