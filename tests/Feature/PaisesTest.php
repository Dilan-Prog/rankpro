<?php

namespace Tests\Feature;

use App\Support\Paises;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Versiones por país (piloto: España, /es-es). */
class PaisesTest extends TestCase
{
    use RefreshDatabase;

    /** @return list<array{0: string, 1: string, 2: array<string, mixed>, 3: array<string, mixed>}> */
    private function paginas(): array
    {
        $salida = [];
        foreach (Paises::todos() as $pais => $datos) {
            foreach ($datos['paginas'] as $slug => $pagina) {
                $salida[] = [Paises::ruta($pais, $slug), $slug, $pagina, $datos];
            }
        }

        return $salida;
    }

    /** @return array<string, string> */
    private function hreflang(string $html): array
    {
        preg_match_all('/<link rel="alternate" hreflang="([^"]+)" href="([^"]+)">/', $html, $m);

        return array_combine($m[1], $m[2]);
    }

    public function test_idioma_canonica_y_locale_son_del_pais(): void
    {
        foreach ($this->paginas() as [$ruta, , , $pais]) {
            $this->get($ruta)->assertOk()
                ->assertSee('<html lang="'.$pais['idioma'].'">', false)
                ->assertSee('<link rel="canonical" href="'.url($ruta).'">', false)
                ->assertSee('content="'.str_replace('-', '_', $pais['idioma']).'"', false)
                ->assertDontSee('LocalBusiness')
                // Mismo marco que México: agenda y contacto (decisión 2026-11-29).
                ->assertSee('href="'.route('agendar.mostrar').'"', false)
                ->assertSee('href="'.route('contacto').'"', false)
                // Los casos son de México y deben decir dónde están.
                ->assertSee('Proyectos que ya hemos hecho en México')
                ->assertSee('Hotel Fratelli · Aguascalientes, México');
        }

        $this->get('/')->assertSee('<html lang="es-MX">', false)->assertSee('content="es_MX"', false);
    }

    public function test_hreflang_es_reciproco_y_apunta_a_paginas_que_existen(): void
    {
        foreach ($this->paginas() as [$ruta, , $pagina, $pais]) {
            $aqui = $this->hreflang($this->get($ruta)->getContent());

            // Sin equivalente en México: sin hreflang, y su página padre la enlaza.
            if (($pagina['equivale'] ?? null) === null) {
                $this->assertSame([], $aqui, $ruta);
                $this->assertArrayHasKey($pagina['padre'] ?? '', $pais['paginas'], "$ruta necesita un padre válido.");
                $this->get(Paises::ruta($pais['slug'], $pagina['padre']))->assertSee('href="'.url($ruta).'"', false);

                continue;
            }

            $mexico = $this->get($pagina['equivale'])->assertOk()->getContent();

            $this->assertSame($aqui, $this->hreflang($mexico), $ruta);
            $this->assertSame(url($ruta), $aqui[$pais['idioma']]);
            $this->assertSame($aqui['es-MX'], $aqui['x-default']);
            preg_match('/rel="canonical" href="([^"]+)"/', $mexico, $m);
            $this->assertSame($m[1], $aqui['es-MX'], 'El hreflang debe ser la URL canónica.');
        }

        $this->assertSame([], $this->hreflang($this->get('/nosotros')->getContent()));
    }

    public function test_rutas_desconocidas_dan_404_sin_hreflang(): void
    {
        foreach (['/es-es/no-existe', '/es-co/no-existe', '/es-mx', '/es-uy', '/es-xx/agencia-seo'] as $ruta) {
            $this->assertSame([], $this->hreflang($this->get($ruta)->assertNotFound()->getContent()));
        }
    }

    public function test_sitemap_llms_y_enlace_en_el_pie(): void
    {
        $sitemap = $this->get('/sitemap.xml')->getContent();
        $llms = $this->get('/llms.txt')->getContent();

        foreach ($this->paginas() as [$ruta]) {
            $this->assertStringContainsString('<loc>'.url($ruta).'</loc>', $sitemap);
            $this->assertStringContainsString('('.url($ruta).')', $llms);
        }

        $this->get('/')->assertSee('href="'.url('/es-es').'"', false);
        $this->get('/es-es')->assertSee('href="'.url('/es-es/agencia-seo').'"', false);
    }

    public function test_schema_del_pais_y_faq_identica_a_lo_visible(): void
    {
        foreach ($this->paginas() as [$ruta, $slug, , $pais]) {
            $html = $this->get($ruta)->getContent();
            preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $m);
            $nodos = collect($m[1])->flatMap(fn ($json) => json_decode($json, true)['@graph'] ?? []);

            if ($slug !== '') {
                $this->assertSame($pais['nombre'], $nodos->firstWhere('@type', 'Service')['areaServed']['name']);
            }

            preg_match_all('/cv-faq__trigger.*?<span>(.*?)<\/span>.*?cv-faq__panel[^>]*>\s*<p>(.*?)<\/p>/s', $html, $v, PREG_SET_ORDER);
            $this->assertSame(
                array_map(fn ($x) => [html_entity_decode($x[1], ENT_QUOTES), html_entity_decode($x[2], ENT_QUOTES)], $v),
                array_map(fn ($q) => [$q['name'], $q['acceptedAnswer']['text']], $nodos->firstWhere('@type', 'FAQPage')['mainEntity']),
            );
        }
    }

    public function test_extension_vocabulario_y_sin_datos_inventados(): void
    {
        foreach ($this->paginas() as [$ruta, $slug, , $pais]) {
            $texto = $this->texto($ruta);
            preg_match_all('/\S*[\p{L}\p{N}]\S*/u', $texto, $palabras);

            $this->assertGreaterThanOrEqual($slug === '' ? 450 : 750, count($palabras[0]), $ruta);
            // Sin precios ni plazos en ninguna moneda...
            $this->assertDoesNotMatchRegularExpression('/[$€]\s?\d|\d\s?€|\d+\s+(semanas|meses|días)|MXN/iu', $texto, $ruta);
            // ...ni el vocabulario que no se usa en ese país (Paises::todos()['prohibido']).
            $this->assertDoesNotMatchRegularExpression($pais['prohibido'], $texto, $ruta);
            $this->assertStringContainsString('México', $texto, 'Debe decir dónde está el equipo.');
        }
    }

    /** Menos de 10 % de frases iguales con su equivalente y con las otras páginas del país. */
    public function test_no_repite_frases(): void
    {
        foreach ($this->paginas() as [$ruta, , $pagina]) {
            $propias = $this->frases($ruta);
            $otras = array_diff(array_column($this->paginas(), 0), [$ruta]);

            foreach (array_filter([$pagina['equivale'] ?? null, ...$otras]) as $otra) {
                $comunes = array_intersect($propias, $this->frases($otra));
                $this->assertLessThan(0.10, count($comunes) / count($propias), "$ruta / $otra: ".implode(' | ', $comunes));
            }
        }
    }

    private function principal(string $url): string
    {
        preg_match('/<main[^>]*>(.*)<\/main>/s', $this->get($url)->getContent(), $m);

        // Los bloques de marco (casos, guías, otros servicios) se repiten en
        // todas las páginas a propósito: no cuentan como texto propio.
        return preg_replace(['/<!--comun-->.*?<!--\/comun-->/s', '/<nav.*?<\/nav>/s', '/<svg.*?<\/svg>/s', '/<script.*?<\/script>/s'], ' ', $m[1]);
    }

    private function texto(string $url): string
    {
        return html_entity_decode(strip_tags(str_replace('<', ' <', $this->principal($url))), ENT_QUOTES);
    }

    /** @return list<string> */
    private function frases(string $url): array
    {
        $texto = html_entity_decode(strip_tags(preg_replace('/<\/(p|h1|h2|h3|li|div|span|button|a)>/', "\n", $this->principal($url))), ENT_QUOTES);

        return collect(preg_split('/\n\s*|(?<=[.?!:;])\s+| · /u', $texto))
            ->map(fn ($f) => mb_strtolower(trim(preg_replace('/\s+/u', ' ', $f))))
            ->filter(fn ($f) => count(explode(' ', $f)) >= 4)
            ->unique()->values()->all();
    }
}
