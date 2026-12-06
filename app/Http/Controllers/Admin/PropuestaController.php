<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoPropuesta;
use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Support\ClienteActivo;
use App\Models\Propuesta;
use App\Models\SeoCampana;
use App\Services\Propuestas\GeneradorPdf;
use App\Support\Propuestas\Escenarios;
use App\Support\Propuestas\Plantilla;
use App\Support\Propuestas\Visibilidad;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PropuestaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Propuesta::with('cliente')->orderByDesc('updated_at');

        // Un ?cliente_id= explícito manda; si no, se usa el cliente activo del menú (grupo Marca).
        $clienteActivo = $request->filled('cliente_id') ? null : ClienteActivo::modelo();
        $clienteId = $request->filled('cliente_id') ? $request->integer('cliente_id') : $clienteActivo?->id;

        if ($clienteId) {
            $query->where('cliente_id', $clienteId);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->string('estado'));
        }

        if ($request->filled('search')) {
            $buscar = trim((string) $request->string('search'));
            $query->where(function ($q) use ($buscar) {
                $q->where('folio', 'like', "%{$buscar}%")
                    ->orWhere('titulo', 'like', "%{$buscar}%")
                    ->orWhereHas('cliente', function ($c) use ($buscar) {
                        $c->where('nombre', 'like', "%{$buscar}%")->orWhere('empresa', 'like', "%{$buscar}%");
                    });
            });
        }

        $propuestas = $query->get();

        // Los KPI se calculan sobre este mismo conjunto (el que se muestra en la
        // tabla, ya filtrado por cliente/estado/busqueda): asi cuadran con lo visible.
        $aprobadas = $propuestas->where('estado', EstadoPropuesta::Aprobada)->count();
        $rechazadas = $propuestas->where('estado', EstadoPropuesta::Rechazada)->count();
        $decididas = $aprobadas + $rechazadas;

        // El picker de campaña real del modal "Nueva Propuesta" viaja precargado
        // como mapa cliente_id -> campañas (mismo patrón que el banco de
        // keywords de seo/show.blade.php: un solo <script type="application/json">
        // parseado una vez en JS, sin ida y vuelta al servidor por cliente).
        $campanasPorCliente = SeoCampana::orderBy('nombre')
            ->get(['id', 'cliente_id', 'nombre'])
            ->groupBy('cliente_id');

        return view('admin.propuestas.index', [
            'pageTitle' => 'Propuestas de Continuidad',
            'clienteActivo' => $clienteActivo,
            'propuestas' => $propuestas->map(fn (Propuesta $p) => $p->toRow())->values(),
            'clientes' => Cliente::ordenadoPorNombreComercial()->get(['id', 'nombre', 'empresa']),
            'campanasPorCliente' => $campanasPorCliente,
            'kpis' => [
                'total' => $propuestas->count(),
                'borrador' => $propuestas->where('estado', EstadoPropuesta::Borrador)->count(),
                'enviada' => $propuestas->where('estado', EstadoPropuesta::Enviada)->count(),
                'tasa_aprobacion' => $decididas > 0 ? round($aprobadas / $decididas * 100) : null,
                'aprobadas' => $aprobadas,
                'decididas' => $decididas,
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'cliente_id' => ['required', 'integer', 'exists:clientes,id'],
            'seo_campana_id' => [
                'nullable', 'integer',
                Rule::exists('seo_campanas', 'id')->where('cliente_id', $request->integer('cliente_id')),
            ],
            'titulo' => ['nullable', 'string', 'max:255'],
        ]);

        $propuesta = Propuesta::create(Plantilla::vacio() + [
            'cliente_id' => $data['cliente_id'],
            'seo_campana_id' => $data['seo_campana_id'] ?? null,
            'titulo' => $data['titulo'] ?? 'Propuesta de Continuidad SEO',
            'estado' => EstadoPropuesta::Borrador->value,
            'creado_por' => Auth::id(),
        ]);

        return response()->json([
            'show_url' => route('admin.propuestas.show', $propuesta),
            'propuesta' => $propuesta->fresh('cliente')->toRow(),
        ], 201);
    }

    public function show(Propuesta $propuesta): View
    {
        return view('admin.propuestas.show', [
            'pageTitle' => $propuesta->titulo,
            'propuesta' => $propuesta->load('cliente', 'seoCampana'),
            'tieneCampana' => $propuesta->seo_campana_id !== null,
            // Sin sembrar en store(): si la columna está en null el editor parte
            // del esqueleto con 4 planes (Escenarios::vacio()).
            'escenarios' => $propuesta->escenarios ?? Escenarios::vacio(),
        ]);
    }

    /** Solo `estado`: cliente_id/seo_campana_id son inmutables tras crear (ver Plan). */
    public function update(Request $request, Propuesta $propuesta): JsonResponse
    {
        $data = $request->validate([
            'estado' => ['required', Rule::in(array_column(EstadoPropuesta::cases(), 'value'))],
        ]);

        $propuesta->update($data);

        return response()->json($propuesta->fresh('cliente')->toRow());
    }

    public function destroy(Propuesta $propuesta): JsonResponse
    {
        $propuesta->delete();

        return response()->json(['deleted' => true]);
    }

    public function actualizarSeccion(Request $request, Propuesta $propuesta, string $seccion): JsonResponse
    {
        return match ($seccion) {
            'resumen' => $this->guardarResumen($request, $propuesta),
            'situacion' => $this->guardarColumna($request, $propuesta, 'situacion_actual', [
                'kpis' => ['required', 'array', 'size:5'],
                'kpis.*.etiqueta' => ['nullable', 'string', 'max:80'],
                'kpis.*.valor' => ['nullable', 'string', 'max:40'],
                'kpis.*.color' => ['nullable', 'string', 'max:20'],
                'periodo_comparacion' => ['nullable', 'array'],
                'periodo_comparacion.label_1' => ['nullable', 'string', 'max:40'],
                'periodo_comparacion.label_2' => ['nullable', 'string', 'max:40'],
                'tabla_comparacion' => ['nullable', 'array'],
                'tabla_comparacion.*.metrica' => ['nullable', 'string', 'max:80'],
                'tabla_comparacion.*.valor_1' => ['nullable', 'string', 'max:40'],
                'tabla_comparacion.*.valor_2' => ['nullable', 'string', 'max:40'],
                'tabla_consultas' => ['required', 'array', 'min:1'],
                'tabla_consultas.*.consulta' => ['nullable', 'string', 'max:255'],
                'tabla_consultas.*.posicion' => ['nullable', 'string', 'max:20'],
                'tabla_consultas.*.impresiones' => ['nullable', 'string', 'max:20'],
                'tabla_consultas.*.clics' => ['nullable', 'string', 'max:20'],
                'tabla_consultas.*.oportunidad' => ['nullable', 'string', 'max:120'],
                'resumen_texto' => ['nullable', 'string', 'max:3000'],
                'insight_texto' => ['nullable', 'string', 'max:3000'],
            ]),
            'contexto' => $this->guardarColumna($request, $propuesta, 'contexto_continuidad', [
                'tabla_riesgos' => ['required', 'array', 'min:1'],
                'tabla_riesgos.*.riesgo' => ['nullable', 'string', 'max:255'],
                'tabla_riesgos.*.impacto' => ['nullable', 'string', 'max:500'],
                'checklist_protege' => ['required', 'array', 'min:1'],
                'checklist_protege.*.titulo' => ['nullable', 'string', 'max:120'],
                'checklist_protege.*.descripcion' => ['nullable', 'string', 'max:500'],
                'intro_texto' => ['nullable', 'string', 'max:3000'],
                'logica_negocio_texto' => ['nullable', 'string', 'max:3000'],
            ]),
            'plan' => $this->guardarColumna($request, $propuesta, 'plan_detalle', [
                'nombre' => ['nullable', 'string', 'max:120'],
                'duracion_meses' => ['nullable', 'string', 'max:20'],
                'vigencia_inicio_texto' => ['nullable', 'string', 'max:80'],
                'vigencia_fin_texto' => ['nullable', 'string', 'max:80'],
                'alcance_incluido' => ['required', 'array', 'min:1'],
                'alcance_incluido.*' => ['nullable', 'string', 'max:255'],
                'alcance_no_incluido' => ['required', 'array', 'min:1'],
                'alcance_no_incluido.*' => ['nullable', 'string', 'max:255'],
                'meses' => ['required', 'array', 'min:1'],
                'meses.*.mes_label' => ['nullable', 'string', 'max:20'],
                'meses.*.calendario' => ['nullable', 'string', 'max:80'],
                'meses.*.actividades' => ['nullable', 'string', 'max:1000'],
                'meses.*.entregable' => ['nullable', 'string', 'max:255'],
                'meses.*.horas' => ['nullable', 'string', 'max:20'],
            ]),
            'condiciones' => $this->guardarColumna($request, $propuesta, 'condiciones_proyeccion', [
                'condiciones' => ['required', 'array', 'min:1'],
                'condiciones.*.etiqueta' => ['nullable', 'string', 'max:80'],
                'condiciones.*.valor' => ['nullable', 'string', 'max:500'],
                'opciones_renegociacion' => ['required', 'array', 'size:3'],
                'opciones_renegociacion.*.nombre' => ['nullable', 'string', 'max:120'],
                'opciones_renegociacion.*.descripcion' => ['nullable', 'string', 'max:500'],
                'proyeccion_periodo_label' => ['nullable', 'string', 'max:60'],
                'tabla_proyeccion' => ['required', 'array', 'min:1'],
                'tabla_proyeccion.*.metrica' => ['nullable', 'string', 'max:80'],
                'tabla_proyeccion.*.base' => ['nullable', 'string', 'max:40'],
                'tabla_proyeccion.*.proyeccion' => ['nullable', 'string', 'max:40'],
                'tabla_proyeccion.*.escenario' => ['nullable', 'string', 'max:60'],
            ]),
            'escenarios' => $this->guardarColumna($request, $propuesta, 'escenarios', $this->reglasEscenarios()),
            'visibilidad' => $this->guardarVisibilidad($request, $propuesta),
            default => abort(404),
        };
    }

    /**
     * Comparativo de escenarios (forma en App\Support\Propuestas\Escenarios).
     * Todo es opcional: la pestaña se puede ir llenando de a poco y lo vacío
     * simplemente no se imprime. Los números llegan como texto desde los
     * inputs; `numeric` los acepta y Escenarios::normalizar() los convierte.
     *
     * @return array<string, array<int, mixed>>
     */
    private function reglasEscenarios(): array
    {
        $numero = ['nullable', 'numeric'];

        return [
            'titulo' => ['nullable', 'string', 'max:160'],
            'intro' => ['nullable', 'string', 'max:3000'],
            'moneda' => ['nullable', 'string', 'max:8'],
            'recomendado' => ['nullable', 'string', 'max:20'],
            'supuestos' => ['nullable', 'string', 'max:3000'],

            'base' => ['nullable', 'array'],
            'base.metrica_label' => ['nullable', 'string', 'max:60'],
            'base.valor_actual' => $numero,
            'base.periodo_actual' => ['nullable', 'string', 'max:20'],
            'base.etiquetas_meses' => ['nullable', 'array', 'max:24'],
            'base.etiquetas_meses.*' => ['nullable', 'string', 'max:12'],
            'base.ingreso_anual' => $numero,

            'planes' => ['nullable', 'array', 'max:'.Escenarios::MAX_PLANES],
            'planes.*.clave' => ['nullable', 'required_with:planes.*.nombre', 'string', 'max:20'],
            'planes.*.nombre' => ['nullable', 'string', 'max:60'],
            'planes.*.lema' => ['nullable', 'string', 'max:120'],
            'planes.*.destacado' => ['nullable', 'string', 'max:255'],
            'planes.*.precio_mensual' => ['nullable', 'numeric', 'min:0'],
            'planes.*.arranque' => ['nullable', 'numeric', 'min:0'],
            'planes.*.meses' => ['nullable', 'integer', 'between:1,36'],
            'planes.*.horas_mes' => $numero,
            'planes.*.piezas_mes' => $numero,
            'planes.*.meta_m6_min' => $numero,
            'planes.*.meta_m6_max' => $numero,
            'planes.*.meta_m12_min' => $numero,
            'planes.*.meta_m12_max' => $numero,
            'planes.*.impresiones_m12' => $numero,
            'planes.*.keywords_top10' => $numero,
            'planes.*.impacto_anio1_pct' => $numero,
            'planes.*.impacto_anio2_pct' => $numero,
            'planes.*.reservas_anio1' => $numero,
            'planes.*.reservas_anio2' => $numero,
            'planes.*.incluye' => ['nullable', 'array', 'max:12'],
            'planes.*.incluye.*' => ['nullable', 'string', 'max:160'],

            'matriz' => ['nullable', 'array', 'max:20'],
            'matriz.*.concepto' => ['nullable', 'string', 'max:80'],
            'matriz.*.valores' => ['nullable', 'array', 'max:'.Escenarios::MAX_PLANES],
            'matriz.*.valores.*' => ['nullable', 'string', 'max:60'],

            'distribucion' => ['nullable', 'array'],
            'distribucion.titulo' => ['nullable', 'string', 'max:120'],
            'distribucion.centro_label' => ['nullable', 'string', 'max:40'],
            'distribucion.items' => ['nullable', 'array', 'max:6'],
            'distribucion.items.*.etiqueta' => ['nullable', 'string', 'max:60'],
            'distribucion.items.*.valor' => $numero,
            'distribucion.items.*.nota' => ['nullable', 'string', 'max:80'],

            'continuidad' => ['nullable', 'array'],
            'continuidad.titulo' => ['nullable', 'string', 'max:120'],
            'continuidad.texto' => ['nullable', 'string', 'max:2000'],
            'continuidad.etiquetas' => ['nullable', 'array', 'max:24'],
            'continuidad.etiquetas.*' => ['nullable', 'string', 'max:12'],
            'continuidad.serie_con' => ['nullable', 'array', 'max:24'],
            'continuidad.serie_con.*' => $numero,
            'continuidad.serie_sin' => ['nullable', 'array', 'max:24'],
            'continuidad.serie_sin.*' => $numero,
            'continuidad.corte_indice' => ['nullable', 'integer', 'min:0', 'max:23'],
            'continuidad.opciones' => ['nullable', 'array', 'max:3'],
            'continuidad.opciones.*.nombre' => ['nullable', 'string', 'max:80'],
            'continuidad.opciones.*.precio_mensual' => $numero,
            'continuidad.opciones.*.descripcion' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Interruptores de "¿se imprime en el PDF?" (catálogo en Visibilidad).
     *
     * A diferencia de guardarColumna(), aquí NO se reemplaza la columna entera:
     * cada interruptor del editor manda solo su clave al cambiar, así que un
     * update con el payload tal cual borraría lo que decidieron los demás. Se
     * fusiona sobre lo guardado y el recibido gana.
     */
    private function guardarVisibilidad(Request $request, Propuesta $propuesta): JsonResponse
    {
        $data = $request->validate([
            'visibilidad' => ['required', 'array'],
            'visibilidad.*' => ['boolean'],
        ]);

        // Las claves del array no las cubre `visibilidad.*` (eso valida valores),
        // así que se contrastan a mano contra el catálogo y se reporta bajo el
        // mismo campo para que el editor pinte el error donde corresponde.
        $desconocidas = array_diff(array_keys($data['visibilidad']), Visibilidad::claves());

        if ($desconocidas !== []) {
            throw ValidationException::withMessages([
                'visibilidad' => 'Elemento desconocido: '.implode(', ', $desconocidas).'.',
            ]);
        }

        // La regla `boolean` acepta, además de true/false, los enteros 0/1 y
        // las cadenas "0"/"1" (un form clásico las manda así; fetch + JSON ya
        // manda bool). Sin normalizar, "0" se guardaría como cadena y no como
        // false. Las cadenas "true"/"false" NO pasan la regla: dan 422 antes
        // de llegar aquí, así que filter_var no tiene que defenderse de ellas.
        $recibido = array_map(fn ($v) => filter_var($v, FILTER_VALIDATE_BOOLEAN), $data['visibilidad']);

        $propuesta->update([
            'visibilidad' => array_merge($propuesta->visibilidad ?? [], $recibido),
        ]);

        return response()->json(['visibilidad' => $propuesta->fresh()->visibilidad]);
    }

    /**
     * Caso especial: el payload de la Pestaña 1 trae también titulo/precio_mensual/
     * horas_mensuales/tarifa_hora, que viven en columnas reales (se usan en el
     * índice), no en el JSON `resumen` — se separan en un solo update() de Eloquent.
     */
    private function guardarResumen(Request $request, Propuesta $propuesta): JsonResponse
    {
        $data = $request->validate([
            'titulo' => ['nullable', 'string', 'max:255'],
            'precio_mensual' => ['nullable', 'numeric', 'min:0'],
            'horas_mensuales' => ['nullable', 'integer', 'min:0'],
            'tarifa_hora' => ['nullable', 'numeric', 'min:0'],
            'sitio_web' => ['nullable', 'string', 'max:255'],
            'subtitulo_plan' => ['nullable', 'string', 'max:120'],
            'vigencia_label' => ['nullable', 'string', 'max:80'],
            'estadisticas_destacadas' => ['required', 'array', 'min:2', 'max:4'],
            'estadisticas_destacadas.*.etiqueta' => ['nullable', 'string', 'max:60'],
            'estadisticas_destacadas.*.valor' => ['nullable', 'string', 'max:40'],
            'estadisticas_destacadas.*.nota' => ['nullable', 'string', 'max:60'],
        ]);

        $propuesta->update([
            'titulo' => $data['titulo'] ?? $propuesta->titulo,
            'precio_mensual' => $data['precio_mensual'] ?? null,
            'horas_mensuales' => $data['horas_mensuales'] ?? null,
            'tarifa_hora' => $data['tarifa_hora'] ?? null,
            'resumen' => [
                'sitio_web' => $data['sitio_web'] ?? '',
                'subtitulo_plan' => $data['subtitulo_plan'] ?? '',
                'vigencia_label' => $data['vigencia_label'] ?? '',
                'estadisticas_destacadas' => $data['estadisticas_destacadas'],
            ],
        ]);

        return response()->json($propuesta->fresh()->only(['titulo', 'precio_mensual', 'horas_mensuales', 'tarifa_hora', 'resumen']));
    }

    private function guardarColumna(Request $request, Propuesta $propuesta, string $columna, array $reglas): JsonResponse
    {
        $data = $request->validate($reglas);

        $propuesta->update([$columna => $data]);

        return response()->json($propuesta->fresh()->{$columna});
    }

    /** Trae keywords reales del banco del cliente vinculado — no reemplaza filas ya capturadas a mano. */
    public function sugerirConsultas(Propuesta $propuesta): JsonResponse
    {
        if ($propuesta->seo_campana_id === null) {
            return response()->json(['message' => 'Esta propuesta no tiene una campaña SEO vinculada.'], 422);
        }

        $situacion = $propuesta->situacion_actual ?? [];
        $existentes = $situacion['tabla_consultas'] ?? [];
        $sugeridas = $propuesta->sugerirConsultasDesdeBanco();

        if ($sugeridas === []) {
            return response()->json(['message' => 'El banco de keywords de este cliente está vacío.'], 422);
        }

        // Dedupe por consulta (sin distinguir mayusculas): un segundo clic, o una
        // fila capturada a mano igual a una keyword del banco, no debe duplicar filas.
        $yaPresentes = array_map(
            fn ($fila) => mb_strtolower(trim((string) ($fila['consulta'] ?? ''))),
            $existentes
        );
        $sugeridas = array_values(array_filter(
            $sugeridas,
            fn (array $fila) => ! in_array(mb_strtolower(trim($fila['consulta'])), $yaPresentes, true)
        ));

        if ($sugeridas === []) {
            return response()->json(['agregadas' => 0, 'situacion_actual' => $situacion]);
        }

        $situacion['tabla_consultas'] = array_merge($existentes, $sugeridas);
        $propuesta->update(['situacion_actual' => $situacion]);

        return response()->json([
            'agregadas' => count($sugeridas),
            'situacion_actual' => $propuesta->fresh()->situacion_actual,
        ]);
    }

    public function preview(Propuesta $propuesta): View
    {
        $html = view('pdf.propuesta-continuidad', app(GeneradorPdf::class)->datos($propuesta, 'VISTA PREVIA'))->render();

        return view('admin.archivos.documento-preview', [
            'pageTitle' => 'Vista previa — '.$propuesta->titulo,
            'documentoHtml' => $html,
            'formAction' => route('admin.propuestas.pdf', $propuesta),
            'cancelRoute' => route('admin.propuestas.show', $propuesta),
            'hidden' => [],
        ]);
    }

    public function generarPdf(Propuesta $propuesta): StreamedResponse
    {
        // Folio idempotente, render y registro en Archivos viven en el servicio
        // (lo comparte con Correo y la API); aquí solo queda la descarga.
        $archivo = app(GeneradorPdf::class)->generar($propuesta);

        return Storage::disk('local')->download($archivo->ruta_archivo, "{$propuesta->folio}.pdf");
    }

    /**
     * Puente de compatibilidad: la lógica vive en GeneradorPdf::datos(). Se
     * conserva porque Api\V1\Propuestas\PropuestaGeneracionApiController aún
     * lo invoca; cuando ese controlador use el servicio, este método sobra.
     *
     * @deprecated Usar App\Services\Propuestas\GeneradorPdf::datos().
     *
     * @return array<string, mixed>
     */
    public function datosDocumento(Propuesta $propuesta, string $folioMostrado): array
    {
        return app(GeneradorPdf::class)->datos($propuesta, $folioMostrado);
    }
}
