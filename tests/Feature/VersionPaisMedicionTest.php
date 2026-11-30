<?php

namespace Tests\Feature;

use App\Support\Paises;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Parámetro `version_pais` de la analítica.
 *
 * Todas las versiones del sitio (México y /es-es, /es-co…) comparten GTM y la
 * propiedad de GA4. Sin este parámetro, separar países obliga a filtrar por ruta
 * en cada reporte, y México no lleva prefijo. El servidor lo imprime antes de
 * cargar GTM para que el primer page_view ya lo lleve.
 */
class VersionPaisMedicionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['analytics.gtm_id' => 'GTM-XXXXXXX', 'app.env' => 'production']);
    }

    public function test_mexico_manda_mx(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertStringContainsString('dataLayer.push({ version_pais: "mx" })', $html);
    }

    public function test_cada_pais_manda_su_codigo_en_sus_paginas_y_legales(): void
    {
        foreach (Paises::todos() as $slug => $pais) {
            $codigo = strtolower($pais['codigo']);

            $this->get('/'.$slug)->assertOk()
                ->assertSee('dataLayer.push({ version_pais: "'.$codigo.'" })', false);
        }

        // Las legales propias del país también son de su versión.
        $this->get('/es-es/aviso-legal')->assertOk()
            ->assertSee('dataLayer.push({ version_pais: "es" })', false);
    }

    public function test_version_pais_va_antes_de_cargar_gtm(): void
    {
        $html = $this->get('/es-co')->getContent();

        $this->assertLessThan(
            strpos($html, 'googletagmanager.com/gtm.js'),
            strpos($html, 'version_pais'),
            'version_pais debe estar en el dataLayer ANTES de cargar GTM, o el primer page_view sale sin ella.'
        );
    }

    public function test_sin_medicion_no_se_emite(): void
    {
        config(['analytics.gtm_id' => null, 'app.env' => 'local']);

        $this->get('/es-co')->assertOk()->assertDontSee('version_pais', false);
    }

    public function test_el_whatsapp_de_cada_columna_del_pie_dice_su_pais(): void
    {
        $respuesta = $this->get('/')->assertOk();

        $respuesta->assertSee('data-ubicacion="footer-pais-mx"', false);

        foreach (Paises::todos() as $pais) {
            $respuesta->assertSee('data-ubicacion="footer-pais-'.strtolower($pais['codigo']).'"', false);
        }
    }
}
