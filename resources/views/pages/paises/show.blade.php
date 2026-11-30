{{--
    Página de un país (/es-es, /es-es/agencia-seo...). El texto vive en
    App\Support\Paises; aquí solo está el marco. Sin LocalBusiness ni dirección:
    no hay oficina en el país. El hreflang lo emite components/seo/meta.

    Mismo marco que las landings de servicio de México (seo-organico,
    desarrollo-web…): franja de sectores, casos de éxito, guías con tarjetas del
    blog, otros servicios y barra fija en móvil. Solo cambia el contenido
    (decisión del dueño, 2026-11-29). Los casos son de México y se publican con
    su ubicación, para que nadie en España los lea como clientes españoles.

    Los bloques compartidos van entre <!--comun--> y <!--/comun-->: PaisesTest los excluye al
    comparar frases entre páginas, porque son marco y no texto propio.
--}}
@extends('layouts.app')

@php
    $urlInicio = url(\App\Support\Paises::ruta($pais['slug']));
    $urlPagina = url(\App\Support\Paises::ruta($pais['slug'], $pagina['slug']));
    $esInicio = $pagina['slug'] === '';
    $wa = 'https://wa.me/525562230266?text='.rawurlencode($pagina['mensaje']);
    // Para la medición de clics en WhatsApp (data-ubicacion, ver analytics.js).
    $ubicacion = 'pais-'.$pais['slug'].'-'.($esInicio ? 'inicio' : $pagina['slug']);
    $otras = array_filter($pais['paginas'], fn ($p) => $p['slug'] !== '' && $p['slug'] !== $pagina['slug'] && ! isset($p['padre']));
    $padre = isset($pagina['padre']) ? $pais['paginas'][$pagina['padre']] : null;
    $hijas = $esInicio ? [] : \App\Support\Paises::hijas($pais, $pagina['slug']);

    $ico = fn ($p, $s = 16) => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$s.'" height="'.$s.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$p.'</svg>';
    $icoCheck = '<circle cx="12" cy="12" r="10"></circle><path d="m9 12 2 2 4-4"></path>';
    $icoCruz = '<circle cx="12" cy="12" r="10"></circle><path d="m15 9-6 6"></path><path d="m9 9 6 6"></path>';
    $icoFlecha = '<path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path>';
    $icoCorreo = '<rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>';
    $icoTel = '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>';
    $icoWa = '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path>';

    // Icono y resumen de cada servicio del país: el icono, del servicio mexicano
    // equivalente; el resumen, de su tarjeta en el inicio del país.
    $iconosMx = [];
    foreach (\App\Support\Servicios::navegacion() as $s) {
        $iconosMx[parse_url($s['url'], PHP_URL_PATH)] = $s['icon'];
    }
    $resumenes = [];
    foreach ($pais['paginas']['']['secciones'] ?? [] as $s) {
        foreach ($s['tarjetas'] ?? [] as $t) {
            if (isset($t['ir'])) {
                $resumenes[$t['ir']] = $t['d'];
            }
        }
    }
    $iconoPagina = $iconosMx[\App\Support\Paises::equivalenteMx($pais, $pagina) ?? ''] ?? '<circle cx="12" cy="12" r="10"></circle>';
    $recientes = $articulos->reject(fn ($a) => isset($guias[$a->slug]));

    $migas = [['@type' => 'ListItem', 'position' => 1, 'name' => 'RankPro '.$pais['nombre'], 'item' => $urlInicio]];
    if ($padre) {
        $migas[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $padre['nombre'], 'item' => url(\App\Support\Paises::ruta($pais['slug'], $padre['slug']))];
    }
    if (! $esInicio) {
        $migas[] = ['@type' => 'ListItem', 'position' => count($migas) + 1, 'name' => $pagina['nombre'], 'item' => $urlPagina];
    }

    $area = ['@type' => 'Country', 'name' => $pais['nombre'], 'identifier' => $pais['codigo']];
    $grafo = [
        $esInicio
            ? ['@type' => 'WebPage', '@id' => $urlPagina.'#webpage', 'url' => $urlPagina, 'name' => \App\Support\Paises::sinMarca($pagina['h1']), 'description' => $pagina['meta_description'], 'inLanguage' => $pais['idioma'], 'about' => ['@id' => url('/#organization')]]
            : ['@type' => 'Service', '@id' => $urlPagina.'#service', 'name' => \App\Support\Paises::sinMarca($pagina['h1']), 'description' => $pagina['meta_description'], 'serviceType' => $pagina['servicio'], 'url' => $urlPagina, 'provider' => ['@id' => url('/#organization')], 'areaServed' => $area],
        [
            '@type' => 'FAQPage',
            'inLanguage' => $pais['idioma'],
            'mainEntity' => array_map(static fn (array $f): array => [
                '@type' => 'Question',
                'name' => $f['p'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['r']],
            ], $pagina['faqs']),
        ],
    ];
    if (! $esInicio) {
        $grafo[] = ['@type' => 'BreadcrumbList', 'itemListElement' => $migas];
    }
@endphp

@section('title', $pagina['meta_title'])
@section('description', $pagina['meta_description'])
@section('canonical', $urlPagina)
@section('idioma', $pais['idioma'])
@section('og_image_alt', 'RankPro, agencia de marketing digital')
@section('body_class', 'rd rd-servicio rd-landing')

@push('styles')
    @vite(['resources/css/web/pages.css', 'resources/css/web/servicios-conversion.css', 'resources/css/web/rediseno/base.css', 'resources/css/web/rediseno/servicios.css'])
@endpush

@push('scripts')
    @vite('resources/js/servicios-conversion.js')
@endpush

@push('jsonld')
    <script type="application/ld+json">
        {!! json_encode(['@context' => 'https://schema.org', '@graph' => $grafo], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('content')
    @include('components.topbar')
    @include('components.navbar')

    <main>
        <section class="cv-hero">
            <div class="container">
                @if (! $esInicio)
                    <nav class="breadcrumb" aria-label="Ruta de navegación">
                        <ol>
                            <li><a href="{{ $urlInicio }}">RankPro {{ $pais['nombre'] }}</a></li>
                            <li><span class="breadcrumb__sep" aria-hidden="true">/</span></li>
                            @if ($padre)
                                <li><a href="{{ url(\App\Support\Paises::ruta($pais['slug'], $padre['slug'])) }}">{{ $padre['nombre'] }}</a></li>
                                <li><span class="breadcrumb__sep" aria-hidden="true">/</span></li>
                            @endif
                            <li><span aria-current="page">{{ $pagina['nombre'] }}</span></li>
                        </ol>
                    </nav>
                @endif

                <div class="cv-hero__grid">
                    <div>
                        <span class="cv-badge">{!! $ico($iconoPagina, 12) !!} {{ $esInicio ? 'Agencia de marketing digital' : $pagina['servicio'] }}</span>
                        <h1 class="cv-title">{{ \App\Support\Paises::conMarca($pagina['h1']) }}</h1>
                        <p class="cv-lead">{{ $pagina['intro'] }}</p>
                        <div class="cv-actions">
                            <a data-ubicacion="{{ $ubicacion }}-hero" href="{{ $wa }}" class="cv-btn cv-btn--primary" target="_blank" rel="noopener nofollow">{{ $pagina['cta'] }} {!! $ico($icoFlecha, 17) !!}</a>
                            <a href="{{ route('contacto') }}" class="cv-btn cv-btn--ghost">Ir a contacto</a>
                        </div>
                    </div>
                    @include('components.ilustracion-servicio', ['tipo' => $pagina['ilustracion']])
                </div>
            </div>
        </section>

        <!--comun-->
            @include('pages.servicios._casos-strip')
        <!--/comun-->

        @foreach ($pagina['secciones'] as $seccion)
            @php
                // Los pasos de un proceso se pintan como en México: sección
                // oscura con pasos numerados (cv-steps).
                $ordenada = $seccion['ordenada'] ?? false;
                $fondo = $ordenada ? ' cv-section--oscura' : ($loop->even ? ' cv-section--alt' : '');
            @endphp
            <section class="cv-section{{ $fondo }}" aria-labelledby="{{ $seccion['id'] }}">
                <div class="container{{ isset($seccion['tarjetas']) ? '' : ' cv-angosto' }}">
                    <div class="cv-head">
                        <h2 id="{{ $seccion['id'] }}">{{ \App\Support\Paises::conMarca($seccion['titulo']) }}</h2>
                        @foreach ($seccion['texto'] ?? [] as $parrafo)
                            <p>{{ $parrafo }}</p>
                        @endforeach
                    </div>

                    @isset($seccion['tarjetas'])
                        @if ($ordenada)
                            <div class="cv-steps{{ count($seccion['tarjetas']) === 4 ? ' cv-steps--4' : '' }}">
                                @foreach ($seccion['tarjetas'] as $t)
                                    <div class="cv-step">
                                        <div class="cv-step__n">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                                        <div class="cv-step__t">{{ $t['t'] }}</div>
                                        <p>{{ $t['d'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <ul class="cv-cards">
                                @foreach ($seccion['tarjetas'] as $t)
                                    <li class="cv-card-soft">
                                        @isset($t['ir'])
                                            <div class="cv-card-soft__icon">{!! $ico($iconosMx[$pais['paginas'][$t['ir']]['equivale'] ?? ''] ?? $iconoPagina, 20) !!}</div>
                                        @endisset
                                        <h3>{{ $t['t'] }}</h3>
                                        <p>{{ $t['d'] }}</p>
                                        @isset($t['ir'])
                                            <p><a href="{{ url(\App\Support\Paises::ruta($pais['slug'], $t['ir'])) }}">{{ $t['enlace'] }}</a></p>
                                        @endisset
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    @endisset

                    @foreach (['lista' => $icoCheck, 'errores' => $icoCruz] as $clave => $icono)
                        @isset($seccion[$clave])
                            <ul class="cv-checklist">
                                @foreach ($seccion[$clave] as $punto)
                                    <li>{!! $ico($icono, 18) !!} <span>{{ $punto }}</span></li>
                                @endforeach
                            </ul>
                        @endisset
                    @endforeach
                </div>
            </section>
        @endforeach

        <!--comun-->
            @include('pages.servicios._casos-exito', [
                'casosTitulo' => 'Proyectos que ya hemos hecho en México',
                'casosTexto' => 'Son clientes de México: verás su ciudad en cada tarjeta. Las cifras salen de Google Search Console o de los propios clientes, siempre con su fuente, y solo damos el nombre cuando el cliente lo ha autorizado.',
            ])
        <!--/comun-->

        <!--comun-->
        @if ($guias !== [] || $recientes->isNotEmpty())
            <section class="cv-section cv-section--tight" aria-labelledby="guias">
                <div class="container">
                    <div class="cv-head">
                        <h2 id="guias">Guías para <span class="text-brand">entender</span> el servicio</h2>
                    </div>
                    @if ($guias !== [])
                        <ul class="cv-guias">
                            @foreach ($guias as $slugGuia => $textoGuia)
                                <li><a href="{{ route('blog.show', $slugGuia) }}">{{ $textoGuia }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                    @if ($recientes->isNotEmpty())
                        <div class="cv-cards">
                            @foreach ($recientes as $articulo)
                                <x-blog.tarjeta :articulo="$articulo" />
                            @endforeach
                        </div>
                    @endif
                    <p class="cv-ver-mas">
                        <a href="{{ route('blog.index') }}">Ver todas las guías del blog</a>
                    </p>
                </div>
            </section>
        @endif
        <!--/comun-->

        <section class="cv-section cv-section--alt" aria-labelledby="faq">
            <div class="container">
                <div class="cv-head">
                    <h2 id="faq">Preguntas <span class="text-brand">frecuentes</span></h2>
                </div>
                <div class="cv-faq">
                    @foreach ($pagina['faqs'] as $i => $faq)
                        <div class="cv-faq__item">
                            <button type="button" class="cv-faq__trigger" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="faq-{{ $i }}">
                                <span>{{ $faq['p'] }}</span>
                                {!! $ico('<path d="m6 9 6 6 6-6"></path>', 18) !!}
                            </button>
                            <div class="cv-faq__panel" id="faq-{{ $i }}" @if($i !== 0) hidden @endif>
                                <p>{{ $faq['r'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="cv-section cv-section--brand">
            <div class="container">
                <div class="cv-final">
                    <h2>{{ $pagina['cierre']['titulo'] }}</h2>
                    <p>{{ $pagina['cierre']['texto'] }}</p>
                    <div class="cv-actions">
                        <a data-ubicacion="{{ $ubicacion }}-cierre" href="{{ $wa }}" class="cv-btn cv-btn--white" target="_blank" rel="noopener nofollow">{{ $pagina['cta'] }} {!! $ico($icoFlecha, 17) !!}</a>
                        <a href="{{ route('agendar.mostrar') }}" class="cv-btn cv-btn--outline-light">Prefiero agendar una llamada</a>
                    </div>
                </div>
            </div>
        </section>

        <!--comun-->
        @if ($hijas)
            <section class="cv-section cv-section--tight" aria-labelledby="hijas">
                <div class="container">
                    <div class="cv-head">
                        <h2 id="hijas">Más sobre {{ \Illuminate\Support\Str::lcfirst($pagina['nombre']) }} en <span class="text-brand">{{ $pais['nombre'] }}</span></h2>
                    </div>
                    <ul class="cv-pildoras">
                        @foreach ($hijas as $slugHija => $hija)
                            <li><a class="cv-chip" href="{{ url(\App\Support\Paises::ruta($pais['slug'], $slugHija)) }}">{{ \App\Support\Paises::sinMarca($hija['h1']) }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endif
        @if (! $esInicio)
            <section class="cv-section cv-section--alt cv-section--tight" aria-labelledby="mas">
                <div class="container">
                    <div class="cv-head">
                        <h2 id="mas">Otros <span class="text-brand">servicios</span></h2>
                    </div>
                    <div class="cv-cards">
                        @foreach (array_slice($otras, 0, 3, true) as $slug => $otra)
                            <a class="cv-card-soft" href="{{ url(\App\Support\Paises::ruta($pais['slug'], $slug)) }}" style="text-decoration:none;">
                                <div class="cv-card-soft__icon">{!! $ico($iconosMx[$otra['equivale'] ?? ''] ?? $iconoPagina, 20) !!}</div>
                                <h3>{{ $otra['nombre'] }}</h3>
                                <p>{{ $resumenes[$slug] ?? '' }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
        <!--/comun-->
    </main>

    <div class="cv-bar">
        <a href="tel:+525562230266" class="cv-bar__icon" aria-label="Llamar a RankPro">{!! $ico($icoTel, 18) !!}</a>
        <a data-ubicacion="{{ $ubicacion }}-barra" href="{{ $wa }}" class="cv-bar__icon cv-bar__icon--wa" aria-label="Escribir por WhatsApp" target="_blank" rel="noopener nofollow">{!! $ico($icoWa, 18) !!}</a>
        <a data-ubicacion="{{ $ubicacion }}-barra" href="{{ $wa }}" class="cv-btn cv-btn--primary cv-bar__cta" target="_blank" rel="noopener nofollow">{{ $pagina['cta'] }} {!! $ico($icoFlecha, 16) !!}</a>
    </div>

    @include('components.footer')
@endsection
