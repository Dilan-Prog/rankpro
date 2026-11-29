<?php

namespace Tests\Feature;

use App\Support\Paises;
use App\Support\PaisesLegal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Legales propias de España (/es-es/aviso-legal...), su pie y su banner de cookies.
 *
 * Decisión de indexación: igual que las legales de México, son indexables y van
 * al sitemap, pero sin hreflang (no tienen equivalente en México).
 */
class PaisesLegalTest extends TestCase
{
    use RefreshDatabase;

    private const LEGALES_MEXICO = ['legal.terminos', 'legal.privacidad', 'legal.cookies'];

    /** @return list<array{0: string, 1: array<string, string>, 2: array<string, mixed>}> */
    private function legales(): array
    {
        $salida = [];
        foreach (PaisesLegal::todos() as $pais => $paginas) {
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

    public function test_las_cuatro_legales_responden_con_idioma_y_canonica_del_pais(): void
    {
        $this->assertCount(4, $this->legales());

        foreach ($this->legales() as [$ruta, $legal, $pais]) {
            $this->get($ruta)->assertOk()
                ->assertSee('<html lang="'.$pais['idioma'].'">', false)
                ->assertSee('<link rel="canonical" href="'.url($ruta).'">', false)
                ->assertSee('content="es_ES"', false)
                ->assertSee('<h1>'.$legal['nombre'].'</h1>', false)
                ->assertSee('pendiente de revisión legal')
                // Los datos que faltan se ven; no se inventan.
                ->assertSee('[COMPLETAR');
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

    public function test_las_legales_no_aparecen_en_el_hreflang(): void
    {
        foreach ($this->legales() as [$ruta]) {
            $this->get($ruta)->assertDontSee('hreflang=', false);
            $this->assertSame([], Paises::alternativas($ruta));
        }

        // Ni en el de las páginas comerciales del país.
        $html = $this->get('/es-es')->getContent();
        foreach ($this->legales() as [$ruta]) {
            $this->assertStringNotContainsString('hreflang="es-ES" href="'.url($ruta).'"', $html);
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

    public function test_el_pie_de_espana_enlaza_a_sus_legales_y_no_a_las_de_mexico(): void
    {
        $urls = ['/es-es', '/es-es/agencia-seo', ...array_column($this->legales(), 0)];

        foreach ($urls as $url) {
            $pie = $this->pie($url);

            foreach ($this->legales() as [$ruta]) {
                $this->assertStringContainsString('href="'.url($ruta).'"', $pie, "El pie de {$url} no enlaza a {$ruta}.");
            }
            foreach (self::LEGALES_MEXICO as $nombre) {
                $this->assertStringNotContainsString('href="'.route($nombre).'"', $pie, "El pie de {$url} enlaza a la legal mexicana {$nombre}.");
            }
        }

        // México conserva las suyas.
        $pieMexico = $this->pie('/');
        foreach (self::LEGALES_MEXICO as $nombre) {
            $this->assertStringContainsString('href="'.route($nombre).'"', $pieMexico);
        }
    }

    public function test_el_banner_de_espana_enlaza_a_sus_politicas_y_sus_botones_pesan_igual(): void
    {
        $this->conMedicion();
        $html = $this->get('/es-es')->assertOk()->getContent();

        preg_match('/<div class="cookie-banner".*?<\/button>\s*<\/div>/s', $html, $m);
        $banner = $m[0] ?? '';

        $this->assertStringContainsString('href="'.url('/es-es/politica-de-cookies').'"', $banner);
        $this->assertStringContainsString('href="'.url('/es-es/politica-de-privacidad').'"', $banner);
        $this->assertStringNotContainsString('href="'.route('legal.cookies').'"', $banner);

        preg_match('/<button type="button" class="([^"]+)" data-cookie-rechazar>\s*Rechazar\s*</', $banner, $rechazar);
        preg_match('/<button type="button" class="([^"]+)" data-cookie-aceptar>\s*Aceptar\s*</', $banner, $aceptar);
        $this->assertNotEmpty($rechazar[1] ?? null, 'Falta el botón «Rechazar».');
        $this->assertNotEmpty($aceptar[1] ?? null, 'Falta el botón «Aceptar».');
        $this->assertSame($rechazar[1], $aceptar[1], 'La AEPD no permite destacar «Aceptar» sobre «Rechazar».');
    }

    public function test_el_banner_de_mexico_no_cambia(): void
    {
        $this->conMedicion();

        $this->get('/')
            ->assertSee('href="'.route('legal.cookies').'"', false)
            ->assertSee('Solo lo necesario')
            ->assertSee('Aceptar todas')
            ->assertDontSee('/es-es/politica-de-cookies', false);
    }

    public function test_configurar_cookies_esta_en_el_pie_de_mexico_y_de_espana(): void
    {
        $this->conMedicion();

        foreach (['/', '/es-es', '/es-es/politica-de-cookies'] as $url) {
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

        $this->get('/es-es')
            ->assertDontSee('data-cookie-banner', false)
            ->assertDontSee('data-cookie-configurar', false);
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
        foreach (['/es-mx/aviso-legal', '/es-es/aviso-legal-2', '/es-es/aviso-de-privacidad'] as $ruta) {
            $this->get($ruta)->assertNotFound();
        }
    }
}
