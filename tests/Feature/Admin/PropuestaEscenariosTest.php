<?php

namespace Tests\Feature\Admin;

use App\Enums\EstadoPropuesta;
use App\Models\Cliente;
use App\Models\Propuesta;
use App\Models\User;
use App\Services\Propuestas\GeneradorPdf;
use App\Support\Propuestas\Escenarios;
use App\Support\Propuestas\Plantilla;
use App\Support\Propuestas\Visibilidad;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Comparativo de escenarios de una propuesta: guardado por sección
 * (PATCH secciones/escenarios), normalización para el PDF
 * (Escenarios::normalizar/graficas) y que preview/PDF sigan funcionando con y
 * sin escenarios. Mismo estilo que PropuestasTest.
 */
class PropuestaEscenariosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    // --- helpers -------------------------------------------------------------

    private function propuesta(array $overrides = []): Propuesta
    {
        return Propuesta::create(Plantilla::vacio() + array_merge([
            'cliente_id' => Cliente::factory()->create()->id,
            'titulo' => 'Propuesta de Continuidad SEO',
            'estado' => EstadoPropuesta::Borrador->value,
        ], $overrides));
    }

    private function plan(string $clave, string $nombre, array $overrides = []): array
    {
        return array_merge([
            'clave' => $clave,
            'nombre' => $nombre,
            'lema' => 'Lema de '.$nombre,
            'precio_mensual' => '10000',
            'meses' => '12',
            'meta_m6_min' => '120',
            'meta_m6_max' => '180',
            'meta_m12_min' => '300',
            'meta_m12_max' => '400',
            'incluye' => ['Auditoría técnica', 'Contenido mensual'],
        ], $overrides);
    }

    /** Payload completo como lo manda el editor (números como texto). */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'titulo' => 'Escenarios de inversión',
            'intro' => 'Cuatro caminos posibles.',
            'moneda' => 'MXN',
            'recomendado' => 'rec',
            'base' => [
                'metrica_label' => 'Clics orgánicos al mes',
                'valor_actual' => '100',
                'periodo_actual' => 'Nov 26',
                'etiquetas_meses' => ['Ene 27', 'Feb 27', 'Mar 27', 'Abr 27', 'May 27', 'Jun 27', 'Jul 27', 'Ago 27', 'Sep 27', 'Oct 27', 'Nov 27', 'Dic 27'],
                'ingreso_anual' => '2000000',
            ],
            'planes' => [
                $this->plan('cons', 'Conservador', ['precio_mensual' => '8000', 'arranque' => '5000']),
                $this->plan('crec', 'Crecimiento', ['impacto_anio1_pct' => '5', 'impacto_anio2_pct' => '9']),
                $this->plan('rec', 'Recomendado', ['precio_mensual' => '15000', 'meta_m6_min' => '200', 'meta_m6_max' => '200']),
                $this->plan('agr', 'Agresivo', ['precio_mensual' => '25000', 'meses' => '6']),
            ],
            'matriz' => [
                ['concepto' => 'Horas al mes', 'valores' => ['10', '20']],
            ],
            'distribucion' => [
                'titulo' => 'Dónde se invierten las horas',
                'centro_label' => 'horas',
                'items' => [
                    ['etiqueta' => 'Contenido', 'valor' => '20', 'nota' => ''],
                    ['etiqueta' => 'Técnico', 'valor' => '10', 'nota' => 'auditoría'],
                ],
            ],
            'continuidad' => [
                'titulo' => 'Con vs. sin continuidad',
                'texto' => 'Si se detiene, la curva cae.',
                'etiquetas' => ['M1', 'M2', 'M3', 'M4'],
                'serie_con' => ['100', '120', '140', '160'],
                'serie_sin' => ['100', '95', '85', '70'],
                'corte_indice' => 1,
                'opciones' => [
                    ['nombre' => 'Mantenimiento', 'precio_mensual' => '6000', 'descripcion' => 'Lo mínimo.'],
                ],
            ],
            'supuestos' => 'Proyecciones estimadas.',
        ], $overrides);
    }

    private function patchEscenarios(Propuesta $propuesta, array $payload)
    {
        return $this->actingAs(User::factory()->create())->patchJson(
            route('admin.propuestas.secciones.actualizar', [$propuesta, 'escenarios']),
            $payload
        );
    }

    private function graficasDisponibles(): bool
    {
        return class_exists(\App\Support\Graficas\Paleta::class)
            && class_exists(\App\Support\Graficas\Tendencia::class);
    }

    // --- PATCH secciones/escenarios -------------------------------------------

    public function test_patch_escenarios_persists_into_the_escenarios_column(): void
    {
        $propuesta = $this->propuesta();

        $this->patchEscenarios($propuesta, $this->payload())
            ->assertOk()
            ->assertJsonPath('planes.2.clave', 'rec')
            ->assertJsonPath('base.periodo_actual', 'Nov 26');

        $guardado = $propuesta->fresh()->escenarios;

        $this->assertCount(4, $guardado['planes']);
        $this->assertSame('rec', $guardado['recomendado']);
        $this->assertSame('5000', $guardado['planes'][0]['arranque']);
    }

    public function test_patch_escenarios_rejects_more_than_four_planes(): void
    {
        $propuesta = $this->propuesta();
        $payload = $this->payload();
        $payload['planes'][] = $this->plan('extra', 'Extra');

        $this->patchEscenarios($propuesta, $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors('planes');

        $this->assertNull($propuesta->fresh()->escenarios);
    }

    public function test_patch_escenarios_rejects_non_numeric_prices_and_months_out_of_range(): void
    {
        $propuesta = $this->propuesta();
        $payload = $this->payload();
        $payload['planes'][0]['precio_mensual'] = 'mucho';
        $payload['planes'][1]['meses'] = 48;

        $this->patchEscenarios($propuesta, $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['planes.0.precio_mensual', 'planes.1.meses']);
    }

    public function test_patch_escenarios_requires_clave_when_the_plan_has_a_name(): void
    {
        $propuesta = $this->propuesta();
        $payload = $this->payload();
        $payload['planes'][0]['clave'] = '';

        $this->patchEscenarios($propuesta, $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors('planes.0.clave');
    }

    public function test_patch_escenarios_requires_authentication(): void
    {
        $propuesta = $this->propuesta();

        $this->patchJson(route('admin.propuestas.secciones.actualizar', [$propuesta, 'escenarios']), $this->payload())
            ->assertStatus(401);
    }

    public function test_store_does_not_seed_escenarios_and_show_passes_the_skeleton(): void
    {
        $propuesta = $this->propuesta();

        $this->assertNull($propuesta->escenarios);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.propuestas.show', $propuesta))
            ->assertOk()
            ->assertViewHas('escenarios', Escenarios::vacio());
    }

    // --- Visibilidad -----------------------------------------------------------

    public function test_visibilidad_catalog_has_the_escenarios_section_and_blocks(): void
    {
        $claves = array_keys(Visibilidad::dePestana('escenarios'));

        $this->assertSame([
            'escenarios', 'escenarios.planes', 'escenarios.matriz',
            'escenarios.graficas', 'escenarios.impacto', 'escenarios.continuidad',
        ], $claves);
        $this->assertSame('escenarios', Visibilidad::seccionDe('escenarios.matriz'));

        $propuesta = $this->propuesta(['visibilidad' => ['escenarios' => false, 'escenarios.matriz' => true]]);
        $this->assertFalse($propuesta->visible('escenarios.matriz'));
    }

    // --- normalizar() -----------------------------------------------------------

    public function test_normalizar_null_is_inactive_with_empty_defaults(): void
    {
        $n = Escenarios::normalizar(null);

        $this->assertFalse($n['activo']);
        $this->assertSame([], $n['planes']);
        $this->assertNull($n['recomendado']);
        $this->assertSame('MXN', $n['moneda']);
        $this->assertNull($n['distribucion']);
        $this->assertNull($n['continuidad']);
        $this->assertSame([], $n['base']['etiquetas_meses']);
    }

    public function test_normalizar_ignores_plans_without_name(): void
    {
        $n = Escenarios::normalizar(['planes' => [['clave' => 'a', 'nombre' => ''], ['clave' => 'b', 'nombre' => '  ']]]);

        $this->assertFalse($n['activo']);
        $this->assertSame([], $n['planes']);
    }

    public function test_normalizar_computes_inversion_metas_and_textos(): void
    {
        $n = Escenarios::normalizar($this->payload());
        [$cons, $crec, $rec, $agr] = $n['planes'];

        $this->assertTrue($n['activo']);
        // arranque + precio × meses
        $this->assertSame(5000.0 + 8000.0 * 12, $cons['inversion_anual']);
        $this->assertSame(5000.0, $cons['arranque']);
        $this->assertSame(0.0, $crec['arranque']);
        $this->assertSame(25000.0 * 6, $agr['inversion_anual']);
        $this->assertSame(6, $agr['meses']);

        $this->assertSame([120.0, 180.0], $cons['meta_m6']);
        $this->assertSame('120–180', $cons['meta_m6_texto']);
        $this->assertSame('300–400', $cons['meta_m12_texto']);
        $this->assertSame('200', $rec['meta_m6_texto']);

        $this->assertSame([5.0, 9.0], $crec['impacto_pct']);
        $this->assertNull($cons['impacto_pct']);
        $this->assertNull($cons['reservas']);
        $this->assertSame(['Auditoría técnica', 'Contenido mensual'], $cons['incluye']);
        $this->assertSame(100.0, $n['base']['valor_actual']);
    }

    public function test_normalizar_defaults_meses_to_twelve(): void
    {
        $n = Escenarios::normalizar(['planes' => [['clave' => 'x', 'nombre' => 'X', 'precio_mensual' => '1,000']]]);

        $this->assertSame(12, $n['planes'][0]['meses']);
        $this->assertSame(12000.0, $n['planes'][0]['inversion_anual']);
        $this->assertNull($n['planes'][0]['meta_m6']);
        $this->assertSame('', $n['planes'][0]['meta_m6_texto']);
    }

    public function test_normalizar_gives_green_to_the_recommended_plan_and_fixed_colors_to_the_rest(): void
    {
        $payload = $this->payload(['recomendado' => 'crec']);
        $n = Escenarios::normalizar($payload);

        $this->assertSame('crec', $n['recomendado']);
        $this->assertSame(
            ['#257de0', '#0FA37F', '#f47230', '#6a4ce2'],
            array_column($n['planes'], 'color')
        );
        $this->assertSame([false, true, false, false], array_column($n['planes'], 'recomendado'));

        foreach ($n['planes'] as $plan) {
            $this->assertMatchesRegularExpression('/^#[0-9a-fA-F]{6}$/', $plan['color_claro']);
            $this->assertNotSame(strtolower($plan['color']), strtolower($plan['color_claro']));
        }
    }

    public function test_normalizar_falls_back_to_the_third_plan_with_four_and_to_the_last_otherwise(): void
    {
        $cuatro = Escenarios::normalizar($this->payload(['recomendado' => 'no-existe']));
        $this->assertSame('rec', $cuatro['recomendado']);
        $this->assertSame('#0FA37F', $cuatro['planes'][2]['color']);

        $dos = $this->payload(['recomendado' => null]);
        $dos['planes'] = array_slice($dos['planes'], 0, 2);
        $this->assertSame('crec', Escenarios::normalizar($dos)['recomendado']);
    }

    public function test_normalizar_pads_matriz_values_to_the_number_of_plans(): void
    {
        $n = Escenarios::normalizar($this->payload());

        $this->assertSame([['concepto' => 'Horas al mes', 'valores' => ['10', '20', '', '']]], $n['matriz']);
    }

    public function test_normalizar_distribucion_and_continuidad(): void
    {
        $n = Escenarios::normalizar($this->payload());

        $this->assertSame(30.0, $n['distribucion']['total']);
        $this->assertCount(2, $n['distribucion']['items']);
        $this->assertSame('horas', $n['distribucion']['centro_label']);

        $this->assertSame([100.0, 120.0, 140.0, 160.0], $n['continuidad']['serie_con']);
        $this->assertSame(1, $n['continuidad']['corte_indice']);
        $this->assertSame(6000.0, $n['continuidad']['opciones'][0]['precio_mensual']);

        $sinBloques = Escenarios::normalizar($this->payload(['distribucion' => ['items' => []], 'continuidad' => []]));
        $this->assertNull($sinBloques['distribucion']);
        $this->assertNull($sinBloques['continuidad']);
    }

    public function test_vacio_has_four_named_plans_with_their_claves(): void
    {
        $vacio = Escenarios::vacio();

        $this->assertSame(['cons', 'crec', 'rec', 'agr'], array_column($vacio['planes'], 'clave'));
        $this->assertSame(['Conservador', 'Crecimiento', 'Recomendado', 'Agresivo'], array_column($vacio['planes'], 'nombre'));
    }

    // --- graficas() -------------------------------------------------------------

    public function test_graficas_returns_svg_data_uris_for_each_chart_with_data(): void
    {
        if (! $this->graficasDisponibles()) {
            $this->markTestSkipped('Las clases App\Support\Graficas aún no existen.');
        }

        $graficas = Escenarios::graficas(Escenarios::normalizar($this->payload()));

        foreach (['tendencia', 'inversion', 'resultados', 'impacto', 'distribucion', 'continuidad'] as $clave) {
            $this->assertIsString($graficas[$clave], "Falta la gráfica {$clave}");
            $this->assertStringStartsWith('data:image/svg+xml', $graficas[$clave]);
        }
    }

    public function test_graficas_are_null_when_their_data_is_missing(): void
    {
        if (! $this->graficasDisponibles()) {
            $this->markTestSkipped('Las clases App\Support\Graficas aún no existen.');
        }

        $payload = $this->payload(['distribucion' => null, 'continuidad' => null]);
        $payload['base']['valor_actual'] = null;
        foreach ($payload['planes'] as $i => $plan) {
            unset($payload['planes'][$i]['impacto_anio1_pct'], $payload['planes'][$i]['impacto_anio2_pct']);
        }

        $graficas = Escenarios::graficas(Escenarios::normalizar($payload));

        $this->assertNull($graficas['tendencia']);
        $this->assertNull($graficas['impacto']);
        $this->assertNull($graficas['distribucion']);
        $this->assertNull($graficas['continuidad']);
        $this->assertIsString($graficas['inversion']);
    }

    // --- datos() / preview / pdf ------------------------------------------------

    public function test_datos_without_escenarios_is_inactive_and_draws_no_charts(): void
    {
        $datos = app(GeneradorPdf::class)->datos($this->propuesta(), 'VISTA PREVIA');

        $this->assertFalse($datos['escenarios']['activo']);
        $this->assertSame([], $datos['graficas']);
    }

    public function test_datos_with_escenarios_exposes_normalized_shape_and_charts(): void
    {
        $datos = app(GeneradorPdf::class)->datos($this->propuesta(['escenarios' => $this->payload()]), 'VISTA PREVIA');

        $this->assertTrue($datos['escenarios']['activo']);
        $this->assertCount(4, $datos['escenarios']['planes']);
        $this->assertSame(
            ['tendencia', 'inversion', 'resultados', 'impacto', 'distribucion', 'continuidad'],
            array_keys($datos['graficas'])
        );
    }

    public function test_preview_works_without_escenarios(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.propuestas.preview', $this->propuesta()))
            ->assertOk();
    }

    public function test_preview_works_with_escenarios(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.propuestas.preview', $this->propuesta(['escenarios' => $this->payload()])))
            ->assertOk()
            ->assertSee('Recomendado');
    }

    public function test_generar_pdf_works_with_and_without_escenarios(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('admin.propuestas.pdf', $this->propuesta()))->assertOk();
        $this->actingAs($user)
            ->post(route('admin.propuestas.pdf', $this->propuesta(['escenarios' => $this->payload()])))
            ->assertOk();
    }

    public function test_normalizar_skeleton_without_prices_stays_inactive(): void
    {
        $this->assertFalse(Escenarios::normalizar(Escenarios::vacio())['activo']);
    }

    public function test_normalizar_matriz_follows_the_original_plan_positions(): void
    {
        $n = Escenarios::normalizar([
            'planes' => [
                ['clave' => 'a', 'nombre' => 'A', 'precio_mensual' => 100],
                ['clave' => 'b', 'nombre' => ''],
                ['clave' => 'c', 'nombre' => 'C', 'precio_mensual' => 300],
            ],
            'matriz' => [['concepto' => 'Fila', 'valores' => ['va', 'vb', 'vc']]],
        ]);

        $this->assertSame(['va', 'vc'], $n['matriz'][0]['valores']);
    }
}
