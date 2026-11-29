@php
    // NOTA SEO: "Promociones" sigue fuera porque no existe como página ni como
    // sección con id propio. Vuelve a añadirlo aquí cuando tenga URL real.
    $footerColumns = [
        [
            'title' => 'Servicios',
            'links' => [
                // Se derivan del catalogo: dar de alta un servicio nuevo lo agrega
                // aqui automaticamente, igual que en el megamenu y el sitemap.
                ...array_map(
                    fn (array $s): array => ['label' => $s['nombre'], 'url' => $s['url']],
                    \App\Support\Servicios::navegacion()
                ),
                ...\App\Support\CiudadesSeo::enlaces(),
            ],
        ],
        [
            'title' => 'Blog',
            'links' => [
                ['label' => 'Todos los artículos', 'url' => route('blog.index')],
                // Mismo criterio que en Servicios: los clústeres salen del catálogo
                // (App\Support\Clusters), no de una lista escrita a mano aquí.
                ...array_map(
                    fn (array $c): array => ['label' => $c['nombre_corto'], 'url' => $c['url']],
                    \App\Support\Clusters::navegacion()
                ),
            ],
        ],
        [
            'title' => 'Empresa',
            'links' => [
                ['label' => 'Nosotros', 'url' => route('nosotros')],
                ['label' => 'Servicios', 'url' => route('servicios.index')],
                ['label' => 'Casos de éxito', 'url' => route('casos.index')],
                ['label' => 'Contacto', 'url' => route('contacto')],
            ],
        ],
        [
            'title' => 'Legal',
            'links' => [
                ['label' => 'Términos y condiciones', 'url' => route('legal.terminos')],
                ['label' => 'Aviso de privacidad', 'url' => route('legal.privacidad')],
                ['label' => 'Política de cookies', 'url' => route('legal.cookies')],
            ],
        ],
    ];

    // En la versión de un país, la primera columna son sus propias páginas.
    if (isset($pais)) {
        $footerColumns[0]['links'] = [];
        foreach ($pais['paginas'] as $slugPagina => $p) {
            if ($slugPagina !== '') {
                $footerColumns[0]['links'][] = ['label' => $p['nombre'], 'url' => url(\App\Support\Paises::ruta($pais['slug'], $slugPagina))];
            }
        }
        $footerColumns[2]['links'] = [['label' => 'Nosotros', 'url' => route('nosotros')]];

        // Legales del país (App\Support\PaisesLegal) en vez de las de México:
        // el aviso de privacidad mexicano (LFPDPPP) no cubre el RGPD ni la LSSI.
        if (\App\Support\PaisesLegal::tiene($pais['slug'])) {
            $footerColumns[3]['links'] = \App\Support\PaisesLegal::enlaces($pais['slug']);
        }
    }

    // «Configurar cookies» vuelve a abrir el banner (modules/consent.js): retirar
    // el consentimiento debe ser tan fácil como darlo (art. 7.3 RGPD, Guía de
    // cookies de la AEPD). Misma condición que el banner: sin medición no hay
    // nada que configurar y el botón no haría nada.
    $footerConfigurarCookies = \App\Support\Medicion::hayMedicion();

    // Selector de país: enlaces normales, sin redirigir por IP.
    $footerPaises = [['label' => 'RankPro México', 'url' => route('home')], ...\App\Support\Paises::enlaces()];
@endphp

<footer class="site-footer">
    <div class="container site-footer__grid">
        <div class="site-footer__marca">
            <div class="site-footer__brand">
                <picture class="site-footer__brand-picture">
                    <source srcset="{{ asset('images/rankpro-logo-white.webp') }}" type="image/webp">
                    <img src="{{ asset('images/rankpro-logo-white.png') }}"
                         alt="RankPro"
                         class="site-footer__brand-logo"
                         width="493" height="160"
                         loading="lazy" decoding="async">
                </picture>
            </div>
            <p class="site-footer__desc">{{ $pais['descripcion_pie'] ?? 'Agencia de marketing digital y desarrollo de software. Atendemos a negocios en todo México.' }}</p>
            <p class="site-footer__desc"><a href="tel:+525562230266">+52 55 6223 0266</a></p>
            {{-- Se eligen en el panel: Configuración > Redes sociales. --}}
            @if ($redes = \App\Models\RedSocial::delPie())
                <ul class="site-footer__redes">
                    @foreach ($redes as $red)
                        <li>
                            <a href="{{ $red['url'] }}" target="_blank" rel="noopener{{ $red['perfil'] ? ' me' : ' nofollow' }}" aria-label="RankPro en {{ $red['nombre'] }} (se abre en otra pestaña)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $red['icon'] !!}</svg>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        @foreach ($footerColumns as $column)
            <div class="site-footer__col">
                {{-- <p>: un h2 en el pie competiria con los encabezados del contenido.
                     El boton solo actua en telefono (modules/footer-acordeon.js). --}}
                <p class="site-footer__col-title">
                    <button type="button" class="site-footer__col-btn" tabindex="-1" data-controla="pie-{{ Str::slug($column['title']) }}">
                        {{ $column['title'] }}
                        <svg class="site-footer__chevron" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
                    </button>
                </p>
                <ul id="pie-{{ Str::slug($column['title']) }}" class="site-footer__links">
                    @foreach ($column['links'] as $link)
                        <li><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>

    <div class="container site-footer__bottom">
        <p class="site-footer__copy">© {{ date('Y') }} RankPro. Todos los derechos reservados.</p>
        <nav class="site-footer__bottom-links" aria-label="Versiones por país">
            @foreach ($footerPaises as $enlacePais)
                <a href="{{ $enlacePais['url'] }}">{{ $enlacePais['label'] }}</a>
            @endforeach
        </nav>
        <div class="site-footer__bottom-links">
            <a data-ubicacion="footer" href="https://wa.me/525562230266" target="_blank" rel="noopener nofollow">WhatsApp</a>
            <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>
            @if ($footerConfigurarCookies)
                <button type="button" class="site-footer__cookies" data-cookie-configurar aria-haspopup="dialog">Configurar cookies</button>
            @endif
        </div>
    </div>
</footer>
