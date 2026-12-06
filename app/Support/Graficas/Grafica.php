<?php

namespace App\Support\Graficas;

use Stringable;

/**
 * Base de las gráficas SVG del servidor: se incrustan en los PDF de dompdf como
 * <img src="data:image/svg+xml;base64,..."> y también se ven en el navegador.
 *
 * Reglas que vienen de php-svg-lib (el motor SVG de dompdf), que con un XML
 * inválido no avisa: simplemente no dibuja nada.
 *  - Una sola raíz <svg> con xmlns, width, height y viewBox, cada atributo una vez.
 *  - Todo texto escapado (ENT_XML1); nada de <style>, clases, filtros, markers,
 *    foreignObject, rgba() ni <tspan>/dy: la transparencia va con fill-opacity.
 *  - Fuente: php-svg-lib pasa font-family tal cual a Cpdf::selectFont(), que
 *    solo entiende la ruta de un archivo de métricas; con un nombre ("DejaVu
 *    Sans") falla en silencio y el texto hereda la última fuente que usó el
 *    HTML (si fue un <h3>, todo sale en negrita). Por eso cada <text> lleva
 *    font-family="DejaVu Sans, …" para el navegador y además
 *    style="font-family:<ruta de DejaVuSans de dompdf>": el navegador descarta
 *    esa declaración (una ruta no es un nombre CSS válido) y php-svg-lib la usa.
 *    La ruta es la misma clave con la que dompdf registra la fuente, así no se
 *    incrusta dos veces. Sin dompdf instalado se omite el style.
 *  - Guiones con comas ("6,4"): php-svg-lib separa stroke-dasharray por comas.
 */
abstract class Grafica implements Stringable
{
    public const ANCHO = 680;

    protected const FUENTE = 'DejaVu Sans, Arial, sans-serif';

    protected string $titulo = '';

    protected int $alto = 240;

    protected string $mensajeVacio = 'Sin datos para mostrar';

    public function titulo(string $t): static
    {
        $this->titulo = $t;

        return $this;
    }

    public function alto(int $px): static
    {
        $this->alto = max(60, $px);

        return $this;
    }

    /** Texto que se dibuja cuando no hay datos que graficar. */
    public function mensajeVacio(string $mensaje): static
    {
        $this->mensajeVacio = $mensaje;

        return $this;
    }

    abstract public function svg(): string;

    public function dataUri(): string
    {
        return 'data:image/svg+xml;base64,' . base64_encode($this->svg());
    }

    public function __toString(): string
    {
        return $this->svg();
    }

    // ---------------------------------------------------------------- piezas

    protected function documento(float $alto, string $cuerpo): string
    {
        $h = self::n(ceil($alto));
        $titulo = self::esc($this->titulo !== '' ? $this->titulo : 'Gráfica');

        return '<svg xmlns="http://www.w3.org/2000/svg" width="' . self::ANCHO . '" height="' . $h . '"'
            . ' viewBox="0 0 ' . self::ANCHO . ' ' . $h . '" role="img" aria-label="' . $titulo . '">'
            . '<title>' . $titulo . '</title>'
            . $cuerpo
            . '</svg>';
    }

    /** Estado vacío: marco punteado con el mensaje, para que el PDF no quede con un hueco. */
    protected function estadoVacio(): string
    {
        $alto = min(max(60, $this->alto), 120);
        $cuerpo = '<rect x="1" y="1" width="' . (self::ANCHO - 2) . '" height="' . self::n($alto - 2) . '" rx="6"'
            . ' fill="#F8FAFC" stroke="' . Paleta::REJILLA . '" stroke-width="1" stroke-dasharray="4,3"/>'
            . $this->texto(self::ANCHO / 2, $alto / 2 + 4, $this->mensajeVacio, ['anchor' => 'middle', 'fill' => Paleta::TENUE, 'size' => 11]);

        return $this->documento($alto, $cuerpo);
    }

    /**
     * @param array{size?: float, fill?: string, negrita?: bool, anchor?: string} $o
     */
    protected function texto(float $x, float $y, string $s, array $o = []): string
    {
        $anchor = $o['anchor'] ?? 'start';

        return '<text x="' . self::n($x) . '" y="' . self::n($y) . '"'
            . ' font-family="' . self::FUENTE . '"' . self::estiloFuentePdf($o['negrita'] ?? false)
            . ' font-size="' . self::n($o['size'] ?? 11) . '"'
            . ' font-weight="' . (($o['negrita'] ?? false) ? '700' : '400') . '"'
            . ' fill="' . ($o['fill'] ?? Paleta::TINTA) . '"'
            . ($anchor !== 'start' ? ' text-anchor="' . $anchor . '"' : '')
            . '>' . self::esc($s) . '</text>';
    }

    protected function linea(float $x1, float $y1, float $x2, float $y2, string $color, float $grosor = 1, ?string $guiones = null): string
    {
        return '<line x1="' . self::n($x1) . '" y1="' . self::n($y1) . '" x2="' . self::n($x2) . '" y2="' . self::n($y2) . '"'
            . ' stroke="' . $color . '" stroke-width="' . self::n($grosor) . '"'
            . ($guiones ? ' stroke-dasharray="' . $guiones . '"' : '') . '/>';
    }

    protected function cuadro(float $x, float $y, float $lado, string $color): string
    {
        return '<rect x="' . self::n($x) . '" y="' . self::n($y) . '" width="' . self::n($lado) . '" height="' . self::n($lado) . '" rx="2" fill="' . $color . '"/>';
    }

    protected function punto(float $cx, float $cy, string $color, float $r = 4.5): string
    {
        return '<circle cx="' . self::n($cx) . '" cy="' . self::n($cy) . '" r="' . self::n($r) . '" fill="' . $color . '" stroke="#ffffff" stroke-width="2"/>';
    }

    /**
     * Leyenda en una fila. Cada item: [etiqueta, color, tipo] con tipo
     * 'cuadro' (default), 'linea' o 'punteada'. Si no cabe, pasa a una segunda fila.
     *
     * @param array<int, array{0: string, 1: string, 2?: string}> $items
     */
    protected function leyenda(array $items, float $y, float $x0 = 0): string
    {
        $x = $x0;
        $salida = '';
        foreach ($items as $item) {
            [$etiqueta, $color] = $item;
            $tipo = $item[2] ?? 'cuadro';
            $muestra = $tipo === 'cuadro' ? 10 : 24;
            $ancho = $muestra + 5 + self::anchoTexto($etiqueta, 10) + 16;
            if ($x > $x0 && $x + $ancho > self::ANCHO) {
                $x = $x0;
                $y += 15;
            }
            $salida .= match ($tipo) {
                'linea' => $this->linea($x, $y - 4, $x + $muestra, $y - 4, $color, 3),
                'punteada' => $this->linea($x, $y - 4, $x + $muestra, $y - 4, $color, 2, '6,4'),
                default => $this->cuadro($x, $y - 9, 10, $color),
            };
            $salida .= $this->texto($x + $muestra + 5, $y, $etiqueta, ['size' => 10, 'fill' => Paleta::TINTA]);
            $x += $ancho;
        }

        return $salida;
    }

    /**
     * Barra horizontal anclada a la izquierda con el extremo de datos redondeado.
     * Las esquinas son Béziers cúbicas (C) y no cuadráticas (Q): Cpdf traduce Q
     * al operador "v", que solo aproxima la curva.
     */
    protected static function barraH(float $x, float $y, float $w, float $h, float $r = 4): string
    {
        if ($w <= 0 || $h <= 0) {
            return '';
        }
        $r = min($r, $w, $h / 2);
        $k = $r * 0.448; // 1 - 0.552: distancia del punto de control a la esquina en un cuarto de círculo
        $xf = $x + $w;

        return 'M' . self::n($x) . ',' . self::n($y) . 'H' . self::n($xf - $r)
            . 'C' . self::n($xf - $k) . ',' . self::n($y) . ' ' . self::n($xf) . ',' . self::n($y + $k) . ' ' . self::n($xf) . ',' . self::n($y + $r)
            . 'V' . self::n($y + $h - $r)
            . 'C' . self::n($xf) . ',' . self::n($y + $h - $k) . ' ' . self::n($xf - $k) . ',' . self::n($y + $h) . ' ' . self::n($xf - $r) . ',' . self::n($y + $h)
            . 'H' . self::n($x) . 'Z';
    }

    /** Barra vertical anclada a la base $y0 con la parte superior redondeada. */
    protected static function barraV(float $x, float $y0, float $w, float $h, float $r = 4): string
    {
        if ($w <= 0 || $h <= 0) {
            return '';
        }
        $r = min($r, $h, $w / 2);
        $k = $r * 0.448;
        $y = $y0 - $h;
        $xf = $x + $w;

        return 'M' . self::n($x) . ',' . self::n($y0) . 'V' . self::n($y + $r)
            . 'C' . self::n($x) . ',' . self::n($y + $k) . ' ' . self::n($x + $k) . ',' . self::n($y) . ' ' . self::n($x + $r) . ',' . self::n($y)
            . 'H' . self::n($xf - $r)
            . 'C' . self::n($xf - $k) . ',' . self::n($y) . ' ' . self::n($xf) . ',' . self::n($y + $k) . ' ' . self::n($xf) . ',' . self::n($y + $r)
            . 'V' . self::n($y0) . 'Z';
    }

    /** style="font-family:<ruta>" para php-svg-lib (ver docblock de la clase); '' si no hay dompdf. */
    private static function estiloFuentePdf(bool $negrita): string
    {
        static $base = false;
        if ($base === false) {
            $base = null;
            if (class_exists(\Dompdf\Options::class)) {
                // Igual que Dompdf\Options: rootDir = realpath(src/../) y fuentes en /lib/fonts.
                $raiz = realpath(dirname((string) (new \ReflectionClass(\Dompdf\Options::class))->getFileName()) . '/../');
                if ($raiz && is_file($raiz . '/lib/fonts/DejaVuSans.ufm') && is_file($raiz . '/lib/fonts/DejaVuSans-Bold.ufm')) {
                    $base = $raiz . '/lib/fonts/DejaVuSans';
                }
            }
        }

        return $base === null ? '' : ' style="font-family:' . self::esc($base . ($negrita ? '-Bold' : '')) . '"';
    }

    // ------------------------------------------------------------- utilidades

    public static function esc(string $s): string
    {
        // Quita caracteres de control que invalidan el XML (php-svg-lib no dibujaría nada).
        $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $s) ?? '';

        return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /** Número para coordenadas: máx. 2 decimales, sin notación científica. */
    protected static function n(float $v): string
    {
        if (! is_finite($v)) {
            return '0';
        }
        $t = number_format($v, 2, '.', '');
        $t = rtrim(rtrim($t, '0'), '.');

        return $t === '-0' || $t === '' ? '0' : $t;
    }

    /**
     * Ancho estimado del texto en DejaVu Sans (≈0.6 em por carácter; algo más en
     * negrita). Sirve para reservar márgenes y recortar, no para alinear: la
     * alineación fina la hace text-anchor.
     */
    protected static function anchoTexto(string $s, float $size, bool $negrita = false): float
    {
        return mb_strlen($s) * $size * ($negrita ? 0.68 : 0.6);
    }

    /** Recorta con "…" para que el texto quepa en $max px. */
    protected static function recortar(string $s, float $max, float $size, bool $negrita = false): string
    {
        if (self::anchoTexto($s, $size, $negrita) <= $max) {
            return $s;
        }
        $caben = max(1, (int) floor($max / ($size * ($negrita ? 0.68 : 0.6))) - 1);

        return rtrim(mb_substr($s, 0, $caben)) . '…';
    }

    /**
     * @return array<int, float|null> valores numéricos o null, reindexados
     */
    protected static function numeros(array $valores, int $largo): array
    {
        $salida = [];
        $valores = array_values($valores);
        for ($i = 0; $i < $largo; $i++) {
            $v = $valores[$i] ?? null;
            $salida[] = is_numeric($v) && is_finite((float) $v) ? (float) $v : null;
        }

        return $salida;
    }
}
