<?php

namespace App\Support;

/**
 * Textos de /es-cl (español de Chile). Los consume App\Support\Paises.
 *
 * Versión enfocada: inicio, SEO, web, community manager y automatización
 * (servicios con demanda real en Chile según el estudio de Semrush del
 * 24/11/2026), más tienda online y software a medida (plan de contenido del
 * 29/11/2026). Una clase por página en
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
            'tienda-online' => Chile\TiendaOnline::pagina(),
            'desarrollo-de-software-a-medida' => Chile\SoftwareMedida::pagina(),
        ];
    }
}
