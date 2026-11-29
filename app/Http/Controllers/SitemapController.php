<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Support\CasosExito;
use App\Support\CiudadesSeo;
use App\Support\LandingsAds;
use App\Support\LandingsApps;
use App\Support\LandingsAutomatizacion;
use App\Support\LandingsSocial;
use App\Support\LandingsWeb;
use App\Support\Paises;
use App\Support\PaisesLegal;
use App\Support\Clusters;
use App\Support\Servicios;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class SitemapController extends Controller
{
    /**
     * Mapa del sitio publico.
     *
     * Se define con paths relativos (no con nombres de ruta) para que el
     * sitemap no se rompa si cambia el nombre interno de alguna ruta.
     *
     * Estructura: path => [changefreq, priority, vista (opcional), lastmod (opcional)]
     *
     * El cuarto elemento es un lastmod explicito en formato W3C. Cuando existe
     * gana sobre el filemtime del blade, porque para el contenido dinamico
     * (blog) la fecha real de actualizacion vive en la base de datos y no en
     * el archivo de plantilla.
     *
     * @var array<string, array{0: string, 1: string, 2: string|null, 3?: string|null}>
     */
    private const PAGES = [
        '/'                                  => ['weekly',  '1.0', 'pages.index'],
        '/nosotros'                          => ['monthly', '0.7', 'pages.nosotros'],
        '/servicios'                         => ['monthly', '0.9', 'pages.servicios.index'],
        '/casos-de-exito'                    => ['monthly', '0.8', 'pages.casos.index'],
        '/contacto'                        => ['monthly', '0.7', 'pages.contacto'],
        '/agendar'                           => ['monthly', '0.8', 'agendar.mostrar'],
        '/terminos-y-condiciones'            => ['yearly',  '0.3', 'pages.legal.terminos'],
        '/aviso-de-privacidad'               => ['yearly',  '0.3', 'pages.legal.privacidad'],
        '/politica-de-cookies'               => ['yearly',  '0.3', 'pages.legal.cookies'],
    ];

    /**
     * Fecha del ultimo cambio de contenido de cada vista (vista => Y-m-d).
     *
     * POR QUE EXISTE: filemtime() devuelve la fecha de despliegue, no la del
     * cambio. En el hosting (sin git) cada deploy deja todos los blades con la
     * misma fecha y las 19 URLs salian con el mismo lastmod; Google termina
     * ignorando un lastmod que no distingue paginas modificadas de las que no.
     *
     * Hay que subir la fecha a mano cuando cambie el contenido real de la
     * pagina (no por tocar estilos o refactorizar). Una vista que no este aqui
     * cae al filemtime, que es lo peor que puede pasar, no un error.
     *
     * @var array<string, string>
     */
    private const FECHAS_VISTA = [
        'pages.index'                                => '2026-11-01',
        'pages.nosotros'                             => '2026-11-02',
        'pages.servicios.index'                      => '2026-09-03',
        'pages.servicios.sem-google-ads'             => '2026-11-23',
        'pages.servicios.seo-organico'               => '2026-11-23',
        'pages.servicios.desarrollo-web'             => '2026-11-23',
        'pages.servicios.automatizacion-de-procesos' => '2026-11-23',
        'pages.servicios.show'                       => '2026-11-02',
        'pages.casos.index'                          => '2026-09-22',
        'pages.casos.show'                           => '2026-11-23',
        'pages.contacto'                             => '2026-09-03',
        'agendar.mostrar'                            => '2026-09-22',
        'pages.legal.terminos'                       => '2026-08-23',
        'pages.legal.privacidad'                     => '2026-08-23',
        'pages.legal.cookies'                        => '2026-08-23',
        'pages.blog.index'                           => '2026-08-23',
    ];

    public function __construct(private readonly Articulo $articulos)
    {
    }

    /**
     * Devuelve el sitemap XML.
     */
    public function index(): Response
    {
        $xml = [];
        $xml[] = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($this->paginas() as $path => $meta) {
            $changefreq = $meta[0];
            $priority = $meta[1];
            $view = $meta[2] ?? null;
            $lastmodExplicito = $meta[3] ?? null;

            $xml[] = '    <url>';
            // La portada se sirve en "/" y su canonica lleva barra final, pero
            // url('/') devuelve el origen sin ella. Declarar en el sitemap una URL
            // distinta de la canonica ensucia el informe de indexacion.
            $loc = $path === '/' ? rtrim(url('/'), '/') . '/' : url($path);

            $xml[] = '        <loc>' . htmlspecialchars($loc, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc>';

            // El lastmod explicito manda; si no lo hay se cae al blade.
            $lastmod = $lastmodExplicito ?? $this->lastModified($view);
            if ($lastmod !== null) {
                $xml[] = '        <lastmod>' . $lastmod . '</lastmod>';
            }

            $xml[] = '        <changefreq>' . $changefreq . '</changefreq>';
            $xml[] = '        <priority>' . $priority . '</priority>';
            $xml[] = '    </url>';
        }

        $xml[] = '</urlset>';

        return response(implode(PHP_EOL, $xml) . PHP_EOL, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    /**
     * Paginas estaticas, servicios del catalogo y todo el blog publicado.
     *
     * Las URLs de servicio se derivan de App\Support\Servicios, las de casos de
     * exito de App\Support\CasosExito y las del blog de la base de datos, para
     * que dar de alta un servicio o un caso, o publicar un articulo, no obligue
     * a tocar tambien este archivo.
     *
     * @return array<string, array{0: string, 1: string, 2: string|null, 3?: string|null}>
     */
    private function paginas(): array
    {
        $paginas = [];

        foreach (self::PAGES as $path => $meta) {
            $paginas[$path] = $meta;

            // Los detalles de servicio van justo despues del hub.
            if ($path === '/servicios') {
                foreach (Servicios::todos() as $servicio) {
                    $slug = $servicio['slug'];
                    $paginas["/servicios/{$slug}"] = ['monthly', '0.8', $this->vistaDeServicio($slug), $servicio['actualizado'] ?? null];

                    if ($slug === LandingsWeb::SERVICIO) {
                        foreach (LandingsWeb::todos() as $landing) {
                            $paginas["/servicios/{$slug}/{$landing['slug']}"] = ['monthly', '0.8', null, $landing['actualizado']];
                        }
                    }

                    if ($slug === LandingsSocial::SERVICIO) {
                        foreach (LandingsSocial::todos() as $landing) {
                            $paginas["/servicios/{$slug}/{$landing['slug']}"] = ['monthly', '0.8', null, $landing['actualizado']];
                        }
                    }

                    if ($slug === LandingsAds::SERVICIO) {
                        foreach (LandingsAds::todos() as $landing) {
                            $paginas["/servicios/{$slug}/{$landing['slug']}"] = ['monthly', '0.8', null, $landing['actualizado']];
                        }
                    }

                    if ($slug === LandingsApps::SERVICIO) {
                        foreach (LandingsApps::todos() as $landing) {
                            $paginas["/servicios/{$slug}/{$landing['slug']}"] = ['monthly', '0.8', null, $landing['actualizado']];
                        }
                    }

                    if ($slug === LandingsAutomatizacion::SERVICIO) {
                        foreach (LandingsAutomatizacion::todos() as $landing) {
                            $paginas["/servicios/{$slug}/{$landing['slug']}"] = ['monthly', '0.8', null, $landing['actualizado']];
                        }
                    }

                    // Las landings de ciudad cuelgan de su servicio padre.
                    if ($slug === CiudadesSeo::SERVICIO) {
                        foreach (CiudadesSeo::todos() as $ciudad) {
                            $paginas["/servicios/{$slug}/{$ciudad['slug']}"] = ['monthly', '0.8', null, $ciudad['actualizado']];
                        }
                    }
                }
            }

            // Los detalles de caso van justo despues de su listado. Todos usan
            // la misma plantilla, asi que el lastmod sale de ese unico blade.
            if ($path === '/casos-de-exito') {
                foreach (CasosExito::todos() as $caso) {
                    $paginas["/casos-de-exito/{$caso['slug']}"] = ['monthly', '0.7', 'pages.casos.show'];
                }
            }
        }

        foreach (Paises::todos() as $pais => $datos) {
            foreach ($datos['paginas'] as $slug => $pagina) {
                $paginas[Paises::ruta($pais, $slug)] = ['monthly', '0.8', null, $pagina['actualizado']];
            }

            // Mismo criterio que las legales de México: indexables y en el sitemap
            // con prioridad baja (quien busca «aviso legal RankPro» debe encontrarlo).
            foreach (PaisesLegal::todos()[$pais] ?? [] as $slug => $legal) {
                $paginas[Paises::ruta($pais, $slug)] = ['yearly', '0.3', null, $legal['actualizado']];
            }
        }

        return $paginas + $this->paginasDelBlog();
    }

    /**
     * Vista real que sirve la pagina de un servicio.
     *
     * Solo 4 de los 7 servicios tienen landing propia; el resto se pinta con la
     * plantilla generica pages/servicios/show.blade.php (misma resolucion que
     * PaginasController::serviciosShow). Antes se asumia que siempre existia
     * "pages.servicios.{slug}", asi que para pagespeed-core-web-vitals,
     * analytics-data y social-media el archivo no existia, lastModified()
     * devolvia null y esas tres URLs salian del sitemap SIN <lastmod>.
     */
    private function vistaDeServicio(string $slug): string
    {
        return view()->exists("pages.servicios.{$slug}")
            ? "pages.servicios.{$slug}"
            : 'pages.servicios.show';
    }

    /**
     * Indice del blog, paginas de cluster y articulos publicados.
     *
     * Reglas:
     *  - Solo articulos publicados (el scope ya excluye borrador, archivado y
     *    programado a futuro).
     *  - El lastmod sale de fechaEfectiva(): fecha_actualizacion si existe,
     *    si no la de publicacion.
     *  - Un cluster sin articulos publicados NO entra: seria un listado vacio,
     *    es decir una pagina de baja calidad que solo diluye el rastreo.
     *  - Nunca se emiten URLs paginadas (?page=N): son la misma coleccion
     *    troceada y no aportan nada al indice.
     *
     * @return array<string, array{0: string, 1: string, 2: string|null, 3?: string|null}>
     */
    private function paginasDelBlog(): array
    {
        /** @var Collection<int, Articulo> $articulos */
        $articulos = $this->articulos->newQuery()->publicados()->get();

        $paginas = [];

        // Indice del blog: se actualiza cada vez que se publica o se revisa algo.
        // Sin articulos publicados es un listado vacio (contenido delgado, y la
        // vista lo marca noindex), asi que no se ofrece a los buscadores.
        if ($articulos->isNotEmpty()) {
            $paginas['/blog'] = ['weekly', '0.8', 'pages.blog.index', $this->fechaMasReciente($articulos)];
        }

        foreach (Clusters::slugs() as $cluster) {
            $delCluster = $articulos->where('cluster', $cluster);

            if ($delCluster->isEmpty()) {
                continue;
            }

            $paginas["/blog/categoria/{$cluster}"] = [
                'weekly', '0.5', null, $this->fechaMasReciente($delCluster),
            ];
        }

        foreach ($articulos as $articulo) {
            $paginas["/blog/{$articulo->slug}"] = [
                'monthly', '0.7', null, $this->comoW3c($articulo->fechaEfectiva()),
            ];
        }

        return $paginas;
    }

    /**
     * Fecha efectiva mas reciente de una coleccion de articulos, en W3C.
     * Null si la coleccion esta vacia: no se inventan fechas.
     *
     * @param  Collection<int, Articulo>  $articulos
     */
    private function fechaMasReciente(Collection $articulos): ?string
    {
        $fechas = $articulos
            ->map(static fn (Articulo $a) => $a->fechaEfectiva())
            ->filter()
            ->sortDesc();

        return $this->comoW3c($fechas->first());
    }

    private function comoW3c(?\DateTimeInterface $fecha): ?string
    {
        return $fecha?->format('Y-m-d');
    }

    /**
     * Fecha de ultima modificacion (W3C) tomada del archivo blade de la vista.
     * Devuelve null si la vista no existe: NO se inventan fechas.
     */
    private function lastModified(?string $view): ?string
    {
        if ($view === null) {
            return null;
        }

        if (isset(self::FECHAS_VISTA[$view])) {
            return self::FECHAS_VISTA[$view];
        }

        $file = resource_path('views/' . str_replace('.', '/', $view) . '.blade.php');

        if (! is_file($file)) {
            return null;
        }

        $time = @filemtime($file);

        return $time ? date('Y-m-d', $time) : null;
    }
}
