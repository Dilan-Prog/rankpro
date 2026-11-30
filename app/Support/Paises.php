<?php

namespace App\Support;

/**
 * Versiones del sitio para otros países: /{pais} y /{pais}/{slug} (p. ej. /es-es/agencia-seo).
 *
 * México NO está aquí: conserva sus URLs de siempre y es el x-default. Una
 * página existe solo si está en todos(); de aquí salen las rutas, el sitemap,
 * llms.txt, el hreflang y el enlace del pie. Para sumar un país se añade otra
 * clase de textos como PaisEspana y su línea en todos().
 */
class Paises
{
    /** Idioma de las páginas de México. */
    private const IDIOMA_BASE = 'es-MX';

    /**
     * `idioma` es el código de hreflang y del atributo lang. En cada página,
     * `equivale` es la ruta de México con la que se enlaza por hreflang, o null
     * si no hay equivalente (consultor SEO, landing de Barcelona...). Esas páginas
     * llevan `padre`: el slug de la página del país de la que cuelgan. No van en el
     * megamenú ni en «Otros servicios», no emiten hreflang y su padre las enlaza. La
     * clave '' de `paginas` es el inicio del país.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function todos(): array
    {
        return [
            'es-es' => [
                'slug' => 'es-es',
                'nombre' => 'España',
                'codigo' => 'ES',
                'idioma' => 'es-ES',
                'titulo_barra' => 'Agencia de marketing digital en remoto para España',
                'descripcion_pie' => 'Agencia de marketing digital con equipo en México. Trabajamos en remoto con empresas de España.',
                // Palabras que delatan un texto escrito para México (las revisa
                // PaisesTest). Cambia por país: «ustedes» o «celular» son
                // normales en Latinoamérica, pero no en España.
                'prohibido' => '/\bceluar|\bcelular\b|\bcotiza|en línea|\bustedes\b/iu',
                'paginas' => PaisEspana::paginas(),
            ],
            'es-co' => [
                'slug' => 'es-co',
                'nombre' => 'Colombia',
                'codigo' => 'CO',
                'idioma' => 'es-CO',
                'titulo_barra' => 'Agencia de marketing digital en remoto para Colombia',
                'descripcion_pie' => 'Agencia de marketing digital con equipo en México. Trabajamos en remoto con empresas de Colombia.',
                // En Colombia «ustedes», «celular», «cotización» y «tienda en
                // línea» son normales. Delatan un texto de España (vosotros,
                // ordenador, móvil) o de México (platicar, computadora, chamba).
                'prohibido' => '/\bvosotros\b|\bvuestr|\bordenador|\bmóvil(es)?\b|\bplatic|\bcomputadora|\bchamba|\bpadrísim|\bcuates?\b|\bmand(a|e)d? un mail/iu',
                'paginas' => PaisColombia::paginas(),
            ],
            'es-ec' => [
                'slug' => 'es-ec',
                'nombre' => 'Ecuador',
                'codigo' => 'EC',
                'idioma' => 'es-EC',
                'titulo_barra' => 'Agencia de marketing digital en remoto para Ecuador',
                'descripcion_pie' => 'Agencia de marketing digital con equipo en México. Trabajamos en remoto con empresas de Ecuador.',
                'prohibido' => '/\bvosotros\b|\bvuestr|\bordenador|\bmóvil(es)?\b|\bplatic|\bchamba|\bpadrísim|\bcuates?\b/iu',
                'paginas' => PaisEcuador::paginas(),
            ],
            'es-ar' => [
                'slug' => 'es-ar',
                'nombre' => 'Argentina',
                'codigo' => 'AR',
                'idioma' => 'es-AR',
                'titulo_barra' => 'Agencia de marketing digital en remoto para Argentina',
                'descripcion_pie' => 'Agencia de marketing digital con equipo en México. Trabajamos en remoto con empresas de Argentina.',
                'prohibido' => '/\bvosotros\b|\bvuestr|\bordenador|\bmóvil(es)?\b|\bplatic|\bchamba|\bcomputador\b|\bcotiza|en línea|\btú\b|\bpuedes\b|\bquieres\b|\btienes\b|\bnecesitas\b|\bcuéntanos\b|\bescríbenos\b/iu',
                'paginas' => PaisArgentina::paginas(),
            ],
            'es-cl' => [
                'slug' => 'es-cl',
                'nombre' => 'Chile',
                'codigo' => 'CL',
                'idioma' => 'es-CL',
                'titulo_barra' => 'Agencia de marketing digital en remoto para Chile',
                'descripcion_pie' => 'Agencia de marketing digital con equipo en México. Trabajamos en remoto con empresas de Chile.',
                'prohibido' => '/\bvosotros\b|\bvuestr|\bordenador|\bmóvil(es)?\b|\bplatic|\bchamba|\bcomputadora\b|\bpadrísim/iu',
                'paginas' => PaisChile::paginas(),
            ],
            'es-pe' => [
                'slug' => 'es-pe',
                'nombre' => 'Perú',
                'codigo' => 'PE',
                'idioma' => 'es-PE',
                'titulo_barra' => 'Agencia de marketing digital en remoto para Perú',
                'descripcion_pie' => 'Agencia de marketing digital con equipo en México. Trabajamos en remoto con empresas de Perú.',
                'prohibido' => '/\bvosotros\b|\bvuestr|\bordenador|\bmóvil(es)?\b|\bplatic|\bchamba|\bpadrísim|\bcuates?\b/iu',
                'paginas' => PaisPeru::paginas(),
            ],
        ];
    }

    /**
     * Títulos con palabras en verde, como las landings de México
     * (<span class="text-brand">). En los textos se marca con asteriscos:
     * 'Agencia SEO para *pymes* en España'. Se escapa antes de insertar el span.
     */
    public static function conMarca(string $texto): \Illuminate\Support\HtmlString
    {
        return new \Illuminate\Support\HtmlString(
            preg_replace('/\*(.+?)\*/u', '<span class="text-brand">$1</span>', e($texto))
        );
    }

    /** El mismo texto sin asteriscos, para schema, llms.txt y metadatos. */
    public static function sinMarca(string $texto): string
    {
        return str_replace('*', '', $texto);
    }

    /**
     * Código de la versión del sitio para la analítica: 'mx', 'es', 'co'…
     *
     * Viaja como parámetro `version_pais` en todos los eventos de GA4
     * (components/analytics/consent-default). Sale del país que el servidor ya
     * está pintando y no de la URL: México no lleva prefijo, y deducirlo con
     * expresiones regulares en cada reporte se rompe en silencio al sumar un país.
     *
     * @param  array<string, mixed>|null  $pais  El de todos(), o null en las páginas de México.
     */
    public static function versionMedicion(?array $pais): string
    {
        return isset($pais['codigo']) ? strtolower($pais['codigo']) : 'mx';
    }

    /** Expresión para restringir la ruta: solo países dados de alta. */
    public static function patron(): string
    {
        return implode('|', array_map('preg_quote', array_keys(self::todos())));
    }

    /**
     * Ruta de México que da icono y artículos a la página: la suya o, si no
     * tiene equivalente, la de su página padre.
     *
     * @param  array<string, mixed>  $pais
     * @param  array<string, mixed>  $pagina
     */
    public static function equivalenteMx(array $pais, array $pagina): ?string
    {
        return $pagina['equivale'] ?? (isset($pagina['padre']) ? ($pais['paginas'][$pagina['padre']]['equivale'] ?? null) : null);
    }

    /**
     * Páginas hijas de una página del país (las que la declaran como `padre`).
     *
     * @param  array<string, mixed>  $pais
     * @return array<string, array<string, mixed>>
     */
    public static function hijas(array $pais, string $slug): array
    {
        return array_filter($pais['paginas'], static fn (array $p): bool => ($p['padre'] ?? null) === $slug && $slug !== '');
    }

    /** @return array<string, mixed>|null */
    public static function encontrar(string $pais, string $slug = ''): ?array
    {
        return self::todos()[$pais]['paginas'][$slug] ?? null;
    }

    /** Ruta relativa al dominio, con barra inicial. */
    public static function ruta(string $pais, string $slug = ''): string
    {
        return '/'.$pais.($slug === '' ? '' : '/'.$slug);
    }

    /**
     * URLs alternativas (hreflang => URL) de una ruta, incluida ella misma.
     * Vacío si la página no tiene equivalente en otro país. El conjunto es el
     * mismo en todas las páginas del grupo: si no es recíproco, Google lo ignora.
     *
     * @return array<string, string>
     */
    public static function alternativas(string $ruta): array
    {
        $ruta = '/'.trim($ruta, '/');
        $base = $ruta;

        foreach (self::todos() as $pais => $datos) {
            foreach ($datos['paginas'] as $slug => $pagina) {
                if (self::ruta($pais, $slug) === $ruta) {
                    $base = $pagina['equivale'] ?? null;
                }
            }
        }

        // Página de un país sin equivalente en México: sin hreflang.
        if ($base === null) {
            return [];
        }

        $otras = [];

        foreach (self::todos() as $pais => $datos) {
            foreach ($datos['paginas'] as $slug => $pagina) {
                if (($pagina['equivale'] ?? null) === $base) {
                    $otras[$datos['idioma']] = url(self::ruta($pais, $slug));
                }
            }
        }

        if ($otras === []) {
            return [];
        }

        // Misma forma que la canónica: la portada lleva barra final.
        $urlBase = $base === '/' ? rtrim(url('/'), '/').'/' : url($base);

        return [self::IDIOMA_BASE => $urlBase] + $otras + ['x-default' => $urlBase];
    }

    /** @return list<array{label: string, url: string}> */
    public static function enlaces(): array
    {
        return array_values(array_map(
            static fn (array $p): array => ['label' => 'RankPro para '.$p['nombre'], 'url' => url(self::ruta($p['slug']))],
            self::todos()
        ));
    }
}
