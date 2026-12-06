{{-- Escenarios — comparativa de hasta 4 planes SEO (entre el plan y las condiciones).
     Cada página es un bloque con su interruptor (`escenarios.*` en Visibilidad)
     y solo se imprime si tiene contenido. Las tarjetas y columnas son tablas
     porque dompdf no soporta flex/grid; los anchos se reparten entre 1–4
     planes. Toda cifra ausente se imprime como «—» para no dejar huecos. --}}
@php
    $escPlanes = array_values($escenarios['planes'] ?? []);
    $escN = count($escPlanes);
    $escMoneda = trim((string) ($escenarios['moneda'] ?? ''));
    $escBase = $escenarios['base'] ?? [];
    $escMetrica = trim((string) ($escBase['metrica_label'] ?? '')) ?: 'clics';
    $escGraf = $graficas ?? [];
    $escRecClave = $escenarios['recomendado'] ?? null;

    $escEsRec = fn (array $p) => !empty($p['recomendado']) || ($escRecClave !== null && ($p['clave'] ?? null) === $escRecClave);
    $escDinero = fn ($v) => is_numeric($v) ? '$' . number_format((float) $v, 0, '.', ',') : '—';
    $escNum = fn ($v) => is_numeric($v) ? number_format((float) $v, 0, '.', ',') : '—';
    $escPct = function ($v) {
        if (!is_numeric($v)) {
            return '—';
        }
        $txt = rtrim(rtrim(number_format(abs((float) $v), 1, '.', ','), '0'), '.');

        return ((float) $v >= 0 ? '+' : '−') . $txt . '%';
    };
    // Meta de un mes: el texto del editor manda; si no hay, se arma con el
    // rango numérico y la métrica base («120–180 clics/mes»).
    $escMeta = function (array $p, string $mes) use ($escNum, $escMetrica) {
        $texto = trim((string) ($p["meta_{$mes}_texto"] ?? ''));
        if ($texto !== '') {
            return $texto;
        }
        $rango = $p["meta_{$mes}"] ?? null;
        if (!is_array($rango) || !is_numeric($rango[0] ?? null)) {
            return '—';
        }
        $sufijo = str_contains(mb_strtolower($escMetrica), '/mes') ? $escMetrica : $escMetrica . '/mes';
        $max = $rango[1] ?? null;

        return $escNum($rango[0]) . (is_numeric($max) && (float) $max !== (float) $rango[0] ? '–' . $escNum($max) : '') . ' ' . $sufijo;
    };
    $escTxt = fn ($v) => (is_scalar($v) && trim((string) $v) !== '') ? (string) $v : '—';
    $escColor = fn ($c, $def = '#0E1B2A') => (is_string($c) && preg_match('/^#[0-9a-fA-F]{3,8}$/', $c)) ? $c : $def;

    // Anchos: tarjetas iguales separadas por columnas de 2%.
    $escAnchoCard = $escN > 0 ? (100 - 2 * ($escN - 1)) / $escN : 100;
    $escAnchoCol = $escN > 0 ? 72 / $escN : 72;
@endphp

@if ($escN > 0)

{{-- ── Página: los planes ─────────────────────────────────────────────── --}}
@if ($visible('escenarios.planes'))
<div class="sec">
    <div class="sec-titulo">{{ trim((string) ($escenarios['titulo'] ?? '')) ?: 'Escenarios de inversión' }}</div>
    <div class="esc-kicker">Compara los planes y elige el ritmo de crecimiento que necesita tu negocio.</div>

    <table class="w esc-cards" style="margin-top: 16px;">
        {{-- Fila de cintas: solo el recomendado la lleva, así su tarjeta
             arranca más arriba que el resto y se ve «elevada». --}}
        <tr>
            @foreach ($escPlanes as $i => $p)
                @if ($i > 0)<td class="esc-gap"></td>@endif
                <td style="width: {{ $escAnchoCard }}%;" class="esc-cinta-cel">
                    @if ($escEsRec($p))
                        <div class="esc-cinta">★ RECOMENDADO</div>
                    @endif
                </td>
            @endforeach
        </tr>
        <tr>
            @foreach ($escPlanes as $i => $p)
                @php
                    $rec = $escEsRec($p);
                    $color = $escColor($p['color'] ?? null, $rec ? '#0FA37F' : '#0E1B2A');
                    $claro = $escColor($p['color_claro'] ?? null, '#F4F6F8');
                    $incluye = array_values(array_filter($p['incluye'] ?? [], fn ($x) => trim((string) $x) !== ''));
                    $extra = max(0, count($incluye) - 6);
                    $arranque = (float) ($p['arranque'] ?? 0);
                @endphp
                @if ($i > 0)<td class="esc-gap"></td>@endif
                <td style="width: {{ $escAnchoCard }}%; border-top-color: {{ $color }};" @class(['esc-card', 'esc-card-rec' => $rec])>
                    <div class="esc-nombre" style="color: {{ $color }};">{{ $p['nombre'] ?? '—' }}</div>
                    @if (trim((string) ($p['lema'] ?? '')) !== '')
                        <div class="esc-lema">{{ $p['lema'] }}</div>
                    @endif

                    <div class="esc-precio">{{ $escDinero($p['precio_mensual'] ?? null) }}</div>
                    <div class="esc-sub">
                        al mes{{ $escMoneda !== '' ? ' · ' . $escMoneda : '' }}@if (!empty($p['meses'])) · {{ (int) $p['meses'] }} meses @endif
                    </div>
                    @if ($arranque > 0)
                        <div class="esc-linea">Arranque <b>{{ $escDinero($arranque) }}</b></div>
                    @endif
                    <div class="esc-linea">Inversión anual <b>{{ $escDinero($p['inversion_anual'] ?? null) }}</b></div>

                    <div class="esc-meta" style="background: {{ $claro }};">
                        <div class="esc-meta-lbl">Meta al mes 12</div>
                        <div class="esc-meta-val">{{ $escMeta($p, 'm12') }}</div>
                        @if (trim((string) ($p['meta_m12_texto'] ?? '')) !== '' && $escMetrica !== '')<div class="esc-meta-lbl">{{ $escMetrica }}</div>@endif
                    </div>

                    @if (!empty($p['horas_mes']) || !empty($p['piezas_mes']))
                        <div class="esc-ritmo">
                            @if (!empty($p['horas_mes'])){{ $p['horas_mes'] }} h/mes @endif
                            @if (!empty($p['horas_mes']) && !empty($p['piezas_mes'])) · @endif
                            @if (!empty($p['piezas_mes'])){{ $p['piezas_mes'] }} piezas/mes @endif
                        </div>
                    @endif

                    @if (!empty($incluye))
                        <div class="esc-incluye-tit">Incluye</div>
                        @foreach (array_slice($incluye, 0, 6) as $item)
                            <table class="w esc-item"><tr>
                                <td class="esc-check" style="color: {{ $color }};">✓</td>
                                <td>{{ $item }}</td>
                            </tr></table>
                        @endforeach
                        @if ($extra > 0)
                            <div class="esc-mas">y {{ $extra }} {{ $extra === 1 ? 'punto' : 'puntos' }} más</div>
                        @endif
                    @endif

                    @if (trim((string) ($p['destacado'] ?? '')) !== '')
                        <div class="esc-destacado" style="border-left-color: {{ $color }};">{{ $p['destacado'] }}</div>
                    @endif
                </td>
            @endforeach
        </tr>
    </table>

    @if (trim((string) ($escenarios['intro'] ?? '')) !== '')
        <div class="sec-intro" style="padding-top: 16px;">{{ $escenarios['intro'] }}</div>
    @endif
</div>
@endif

{{-- La dona de distribución (la demanda del mercado) va en la página de
     impacto, que tiene espacio de sobra; sin esa página pasa a la de la matriz
     y, si tampoco se imprime, a resultados. Sola en la matriz caía en una hoja casi vacía.
     Se arma una sola vez en un búfer para no duplicar el marcado. --}}
@php
    $escMatriz = array_values($escenarios['matriz'] ?? []);
    $escDistrib = $escenarios['distribucion'] ?? null;
    $escPaginaMatriz = $visible('escenarios.matriz') && (!empty($escMatriz) || !empty($escGraf['inversion']));
    $escPaginaImpacto = $visible('escenarios.impacto') && collect($escPlanes)->contains(fn ($p) => is_array($p['impacto_pct'] ?? null));
    $escDistPagina = null;
    if ($visible('escenarios.graficas') && is_array($escDistrib) && (!empty($escGraf['distribucion']) || !empty($escDistrib['items']))) {
        $escDistPagina = $escPaginaImpacto ? 'impacto' : ($escPaginaMatriz ? 'matriz' : 'resultados');
    }
    ob_start();
@endphp
@if ($escDistPagina !== null)
    {{-- Una sola fila de tabla = bloque indivisible: si no cabe, título y dona
         pasan juntos a la hoja siguiente (un div con page-break-inside:avoid
         en dompdf es menos predecible). La dona ya trae su leyenda con
         valores; la tabla de partidas solo sale como respaldo sin gráfica. --}}
    <table class="w"><tr><td>
        <div class="sec-heading">{{ trim((string) ($escDistrib['titulo'] ?? '')) ?: 'Distribución de la inversión' }}</div>
        @if (!empty($escGraf['distribucion']))
            <img src="{{ $escGraf['distribucion'] }}" style="width: 100%;">
        @elseif (!empty($escDistrib['items']))
            <table class="w esc-dist">
                @foreach ($escDistrib['items'] as $item)
                    <tr>
                        <td class="esc-dist-k">{{ $item['etiqueta'] ?? '' }}
                            @if (trim((string) ($item['nota'] ?? '')) !== '')<div class="esc-dist-nota">{{ $item['nota'] }}</div>@endif
                        </td>
                        <td class="esc-dist-v">{{ is_numeric($item['valor'] ?? null) ? $escNum($item['valor']) : $escTxt($item['valor'] ?? null) }}</td>
                    </tr>
                @endforeach
                @if (isset($escDistrib['total']) && $escDistrib['total'] !== null && $escDistrib['total'] !== '')
                    <tr><td class="esc-dist-k esc-dist-total">Total</td>
                        <td class="esc-dist-v esc-dist-total">{{ is_numeric($escDistrib['total']) ? $escNum($escDistrib['total']) : $escDistrib['total'] }}</td></tr>
                @endif
            </table>
        @endif
    </td></tr></table>
@endif
@php $escDistHtml = ob_get_clean(); @endphp

{{-- ── Página: qué cambia entre planes ─────────────────────────────────── --}}
@if ($escPaginaMatriz)
<div class="sec">
    <div class="sec-titulo">Qué cambia entre planes</div>

    @if (!empty($escMatriz))
        <table class="esc-matriz" style="margin-top: 14px;">
            <thead><tr>
                <td style="width: 28%;" class="esc-mz-concepto-h">CONCEPTO</td>
                @foreach ($escPlanes as $p)
                    @php $rec = $escEsRec($p); @endphp
                    <td style="width: {{ $escAnchoCol }}%; background: {{ $escColor($p['color'] ?? null) }};" @class(['esc-mz-plan-h', 'esc-mz-rec-h' => $rec])>
                        {{ mb_strtoupper($p['nombre'] ?? '—') }}
                        @if ($rec)<div class="esc-mz-tag">★ RECOMENDADO</div>@endif
                    </td>
                @endforeach
            </tr></thead>
            <tbody>
                @foreach ($escMatriz as $f => $fila)
                    <tr @class(['esc-zebra' => $f % 2 === 1])>
                        <td class="esc-mz-concepto">{{ $fila['concepto'] ?? '' }}</td>
                        @foreach ($escPlanes as $i => $p)
                            <td @class(['esc-mz-rec' => $escEsRec($p)])>{{ $escTxt(($fila['valores'] ?? [])[$i] ?? null) }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if (!empty($escGraf['inversion']))
        <table class="w esc-bloque"><tr><td>
            <div class="sec-heading">Inversión por plan</div>
            <img src="{{ $escGraf['inversion'] }}" style="width: 100%;">
        </td></tr></table>
    @endif

    @if ($escDistPagina === 'matriz')
        {!! $escDistHtml !!}
    @endif
</div>
@endif

{{-- ── Página: resultados esperados ────────────────────────────────────── --}}
@php
    $escHayImpacto = collect($escPlanes)->contains(fn ($p) => is_array($p['impacto_pct'] ?? null));
    $escPaginaImpacto = $visible('escenarios.impacto') && $escHayImpacto;
@endphp
@if ($visible('escenarios.graficas'))
<div class="sec">
    <div class="sec-titulo">Resultados esperados</div>
    @if (is_numeric($escBase['valor_actual'] ?? null))
        <div class="sec-intro">
            Punto de partida: <b>{{ $escNum($escBase['valor_actual']) }} {{ $escMetrica }}</b>@if (trim((string) ($escBase['periodo_actual'] ?? '')) !== '') ({{ $escBase['periodo_actual'] }})@endif.
            Así evolucionaría con cada plan.
        </div>
    @endif

    @if (!empty($escGraf['tendencia']))
        <table class="w esc-bloque"><tr><td style="padding-top: 8px;">
            <img src="{{ $escGraf['tendencia'] }}" style="width: 100%;">
        </td></tr></table>
    @endif
    {{-- Al 88%: con la tendencia a ancho completo, así cabe la tabla de metas en la misma hoja. --}}
    @if (!empty($escGraf['resultados']))
        <table class="w esc-bloque"><tr><td style="padding-top: 6px; text-align: center;">
            <img src="{{ $escGraf['resultados'] }}" style="width: 88%;">
        </td></tr></table>
    @endif

    <table class="w esc-bloque"><tr><td>
        <div class="sec-heading" style="padding-top: 12px;">Metas por plan</div>
        <table class="esc-matriz">
            <thead><tr>
                <td style="width: 24%;" class="esc-mz-concepto-h">PLAN</td>
                <td style="width: 21%;" class="esc-mz-concepto-h">META MES 6</td>
                <td style="width: 21%;" class="esc-mz-concepto-h">META MES 12</td>
                <td style="width: 17%;" class="esc-mz-concepto-h">IMPRESIONES MES 12</td>
                <td style="width: 17%;" class="esc-mz-concepto-h">KEYWORDS TOP 10</td>
            </tr></thead>
            <tbody>
                @foreach ($escPlanes as $f => $p)
                    @php $rec = $escEsRec($p); @endphp
                    <tr @class(['esc-zebra' => $f % 2 === 1 && !$rec, 'esc-fila-rec' => $rec])>
                        <td class="esc-mz-concepto">
                            <span class="esc-punto" style="background: {{ $escColor($p['color'] ?? null) }};">&nbsp;&nbsp;</span>
                            {{ $p['nombre'] ?? '—' }}
                        </td>
                        <td>{{ $escMeta($p, 'm6') }}</td>
                        <td>{{ $escMeta($p, 'm12') }}</td>
                        <td class="num">{{ $escNum($p['impresiones_m12'] ?? null) }}</td>
                        <td class="num">{{ $escNum($p['keywords_top10'] ?? null) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </td></tr></table>

    @if ($escDistPagina === 'resultados')
        {!! $escDistHtml !!}
    @endif

    {{-- Sin página de impacto los supuestos se quedan aquí: toda proyección los necesita. --}}
    @if (!$escPaginaImpacto && trim((string) ($escenarios['supuestos'] ?? '')) !== '')
        <div class="esc-supuestos"><b>Supuestos:</b> {{ $escenarios['supuestos'] }}</div>
    @endif
</div>
@endif

{{-- ── Página: impacto por plan ────────────────────────────────────────── --}}
@if ($escPaginaImpacto)
@php $escHayReservas = collect($escPlanes)->contains(fn ($p) => is_array($p['reservas'] ?? null)); @endphp
<div class="sec">
    <div class="sec-titulo">Impacto por plan</div>
    <div class="sec-intro">Lo que cada plan puede aportar al negocio en los dos primeros años, sobre la base actual.</div>

    @if (!empty($escGraf['impacto']))
        <table class="w esc-bloque"><tr><td style="padding-top: 12px;">
            <img src="{{ $escGraf['impacto'] }}" style="width: 100%;">
        </td></tr></table>
    @endif

    <table class="w esc-bloque"><tr><td>
        <table class="esc-matriz" style="margin-top: 14px;">
            <thead><tr>
                <td style="width: {{ $escHayReservas ? 28 : 40 }}%;" class="esc-mz-concepto-h">PLAN</td>
                <td style="width: {{ $escHayReservas ? 18 : 30 }}%;" class="esc-mz-concepto-h">IMPACTO AÑO 1</td>
                <td style="width: {{ $escHayReservas ? 18 : 30 }}%;" class="esc-mz-concepto-h">IMPACTO AÑO 2</td>
                @if ($escHayReservas)
                    <td style="width: 18%;" class="esc-mz-concepto-h">RESERVAS AÑO 1</td>
                    <td style="width: 18%;" class="esc-mz-concepto-h">RESERVAS AÑO 2</td>
                @endif
            </tr></thead>
            <tbody>
                @foreach ($escPlanes as $f => $p)
                    @php
                        $rec = $escEsRec($p);
                        $imp = is_array($p['impacto_pct'] ?? null) ? $p['impacto_pct'] : [null, null];
                        $res = is_array($p['reservas'] ?? null) ? $p['reservas'] : [null, null];
                    @endphp
                    <tr @class(['esc-zebra' => $f % 2 === 1 && !$rec, 'esc-fila-rec' => $rec])>
                        <td class="esc-mz-concepto">
                            <span class="esc-punto" style="background: {{ $escColor($p['color'] ?? null) }};">&nbsp;&nbsp;</span>
                            {{ $p['nombre'] ?? '—' }}
                        </td>
                        <td class="num">{{ $escPct($imp[0] ?? null) }}</td>
                        <td class="num">{{ $escPct($imp[1] ?? null) }}</td>
                        @if ($escHayReservas)
                            <td class="num">{{ $escNum($res[0] ?? null) }}</td>
                            <td class="num">{{ $escNum($res[1] ?? null) }}</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </td></tr></table>

    @if ($escDistPagina === 'impacto')
        {!! $escDistHtml !!}
    @endif

    @if (trim((string) ($escenarios['supuestos'] ?? '')) !== '')
        <div class="esc-supuestos"><b>Supuestos:</b> {{ $escenarios['supuestos'] }}</div>
    @endif
</div>
@endif

@endif {{-- $escN > 0 --}}

{{-- ── Página: continuidad (no depende de que haya planes) ─────────────── --}}
@php
    $escCont = $escenarios['continuidad'] ?? null;
    $escOpciones = is_array($escCont)
        ? array_values(array_filter($escCont['opciones'] ?? [], fn ($o) => trim((string) ($o['nombre'] ?? '')) !== ''))
        : [];
@endphp
@if (is_array($escCont) && $visible('escenarios.continuidad'))
<div class="sec">
    <div class="sec-titulo">{{ trim((string) ($escCont['titulo'] ?? '')) ?: 'Después del primer año' }}</div>
    @if (trim((string) ($escCont['texto'] ?? '')) !== '')
        <div class="sec-intro">{{ $escCont['texto'] }}</div>
    @endif

    @if (!empty($escGraf['continuidad']))
        <table class="w esc-bloque"><tr><td style="padding-top: 12px;">
            <img src="{{ $escGraf['continuidad'] }}" style="width: 100%;">
        </td></tr></table>
    @endif

    @if (!empty($escOpciones))
        @php
            $escOpciones = array_slice($escOpciones, 0, 3);
            $escAnchoOp = (100 - 2 * (count($escOpciones) - 1)) / count($escOpciones);
        @endphp
        <table class="w esc-bloque"><tr><td>
            <div class="sec-heading">Opciones para continuar</div>
            <table class="w esc-cards">
                <tr>
                    @foreach ($escOpciones as $i => $o)
                        @if ($i > 0)<td class="esc-gap"></td>@endif
                        <td style="width: {{ $escAnchoOp }}%;" class="esc-op">
                            <div class="esc-op-nombre">{{ $o['nombre'] }}</div>
                            @if (is_numeric($o['precio_mensual'] ?? null))
                                <div class="esc-op-precio">{{ $escDinero($o['precio_mensual']) }} <span class="esc-precio-mes">/ mes</span></div>
                            @endif
                            @if (trim((string) ($o['descripcion'] ?? '')) !== '')
                                <div class="esc-op-desc">{{ $o['descripcion'] }}</div>
                            @endif
                        </td>
                    @endforeach
                </tr>
            </table>
        </td></tr></table>
    @endif
</div>
@endif
