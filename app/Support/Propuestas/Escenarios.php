<?php

namespace App\Support\Propuestas;

use App\Support\Graficas\BarrasAgrupadas;
use App\Support\Graficas\BarrasHorizontales;
use App\Support\Graficas\Continuidad;
use App\Support\Graficas\Dona;
use App\Support\Graficas\Paleta;
use App\Support\Graficas\Tendencia;

/**
 * Comparativo de escenarios de una propuesta: hasta 4 planes lado a lado
 * (precio, metas a 6 y 12 meses, impacto), una matriz de conceptos, una
 * distribución del esfuerzo y la comparación «con vs. sin continuidad».
 *
 * Tres responsabilidades, separadas a propósito:
 *  - vacio(): esqueleto con la forma guardada (lo que el editor PATCHea).
 *  - normalizar(): forma estable que consume la plantilla del PDF. Todos los
 *    derivados (inversión anual, puntos medios de metas, textos «120–180»,
 *    colores, plan recomendado) se calculan aquí y no en Blade, para poder
 *    testearlos y para que el editor nunca tenga que capturarlos.
 *  - graficas(): las gráficas SVG como data URI (DomPDF no ejecuta JS). Una
 *    gráfica que falla devuelve null y se reporta: un bug de dibujo nunca debe
 *    tumbar la generación del PDF.
 *
 * La columna se guarda tal cual llega del editor (números como texto
 * incluidos), así que normalizar() es la única que interpreta tipos.
 */
class Escenarios
{
    public const MAX_PLANES = 4;

    /** El recomendado siempre sale en el verde de marca, sea cual sea su posición. */
    public const COLOR_RECOMENDADO = '#0FA37F';

    /** Los demás planes toman estos colores en orden fijo (los de Paleta::SERIES sin el verde). */
    public const COLORES_OTROS = ['#257de0', '#f47230', '#6a4ce2'];

    /**
     * Esqueleto con la forma guardada: 4 planes con su nombre de partida.
     * No se siembra en store() (una propuesta sin escenarios sale como antes);
     * el editor lo usa cuando la columna está en null.
     *
     * @return array<string, mixed>
     */
    public static function vacio(): array
    {
        $plan = fn (string $clave, string $nombre) => [
            'clave' => $clave,
            'nombre' => $nombre,
            'lema' => '',
            'destacado' => '',
            'precio_mensual' => null,
            'arranque' => null,
            'meses' => 12,
            'horas_mes' => null,
            'piezas_mes' => null,
            'meta_m6_min' => null,
            'meta_m6_max' => null,
            'meta_m12_min' => null,
            'meta_m12_max' => null,
            'impresiones_m12' => null,
            'keywords_top10' => null,
            'impacto_anio1_pct' => null,
            'impacto_anio2_pct' => null,
            'reservas_anio1' => null,
            'reservas_anio2' => null,
            'incluye' => [],
        ];

        return [
            'titulo' => 'Escenarios de inversión',
            'intro' => '',
            'moneda' => 'MXN',
            'recomendado' => 'rec',
            'base' => [
                'metrica_label' => 'Clics orgánicos al mes',
                'valor_actual' => null,
                'periodo_actual' => '',
                'etiquetas_meses' => [],
                'ingreso_anual' => null,
            ],
            'planes' => [
                $plan('cons', 'Conservador'),
                $plan('crec', 'Crecimiento'),
                $plan('rec', 'Recomendado'),
                $plan('agr', 'Agresivo'),
            ],
            'matriz' => [],
            'distribucion' => [
                'titulo' => '',
                'centro_label' => '',
                'items' => [],
            ],
            'continuidad' => [
                'titulo' => '',
                'texto' => '',
                'etiquetas' => [],
                'serie_con' => [],
                'serie_sin' => [],
                'corte_indice' => null,
                'opciones' => [],
            ],
            'supuestos' => '',
        ];
    }

    /**
     * Forma estable para la plantilla del PDF. Acepta null (propuesta sin
     * escenarios) y cualquier forma parcial: lo que falte sale vacío.
     *
     * @return array<string, mixed>
     */
    public static function normalizar(?array $guardado): array
    {
        $g = $guardado ?? [];

        $planes = self::planes($g['planes'] ?? []);
        $recomendado = self::claveRecomendada($planes, self::texto($g['recomendado'] ?? null));

        // Colores: el recomendado en verde, los demás en orden fijo. Se asignan
        // después de saber cuál es el recomendado para que mover la marca de
        // «recomendado» no deje dos planes del mismo color.
        $otros = 0;
        foreach ($planes as $i => $plan) {
            $esRecomendado = $plan['clave'] === $recomendado;
            $color = $esRecomendado
                ? self::COLOR_RECOMENDADO
                : (self::COLORES_OTROS[$otros++] ?? Paleta::color($i));

            $planes[$i]['color'] = $color;
            $planes[$i]['color_claro'] = Paleta::aclarar($color);
            $planes[$i]['recomendado'] = $esRecomendado;
        }

        $base = is_array($g['base'] ?? null) ? $g['base'] : [];

        return [
            // El esqueleto autoguardado (4 planes con nombre y sin precio) no
            // debe activar la sección: hace falta al menos un plan con precio.
            'activo' => collect($planes)->contains(fn (array $p) => $p['precio_mensual'] > 0),
            'titulo' => self::texto($g['titulo'] ?? null),
            'intro' => self::texto($g['intro'] ?? null),
            'moneda' => self::texto($g['moneda'] ?? null) ?: 'MXN',
            'supuestos' => self::texto($g['supuestos'] ?? null),
            'base' => [
                'metrica_label' => self::texto($base['metrica_label'] ?? null),
                'valor_actual' => self::numero($base['valor_actual'] ?? null),
                'periodo_actual' => self::texto($base['periodo_actual'] ?? null),
                'etiquetas_meses' => self::textos($base['etiquetas_meses'] ?? []),
                'ingreso_anual' => self::numero($base['ingreso_anual'] ?? null),
            ],
            'recomendado' => $recomendado,
            'planes' => $planes,
            'matriz' => self::matriz($g['matriz'] ?? [], array_column($planes, 'indice')),
            'distribucion' => self::distribucion($g['distribucion'] ?? null),
            'continuidad' => self::continuidad($g['continuidad'] ?? null),
        ];
    }

    /**
     * Gráficas del comparativo como data URI de SVG, cada una null si le
     * faltan datos o si su dibujo falla.
     *
     * @param  array<string, mixed>  $n  salida de normalizar()
     * @return array{tendencia: ?string, inversion: ?string, resultados: ?string, impacto: ?string, distribucion: ?string, continuidad: ?string}
     */
    public static function graficas(array $n): array
    {
        return [
            'tendencia' => self::intentar(fn () => self::graficaTendencia($n)),
            'inversion' => self::intentar(fn () => self::graficaInversion($n)),
            'resultados' => self::intentar(fn () => self::graficaResultados($n)),
            'impacto' => self::intentar(fn () => self::graficaImpacto($n)),
            'distribucion' => self::intentar(fn () => self::graficaDistribucion($n)),
            'continuidad' => self::intentar(fn () => self::graficaContinuidad($n)),
        ];
    }

    // --- normalización ---------------------------------------------------------

    /**
     * Solo cuentan los planes con nombre: una tarjeta en blanco del editor no
     * debe imprimirse ni activar la sección.
     *
     * @return array<int, array<string, mixed>>
     */
    private static function planes(mixed $planes): array
    {
        if (! is_array($planes)) {
            return [];
        }

        $resultado = [];
        $usadas = [];

        foreach (array_slice(array_values($planes), 0, self::MAX_PLANES) as $i => $p) {
            if (! is_array($p) || self::texto($p['nombre'] ?? null) === '') {
                continue;
            }

            // Clave vacía o repetida rompería la marca de «recomendado» y el
            // emparejado con la matriz: se genera una estable por posición.
            $clave = self::texto($p['clave'] ?? null);
            if ($clave === '' || in_array($clave, $usadas, true)) {
                $clave = 'plan'.($i + 1);
            }
            $usadas[] = $clave;

            $precio = self::numero($p['precio_mensual'] ?? null) ?? 0.0;
            $arranque = self::numero($p['arranque'] ?? null) ?? 0.0;
            $meses = (int) (self::numero($p['meses'] ?? null) ?? 12);
            $meses = $meses >= 1 ? min($meses, 36) : 12;

            $metaM6 = self::rango($p['meta_m6_min'] ?? null, $p['meta_m6_max'] ?? null);
            $metaM12 = self::rango($p['meta_m12_min'] ?? null, $p['meta_m12_max'] ?? null);

            $resultado[] = [
                // Posición original en el editor: la matriz guarda una celda por
                // tarjeta (también las vacías) y se empareja por este índice.
                'indice' => $i,
                'clave' => $clave,
                'nombre' => self::texto($p['nombre'] ?? null),
                'lema' => self::texto($p['lema'] ?? null),
                'destacado' => self::texto($p['destacado'] ?? null),
                'precio_mensual' => $precio,
                'arranque' => $arranque,
                'meses' => $meses,
                'horas_mes' => self::numero($p['horas_mes'] ?? null),
                'piezas_mes' => self::numero($p['piezas_mes'] ?? null),
                'inversion_anual' => $arranque + $precio * $meses,
                'meta_m6' => $metaM6,
                'meta_m12' => $metaM12,
                'meta_m6_texto' => self::textoRango($metaM6),
                'meta_m12_texto' => self::textoRango($metaM12),
                'impresiones_m12' => self::numero($p['impresiones_m12'] ?? null),
                'keywords_top10' => self::numero($p['keywords_top10'] ?? null),
                'impacto_pct' => self::par($p['impacto_anio1_pct'] ?? null, $p['impacto_anio2_pct'] ?? null),
                'reservas' => self::par($p['reservas_anio1'] ?? null, $p['reservas_anio2'] ?? null),
                'incluye' => self::textos($p['incluye'] ?? []),
            ];
        }

        return $resultado;
    }

    /**
     * La clave guardada si existe entre los planes; si no, el 3.º cuando hay
     * 4 (el diseño pone el recomendado en esa posición) y si no, el último.
     */
    private static function claveRecomendada(array $planes, string $guardada): ?string
    {
        if ($planes === []) {
            return null;
        }

        $claves = array_column($planes, 'clave');

        if ($guardada !== '' && in_array($guardada, $claves, true)) {
            return $guardada;
        }

        return count($claves) === 4 ? $claves[2] : end($claves);
    }

    /** @return array<int, array{concepto: string, valores: array<int, string>}> */
    private static function matriz(mixed $filas, array $indices): array
    {
        if (! is_array($filas)) {
            return [];
        }

        $resultado = [];

        foreach ($filas as $fila) {
            if (! is_array($fila)) {
                continue;
            }

            // Una celda por tarjeta del editor; se toman solo las de los planes
            // que sobrevivieron a la normalización, en su posición original.
            $celdas = self::textos($fila['valores'] ?? [], false);
            $valores = array_map(fn (int $i) => $celdas[$i] ?? '', $indices);
            $concepto = self::texto($fila['concepto'] ?? null);

            if ($concepto === '' && implode('', $valores) === '') {
                continue;
            }

            $resultado[] = ['concepto' => $concepto, 'valores' => $valores];
        }

        return $resultado;
    }

    /** @return array<string, mixed>|null */
    private static function distribucion(mixed $d): ?array
    {
        if (! is_array($d)) {
            return null;
        }

        $items = [];

        foreach (is_array($d['items'] ?? null) ? $d['items'] : [] as $item) {
            $valor = is_array($item) ? self::numero($item['valor'] ?? null) : null;
            $etiqueta = is_array($item) ? self::texto($item['etiqueta'] ?? null) : '';

            if ($etiqueta === '' || $valor === null) {
                continue;
            }

            // El color viaja con el item para que la leyenda HTML del PDF y
            // la dona coincidan sin que la plantilla recalcule nada.
            $items[] = [
                'etiqueta' => $etiqueta,
                'valor' => $valor,
                'nota' => self::texto($item['nota'] ?? null),
                'color' => Paleta::color(count($items)),
            ];
        }

        if ($items === []) {
            return null;
        }

        return [
            'titulo' => self::texto($d['titulo'] ?? null),
            'centro_label' => self::texto($d['centro_label'] ?? null),
            'items' => $items,
            'total' => array_sum(array_column($items, 'valor')),
        ];
    }

    /** @return array<string, mixed>|null */
    private static function continuidad(mixed $c): ?array
    {
        if (! is_array($c)) {
            return null;
        }

        $serie = fn ($valores) => array_map(
            fn ($v) => self::numero($v),
            is_array($valores) ? array_values(array_slice($valores, 0, 24)) : []
        );

        $opciones = [];
        foreach (is_array($c['opciones'] ?? null) ? $c['opciones'] : [] as $o) {
            if (! is_array($o) || self::texto($o['nombre'] ?? null) === '') {
                continue;
            }
            $opciones[] = [
                'nombre' => self::texto($o['nombre']),
                'precio_mensual' => self::numero($o['precio_mensual'] ?? null),
                'descripcion' => self::texto($o['descripcion'] ?? null),
            ];
        }

        $resultado = [
            'titulo' => self::texto($c['titulo'] ?? null),
            'texto' => self::texto($c['texto'] ?? null),
            'etiquetas' => self::textos($c['etiquetas'] ?? [], false),
            'serie_con' => $serie($c['serie_con'] ?? []),
            'serie_sin' => $serie($c['serie_sin'] ?? []),
            'corte_indice' => is_numeric($c['corte_indice'] ?? null) ? (int) $c['corte_indice'] : null,
            'opciones' => $opciones,
        ];

        $hayDatos = $resultado['titulo'] !== ''
            || $resultado['texto'] !== ''
            || $opciones !== []
            || array_filter($resultado['serie_con'], fn ($v) => $v !== null) !== []
            || array_filter($resultado['serie_sin'], fn ($v) => $v !== null) !== [];

        return $hayDatos ? $resultado : null;
    }

    // --- gráficas --------------------------------------------------------------

    /**
     * Proyección de la métrica base: la serie real es solo el punto de hoy; cada
     * plan es una línea punteada que pasa por el punto medio de su meta a 6 y
     * a 12 meses. Entre anclas se interpola geométricamente (tasa de
     * crecimiento constante), que da la curva «de interés compuesto» que
     * arranca lenta y acelera, en vez de una recta que promete de más al
     * principio.
     */
    private static function graficaTendencia(array $n): ?string
    {
        $base = $n['base'];
        $meses = $base['etiquetas_meses'];
        $actual = $base['valor_actual'];

        if ($actual === null || $meses === []) {
            return null;
        }

        $total = count($meses);
        $series = [[
            'nombre' => 'Real',
            'valores' => array_pad([$actual], $total + 1, null),
            'color' => '#0E1B2A',
            'punteada' => false,
            'destacada' => false,
        ]];

        foreach ($n['planes'] as $plan) {
            $anclas = [0 => $actual];
            if ($plan['meta_m6'] !== null) {
                $anclas[6] = self::medio($plan['meta_m6']);
            }
            if ($plan['meta_m12'] !== null) {
                $anclas[12] = self::medio($plan['meta_m12']);
            }

            if (count($anclas) < 2) {
                continue;
            }

            $series[] = [
                'nombre' => $plan['nombre'],
                'valores' => self::interpolar($anclas, $total + 1),
                'color' => $plan['color'],
                'punteada' => true,
                'destacada' => $plan['recomendado'],
            ];
        }

        if (count($series) < 2) {
            return null;
        }

        $etiquetas = array_merge([$base['periodo_actual'] !== '' ? $base['periodo_actual'] : 'Hoy'], $meses);

        return Tendencia::make($etiquetas, $series, $base['metrica_label'] ?: null, 0)->dataUri();
    }

    private static function graficaInversion(array $n): ?string
    {
        $items = [];
        foreach ($n['planes'] as $plan) {
            if ($plan['inversion_anual'] <= 0) {
                continue;
            }
            $items[] = [
                'etiqueta' => $plan['nombre'],
                'valor' => $plan['inversion_anual'],
                'color' => $plan['color'],
                'nota' => $plan['meses'].' meses',
                'destacado' => $plan['recomendado'],
            ];
        }

        return $items === [] ? null : BarrasHorizontales::make($items, 'moneda')->dataUri();
    }

    private static function graficaResultados(array $n): ?string
    {
        $planes = array_values(array_filter($n['planes'], fn ($p) => $p['meta_m6'] !== null || $p['meta_m12'] !== null));

        if ($planes === []) {
            return null;
        }

        $medio = fn (?array $rango) => $rango !== null ? self::medio($rango) : null;

        return BarrasAgrupadas::make(
            array_column($planes, 'nombre'),
            [
                ['nombre' => 'Mes 6', 'valores' => array_map(fn ($p) => $medio($p['meta_m6']), $planes), 'tono' => 'claro'],
                ['nombre' => 'Mes 12', 'valores' => array_map(fn ($p) => $medio($p['meta_m12']), $planes), 'tono' => 'solido'],
            ],
            $n['base']['metrica_label'] ?: null,
        )->coloresPorCategoria(array_column($planes, 'color'))->dataUri();
    }

    private static function graficaImpacto(array $n): ?string
    {
        $planes = array_values(array_filter($n['planes'], fn ($p) => $p['impacto_pct'] !== null));

        if ($planes === []) {
            return null;
        }

        return BarrasAgrupadas::make(
            array_column($planes, 'nombre'),
            [
                ['nombre' => 'Año 1', 'valores' => array_map(fn ($p) => $p['impacto_pct'][0], $planes), 'tono' => 'claro'],
                ['nombre' => 'Año 2', 'valores' => array_map(fn ($p) => $p['impacto_pct'][1], $planes), 'tono' => 'solido'],
            ],
            null,
            'porcentaje',
        )->coloresPorCategoria(array_column($planes, 'color'))->dataUri();
    }

    private static function graficaDistribucion(array $n): ?string
    {
        $d = $n['distribucion'];

        if ($d === null) {
            return null;
        }

        return Dona::make($d['items'], self::formatear($d['total']), $d['centro_label'] ?: null)->dataUri();
    }

    private static function graficaContinuidad(array $n): ?string
    {
        $c = $n['continuidad'];

        if ($c === null || $c['etiquetas'] === []) {
            return null;
        }

        $tieneValores = fn (array $serie) => array_filter($serie, fn ($v) => $v !== null) !== [];

        if (! $tieneValores($c['serie_con']) && ! $tieneValores($c['serie_sin'])) {
            return null;
        }

        return Continuidad::make(
            $c['etiquetas'],
            $c['serie_con'],
            $c['serie_sin'],
            'Con continuidad',
            'Sin continuidad',
            $c['corte_indice'],
        )->dataUri();
    }

    /** Ejecuta el dibujo de una gráfica; si falla lo reporta y devuelve null. */
    private static function intentar(callable $dibujar): ?string
    {
        try {
            return $dibujar();
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }

    /**
     * Valores de 0..$puntos-1 a partir de anclas [mes => valor]. Entre dos
     * anclas positivas se usa interpolación geométrica; si alguna es ≤ 0 (no
     * hay tasa de crecimiento definida) se cae a lineal. Después de la última
     * ancla la serie queda en null: no se extrapola lo que el plan no promete.
     *
     * @param  array<int, float>  $anclas
     * @return array<int, float|null>
     */
    private static function interpolar(array $anclas, int $puntos): array
    {
        ksort($anclas);
        $meses = array_keys($anclas);
        $valores = [];

        for ($m = 0; $m < $puntos; $m++) {
            $valor = null;

            for ($k = 0; $k < count($meses) - 1; $k++) {
                [$m0, $m1] = [$meses[$k], $meses[$k + 1]];

                if ($m < $m0 || $m > $m1) {
                    continue;
                }

                [$a, $b] = [$anclas[$m0], $anclas[$m1]];
                $t = ($m - $m0) / ($m1 - $m0);
                $valor = ($a > 0 && $b > 0) ? $a * ($b / $a) ** $t : $a + ($b - $a) * $t;
                break;
            }

            $valores[] = $valor !== null ? round($valor, 2) : null;
        }

        return $valores;
    }

    // --- utilidades ------------------------------------------------------------

    private static function texto(mixed $valor): string
    {
        return is_scalar($valor) ? trim((string) $valor) : '';
    }

    /**
     * @param  bool  $sinVacios  false conserva las posiciones vacías (matriz,
     *                           etiquetas de eje), donde el índice importa.
     * @return array<int, string>
     */
    private static function textos(mixed $lista, bool $sinVacios = true): array
    {
        if (! is_array($lista)) {
            return [];
        }

        $textos = array_map(fn ($v) => self::texto($v), array_values($lista));

        return $sinVacios ? array_values(array_filter($textos, fn ($t) => $t !== '')) : $textos;
    }

    /** Los inputs del editor mandan números como texto ("1,200" incluido). */
    private static function numero(mixed $valor): ?float
    {
        if (is_string($valor)) {
            $valor = str_replace([',', ' ', '$', '%'], '', $valor);
        }

        return is_numeric($valor) ? (float) $valor : null;
    }

    /** [min, max] o null; con un solo extremo capturado se usa para ambos. */
    private static function rango(mixed $min, mixed $max): ?array
    {
        $min = self::numero($min);
        $max = self::numero($max);

        if ($min === null && $max === null) {
            return null;
        }

        $min ??= $max;
        $max ??= $min;

        return $min <= $max ? [$min, $max] : [$max, $min];
    }

    /** [año1, año2] o null si ninguno está capturado. */
    private static function par(mixed $a, mixed $b): ?array
    {
        $a = self::numero($a);
        $b = self::numero($b);

        return $a === null && $b === null ? null : [$a, $b];
    }

    private static function medio(array $rango): float
    {
        return ($rango[0] + $rango[1]) / 2;
    }

    private static function textoRango(?array $rango): string
    {
        if ($rango === null) {
            return '';
        }

        return $rango[0] == $rango[1]
            ? self::formatear($rango[0])
            : self::formatear($rango[0]).'–'.self::formatear($rango[1]);
    }

    /** 1,200 / 1,250.5: miles con coma (es-MX) y decimales solo si los hay. */
    private static function formatear(float $valor): string
    {
        $decimales = floor($valor) == $valor ? 0 : 1;

        return number_format($valor, $decimales, '.', ',');
    }
}
