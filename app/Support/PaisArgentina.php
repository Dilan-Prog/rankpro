<?php

namespace App\Support;

/**
 * Textos de /es-ar (español de Argentina). Los consume App\Support\Paises.
 *
 * Versión enfocada de cinco páginas (inicio, SEO, web, community manager y
 * automatización): son los servicios con demanda real en Argentina según el
 * estudio de Semrush del 24/11/2026. El plan de contenido del 29/11/2026 suma
 * software a medida, tienda online y la guía de lo que cobra un community
 * manager (sin equivalente en México: cuelga de community-manager). Una clase por página en
 * App\Support\Argentina, para redactarlas en paralelo. Mismas reglas que el resto
 * de países (ver la guía «Cómo integrar un país nuevo» en Obsidian).
 */
class PaisArgentina
{
    /** @return array<string, array<string, mixed>> */
    public static function paginas(): array
    {
        return [
            '' => Argentina\Inicio::pagina(),
            'agencia-seo' => Argentina\Seo::pagina(),
            'diseno-web' => Argentina\Web::pagina(),
            'community-manager' => Argentina\Redes::pagina(),
            'automatizacion-de-procesos' => Argentina\Automatizacion::pagina(),
            'desarrollo-de-software-a-medida' => Argentina\Software::pagina(),
            'tienda-online' => Argentina\Tienda::pagina(),
            'cuanto-cobra-un-community-manager' => Argentina\CuantoCobraCommunityManager::pagina(),
        ];
    }
}
