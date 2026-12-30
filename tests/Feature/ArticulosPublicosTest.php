<?php

namespace Tests\Feature;

use App\Models\Articulo;
use App\Support\Blog\ArticulosPublicos;
use App\Support\ServiciosPorCiudad;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Caché de artículos del sitio público y enlaces entre landings de una ciudad. */
class ArticulosPublicosTest extends TestCase
{
    use RefreshDatabase;

    /** Simula el rechazo del hosting en toda consulta a partir de aquí. */
    private function tirarBase(): void
    {
        DB::connection()->beforeExecuting(function (string $sql): void {
            throw new QueryException('mysql', $sql, [], new \PDOException('SQLSTATE[HY000] [2002] Operation not permitted'));
        });
    }

    public function test_una_pagina_caliente_no_consulta_la_base(): void
    {
        $articulo = Articulo::factory()->delCluster('seo-organico')->create();
        $urls = ['/blog', '/blog/categoria/seo-organico', '/blog/'.$articulo->slug, '/servicios/seo-organico', '/servicios/seo-organico/cdmx'];

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }

        DB::enableQueryLog();

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }

        $this->assertSame([], DB::getQueryLog());
    }

    public function test_con_la_copia_caducada_y_la_base_caida_sirve_la_anterior(): void
    {
        $articulo = Articulo::factory()->delCluster('seo-organico')->create();
        $this->get('/blog/'.$articulo->slug)->assertOk();

        $this->travel(1)->hours();
        $this->tirarBase();

        $this->get('/blog/'.$articulo->slug)->assertOk()->assertSee($articulo->titulo);
        $this->get('/blog')->assertOk()->assertSee($articulo->titulo);
    }

    public function test_un_articulo_retirado_desaparece_en_el_acto_y_no_vuelve_como_respaldo(): void
    {
        $articulo = Articulo::factory()->delCluster('seo-organico')->create();
        $this->get('/blog/'.$articulo->slug)->assertOk();

        $articulo->update(['estado' => 'borrador']);

        $this->get('/blog/'.$articulo->slug)->assertNotFound();
        $this->get('/blog')->assertDontSee($articulo->titulo);
    }

    public function test_un_programado_sale_cuando_caduca_la_copia(): void
    {
        $articulo = Articulo::factory()->create(['fecha_publicacion' => now()->addDay()->toDateString()]);
        $this->get('/blog/'.$articulo->slug)->assertNotFound();

        $this->travel(2)->days();

        $this->get('/blog/'.$articulo->slug)->assertOk();
    }

    public function test_guardar_en_el_panel_refresca_los_servicios_ligados(): void
    {
        $articulo = Articulo::factory()->delCluster('desarrollo-web')->create();
        $this->assertSame([], ArticulosPublicos::lista()->first()->slugsServicios());

        $this->actingAs(\App\Models\User::factory()->create())
            ->put(route('admin.blog.update', $articulo), [
                'servicios' => ['seo-organico'],
                'estado' => 'publicado',
                'contenido' => str_repeat('Contenido de prueba con suficiente longitud. ', 40),
            ] + $articulo->only(['slug', 'titulo', 'meta_title', 'meta_description', 'resumen', 'cluster', 'autor_id']))
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertSame(['seo-organico'], ArticulosPublicos::lista()->first()->slugsServicios());
    }

    public function test_la_copia_no_guarda_la_contrasena_del_autor(): void
    {
        $articulo = Articulo::factory()->create();

        $this->assertSame(['id', 'name'], array_keys(ArticulosPublicos::encontrar($articulo->slug)->autor->getAttributes()));
    }

    public function test_la_migracion_cambia_solo_los_titulos_iguales_al_h1(): void
    {
        $igual = Articulo::factory()->create(['slug' => 'que-es-seo', 'titulo' => 'Mismo texto', 'meta_title' => 'Mismo texto']);
        $editado = Articulo::factory()->create(['slug' => 'seo-local', 'titulo' => 'Uno', 'meta_title' => 'Editado a mano']);

        $migracion = require database_path('migrations/2026_12_28_100000_diferenciar_meta_title_de_articulos.php');
        $migracion->up();

        $this->assertNotSame('Mismo texto', $igual->fresh()->meta_title);
        $this->assertSame('Editado a mano', $editado->fresh()->meta_title);

        $titulos = (new \ReflectionClassConstant($migracion, 'TITULOS'))->getValue();
        $this->assertCount(31, array_unique($titulos));
        foreach ($titulos as $titulo) {
            $this->assertLessThanOrEqual(60, mb_strlen($titulo), $titulo);
        }
    }

    public function test_las_landings_con_un_solo_enlace_reciben_mas(): void
    {
        $esperados = [
            '/servicios/automatizacion-de-procesos/puebla' => ['/servicios/seo-organico/puebla', '/servicios/desarrollo-web/puebla', '/servicios/social-media/puebla'],
            '/servicios/desarrollo-de-aplicaciones-moviles/queretaro' => ['/servicios/seo-organico/queretaro', '/servicios/desarrollo-web/queretaro'],
            '/servicios/desarrollo-web/tijuana' => ['/servicios/desarrollo-web/cancun', '/servicios/desarrollo-web/guadalajara'],
            '/servicios/sem-google-ads/publicidad-digital' => ['/servicios/social-media', '/blog/categoria/sem-google-ads'],
        ];

        Articulo::factory()->delCluster('sem-google-ads')->create();

        foreach ($esperados as $destino => $origenes) {
            foreach ($origenes as $origen) {
                $this->get($origen)->assertOk()->assertSee('href="'.url($destino).'"', false);
            }
        }

        $this->assertSame([], ServiciosPorCiudad::enlaces('hoteles', 'desarrollo-web'));
    }
}
