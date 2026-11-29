{{--
    Banner de consentimiento de cookies.

    Se renderiza siempre en el HTML pero nace con [hidden]; el modulo
    resources/js/modules/consent.js decide si mostrarlo segun haya o no una
    decision vigente en localStorage. Asi no hay parpadeo ni salto de layout
    (el banner esta en position: fixed, fuera del flujo). El boton «Configurar
    cookies» del pie lo vuelve a abrir.

    Solo se emite si la medicion esta activa: sin GTM ni Google Ads no hay nada que consentir
    y pedir permiso para nada seria ruido.

    En la version de un pais con legales propias (App\Support\PaisesLegal, hoy
    /es-es) cambian los textos y los enlaces, y los dos botones llevan la MISMA
    clase: la Guia de cookies de la AEPD no admite destacar «Aceptar» sobre
    «Rechazar» (color, tamano o nivel). En Mexico se conserva el diseno de siempre.
--}}
@php
    // GTM o gtag directo (GA4 / Google Ads): cualquiera de los dos necesita consentimiento.
    $hayMedicion = \App\Support\Medicion::hayMedicion();
    $bannerPais = isset($pais) && \App\Support\PaisesLegal::tiene($pais['slug']) ? $pais['slug'] : null;
@endphp

@if ($hayMedicion)
    <div class="cookie-banner"
         data-cookie-banner
         data-dias="{{ config('analytics.consent_dias') }}"
         role="dialog"
         aria-modal="false"
         aria-labelledby="cookie-banner-titulo"
         aria-describedby="cookie-banner-texto"
         tabindex="-1"
         hidden>
        <div class="cookie-banner__contenido">
            @if ($bannerPais)
                <div class="cookie-banner__texto">
                    <p class="cookie-banner__titulo" id="cookie-banner-titulo">Tu privacidad: cookies</p>
                    <p id="cookie-banner-texto">
                        En RankPro usamos cookies propias técnicas y, solo si las aceptas, cookies de
                        Google para analizar el uso del sitio y medir nuestros anuncios. Puedes
                        rechazarlas sin perder ninguna función y cambiar de opinión cuando quieras en
                        «Configurar cookies», al pie de la página. Más información en la
                        <a href="{{ \App\Support\PaisesLegal::url($bannerPais, 'politica-de-cookies') }}">política de cookies</a>
                        y en la <a href="{{ \App\Support\PaisesLegal::url($bannerPais, 'politica-de-privacidad') }}">política de privacidad</a>.
                    </p>
                </div>

                <div class="cookie-banner__acciones cookie-banner__acciones--iguales">
                    <button type="button" class="cookie-banner__btn cookie-banner__btn--igual" data-cookie-rechazar>
                        Rechazar
                    </button>
                    <button type="button" class="cookie-banner__btn cookie-banner__btn--igual" data-cookie-aceptar>
                        Aceptar
                    </button>
                </div>
            @else
                <div class="cookie-banner__texto">
                    <p class="cookie-banner__titulo" id="cookie-banner-titulo">Cookies y medición</p>
                    <p id="cookie-banner-texto">
                        Usamos cookies propias y de terceros para entender cómo se usa el sitio y
                        mejorar nuestros servicios. Puedes rechazarlas sin perder ninguna
                        funcionalidad. Más detalle en la
                        <a href="{{ route('legal.cookies') }}">política de cookies</a>
                        y en el <a href="{{ route('legal.privacidad') }}">aviso de privacidad</a>.
                    </p>
                </div>

                <div class="cookie-banner__acciones">
                    <button type="button" class="cookie-banner__btn cookie-banner__btn--ghost" data-cookie-rechazar>
                        Solo lo necesario
                    </button>
                    <button type="button" class="cookie-banner__btn cookie-banner__btn--primary" data-cookie-aceptar>
                        Aceptar todas
                    </button>
                </div>
            @endif
        </div>
    </div>
@endif
