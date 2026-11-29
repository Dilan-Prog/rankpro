{{--
    Marco común de las legales de un país (/es-es/aviso-legal...). Los datos
    salen de App\Support\PaisesLegal; cada legal solo pone su índice
    (@section('indice'), una lista de <li>) y su texto (@section('texto')).

    Mismo aspecto que las legales de México (.rd-legal, legales.css), pero con
    el idioma y el encabezado/pie del país. Sin hreflang: no tienen equivalente
    en México (ver PaisesLegal).

    ============================================================================
    PLANTILLAS: deben revisarlas un abogado y el asesor fiscal antes de darlas
    por buenas. Los [COMPLETAR: ...] son datos que el dueño aún no ha dado y se
    dejan visibles a propósito, igual que en México, para que no se publique un
    dato inventado.
    ============================================================================
--}}
@extends('layouts.app')

@php
    $urlInicioPais = url(\App\Support\Paises::ruta($pais['slug']));
    $urlLegal = \App\Support\PaisesLegal::url($pais['slug'], $legal['slug']);
@endphp

@section('title', $legal['meta_title'])
@section('description', $legal['meta_description'])
@section('canonical', $urlLegal)
@section('idioma', $pais['idioma'])
@section('og_image_alt', 'RankPro, agencia de marketing digital')
@section('body_class', 'rd rd-legal')

@push('styles')
    @vite(['resources/css/web/pages.css', 'resources/css/web/rediseno/base.css', 'resources/css/web/rediseno/legales.css'])
@endpush

@push('jsonld')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'RankPro '.$pais['nombre'], 'item' => $urlInicioPais],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $legal['nombre'], 'item' => $urlLegal],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('content')
    @include('components.topbar')
    @include('components.navbar')

    <main>
        <section class="page-hero">
            <div class="container">
                <nav class="breadcrumb" aria-label="Ruta de navegación">
                    <ol>
                        <li><a href="{{ $urlInicioPais }}">Inicio</a></li>
                        <li aria-hidden="true" class="breadcrumb__sep">/</li>
                        <li><span aria-current="page">{{ $legal['nombre'] }}</span></li>
                    </ol>
                </nav>
                <div class="page-hero__inner">
                    <h1>{{ $legal['nombre'] }}</h1>
                    <p class="page-hero__lead">{{ $legal['lead'] }}</p>
                </div>
            </div>
        </section>

        <section class="page-section">
            <div class="container">
                <div class="page-section__inner prose">
                    {{-- Fecha fija (PaisesLegal), no now(): una fecha que cambia cada día
                         diría que el texto se revisó hoy aunque nadie lo haya tocado. --}}
                    <p class="prose__updated">Última actualización: {{ \Illuminate\Support\Carbon::parse($legal['actualizado'])->translatedFormat('j \d\e F \d\e Y') }}</p>

                    <div class="legal-toc">
                        <h2>Contenido</h2>
                        <ol>
                            @yield('indice')
                        </ol>
                    </div>

                    <p class="legal-aviso" role="note">
                        <strong>Texto pendiente de revisión legal.</strong> Lo hemos redactado de buena fe
                        y aún debe revisarlo un abogado. Los datos marcados como «[COMPLETAR]» todavía no
                        están disponibles.
                    </p>

                    @yield('texto')
                </div>
            </div>
        </section>
    </main>

    @include('components.footer')
@endsection
