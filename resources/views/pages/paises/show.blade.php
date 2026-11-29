{{--
    Página de un país (/es-es, /es-es/agencia-seo...). El texto vive en
    App\Support\Paises; aquí solo está el marco. Sin LocalBusiness ni dirección:
    no hay oficina en el país. El hreflang lo emite components/seo/meta.

    No se enlaza /agendar ni el formulario de /contacto: sus horarios y textos
    son de México. El contacto es WhatsApp o correo.
--}}
@extends('layouts.app')

@php
    $urlInicio = url(\App\Support\Paises::ruta($pais['slug']));
    $urlPagina = url(\App\Support\Paises::ruta($pais['slug'], $pagina['slug']));
    $esInicio = $pagina['slug'] === '';
    $wa = 'https://wa.me/525562230266?text='.rawurlencode($pagina['mensaje']);
    $correo = 'mailto:administracion@rankprosolutions.com.mx';
    $otras = array_filter($pais['paginas'], fn ($p) => $p['slug'] !== '' && $p['slug'] !== $pagina['slug']);

    $ico = fn ($p, $s = 16) => '<svg xmlns="http://www.w3.org/2000/svg" width="'.$s.'" height="'.$s.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$p.'</svg>';
    $icoCheck = '<circle cx="12" cy="12" r="10"></circle><path d="m9 12 2 2 4-4"></path>';
    $icoCruz = '<circle cx="12" cy="12" r="10"></circle><path d="m15 9-6 6"></path><path d="m9 9 6 6"></path>';
    $icoFlecha = '<path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path>';
    $icoCorreo = '<rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>';

    $migas = [['@type' => 'ListItem', 'position' => 1, 'name' => 'RankPro '.$pais['nombre'], 'item' => $urlInicio]];
    if (! $esInicio) {
        $migas[] = ['@type' => 'ListItem', 'position' => 2, 'name' => $pagina['nombre'], 'item' => $urlPagina];
    }

    $area = ['@type' => 'Country', 'name' => $pais['nombre'], 'identifier' => $pais['codigo']];
    $grafo = [
        $esInicio
            ? ['@type' => 'WebPage', '@id' => $urlPagina.'#webpage', 'url' => $urlPagina, 'name' => $pagina['h1'], 'description' => $pagina['meta_description'], 'inLanguage' => $pais['idioma'], 'about' => ['@id' => url('/#organization')]]
            : ['@type' => 'Service', '@id' => $urlPagina.'#service', 'name' => $pagina['h1'], 'description' => $pagina['meta_description'], 'serviceType' => $pagina['servicio'], 'url' => $urlPagina, 'provider' => ['@id' => url('/#organization')], 'areaServed' => $area],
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
                            <li><span aria-current="page">{{ $pagina['nombre'] }}</span></li>
                        </ol>
                    </nav>
                @endif

                <div class="cv-hero__grid">
                    <div>
                        <h1 class="cv-title">{{ $pagina['h1'] }}</h1>
                        <p class="cv-lead">{{ $pagina['intro'] }}</p>
                        <div class="cv-actions">
                            <a href="{{ $wa }}" class="cv-btn cv-btn--primary" target="_blank" rel="noopener nofollow">{{ $pagina['cta'] }} {!! $ico($icoFlecha, 17) !!}</a>
                            <a href="{{ $correo }}" class="cv-btn cv-btn--ghost">Escribir un correo</a>
                        </div>
                    </div>
                    @include('components.ilustracion-servicio', ['tipo' => $pagina['ilustracion']])
                </div>
            </div>
        </section>

        @foreach ($pagina['secciones'] as $seccion)
            <section class="cv-section{{ $loop->even ? ' cv-section--alt' : '' }} cv-section--tight" aria-labelledby="{{ $seccion['id'] }}">
                <div class="container{{ isset($seccion['tarjetas']) ? '' : ' cv-angosto' }}">
                    <div class="cv-head">
                        <h2 id="{{ $seccion['id'] }}">{{ $seccion['titulo'] }}</h2>
                        @foreach ($seccion['texto'] ?? [] as $parrafo)
                            <p>{{ $parrafo }}</p>
                        @endforeach
                    </div>

                    @isset($seccion['tarjetas'])
                        @php $ordenada = $seccion['ordenada'] ?? false; @endphp
                        <{{ $ordenada ? 'ol' : 'ul' }} class="cv-rejilla cv-rejilla--3">
                            @foreach ($seccion['tarjetas'] as $t)
                                <li class="cv-card-soft">
                                    <h3>{{ $t['t'] }}</h3>
                                    <p>{{ $t['d'] }}</p>
                                    @isset($t['ir'])
                                        <p><a href="{{ url(\App\Support\Paises::ruta($pais['slug'], $t['ir'])) }}">{{ $t['enlace'] }}</a></p>
                                    @endisset
                                </li>
                            @endforeach
                        </{{ $ordenada ? 'ol' : 'ul' }}>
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

        <section class="cv-section{{ count($pagina['secciones']) % 2 ? ' cv-section--alt' : '' }} cv-section--tight" aria-labelledby="faq">
            <div class="container">
                <div class="cv-head">
                    <h2 id="faq">Preguntas frecuentes</h2>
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
                        <a href="{{ $wa }}" class="cv-btn cv-btn--white" target="_blank" rel="noopener nofollow">{{ $pagina['cta'] }} {!! $ico($icoFlecha, 17) !!}</a>
                        <a href="{{ $correo }}" class="cv-btn cv-btn--outline-light">Escribir un correo</a>
                    </div>
                </div>
            </div>
        </section>

        @if (! $esInicio)
            <section class="cv-section cv-section--alt cv-section--tight" aria-labelledby="mas">
                <div class="container">
                    <div class="cv-head">
                        <h2 id="mas">Otros servicios y guías</h2>
                    </div>
                    <ul class="cv-pildoras">
                        @foreach ($otras as $slug => $otra)
                            <li><a class="cv-chip" href="{{ url(\App\Support\Paises::ruta($pais['slug'], $slug)) }}">{{ $otra['nombre'] }}</a></li>
                        @endforeach
                        @foreach ($guias as $slugGuia => $textoGuia)
                            <li><a class="cv-chip" href="{{ route('blog.show', $slugGuia) }}">{{ $textoGuia }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endif
    </main>

    <div class="cv-bar">
        <a href="{{ $correo }}" class="cv-bar__icon" aria-label="Escribir un correo a RankPro">{!! $ico($icoCorreo, 18) !!}</a>
        <a href="{{ $wa }}" class="cv-btn cv-btn--primary cv-bar__cta" target="_blank" rel="noopener nofollow">{{ $pagina['cta'] }} {!! $ico($icoFlecha, 16) !!}</a>
    </div>

    @include('components.footer')
@endsection
