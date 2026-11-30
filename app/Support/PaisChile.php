<?php

namespace App\Support;

/**
 * Textos de /es-cl (español de Chile). Los consume App\Support\Paises.
 *
 * Versión enfocada de cinco páginas (inicio, SEO, web, community manager y
 * automatización): son los servicios con demanda real en Chile según el
 * estudio de Semrush del 24/11/2026. Una clase por página en
 * App\Support\Chile, para redactarlas en paralelo. Mismas reglas que el resto
 * de países (ver la guía «Cómo integrar un país nuevo» en Obsidian).
 */
class PaisChile
{
    /** @return array<string, array<string, mixed>> */
    public static function paginas(): array
    {
        return [
            '' => Chile\Inicio::pagina(),
            'agencia-seo' => Chile\Seo::pagina(),
            'diseno-de-paginas-web' => Chile\Web::pagina(),
            'community-manager' => Chile\Redes::pagina(),
            'automatizacion-de-procesos' => Chile\Automatizacion::pagina(),
        ];
    }
}
