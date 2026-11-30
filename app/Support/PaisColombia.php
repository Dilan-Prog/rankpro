<?php

namespace App\Support;

/**
 * Textos de /es-co (español de Colombia). Los consume App\Support\Paises.
 *
 * Una clase por página en App\Support\Colombia, para redactarlas en paralelo.
 * Mismas reglas que España (ver PaisEspana y la guía «Cómo integrar un país
 * nuevo» en Obsidian): texto propio, sin precios, plazos, clientes ni oficina
 * en Colombia, y siempre diciendo que el equipo está en México.
 *
 * Slugs con el vocabulario de Colombia del estudio de Semrush (24/11/2026):
 * «publicidad en google» en vez de «agencia sem» (casi sin volumen fuera de
 * España), «diseño de páginas web» y «agencia de redes sociales».
 */
class PaisColombia
{
    /** @return array<string, array<string, mixed>> */
    public static function paginas(): array
    {
        return [
            '' => Colombia\Inicio::pagina(),
            'agencia-seo' => Colombia\Seo::pagina(),
            'publicidad-en-google' => Colombia\Publicidad::pagina(),
            'agencia-de-redes-sociales' => Colombia\Redes::pagina(),
            'diseno-de-paginas-web' => Colombia\DisenoWeb::pagina(),
            'automatizacion-de-procesos' => Colombia\Automatizacion::pagina(),
            'desarrollo-de-aplicaciones' => Colombia\Apps::pagina(),
            'analitica-web' => Colombia\Analitica::pagina(),
            // Plan de contenido 29/11/2026.
            'tiendas-virtuales' => Colombia\TiendaVirtual::pagina(),
            'software-a-medida' => Colombia\Software::pagina(),
            'agencia-seo-bogota' => Colombia\SeoBogota::pagina(),
            'agencia-seo-medellin' => Colombia\SeoMedellin::pagina(),
        ];
    }
}
