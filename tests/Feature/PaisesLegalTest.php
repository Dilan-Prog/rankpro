<?php

namespace Tests\Feature;

use App\Support\Paises;
use App\Support\PaisesLegal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Legales propias de cada país (/es-es/aviso-legal, /es-co/aviso-de-privacidad...),
 * su pie y su banner de cookies.
 *
 * Decisión de indexación: igual que las legales de México, son indexables y van
 * al sitemap, pero sin hreflang (no tienen equivalente en México ni entre sí).
 *
 * Los tests de Colombia no leen el texto de sus páginas comerciales: mientras se
 * redactan pueden tener «PENDIENTE» y eso lo vigila PaisesTest, no este.
 */
class PaisesLegalTest extends TestCase
{
    use RefreshDatabase;

    private const LEGALES_MEXICO = ['legal.terminos', 'legal.privacidad', 'legal.cookies'];

    /** Una página de servicio por país, para comprobar el pie fuera de la portada. */
    private const PAGINA_SERVICIO = ['es-es' => 'agencia-seo', 'es-co' => 'agencia-seo', 'es-ec' => 'agencia-seo', 'es-ar' => 'agencia-seo', 'es-cl' => 'agencia-seo', 'es-pe' => 'agencia-seo'];

    /** @return list<array{0: string, 1: array<string, string>, 2: array<string, mixed>}> */
    private function legales(?string $soloPais = null): array
    {
        $salida = [];
        foreach (PaisesLegal::todos() as $pais => $paginas) {
            if ($soloPais !== null && $pais !== $soloPais) {
                continue;
            }
            foreach ($paginas as $slug => $legal) {
                $salida[] = [Paises::ruta($pais, $slug), $legal, Paises::todos()[$pais]];
            }
        }

        return $salida;
    }

    /** Medición activa: sin ella no se emiten ni el banner ni «Configurar cookies». */
    private function conMedicion(): void
    {
        config(['app.env' => 'production', 'analytics.gtm_id' => 'GTM-XXXXXXX']);
    }

    private function pie(string $url): string
    {
        preg_match('/<footer class="site-footer">(.*?)<\/footer>/s', $this->get($url)->getContent(), $m);

        return $m[1] ?? '';
    }

    private function banner(string $url): string
    {
        preg_match('/<div class="cookie-banner".*?<\/button>\s*<\/div>/s', $this->get($url)->assertOk()->getContent(), $m);

        return $m[0] ?? '';
    }

    public function test_espana_y_colombia_tienen_sus_cuatro_legales(): void
    {
        $this->assertSame(
            ['aviso-legal', 'politica-de-privacidad', 'politica-de-cookies', 'condiciones-de-contratacion'],
            array_keys(PaisesLegal::todos()['es-es'])
        );
        $this->assertSame(
            ['politica-de-privacidad', 'aviso-de-privacidad', 'politica-de-cookies', 'terminos-y-condiciones'],
            array_keys(PaisesLegal::todos()['es-co'])
        );
        $this->assertSame('Política de tratamiento de datos personales', PaisesLegal::todos()['es-co']['politica-de-privacidad']['nombre']);
    }

    public function test_las_legales_responden_con_idioma_y_canonica_del_pais(): void
    {
        foreach ($this->legales() as [$ruta, $legal, $pais]) {
            $this->get($ruta)->assertOk()
                ->assertSee('<html lang="'.$pais['idioma'].'">', false)
                ->assertSee('<link rel="canonical" href="'.url($ruta).'">', false)
                ->assertSee('content="'.str_replace('-', '_', $pais['idioma']).'"', false)
                ->assertSee('<h1>'.$legal['nombre'].'</h1>', false)
                ->assertSee('pendiente de revisión legal')
                // Ya no quedan datos por completar a la vista (resueltos con fuentes el 2026-11-30).
                ->assertDontSee('[COMPLETAR');
        }

        // Colombia en concreto: es-CO y no el es-ES heredado de España.
        $this->get('/es-co/politica-de-privacidad')->assertSee('<html lang="es-CO">', false);
    }

    public function test_las_legales_de_colombia_cubren_lo_que_pide_la_ley(): void
    {
        $this->get('/es-co/politica-de-privacidad')->assertOk()
            ->assertSee('Ley 1581 de 2012')
            ->assertSee('Decreto 1377 de 2013')
            ->assertSee('diez (10) días hábiles')
            ->assertSee('quince (15) días hábiles')
            ->assertSee('Superintendencia de Industria y Comercio')
            ->assertSee('Registro Nacional de Bases de Datos');

        $this->get('/es-co/terminos-y-condiciones')->assertOk()
            ->assertSee('cinco (5) días hábiles')
            ->assertSee('art. 47 de la Ley 1480 de 2011')
            ->assertSee('art. 51 de la Ley 1480 de 2011')
            ->assertSee('Ley 527 de 1999');

        // Mismo inventario real de cookies que España.
        $this->get('/es-co/politica-de-cookies')->assertOk()
            ->assertSee('_ga')
            ->assertSee('_gcl_au')
            ->assertSee('rankpro_consent')
            ->assertSee('Configurar cookies');

        $this->get('/es-co/aviso-de-privacidad')->assertOk()
            ->assertSee('href="'.url('/es-co/politica-de-privacidad').'"', false);
    }

    public function test_las_legales_de_colombia_usan_vocabulario_de_colombia(): void
    {
        foreach ($this->legales('es-co') as [$ruta, , $pais]) {
            preg_match('/<main>(.*?)<\/main>/s', $this->get($ruta)->getContent(), $m);
            $texto = html_entity_decode(strip_tags($m[1] ?? ''), ENT_QUOTES, 'UTF-8');

            $this->assertNotSame('', trim($texto), $ruta);
            $this->assertDoesNotMatchRegularExpression($pais['prohibido'], $texto, $ruta);
            // Ni leyes de España colándose desde la plantilla.
            $this->assertDoesNotMatchRegularExpression('/\bRGPD\b|\bLSSI\b|\bAEPD\b|\bLOPDGDD\b|\bTRLGDCU\b|\bNIF\b/u', $texto, $ruta);
        }
    }

    public function test_no_estan_en_las_paginas_comerciales_del_pais(): void
    {
        foreach (PaisesLegal::todos() as $pais => $paginas) {
            foreach (array_keys($paginas) as $slug) {
                $this->assertNull(Paises::encontrar($pais, $slug), "{$slug} no debe estar en Paises::paginas().");
            }
        }
    }

    /**
     * El contenedor de GTM publica GA4 y Microsoft Clarity en todo el sitio, también
     * en los países. Si una política de cookies no lista las de Clarity, informa mal
     * de lo que se instala y el consentimiento deja de ser informado.
     */
    public function test_las_politicas_de_cada_pais_declaran_clarity(): void
    {
        foreach (array_keys(PaisesLegal::todos()) as $pais) {
            $this->get(PaisesLegal::url($pais, 'politica-de-cookies'))->assertOk()
                ->assertSee('<code>_clck</code>', false)
                ->assertSee('<code>_clsk</code>', false)
                ->assertSee('Microsoft Clarity')
                ->assertDontSee('solo carga Google Analytics 4');
            $this->get(PaisesLegal::url($pais, 'politica-de-privacidad'))->assertOk()
                ->assertSee('<strong>Microsoft Clarity</strong>', false);
        }
    }

    public function test_las_legales_no_aparecen_en_el_hreflang(): void
    {
        foreach ($this->legales() as [$ruta]) {
            $this->get($ruta)->assertDontSee('hreflang=', false);
            $this->assertSame([], Paises::alternativas($ruta));
        }

        // Ni en el de las páginas comerciales de ningún país.
        foreach (array_keys(PaisesLegal::todos()) as $pais) {
            $html = $this->get(Paises::ruta($pais))->getContent();
            foreach ($this->legales() as [$ruta]) {
                $this->assertStringNotContainsString('href="'.url($ruta).'" hreflang', $html);
                $this->assertDoesNotMatchRegularExpression('/hreflang="[^"]+" href="'.preg_quote(url($ruta), '/').'"/', $html);
            }
        }
    }

    public function test_son_indexables_y_van_al_sitemap(): void
    {
        config(['seo.indexable' => true]);
        $sitemap = $this->get('/sitemap.xml')->getContent();

        foreach ($this->legales() as [$ruta]) {
            $this->get($ruta)->assertSee('<meta name="robots" content="'.config('seo.robots_index').'">', false);
            $this->assertStringContainsString('<loc>'.url($ruta).'</loc>', $sitemap);
        }
    }

    public function test_el_pie_de_cada_pais_enlaza_a_sus_legales_y_no_a_las_de_otros(): void
    {
        foreach (array_keys(PaisesLegal::todos()) as $pais) {
            $propias = array_column($this->legales($pais), 0);
            $ajenas = array_diff(array_column($this->legales(), 0), $propias);
            $urls = [Paises::ruta($pais), Paises::ruta($pais, self::PAGINA_SERVICIO[$pais]), ...$propias];

            foreach ($urls as $url) {
                $pie = $this->pie($url);

                foreach ($propias as $ruta) {
                    $this->assertStringContainsString('href="'.url($ruta).'"', $pie, "El pie de {$url} no enlaza a {$ruta}.");
                }
                foreach ($ajenas as $ruta) {
                    $this->assertStringNotContainsString('href="'.url($ruta).'"', $pie, "El pie de {$url} enlaza a la legal de otro país {$ruta}.");
                }
                foreach (self::LEGALES_MEXICO as $nombre) {
                    $this->assertStringNotContainsString('href="'.route($nombre).'"', $pie, "El pie de {$url} enlaza a la legal mexicana {$nombre}.");
                }
            }
        }

        // México conserva las suyas.
        $pieMexico = $this->pie('/');
        foreach (self::LEGALES_MEXICO as $nombre) {
            $this->assertStringContainsString('href="'.route($nombre).'"', $pieMexico);
        }
    }

    public function test_el_banner_de_cada_pais_enlaza_a_sus_politicas_y_sus_botones_pesan_igual(): void
    {
        $this->conMedicion();

        $esperado = [
            'es-es' => ['politica-de-cookies', 'politica-de-privacidad'],
            'es-co' => ['politica-de-cookies', 'politica-de-privacidad', 'aviso-de-privacidad'],
        ];

        foreach ($esperado as $pais => $slugs) {
            $banner = $this->banner(Paises::ruta($pais));

            foreach ($slugs as $slug) {
                $this->assertStringContainsString('href="'.PaisesLegal::url($pais, $slug).'"', $banner, "{$pais}: falta {$slug}.");
            }
            $this->assertStringNotContainsString('href="'.route('legal.cookies').'"', $banner);
            $this->assertStringNotContainsString('href="'.route('legal.privacidad').'"', $banner);

            preg_match('/<button type="button" class="([^"]+)" data-cookie-rechazar>\s*Rechazar\s*</', $banner, $rechazar);
            preg_match('/<button type="button" class="([^"]+)" data-cookie-aceptar>\s*Aceptar\s*</', $banner, $aceptar);
            $this->assertNotEmpty($rechazar[1] ?? null, "{$pais}: falta el botón «Rechazar».");
            $this->assertNotEmpty($aceptar[1] ?? null, "{$pais}: falta el botón «Aceptar».");
            $this->assertSame($rechazar[1], $aceptar[1], "{$pais}: «Aceptar» no puede pesar más que «Rechazar».");
        }
    }

    public function test_cada_banner_habla_como_su_pais(): void
    {
        $this->conMedicion();

        $espana = $this->banner('/es-es');
        $this->assertStringContainsString('Tu privacidad', $espana);
        $this->assertStringContainsString('si las aceptas', $espana);
        $this->assertStringNotContainsString('/es-co/', $espana);

        $colombia = $this->banner('/es-co');
        $this->assertStringContainsString('Su privacidad', $colombia);
        $this->assertStringContainsString('política de tratamiento de datos personales', $colombia);
        $this->assertStringNotContainsString('/es-es/', $colombia);
        $this->assertDoesNotMatchRegularExpression('/\baceptas\b|\bpuedes\b|\bvosotros\b/u', $colombia);
    }

    public function test_el_banner_de_mexico_no_cambia(): void
    {
        $this->conMedicion();

        $this->get('/')
            ->assertSee('href="'.route('legal.cookies').'"', false)
            ->assertSee('Solo lo necesario')
            ->assertSee('Aceptar todas')
            ->assertDontSee('/es-es/politica-de-cookies', false)
            ->assertDontSee('/es-co/politica-de-cookies', false);
    }

    public function test_configurar_cookies_esta_en_el_pie_de_mexico_y_de_cada_pais(): void
    {
        $this->conMedicion();

        foreach (['/', '/es-es', '/es-es/politica-de-cookies', '/es-co', '/es-co/politica-de-cookies'] as $url) {
            $this->assertMatchesRegularExpression(
                '/<button type="button"[^>]*data-cookie-configurar[^>]*>Configurar cookies<\/button>/',
                $this->pie($url),
                "Falta «Configurar cookies» en el pie de {$url}."
            );
        }
    }

    public function test_sin_medicion_no_hay_banner_ni_boton_de_configurar(): void
    {
        config(['analytics.gtm_id' => null, 'analytics.google_ads_id' => null]);

        foreach (['/es-es', '/es-co'] as $url) {
            $this->get($url)
                ->assertDontSee('data-cookie-banner', false)
                ->assertDontSee('data-cookie-configurar', false);
        }
    }

    public function test_antes_de_aceptar_todo_esta_denegado_y_solo_hay_cookies_tecnicas(): void
    {
        $this->conMedicion();
        $respuesta = $this->get('/es-es');
        $html = $respuesta->getContent();

        // Consent Mode por defecto declarado ANTES de cargar GTM, y todo en denied salvo seguridad.
        $this->assertLessThan(
            strpos($html, 'googletagmanager.com/gtm.js'),
            strpos($html, "gtag('consent', 'default'")
        );
        foreach (config('analytics.consent_por_defecto') as $senal => $valor) {
            $this->assertSame($senal === 'security_storage' ? 'granted' : 'denied', $valor, $senal);
        }

        // El servidor solo pone la sesión y el token CSRF (técnicas, exentas).
        $nombres = array_map(fn ($c) => $c->getName(), $respuesta->headers->getCookies());
        $this->assertEqualsCanonicalizing([config('session.cookie'), 'XSRF-TOKEN'], $nombres);
    }

    public function test_slugs_legales_de_otro_pais_o_desconocidos_dan_404(): void
    {
        $rutas = [
            '/es-mx/aviso-legal', '/es-es/aviso-legal-2',
            // Slugs de Colombia en España...
            '/es-es/aviso-de-privacidad', '/es-es/terminos-y-condiciones',
            // ...y de España en Colombia.
            '/es-co/aviso-legal', '/es-co/condiciones-de-contratacion',
        ];

        foreach ($rutas as $ruta) {
            $this->get($ruta)->assertNotFound();
        }
    }
    /** Argentina y Perú: el enlace legal obligatorio va en la barra superior de todas sus páginas. */
    public function test_argentina_y_peru_destacan_su_enlace_legal_obligatorio(): void
    {
        foreach (['/es-ar', '/es-ar/community-manager'] as $url) {
            $this->get($url)->assertOk()->assertSee('topbar__link--legal', false)->assertSee('href="'.url('/es-ar/boton-de-arrepentimiento').'"', false);
        }
        $this->get('/es-pe')->assertOk()->assertSee('href="'.url('/es-pe/libro-de-reclamaciones').'"', false);
        $this->get('/es-co')->assertOk()->assertDontSee('topbar__link--legal', false);
        $this->get('/')->assertOk()->assertDontSee('topbar__link--legal', false);
    }
}
