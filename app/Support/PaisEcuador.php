<?php

namespace App\Support;

/**
 * Textos de /es-ec (español de Ecuador). Los consume App\Support\Paises.
 *
 * Versión enfocada de cinco páginas (inicio, SEO, web, community manager y
 * automatización): son los servicios con demanda real en Ecuador según el
 * estudio de Semrush del 24/11/2026. Una clase por página en
 * App\Support\Ecuador, para redactarlas en paralelo. Mismas reglas que el resto
 * de países (ver la guía «Cómo integrar un país nuevo» en Obsidian).
 */
class PaisEcuador
{
    /** @return array<string, array<string, mixed>> */
    public static function paginas(): array
    {
        return [
            '' => Ecuador\Inicio::pagina(),
            'agencia-seo' => Ecuador\Seo::pagina(),
            'diseno-de-paginas-web' => Ecuador\Web::pagina(),
            'community-manager' => Ecuador\Redes::pagina(),
            'automatizacion-de-procesos' => Ecuador\Automatizacion::pagina(),
        ];
    }
}
