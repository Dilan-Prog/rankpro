<?php

namespace Tests\Unit\Graficas;

use App\Support\Graficas\BarrasAgrupadas;
use App\Support\Graficas\BarrasHorizontales;
use App\Support\Graficas\Continuidad;
use App\Support\Graficas\Dona;
use App\Support\Graficas\Grafica;
use App\Support\Graficas\Tendencia;
use Dompdf\Dompdf;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Las gráficas SVG van dentro de PDFs de dompdf, cuyo motor SVG (php-svg-lib)
 * no dibuja nada si el XML es inválido. Estos tests cuidan lo que rompería en
 * silencio: XML válido, una sola raíz con xmlns y width 680, texto escapado,
 * datos vacíos sin excepción, y que dompdf realmente produzca curvas y texto.
 */
class GraficasTest extends TestCase
{
    private const MALICIOSO = 'Plan <b> & "co" \'x\'';

    /** @return array<string, array{0: \Closure(string): Grafica, 1: \Closure(): Grafica}> */
    public static function graficas(): array
    {
        $planes = ['Conservador', 'Crecimiento', 'Recomendado ★', 'Agresivo'];

        return [
            'dona' => [
                fn (string $e) => Dona::make([
                    ['etiqueta' => $e, 'valor' => 9820, 'nota' => 'teleférico & catedral'],
                    ['etiqueta' => 'Restaurantes', 'valor' => 5400],
                    ['etiqueta' => 'Hoteles', 'valor' => 4610, 'color' => '#0FA37F'],
                ], '23,890', 'búsquedas <al> mes')->titulo($e),
                fn () => Dona::make([['etiqueta' => 'x', 'valor' => 0], ['etiqueta' => 'y', 'valor' => null]]),
            ],
            'tendencia' => [
                fn (string $e) => Tendencia::make(['Nov 26', 'Dic', 'Ene 27', 'Feb'], [
                    ['nombre' => 'Real', 'valores' => [46, 46, null, null]],
                    ['nombre' => $e, 'valores' => [null, 46, 120, 185], 'punteada' => true, 'destacada' => true],
                    ['nombre' => 'Otro', 'valores' => [null, 46, 80, 100], 'punteada' => true],
                ], 'Clics/mes', 0)->titulo($e),
                fn () => Tendencia::make(['a', 'b'], [['nombre' => 'x', 'valores' => [null, null]]]),
            ],
            'agrupadas' => [
                fn (string $e) => BarrasAgrupadas::make($planes, [
                    ['nombre' => 'Inversión', 'valores' => [108000, 234000, 348000, 540000], 'color' => '#94A3B8'],
                    ['nombre' => $e, 'valores' => [49000, 112000, null, 196000], 'tono' => 'claro'],
                    ['nombre' => 'Ingresos 2028', 'valores' => [53000, 207000, 273000, 434000]],
                ], 'MXN', 'moneda')->coloresPorCategoria(['#257de0', '#f47230', '#0FA37F', '#6a4ce2'])->titulo($e),
                fn () => BarrasAgrupadas::make([], []),
            ],
            'horizontales' => [
                fn (string $e) => BarrasHorizontales::make([
                    ['etiqueta' => $e, 'valor' => 9000, 'nota' => 'al mes'],
                    ['etiqueta' => 'Recomendado', 'valor' => 29000, 'destacado' => true, 'color' => '#0FA37F'],
                ], 'moneda')->notaEje('MXN sin IVA')->titulo($e),
                fn () => BarrasHorizontales::make([['etiqueta' => 'x', 'valor' => null]]),
            ],
            'continuidad' => [
                fn (string $e) => Continuidad::make(['Dic 26', 'Jun 27', 'Dic 27', 'Jun 28', 'Dic 28'], [46, 185, 500, 690, 825], [46, 185, 500, 380, 250], $e, 'Sin continuidad', 2)->titulo($e),
                fn () => Continuidad::make([], [], []),
            ],
        ];
    }

    #[DataProvider('graficas')]
    public function test_svg_es_xml_valido_con_una_sola_raiz_de_680(\Closure $llena, \Closure $vacia): void
    {
        foreach ([$llena(self::MALICIOSO), $vacia()] as $grafica) {
            $svg = $grafica->svg();
            $this->assertXmlValido($svg);
            $this->assertSame(1, substr_count($svg, 'xmlns="http://www.w3.org/2000/svg"'));
            $this->assertSame(1, substr_count($svg, '<svg'));
            $xml = simplexml_load_string($svg);
            $this->assertSame('680', (string) $xml['width']);
            $this->assertMatchesRegularExpression('/^0 0 680 \d+$/', (string) $xml['viewBox']);
            $this->assertSame((string) $xml['height'], explode(' ', (string) $xml['viewBox'])[3]);
            $this->assertStringNotContainsString('rgba(', $svg);
            $this->assertStringNotContainsString('<style', $svg);
            $this->assertSame($svg, (string) $grafica);
            $this->assertSame('data:image/svg+xml;base64,' . base64_encode($svg), $grafica->dataUri());
        }
    }

    #[DataProvider('graficas')]
    public function test_escapa_el_texto(\Closure $llena, \Closure $vacia): void
    {
        $svg = $llena(self::MALICIOSO)->svg();
        $this->assertStringNotContainsString('<b>', $svg);
        $this->assertStringContainsString('Plan &lt;b&gt; &amp; &quot;co&quot;', $svg);
    }

    #[DataProvider('graficas')]
    public function test_datos_vacios_dibujan_el_mensaje(\Closure $llena, \Closure $vacia): void
    {
        $svg = $vacia()->mensajeVacio('Aún no hay datos')->svg();
        $this->assertXmlValido($svg);
        $this->assertStringContainsString('Aún no hay datos', $svg);
    }

    #[DataProvider('graficas')]
    public function test_dompdf_dibuja_curvas_y_texto(\Closure $llena, \Closure $vacia): void
    {
        $sinGrafica = $this->operadoresPdf('<p>x</p>');
        $conGrafica = $this->operadoresPdf('<p>x</p><img style="width:100%" src="' . $llena('Plan')->dataUri() . '">');

        // php-svg-lib falla en silencio: si el SVG no se dibujó, no aparecen curvas ni texto nuevos.
        $this->assertGreaterThan($sinGrafica['curvas'] + 2, $conGrafica['curvas'], 'dompdf no dibujó las curvas del SVG');
        $this->assertGreaterThan($sinGrafica['texto'] + 2, $conGrafica['texto'], 'dompdf no dibujó el texto del SVG');
    }

    public function test_paleta_no_cicla_y_aclara_hacia_blanco(): void
    {
        $this->assertSame('#257de0', \App\Support\Graficas\Paleta::color(0));
        $this->assertSame('#f2a600', \App\Support\Graficas\Paleta::color(4));
        $this->assertSame('#94A3B8', \App\Support\Graficas\Paleta::color(5));
        $this->assertSame('#94A3B8', \App\Support\Graficas\Paleta::color(-1));
        $this->assertSame('#ffffff', \App\Support\Graficas\Paleta::aclarar('#000000', 1));
        $this->assertSame('#808080', \App\Support\Graficas\Paleta::aclarar('#000', 0.5));
    }

    private function assertXmlValido(string $svg): void
    {
        $previo = libxml_use_internal_errors(true);
        libxml_clear_errors();
        $xml = simplexml_load_string($svg);
        $errores = libxml_get_errors();
        libxml_clear_errors();
        libxml_use_internal_errors($previo);
        $this->assertNotFalse($xml, 'SVG inválido');
        $this->assertSame([], array_map(fn ($e) => trim($e->message), $errores));
    }

    /** @return array{curvas: int, texto: int} operadores en los content streams del PDF */
    private function operadoresPdf(string $cuerpo): array
    {
        $dompdf = new Dompdf();
        $dompdf->loadHtml('<html><body style="font-family: DejaVu Sans">' . $cuerpo . '</body></html>');
        $dompdf->render();
        $pdf = $dompdf->output();

        preg_match_all('/stream\r?\n(.*?)\r?\nendstream/s', $pdf, $m);
        $contenido = '';
        // Las fuentes incrustadas no son zlib: se ignora el aviso de gzuncompress (el runner lo reporta aun con @).
        set_error_handler(fn () => true);
        try {
            foreach ($m[1] as $s) {
                $u = gzuncompress($s);
                $contenido .= $u !== false ? $u : $s;
            }
        } finally {
            restore_error_handler();
        }

        return [
            'curvas' => preg_match_all('/ c\s/', $contenido),
            'texto' => preg_match_all('/\b(Tj|TJ)\b/', $contenido),
        ];
    }
}
