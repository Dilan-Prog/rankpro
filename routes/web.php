<?php

use App\Http\Controllers\Admin\AdsController;
use App\Http\Controllers\Admin\AdsConversionColumnaController;
use App\Http\Controllers\Admin\AdsCreativoController;
use App\Http\Controllers\Admin\AdsFaseController;
use App\Http\Controllers\Admin\AdsGrupoController;
use App\Http\Controllers\Admin\AdsEmbudoEtapaController;
use App\Http\Controllers\Admin\AdsGrupoKeywordController;
use App\Http\Controllers\Admin\AdsKeywordColumnaController;
use App\Http\Controllers\Admin\AdsMetricaController;
use App\Http\Controllers\Admin\AdsOptimizacionController;
use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\CapturaController;
use App\Http\Controllers\Admin\MetricaClienteController;
use App\Http\Controllers\Admin\MetricasController;
use App\Http\Controllers\AgendarController;
use App\Http\Controllers\Admin\ArchivosController;
use App\Http\Controllers\Admin\AutomatizacionController;
use App\Http\Controllers\Admin\AutomatizacionFaseController;
use App\Http\Controllers\Admin\AutomatizacionFlujoController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\BugController;
use App\Http\Controllers\Admin\ClienteActivoController;
use App\Http\Controllers\Admin\ClientesController;
use App\Http\Controllers\Admin\ComunicacionController;
use App\Http\Controllers\Admin\CorreoEnviosController;
use App\Http\Controllers\Admin\CorreoPlantillasController;
use App\Http\Controllers\CorreoTrackingController;
use App\Http\Controllers\Admin\ConversionesController;
use App\Http\Controllers\Admin\CorreoAdjuntosController;
use App\Http\Controllers\Admin\ConfiguracionSmtpController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DesarrolloController;
use App\Http\Controllers\Admin\DocumentosController;
use App\Http\Controllers\Admin\FinanzasController;
use App\Http\Controllers\Admin\IntegracionesApiController;
use App\Http\Controllers\Admin\IntegracionesController;
use App\Http\Controllers\Admin\KeywordImportController;
use App\Http\Controllers\Admin\KeywordMedicionController;
use App\Http\Controllers\Admin\KeywordListasController;
use App\Http\Controllers\Admin\KeywordsController;
use App\Http\Controllers\Admin\ProyectoFaseController;
use App\Http\Controllers\Admin\QaController;
use App\Http\Controllers\Admin\ReporteGeneracionController;
use App\Http\Controllers\Admin\ReporteProgramacionesController;
use App\Http\Controllers\Admin\ReporteSeccionController;
use App\Http\Controllers\Admin\PropuestaController;
use App\Http\Controllers\Admin\ReportesController;
use App\Http\Controllers\Admin\RolesController;
use App\Http\Controllers\Admin\SeoBacklinkController;
use App\Http\Controllers\Admin\SeoMetricaMensualController;
use App\Http\Controllers\Admin\SeoContenidoController;
use App\Http\Controllers\Admin\SeoOnPageAccionController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SeoFaseController;
use App\Http\Controllers\Admin\SearchConsoleController;
use App\Http\Controllers\Admin\SeoPosicionController;
use App\Http\Controllers\Admin\ServiciosController;
use App\Http\Controllers\Admin\TareaController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\WebhooksController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PaginasController;
use App\Http\Controllers\LlmsTxtController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('pages.index');
})->name('home');

/*
|--------------------------------------------------------------------------
| Public site routes
|--------------------------------------------------------------------------
|
| Content architecture for SEO: the site used to be a single indexable URL,
| so nothing could rank per service. Each service now has its own page.
|
*/

Route::get('/nosotros', [PaginasController::class, 'nosotros'])->name('nosotros');
Route::get('/contacto', [PaginasController::class, 'contacto'])->name('contacto');

Route::get('/servicios', [PaginasController::class, 'serviciosIndex'])->name('servicios.index');
Route::get('/servicios/{slug}', [PaginasController::class, 'serviciosShow'])->name('servicios.show');
// Landings de SEO por ciudad (App\Support\CiudadesSeo), hijas de /servicios/seo-organico.
Route::get('/servicios/seo-organico/{slugCiudad}', [PaginasController::class, 'seoCiudad'])
    ->where('slugCiudad', '[a-z-]+')
    ->name('servicios.ciudad');
// Landings de desarrollo web (App\Support\LandingsWeb), hijas de /servicios/desarrollo-web.
Route::get('/servicios/desarrollo-web/{slugLanding}', [PaginasController::class, 'webLanding'])
    ->where('slugLanding', '[a-z-]+')
    ->name('servicios.web');
// Landings de automatización (App\Support\LandingsAutomatizacion), hijas de /servicios/automatizacion-de-procesos.
Route::get('/servicios/automatizacion-de-procesos/{slugLanding}', [PaginasController::class, 'automatizacionLanding'])
    ->where('slugLanding', '[a-z-]+')
    ->name('servicios.automatizacion');
// Landings de aplicaciones móviles (App\Support\LandingsApps), hijas de /servicios/desarrollo-de-aplicaciones-moviles.
Route::get('/servicios/desarrollo-de-aplicaciones-moviles/{slugLanding}', [PaginasController::class, 'appsLanding'])
    ->where('slugLanding', '[a-z-]+')
    ->name('servicios.apps');
// Landings comerciales de Ads (App\Support\LandingsAds), hijas de /servicios/sem-google-ads.
Route::get('/servicios/sem-google-ads/{slugLanding}', [PaginasController::class, 'adsLanding'])
    ->where('slugLanding', '[a-z-]+')
    ->name('servicios.ads');
// Landings de redes sociales (App\Support\LandingsSocial), hijas de /servicios/social-media.
Route::get('/servicios/social-media/{slugLanding}', [PaginasController::class, 'socialLanding'])
    ->where('slugLanding', '[a-z-]+')
    ->name('servicios.social');

// Casos de exito: prueba social con cifras verificables (App\Support\CasosExito).
// Se restringe el slug para que una URL con mayusculas o caracteres raros no
// llegue al controlador y se resuelva como 404 desde el router.
Route::get('/casos-de-exito', [PaginasController::class, 'casosIndex'])->name('casos.index');
Route::get('/casos-de-exito/{slug}', [PaginasController::class, 'casosShow'])
    ->where('slug', '[a-z0-9-]+')
    ->name('casos.show');

Route::get('/terminos-y-condiciones', [PaginasController::class, 'terminos'])->name('legal.terminos');
Route::get('/aviso-de-privacidad', [PaginasController::class, 'privacidad'])->name('legal.privacidad');
Route::get('/politica-de-cookies', [PaginasController::class, 'cookies'])->name('legal.cookies');

/*
|--------------------------------------------------------------------------
| Blog
|--------------------------------------------------------------------------
|
| El orden importa: /blog/categoria/{cluster} tiene que ir ANTES de
| /blog/{slug}, o "categoria" se interpretaria como el slug de un articulo.
|
*/

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/categoria/{cluster}', [BlogController::class, 'cluster'])
    ->where('cluster', '[a-z0-9-]+')
    ->name('blog.cluster');
Route::get('/blog/{slug}', [BlogController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('blog.show');

// Legales propias de cada país (App\Support\PaisesLegal). Va ANTES del comodín
// de abajo y restringida a sus slugs: si no, /es-es/aviso-legal llegaría a
// PaginasController::pais, no estaría en Paises::paginas() y daría 404.
Route::get('/{pais}/{legal}', [PaginasController::class, 'paisLegal'])
    ->where(['pais' => \App\Support\PaisesLegal::patronPaises(), 'legal' => \App\Support\PaisesLegal::patronSlugs()])
    ->name('paises.legal');

// Versiones por país (App\Support\Paises): /es-es, /es-es/agencia-seo... México no lleva prefijo.
Route::get('/{pais}/{slug?}', [PaginasController::class, 'pais'])
    ->where(['pais' => \App\Support\Paises::patron(), 'slug' => '[a-z-]+'])
    ->name('paises.show');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Mapa del sitio en markdown para asistentes de IA (convencion llmstxt.org).
// Se sirve desde una ruta y no como archivo estatico para que no se desactualice
// cuando se da de alta un servicio o se publica un articulo.
Route::get('/llms.txt', [LlmsTxtController::class, 'index'])->name('llms');

/*
|--------------------------------------------------------------------------
| Medición de correo (píxel de apertura y redirección de clics)
|--------------------------------------------------------------------------
|
| Las descarga el cliente de correo del destinatario: sin sesión, sin CSRF.
| El token identifica al destinatario; el clic va firmado para que el
| redirector no sirva de puerta a URLs ajenas. Límite por IP como en
| api/tracking.
|
*/

Route::prefix('correo')->name('correo.')->middleware('throttle:correo-public')->group(function () {
    Route::get('/a/{token}.gif', [CorreoTrackingController::class, 'abierto'])->name('abierto');
    Route::get('/c/{token}', [CorreoTrackingController::class, 'clic'])->middleware('signed')->name('clic');
});

/*
|--------------------------------------------------------------------------
| Agendar reunión (público, sin sesión)
|--------------------------------------------------------------------------
|
| El botón "Agendar" del sitio público apunta aquí. Límite por IP, mismo
| criterio que correo-public/tracking-public.
|
*/

Route::prefix('agendar')->name('agendar.')->middleware('throttle:agendar-public')->group(function () {
    Route::get('/', [AgendarController::class, 'mostrar'])->name('mostrar');
    Route::get('/disponibilidad', [AgendarController::class, 'disponibilidad'])->name('disponibilidad');
    Route::post('/', [AgendarController::class, 'agendar'])->name('agendar');
    Route::get('/cancelar/{token}', [AgendarController::class, 'cancelar'])->name('cancelar');
    Route::post('/cancelar/{token}', [AgendarController::class, 'confirmarCancelacion'])->name('cancelar.confirmar');
});

/*
|--------------------------------------------------------------------------
| Admin routes
|--------------------------------------------------------------------------
|
| Built out module by module. Now gated behind the `auth` middleware —
| routes/auth.php (Laravel Breeze) provides the `login` route it redirects
| guests to.
|
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'activo'])->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::middleware('permiso:dashboard')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/exportar', [DashboardController::class, 'exportarReporte'])->name('dashboard.exportar');
    });

    // Selector de cliente activo del menú (sección Marca): no es un módulo, solo recuerda el cliente en sesión.
    Route::post('/cliente-activo', [ClienteActivoController::class, 'update'])->name('cliente-activo');

    // Módulos nuevos de la interfaz: un archivo de rutas por módulo en routes/admin/, cada uno con su middleware `permiso:`.
    foreach (glob(base_path('routes/admin/*.php')) ?: [] as $archivoRutas) {
        require $archivoRutas;
    }

    Route::prefix('blog')->name('blog.')->middleware('permiso:blog')->group(function () {
        Route::get('/', [AdminBlogController::class, 'index'])->name('index');
        Route::get('/nuevo', [AdminBlogController::class, 'create'])->name('create');
        Route::post('/', [AdminBlogController::class, 'store'])->name('store');
        Route::post('/previsualizar', [AdminBlogController::class, 'previsualizar'])->name('preview');
        Route::get('/{articulo}/editar', [AdminBlogController::class, 'edit'])->name('edit');
        Route::put('/{articulo}', [AdminBlogController::class, 'update'])->name('update');
        Route::delete('/{articulo}', [AdminBlogController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('clientes')->name('clientes.')->middleware('permiso:clientes')->group(function () {
        Route::get('/', [ClientesController::class, 'index'])->name('index');
        Route::post('/', [ClientesController::class, 'store'])->name('store');
        Route::put('/{cliente}', [ClientesController::class, 'update'])->name('update');
        Route::delete('/{cliente}', [ClientesController::class, 'destroy'])->name('destroy');

        Route::get('/{cliente}/integraciones', [IntegracionesController::class, 'clienteIndex'])->name('integraciones');
        Route::post('/{cliente}/integraciones/token', [IntegracionesController::class, 'regenerarToken'])->name('integraciones.token');
        Route::get('/{cliente}/clics', [IntegracionesController::class, 'clics'])->name('clics');
        Route::get('/{cliente}/conversiones', [IntegracionesController::class, 'conversiones'])->name('conversiones');
        Route::get('/{cliente}/conversiones/embudo', [IntegracionesController::class, 'conversionesEmbudo'])->name('conversiones.embudo');
        Route::post('/{cliente}/conversiones/exportar', [IntegracionesController::class, 'exportarCsv'])->name('conversiones.exportar');
        Route::post('/{cliente}/conversiones/exportar-excel', [IntegracionesController::class, 'exportarExcel'])->name('conversiones.exportar-excel');
        Route::post('/{cliente}/conversiones/{conversion}/etapa', [IntegracionesController::class, 'asignarEtapa'])->name('conversiones.etapa');
        Route::post('/{cliente}/clics/{clic}/asignar', [IntegracionesController::class, 'asignarCampana'])->name('clics.asignar');

        Route::post('/{cliente}/embudo/etapas', [AdsEmbudoEtapaController::class, 'store'])->name('embudo.etapas.store');
        Route::put('/embudo/etapas/{etapa}', [AdsEmbudoEtapaController::class, 'update'])->name('embudo.etapas.update');
        Route::delete('/embudo/etapas/{etapa}', [AdsEmbudoEtapaController::class, 'destroy'])->name('embudo.etapas.destroy');

        Route::get('/{cliente}', [ClientesController::class, 'show'])->name('show');
    });

    Route::prefix('servicios')->name('servicios.')->middleware('permiso:servicios')->group(function () {
        Route::get('/', [ServiciosController::class, 'index'])->name('index');
        Route::post('/', [ServiciosController::class, 'store'])->name('store');
        Route::put('/{servicio}', [ServiciosController::class, 'update'])->name('update');
        Route::delete('/{servicio}', [ServiciosController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('seo')->name('seo.')->middleware('permiso:seo')->group(function () {
        Route::get('/', [SeoController::class, 'index'])->name('index');
        Route::post('/', [SeoController::class, 'store'])->name('store');
        Route::put('/{campana}', [SeoController::class, 'update'])->name('update');
        Route::delete('/{campana}', [SeoController::class, 'destroy'])->name('destroy');

        Route::post('/{campana}/fase/guardar', [SeoFaseController::class, 'guardar'])->name('fase.guardar');
        Route::post('/{campana}/fase/aprobar', [SeoFaseController::class, 'aprobar'])->name('fase.aprobar');
        Route::post('/{campana}/fase/retroceder', [SeoFaseController::class, 'retroceder'])->name('fase.retroceder');
        Route::post('/{campana}/fase/nuevo-ciclo', [SeoFaseController::class, 'nuevoCiclo'])->name('fase.nuevo-ciclo');
        Route::post('/{campana}/fase/cerrar', [SeoFaseController::class, 'cerrar'])->name('fase.cerrar');
        Route::post('/{campana}/fase/pausar', [SeoFaseController::class, 'pausar'])->name('fase.pausar');

        Route::post('/{campana}/posiciones', [SeoPosicionController::class, 'store'])->name('posiciones.store');
        Route::delete('/posiciones/{posicion}', [SeoPosicionController::class, 'destroy'])->name('posiciones.destroy');

        Route::post('/{campana}/backlinks', [SeoBacklinkController::class, 'store'])->name('backlinks.store');
        Route::delete('/backlinks/{backlink}', [SeoBacklinkController::class, 'destroy'])->name('backlinks.destroy');

        Route::post('/{campana}/contenido', [SeoContenidoController::class, 'store'])->name('contenido.store');
        Route::put('/contenido/{contenido}', [SeoContenidoController::class, 'update'])->name('contenido.update');
        Route::delete('/contenido/{contenido}', [SeoContenidoController::class, 'destroy'])->name('contenido.destroy');

        Route::post('/{campana}/onpage', [SeoOnPageAccionController::class, 'store'])->name('onpage.store');
        Route::put('/onpage/{accion}', [SeoOnPageAccionController::class, 'update'])->name('onpage.update');
        Route::delete('/onpage/{accion}', [SeoOnPageAccionController::class, 'destroy'])->name('onpage.destroy');

        Route::post('/{campana}/metricas-mensuales', [SeoMetricaMensualController::class, 'store'])->name('metricas-mensuales.store');
        Route::put('/metricas-mensuales/{metrica}', [SeoMetricaMensualController::class, 'update'])->name('metricas-mensuales.update');
        Route::delete('/metricas-mensuales/{metrica}', [SeoMetricaMensualController::class, 'destroy'])->name('metricas-mensuales.destroy');

        Route::get('/{campana}', [SeoController::class, 'show'])->name('show');
    });

    Route::prefix('automatizaciones')->name('automatizaciones.')->middleware('permiso:automatizaciones')->group(function () {
        Route::get('/', [AutomatizacionController::class, 'index'])->name('index');
        Route::get('/nueva', [AutomatizacionController::class, 'create'])->name('create');
        Route::post('/', [AutomatizacionController::class, 'store'])->name('store');
        Route::get('/{proyecto}/editar', [AutomatizacionController::class, 'edit'])->name('edit');
        Route::put('/{proyecto}', [AutomatizacionController::class, 'update'])->name('update');
        Route::delete('/{proyecto}', [AutomatizacionController::class, 'destroy'])->name('destroy');

        Route::post('/{proyecto}/fase/guardar', [AutomatizacionFaseController::class, 'guardar'])->name('fase.guardar');
        Route::post('/{proyecto}/fase/aprobar', [AutomatizacionFaseController::class, 'aprobar'])->name('fase.aprobar');
        Route::post('/{proyecto}/fase/retroceder', [AutomatizacionFaseController::class, 'retroceder'])->name('fase.retroceder');
        Route::post('/{proyecto}/fase/nuevo-ciclo', [AutomatizacionFaseController::class, 'nuevoCiclo'])->name('fase.nuevo-ciclo');
        Route::post('/{proyecto}/fase/cerrar', [AutomatizacionFaseController::class, 'cerrar'])->name('fase.cerrar');
        Route::post('/{proyecto}/fase/pausar', [AutomatizacionFaseController::class, 'pausar'])->name('fase.pausar');

        Route::post('/{proyecto}/flujos', [AutomatizacionFlujoController::class, 'store'])->name('flujos.store');
        Route::put('/flujos/{flujo}', [AutomatizacionFlujoController::class, 'update'])->name('flujos.update');
        Route::delete('/flujos/{flujo}', [AutomatizacionFlujoController::class, 'destroy'])->name('flujos.destroy');

        Route::get('/{proyecto}', [AutomatizacionController::class, 'show'])->name('show');
    });

    Route::prefix('keywords')->name('keywords.')->middleware('permiso:keywords')->group(function () {
        Route::get('/', [KeywordsController::class, 'index'])->name('index');
        Route::post('/', [KeywordsController::class, 'store'])->name('store');
        Route::put('/{keyword}', [KeywordsController::class, 'update'])->name('update');
        Route::delete('/{keyword}', [KeywordsController::class, 'destroy'])->name('destroy');

        Route::prefix('listas')->name('listas.')->group(function () {
            Route::post('/', [KeywordListasController::class, 'store'])->name('store');
            Route::put('/{lista}', [KeywordListasController::class, 'update'])->name('update');
            Route::delete('/{lista}', [KeywordListasController::class, 'destroy'])->name('destroy');
            Route::post('/bulk-descartar', [KeywordListasController::class, 'bulkDescartar'])->name('bulk-descartar');
            Route::post('/{lista}/importar', [KeywordImportController::class, 'store'])->name('importar');

            // Histórico de posiciones: la ronda mensual de la lista, y la
            // corrección de una medición suelta.
            Route::get('/{lista}/mediciones', [KeywordMedicionController::class, 'index'])->name('mediciones.index');
            Route::post('/{lista}/mediciones', [KeywordMedicionController::class, 'store'])->name('mediciones.store');
            Route::put('/mediciones/{medicion}', [KeywordMedicionController::class, 'update'])->name('mediciones.update');
            Route::delete('/mediciones/{medicion}', [KeywordMedicionController::class, 'destroy'])->name('mediciones.destroy');
        });

        // Bitácora de una keyword para su ficha: va después de /listas para que el comodín no se la trague.
        Route::get('/{keyword}/mediciones', [KeywordMedicionController::class, 'porKeyword'])->name('mediciones');
    });

    Route::prefix('conversiones')->name('conversiones.')->middleware('permiso:conversiones')->group(function () {
        Route::get('/', [ConversionesController::class, 'index'])->name('index');
        Route::post('/exportar-excel', [ConversionesController::class, 'exportarExcel'])->name('exportar-excel');
        Route::post('/lote/etapa', [ConversionesController::class, 'asignarEtapaLote'])->name('lote.etapa');
        Route::post('/lote/duplicadas', [ConversionesController::class, 'marcarDuplicadas'])->name('lote.duplicadas');
        Route::post('/{conversion}/desmarcar-duplicada', [ConversionesController::class, 'desmarcarDuplicada'])->name('desmarcar-duplicada');
        Route::post('/{conversion}/etapa', [ConversionesController::class, 'asignarEtapa'])->name('etapa');
        Route::put('/{conversion}', [ConversionesController::class, 'actualizar'])->name('actualizar');
        Route::post('/columnas', [AdsConversionColumnaController::class, 'store'])->name('columnas.store');
        Route::put('/columnas/{columna}', [AdsConversionColumnaController::class, 'update'])->name('columnas.update');
        Route::delete('/columnas/{columna}', [AdsConversionColumnaController::class, 'destroy'])->name('columnas.destroy');
    });

    Route::prefix('reportes')->name('reportes.')->middleware('permiso:reportes')->group(function () {
        Route::get('/', [ReportesController::class, 'index'])->name('index');
        Route::post('/', [ReportesController::class, 'store'])->name('store');

        // Antes de los comodines {reporte}: "programados" no es un reporte.
        Route::prefix('programados')->name('programados.')->group(function () {
            Route::get('/', [ReporteProgramacionesController::class, 'index'])->name('index');
            Route::post('/', [ReporteProgramacionesController::class, 'store'])->name('store');
            Route::put('/{programacion}', [ReporteProgramacionesController::class, 'update'])->name('update');
            Route::delete('/{programacion}', [ReporteProgramacionesController::class, 'destroy'])->name('destroy');
            Route::post('/{programacion}/alternar', [ReporteProgramacionesController::class, 'alternar'])->name('alternar');
            Route::post('/{programacion}/probar', [ReporteProgramacionesController::class, 'probar'])->name('probar');
            Route::post('/{programacion}/enviar-ahora', [ReporteProgramacionesController::class, 'enviarAhora'])->name('enviar-ahora');
        });

        // Las secciones cuelgan del reporte y el grupo va con scopeBindings():
        // así Laravel resuelve {seccion} DENTRO del {reporte} de la URL y
        // devuelve 404 si no le pertenece. Colgando de la raíz, el binding
        // global dejaba que cualquier usuario autenticado reescribiera o
        // borrara la sección de un reporte de otro cliente con solo saber el id.
        Route::scopeBindings()->group(function () {
            Route::post('/{reporte}/secciones', [ReporteSeccionController::class, 'store'])->name('secciones.store');
            Route::post('/{reporte}/secciones/reordenar', [ReporteSeccionController::class, 'reordenar'])->name('secciones.reordenar');
            Route::put('/{reporte}/secciones/{seccion}', [ReporteSeccionController::class, 'update'])->name('secciones.update');
            Route::delete('/{reporte}/secciones/{seccion}', [ReporteSeccionController::class, 'destroy'])->name('secciones.destroy');
            Route::post('/{reporte}/secciones/{seccion}/pegar', [ReporteSeccionController::class, 'pegar'])->name('secciones.pegar');
        });

        Route::get('/{reporte}/preview', [ReporteGeneracionController::class, 'preview'])->name('preview');
        Route::post('/{reporte}/pdf', [ReporteGeneracionController::class, 'pdf'])->name('pdf');
        Route::post('/{reporte}/xlsx', [ReporteGeneracionController::class, 'xlsx'])->name('xlsx');

        Route::put('/{reporte}', [ReportesController::class, 'update'])->name('update');
        Route::delete('/{reporte}', [ReportesController::class, 'destroy'])->name('destroy');

        // Al final del grupo, como en seo/desarrollo: el comodín {reporte} se
        // traga cualquier ruta literal declarada después (/secciones/... se
        // resolvería como un reporte llamado "secciones").
        Route::get('/{reporte}', [ReportesController::class, 'show'])->name('show');
    });

    Route::prefix('propuestas')->name('propuestas.')->middleware('permiso:propuestas')->group(function () {
        Route::get('/', [PropuestaController::class, 'index'])->name('index');
        Route::post('/', [PropuestaController::class, 'store'])->name('store');
        Route::put('/{propuesta}', [PropuestaController::class, 'update'])->name('update');
        Route::delete('/{propuesta}', [PropuestaController::class, 'destroy'])->name('destroy');

        Route::patch('/{propuesta}/secciones/{seccion}', [PropuestaController::class, 'actualizarSeccion'])->name('secciones.actualizar');
        Route::post('/{propuesta}/sugerir-consultas', [PropuestaController::class, 'sugerirConsultas'])->name('sugerir-consultas');
        Route::get('/{propuesta}/preview', [PropuestaController::class, 'preview'])->name('preview');
        Route::post('/{propuesta}/pdf', [PropuestaController::class, 'generarPdf'])->name('pdf');

        // Al final del grupo, como en reportes/seo: el comodín {propuesta} se
        // traga cualquier ruta literal declarada después.
        Route::get('/{propuesta}', [PropuestaController::class, 'show'])->name('show');
    });

    Route::prefix('correo')->name('correo.')->middleware('permiso:correo')->group(function () {
        Route::prefix('plantillas')->name('plantillas.')->group(function () {
            Route::get('/', [CorreoPlantillasController::class, 'index'])->name('index');
            Route::post('/', [CorreoPlantillasController::class, 'store'])->name('store');
            Route::post('/preview', [CorreoPlantillasController::class, 'preview'])->name('preview');
            Route::put('/{plantilla}', [CorreoPlantillasController::class, 'update'])->name('update');
            Route::delete('/{plantilla}', [CorreoPlantillasController::class, 'destroy'])->name('destroy');
            Route::post('/{plantilla}/duplicar', [CorreoPlantillasController::class, 'duplicar'])->name('duplicar');
            // Al final: el comodín se traga las rutas literales posteriores.
            Route::get('/{plantilla}', [CorreoPlantillasController::class, 'show'])->name('show');
        });

        Route::prefix('envios')->name('envios.')->group(function () {
            Route::get('/', [CorreoEnviosController::class, 'index'])->name('index');
            Route::get('/redactar', [CorreoEnviosController::class, 'create'])->name('create');
            Route::post('/', [CorreoEnviosController::class, 'store'])->name('store');
            Route::post('/prueba', [CorreoEnviosController::class, 'prueba'])->name('prueba');
            Route::put('/{envio}', [CorreoEnviosController::class, 'update'])->name('update');
            Route::delete('/{envio}', [CorreoEnviosController::class, 'destroy'])->name('destroy');
            Route::post('/{envio}/enviar', [CorreoEnviosController::class, 'enviar'])->name('enviar');
            // Prueba del envio ya guardado: es la unica que puede llevar sus
            // adjuntos, porque estos cuelgan del envio y no del formulario.
            Route::post('/{envio}/prueba', [CorreoEnviosController::class, 'pruebaEnvio'])->name('prueba-envio');
            Route::post('/{envio}/programar', [CorreoEnviosController::class, 'programar'])->name('programar');
            Route::post('/{envio}/cancelar', [CorreoEnviosController::class, 'cancelar'])->name('cancelar');
            Route::get('/{envio}/editar', [CorreoEnviosController::class, 'edit'])->name('edit');

            Route::post('/{envio}/adjuntos', [CorreoAdjuntosController::class, 'store'])->name('adjuntos.store');
            Route::post('/{envio}/adjuntos/desde-archivo', [CorreoAdjuntosController::class, 'desdeArchivo'])->name('adjuntos.desde-archivo');
            Route::get('/{envio}/adjuntos/disponibles', [CorreoAdjuntosController::class, 'disponibles'])->name('adjuntos.disponibles');
            Route::get('/{envio}/adjuntos/{adjunto}/descargar', [CorreoAdjuntosController::class, 'descargar'])->name('adjuntos.descargar');
            Route::delete('/{envio}/adjuntos/{adjunto}', [CorreoAdjuntosController::class, 'destroy'])->name('adjuntos.destroy');

            Route::get('/{envio}', [CorreoEnviosController::class, 'show'])->name('show');
        });
    });

    Route::prefix('ads')->name('ads.')->middleware('permiso:ads')->group(function () {
        Route::get('/', [AdsController::class, 'index'])->name('index');
        Route::post('/', [AdsController::class, 'store'])->name('store');
        Route::put('/{campana}', [AdsController::class, 'update'])->name('update');
        Route::delete('/{campana}', [AdsController::class, 'destroy'])->name('destroy');

        Route::post('/{campana}/fase/guardar', [AdsFaseController::class, 'guardar'])->name('fase.guardar');
        Route::post('/{campana}/fase/aprobar', [AdsFaseController::class, 'aprobar'])->name('fase.aprobar');
        Route::post('/{campana}/fase/retroceder', [AdsFaseController::class, 'retroceder'])->name('fase.retroceder');
        Route::post('/{campana}/fase/nuevo-ciclo', [AdsFaseController::class, 'nuevoCiclo'])->name('fase.nuevo-ciclo');
        Route::post('/{campana}/fase/cerrar', [AdsFaseController::class, 'cerrar'])->name('fase.cerrar');
        Route::post('/{campana}/fase/pausar', [AdsFaseController::class, 'pausar'])->name('fase.pausar');

        Route::post('/{campana}/grupos', [AdsGrupoController::class, 'store'])->name('grupos.store');
        Route::put('/grupos/{grupo}', [AdsGrupoController::class, 'update'])->name('grupos.update');
        Route::delete('/grupos/{grupo}', [AdsGrupoController::class, 'destroy'])->name('grupos.destroy');

        Route::post('/grupos/{grupo}/keywords', [AdsGrupoKeywordController::class, 'store'])->name('grupos.keywords.store');
        Route::put('/grupos/keywords/{keyword}', [AdsGrupoKeywordController::class, 'update'])->name('grupos.keywords.update');
        Route::delete('/grupos/keywords/{keyword}', [AdsGrupoKeywordController::class, 'destroy'])->name('grupos.keywords.destroy');

        Route::post('/grupos/{grupo}/columnas', [AdsKeywordColumnaController::class, 'store'])->name('grupos.columnas.store');
        Route::put('/grupos/columnas/{columna}', [AdsKeywordColumnaController::class, 'update'])->name('grupos.columnas.update');
        Route::delete('/grupos/columnas/{columna}', [AdsKeywordColumnaController::class, 'destroy'])->name('grupos.columnas.destroy');

        Route::post('/{campana}/creativos', [AdsCreativoController::class, 'store'])->name('creativos.store');
        Route::put('/creativos/{creativo}', [AdsCreativoController::class, 'update'])->name('creativos.update');
        Route::delete('/creativos/{creativo}', [AdsCreativoController::class, 'destroy'])->name('creativos.destroy');

        Route::post('/{campana}/metricas', [AdsMetricaController::class, 'store'])->name('metricas.store');
        Route::put('/metricas/{metrica}', [AdsMetricaController::class, 'update'])->name('metricas.update');
        Route::delete('/metricas/{metrica}', [AdsMetricaController::class, 'destroy'])->name('metricas.destroy');

        Route::post('/{campana}/optimizaciones', [AdsOptimizacionController::class, 'store'])->name('optimizaciones.store');
        Route::put('/optimizaciones/{optimizacion}', [AdsOptimizacionController::class, 'update'])->name('optimizaciones.update');
        Route::delete('/optimizaciones/{optimizacion}', [AdsOptimizacionController::class, 'destroy'])->name('optimizaciones.destroy');

        Route::get('/{campana}', [AdsController::class, 'show'])->name('show');
    });

    Route::prefix('desarrollo')->name('desarrollo.')->middleware('permiso:desarrollo')->group(function () {
        Route::get('/', [DesarrolloController::class, 'index'])->name('index');
        Route::post('/', [DesarrolloController::class, 'store'])->name('store');
        Route::put('/{proyecto}', [DesarrolloController::class, 'update'])->name('update');
        Route::delete('/{proyecto}', [DesarrolloController::class, 'destroy'])->name('destroy');

        Route::post('/{proyecto}/fase/guardar', [ProyectoFaseController::class, 'guardar'])->name('fase.guardar');
        Route::post('/{proyecto}/fase/aprobar', [ProyectoFaseController::class, 'aprobar'])->name('fase.aprobar');
        Route::post('/{proyecto}/fase/retroceder', [ProyectoFaseController::class, 'retroceder'])->name('fase.retroceder');

        Route::post('/{proyecto}/tareas', [TareaController::class, 'store'])->name('tareas.store');
        Route::put('/tareas/{tarea}', [TareaController::class, 'update'])->name('tareas.update');
        Route::delete('/tareas/{tarea}', [TareaController::class, 'destroy'])->name('tareas.destroy');

        Route::get('/bugs', [BugController::class, 'index'])->name('bugs.index');
        Route::post('/{proyecto}/bugs', [BugController::class, 'store'])->name('bugs.store');
        Route::put('/bugs/{bug}', [BugController::class, 'update'])->name('bugs.update');
        Route::delete('/bugs/{bug}', [BugController::class, 'destroy'])->name('bugs.destroy');

        Route::post('/{proyecto}/comunicaciones', [ComunicacionController::class, 'store'])->name('comunicaciones.store');
        Route::delete('/comunicaciones/{comunicacion}', [ComunicacionController::class, 'destroy'])->name('comunicaciones.destroy');

        Route::post('/{proyecto}/qa', [QaController::class, 'store'])->name('qa.store');
        Route::put('/qa/{qa}', [QaController::class, 'update'])->name('qa.update');
        Route::delete('/qa/{qa}', [QaController::class, 'destroy'])->name('qa.destroy');

        Route::get('/{proyecto}', [DesarrolloController::class, 'show'])->name('show');
    });

    Route::prefix('finanzas')->name('finanzas.')->middleware('permiso:finanzas')->group(function () {
        Route::get('/', [FinanzasController::class, 'index'])->name('index');
        Route::get('/exportar', [FinanzasController::class, 'exportar'])->name('exportar');
        Route::post('/', [FinanzasController::class, 'store'])->name('store');
        Route::put('/{finanza}', [FinanzasController::class, 'update'])->name('update');
        Route::delete('/{finanza}', [FinanzasController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('archivos')->name('archivos.')->middleware('permiso:archivos')->group(function () {
        Route::get('/', [ArchivosController::class, 'index'])->name('index');
        Route::post('/', [ArchivosController::class, 'store'])->name('store');
        Route::get('/contratos/nuevo', [DocumentosController::class, 'createContrato'])->name('contratos.create');
        Route::post('/contratos/vista-previa', [DocumentosController::class, 'previewContrato'])->name('contratos.preview');
        Route::post('/contratos', [DocumentosController::class, 'storeContrato'])->name('contratos.store');
        Route::get('/propuestas/nuevo', [DocumentosController::class, 'createPropuesta'])->name('propuestas.create');
        Route::post('/propuestas/vista-previa', [DocumentosController::class, 'previewPropuesta'])->name('propuestas.preview');
        Route::post('/propuestas', [DocumentosController::class, 'storePropuesta'])->name('propuestas.store');
        Route::get('/{archivo}/descargar', [ArchivosController::class, 'download'])->name('download');
        Route::delete('/{archivo}', [ArchivosController::class, 'destroy'])->name('destroy');
    });

    Route::get('/integraciones', [IntegracionesController::class, 'index'])->middleware('permiso:integraciones')->name('integraciones.index');

    Route::prefix('integraciones/api')->name('integraciones.api.')->middleware('permiso:integraciones')->group(function () {
        Route::get('/', [IntegracionesApiController::class, 'index'])->name('index');
        Route::post('/tokens', [IntegracionesApiController::class, 'store'])->name('tokens.store');
        Route::delete('/tokens/{token}', [IntegracionesApiController::class, 'destroy'])->name('tokens.destroy');
        Route::get('/docs', [IntegracionesApiController::class, 'docs'])->name('docs');
    });

    Route::prefix('integraciones/webhooks')->name('integraciones.webhooks.')->middleware('permiso:webhooks')->group(function () {
        Route::get('/', [WebhooksController::class, 'index'])->name('index');
        Route::post('/', [WebhooksController::class, 'store'])->name('store');
        Route::put('/{webhook}', [WebhooksController::class, 'update'])->name('update');
        Route::delete('/{webhook}', [WebhooksController::class, 'destroy'])->name('destroy');
        Route::post('/{webhook}/probar', [WebhooksController::class, 'probar'])->name('probar');
        Route::post('/{webhook}/regenerar-secreto', [WebhooksController::class, 'regenerarSecreto'])->name('regenerar-secreto');
        Route::get('/{webhook}/entregas', [WebhooksController::class, 'entregas'])->name('entregas');
        Route::post('/entregas/{entrega}/reintentar', [WebhooksController::class, 'reintentar'])->name('entregas.reintentar');
    });

    Route::prefix('integraciones/search-console')->name('integraciones.search-console.')->middleware('permiso:integraciones')->group(function () {
        Route::get('/', [SearchConsoleController::class, 'index'])->name('index');
        Route::put('/llave', [SearchConsoleController::class, 'guardarLlave'])->name('llave.guardar');
        Route::delete('/llave', [SearchConsoleController::class, 'quitarLlave'])->name('llave.quitar');
        Route::post('/probar', [SearchConsoleController::class, 'probar'])->name('probar');
        Route::put('/clientes/{cliente}/propiedad', [SearchConsoleController::class, 'guardarPropiedad'])->name('propiedad.guardar');
        Route::delete('/propiedades/{propiedad}', [SearchConsoleController::class, 'quitarPropiedad'])->name('propiedad.quitar');
        Route::post('/propiedades/{propiedad}/sincronizar', [SearchConsoleController::class, 'sincronizar'])->name('sincronizar');
    });

    Route::prefix('roles')->name('roles.')->middleware('permiso:roles')->group(function () {
        Route::get('/', [RolesController::class, 'index'])->name('index');
        Route::post('/', [RolesController::class, 'store'])->name('store');
        Route::post('/{role}/duplicar', [RolesController::class, 'duplicar'])->name('duplicar');
        Route::put('/{role}', [RolesController::class, 'update'])->name('update');
        Route::delete('/{role}', [RolesController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('usuarios')->name('usuarios.')->middleware('permiso:usuarios')->group(function () {
        Route::get('/', [UsersController::class, 'index'])->name('index');
        Route::get('/exportar', [UsersController::class, 'exportar'])->name('exportar');
        Route::post('/', [UsersController::class, 'store'])->name('store');
        Route::put('/{user}', [UsersController::class, 'update'])->name('update');
        Route::post('/{user}/desactivar', [UsersController::class, 'deactivate'])->name('deactivate');
    });

    Route::prefix('configuracion')->name('configuracion.')->middleware('permiso:configuracion')->group(function () {
        Route::get('/smtp', [ConfiguracionSmtpController::class, 'edit'])->name('smtp.edit');
        Route::put('/smtp', [ConfiguracionSmtpController::class, 'update'])->name('smtp.update');
        Route::post('/smtp/probar', [ConfiguracionSmtpController::class, 'probar'])->name('smtp.probar');
    });

    Route::prefix('agenda')->name('agenda.')->middleware('permiso:agenda')->group(function () {
        Route::get('/', [AgendaController::class, 'index'])->name('index');
        Route::put('/configuracion', [AgendaController::class, 'actualizarConfiguracion'])->name('configuracion.update');
        Route::put('/horarios', [AgendaController::class, 'actualizarHorarios'])->name('horarios.update');
        Route::post('/bloqueos', [AgendaController::class, 'storeBloqueo'])->name('bloqueos.store');
        Route::delete('/bloqueos/{bloqueo}', [AgendaController::class, 'destroyBloqueo'])->name('bloqueos.destroy');
        Route::post('/reuniones', [AgendaController::class, 'store'])->name('reuniones.store');
        Route::put('/reuniones/{reunion}/reagendar', [AgendaController::class, 'reagendar'])->name('reuniones.reagendar');
        Route::post('/reuniones/{reunion}/estado', [AgendaController::class, 'actualizarEstado'])->name('reuniones.estado');
        Route::post('/reuniones/{reunion}/cancelar', [AgendaController::class, 'cancelarReunion'])->name('reuniones.cancelar');
    });

    Route::prefix('metricas')->name('metricas.')->middleware('permiso:metricas')->group(function () {
        Route::get('/', [MetricasController::class, 'index'])->name('index');
        Route::post('/valores', [MetricasController::class, 'guardarMes'])->name('valores.store');
        Route::post('/definiciones', [MetricaClienteController::class, 'store'])->name('definiciones.store');
        Route::post('/definiciones/catalogo', [MetricaClienteController::class, 'agregarDelCatalogo'])->name('definiciones.catalogo');
        Route::put('/definiciones/{metrica}', [MetricaClienteController::class, 'update'])->name('definiciones.update');
        Route::post('/definiciones/{metrica}/alternar', [MetricaClienteController::class, 'alternar'])->name('definiciones.alternar');
        Route::delete('/definiciones/{metrica}', [MetricaClienteController::class, 'destroy'])->name('definiciones.destroy');
        Route::get('/{metrica}', [MetricasController::class, 'show'])->name('show');
    });

    Route::prefix('captura')->name('captura.')->middleware('permiso:captura')->group(function () {
        Route::get('/', [CapturaController::class, 'index'])->name('index');
    });
});

require __DIR__.'/auth.php';
