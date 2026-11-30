<div class="topbar">
    <div class="container topbar__inner">
        <span class="topbar__title">{{ $pais['titulo_barra'] ?? 'Agencia de Marketing Digital en México' }}</span>

        @php
            // Enlaces legales que la ley del país exige visibles desde la primera
            // pantalla y en todo el sitio: el botón de arrepentimiento en Argentina
            // (Resolución 424/2020) y el libro de reclamaciones en Perú (Código del
            // Consumidor, arts. 150-151 tras la Ley 32495). La barra superior sale
            // en todas las páginas del país, arriba del todo.
            $legalesDestacadas = [];
            if (isset($pais)) {
                foreach (['boton-de-arrepentimiento', 'libro-de-reclamaciones'] as $slugLegal) {
                    if ($legal = \App\Support\PaisesLegal::encontrar($pais['slug'], $slugLegal)) {
                        $legalesDestacadas[] = ['nombre' => $legal['nombre'], 'url' => \App\Support\PaisesLegal::url($pais['slug'], $slugLegal)];
                    }
                }
            }
        @endphp

        <div class="topbar__contacts">
            @foreach ($legalesDestacadas as $legalDestacada)
                <a href="{{ $legalDestacada['url'] }}" class="topbar__link topbar__link--legal">{{ $legalDestacada['nombre'] }}</a>
            @endforeach
            <a data-ubicacion="header" href="https://wa.me/525562230266" class="topbar__link" target="_blank" rel="noopener nofollow">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"></path></svg>
                <span class="topbar__link-text">WhatsApp</span>
            </a>
            <a href="mailto:administracion@rankprosolutions.com.mx" class="topbar__link">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>
                <span class="topbar__link-text">administracion@rankprosolutions.com.mx</span>
            </a>
        </div>
    </div>
</div>
