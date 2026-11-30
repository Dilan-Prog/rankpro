<?php

namespace App\Support;

/**
 * Textos de /es-pe (español de Perú). Los consume App\Support\Paises.
 *
 * Versión enfocada: inicio, SEO, web, community manager y automatización
 * (estudio de Semrush del 24/11/2026), más tienda virtual, apps y la landing
 * de Lima, que cuelga de diseno-de-paginas-web (plan de contenido del
 * 29/11/2026). Una clase por página en
 * App\Support\Peru, para redactarlas en paralelo. Mismas reglas que el resto
 * de países (ver la guía «Cómo integrar un país nuevo» en Obsidian).
 */
class PaisPeru
{
    /** @return array<string, array<string, mixed>> */
    public static function paginas(): array
    {
        return [
            '' => Peru\Inicio::pagina(),
            'agencia-seo' => Peru\Seo::pagina(),
            'diseno-de-paginas-web' => Peru\Web::pagina(),
            'community-manager' => Peru\Redes::pagina(),
            'automatizacion-de-procesos' => Peru\Automatizacion::pagina(),
            'tienda-virtual' => Peru\TiendaVirtual::pagina(),
            'desarrollo-de-aplicaciones-moviles' => Peru\Apps::pagina(),
            'diseno-de-paginas-web-lima' => Peru\WebLima::pagina(),
        ];
    }
}
