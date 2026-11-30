{{--
    Bloque «Atendemos en» del pie: una columna por país (México y los de
    App\Support\Paises) con su página, correo, WhatsApp y ubicación.

    - Se incluye desde components/footer; recibe $pais cuando la página es de
      otro país (para marcar el país actual con aria-current).
    - Solo México lleva ubicación. En los demás países no hay oficina y no se
      inventa una dirección: sería engañoso y chocaría con no declarar
      LocalBusiness. Allí se dice que la atención es en remoto.
    - El texto del enlace lleva la búsqueda principal de cada país
      («Agencia de Marketing Digital en …»): también es enlace interno.
    - En teléfono cada país es un desplegable del mismo acordeón que las
      columnas del pie (clase .site-footer__col, modules/footer-acordeon.js).
    - Dar de alta un país en App\Support\Paises lo añade aquí solo.
    - El WhatsApp de cada columna lleva data-ubicacion="footer-pais-{mx|es|co…}"
      para saber desde qué columna escribieron (analytics.js).
    Estilos en resources/css/web/components/footer.css (.site-footer__paises).
--}}
@php
    $footerPaises = [[
        'pais' => 'México',
        'ancla' => 'Agencia de Marketing Digital en México',
        'url' => route('home'),
        'lugar' => 'Cuernavaca, Morelos',
        'actual' => ! isset($pais),
        'version' => \App\Support\Paises::versionMedicion(null),
    ]];
    foreach (\App\Support\Paises::todos() as $slugPais => $datosPais) {
        $footerPaises[] = [
            'pais' => $datosPais['nombre'],
            'ancla' => 'Agencia de Marketing Digital en '.$datosPais['nombre'],
            'url' => url(\App\Support\Paises::ruta($slugPais)),
            'lugar' => 'Atención en remoto desde México',
            'actual' => ($pais['slug'] ?? null) === $slugPais,
            'version' => \App\Support\Paises::versionMedicion($datosPais),
        ];
    }
    $icoPie = [
        'enlace' => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>',
        'correo' => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'wa' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
        'lugar' => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
    ];
@endphp

<nav class="container site-footer__paises" aria-labelledby="pie-paises-titulo">
    {{-- <p> y no <h2>: mismo criterio que los títulos de columna. --}}
    <p class="site-footer__paises-titulo" id="pie-paises-titulo">Atendemos en</p>
    <ul class="site-footer__paises-grid">
        @foreach ($footerPaises as $fp)
            {{-- .site-footer__col: en teléfono cada país es un desplegable más del
                 mismo acordeón que las columnas (modules/footer-acordeon.js). --}}
            <li class="site-footer__col site-footer__pais{{ $fp['actual'] ? ' is-actual' : '' }}">
                <p class="site-footer__pais-kicker">{{ $fp['actual'] ? 'Estás viendo' : 'Versión para' }}</p>
                <p class="site-footer__col-title">
                    <button type="button" class="site-footer__col-btn site-footer__pais-nombre" tabindex="-1" data-controla="pie-pais-{{ Str::slug($fp['pais']) }}">
                        {{ $fp['pais'] }}
                        <svg class="site-footer__chevron" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
                    </button>
                </p>
                <ul id="pie-pais-{{ Str::slug($fp['pais']) }}" class="site-footer__pais-datos">
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icoPie['enlace'] !!}</svg>
                        <a href="{{ $fp['url'] }}" @if ($fp['actual']) aria-current="page" @endif>{{ $fp['ancla'] }}</a>
                    </li>
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icoPie['correo'] !!}</svg>
                        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>
                    </li>
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icoPie['wa'] !!}</svg>
                        {{-- footer-pais-{version}: dice qué columna se tocó; la página
                             donde estaba la persona ya la da version_pais. --}}
                        <a data-ubicacion="footer-pais-{{ $fp['version'] }}" href="https://wa.me/525562230266" target="_blank" rel="noopener nofollow">WhatsApp +52 55 6223 0266</a>
                    </li>
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icoPie['lugar'] !!}</svg>
                        <span>{{ $fp['lugar'] }}</span>
                    </li>
                </ul>
            </li>
        @endforeach
    </ul>
</nav>
