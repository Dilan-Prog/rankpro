<?php

namespace App\Support;

/**
 * Casos de éxito del sitio público: alimentan el listado (/casos-de-exito), la
 * página de detalle de cada caso y el teaser de las landings de servicio.
 * Fuente única, como Servicios.php, para que una cifra viva en un solo sitio.
 *
 * Criterio editorial, acordado antes de publicar (ver la nota de E-E-A-T en
 * pages/index.blade.php, donde se retiraron testimonios y cifras no
 * verificables):
 *
 *   - Se nombra y enlaza solo a los clientes con consentimiento (`nombre` y
 *     `url` no nulos). Sin consentimiento, el caso va por sector, sin nombre,
 *     sin logo y sin cita: en su lugar se explica cómo se verifican las cifras.
 *   - Toda cifra lleva `fuente`. Sin fuente no se publica.
 *   - Cada bloque narrativo (reto, solución, resultados, evolución) se imprime
 *     solo si tiene contenido REAL. La maqueta de diseño traía relleno
 *     verosímil —series mensuales, tácticas por servicio— que NO venía del
 *     cliente; nada de eso se copió aquí. Un bloque vacío se omite: es
 *     preferible un caso corto a un caso inventado.
 *   - Los porcentajes se expresan de forma que no parezcan inflados: "del 10 %
 *     al 50 %" antes que "+400 %".
 */
class CasosExito
{
    public const SERVICIOS = [
        'desarrollo' => 'Desarrollo web',
        'seo' => 'SEO orgánico',
        'ads' => 'Google Ads',
        'automatizacion' => 'Automatización',
    ];

    public const SECTORES = [
        'hotelero' => ['label' => 'Hotelero', 'tono' => 'teal'],
        'industrial' => ['label' => 'Industrial B2B', 'tono' => 'ink'],
        'mixto' => ['label' => 'Industrial y hotelero', 'tono' => 'brand'],
    ];

    public const FUENTES = [
        'gsc' => 'Google Search Console',
        'ads' => 'Google Ads',
        'cliente' => 'datos del cliente',
        'crm' => 'reporte de Google Ads y CRM',
        // Cifra anterior al CRM: se publica siempre como estimación, nunca sumada
        // ni dividida con lo medido.
        'estimacion' => 'estimación de RankPro, sin registro en CRM',
        // Lo que construyó RankPro y puede enseñar: módulos, tablas, flujos.
        'rankpro' => 'proyecto RankPro',
    ];

    /**
     * Forma de cada caso:
     *
     *   slug, nombre (?), url (?), iniciales (?), logo (?), sector, ubicacion (?),
     *   duracion (?), titulo, resumen, servicios[],
     *   kpis[3]: {valor, label, fuente},
     *   reto: {titulo, parrafos[]} | null,
     *   solucion: [servicio => bullets[] | null]   (null = "no formó parte"),
     *   resultados: {titulo, parrafo, puntos[{titulo, texto}]} | null,
     *   evolucion: [{titulo, subtitulo, fuente, serie[{label, valor}]}],
     *   cita: {texto, autor, cargo (?)} | null,
     *   cta: {titulo, texto}
     *
     * @return array<int, array<string, mixed>>
     */
    public static function todos(): array
    {
        return [
            // El caso con la cifra de negocio más sólida va primero: ventas y
            // retorno registrados en CRM.
            [
                'slug' => 'industrial-b2b',
                'nombre' => null,
                'url' => null,
                'iniciales' => null,
                'sector' => 'industrial',
                'ubicacion' => 'Monterrey, Nuevo León, México',
                'duracion' => 'Más de 3 años',
                'titulo' => 'De cero presencia digital a la mayoría de clientes nuevos por Google',
                'resumen' => 'Comercializadora industrial B2B que empezó sin ningún cliente desde internet. Ecommerce, automatizaciones, SEO y Google Ads durante tres años.',
                'servicios' => ['desarrollo', 'seo', 'ads', 'automatizacion'],
                'kpis' => [
                    // 2026 medido, periodo cerrado: octubre y noviembre no son definitivos
                    // (ciclo de venta de unos 3 meses).
                    ['valor' => '8.6x', 'label' => 'Retorno de Google Ads, enero a septiembre de 2026', 'fuente' => 'crm'],
                    ['valor' => '$2.2 M', 'label' => 'MXN en ventas de Google Ads, enero a septiembre de 2026', 'fuente' => 'crm'],
                    // Search Console del 29 de julio de 2025 al 28 de noviembre de 2026 (16
                    // meses, el máximo que guarda), sumando la tabla por día: 5,482 clics y
                    // 254,456 impresiones; CTR 2.2 %, posición media 12.1.
                    ['valor' => '5,482', 'label' => 'Clics orgánicos en 16 meses, de julio de 2025 a noviembre de 2026', 'fuente' => 'gsc'],
                ],
                'reto' => [
                    'titulo' => 'Ningún cliente llegaba desde internet',
                    'parrafos' => [
                        'La empresa no tenía presencia digital: ni posiciones orgánicas, ni campañas, ni consultas que entraran por su sitio. En un sector donde el comprador investiga antes de pedir cotización, no existía.',
                    ],
                ],
                // Las tácticas concretas por servicio no vienen documentadas por el
                // cliente: se omiten hasta tenerlas. `null` = no formó parte.
                'solucion' => [
                    'desarrollo' => [
                        'Elaboración de su ecommerce, con el catálogo industrial estructurado por línea de producto.',
                        'Toda la plataforma construida con una estructura correcta para SEO y para los motores de respuesta con IA (AEO).',
                    ],
                    'seo' => [
                        'Trabajo sostenido durante tres años: el sector industrial tarda en mover posiciones.',
                        'Catálogo y contenidos que Google muestra en más de 250 mil búsquedas en 16 meses, con una posición media de 12.1.',
                        'Presencia en las funciones de IA generativa de Google: más de 7,500 impresiones desde mayo de 2026.',
                    ],
                    'ads' => [
                        'Campañas de Google Ads con inversión creciente, sujeta a los resultados medidos.',
                    ],
                    'automatizacion' => [
                        'Automatizaciones de procesos conectadas a la operación del ecommerce.',
                    ],
                ],
                'resultados' => [
                    'titulo' => 'Hoy la mayoría de sus clientes nuevos llegan por Google',
                    'parrafo' => 'De enero a septiembre de 2026, Google Ads generó $2.2 millones en ventas registradas: 8.6 pesos por cada peso invertido. Antes no había CRM, así que lo anterior es una estimación nuestra: unos $6 millones más en ventas y más de 350 clientes cerrados en más de tres años. La inversión fue de unos $100 mil en 2025 y cerca de $300 mil en 2026. En búsqueda orgánica, de julio de 2025 a noviembre de 2026 sumó 5,482 clics y 254,456 impresiones (CTR del 2.2 %), unos 340 clics al mes de forma sostenida (Google Search Console).',
                    'puntos' => [
                        ['titulo' => '+300 % en clientes potenciales', 'texto' => 'generados digitalmente respecto al arranque del proyecto.'],
                        ['titulo' => 'El canal cambió:', 'texto' => 'de vender solo por cartera a que Google sea la entrada principal.'],
                        ['titulo' => '+7,500 impresiones en IA generativa:', 'texto' => 'desde mayo de 2026 aparece también en las respuestas con IA de Google.'],
                    ],
                ],
                'evolucion' => [],
                'cita' => null,
                'cta' => [
                    'titulo' => '¿Vendes B2B y no llegas por Google?',
                    'texto' => 'Te decimos en una llamada si tu sector tiene volumen de búsqueda suficiente para que el canal valga la pena.',
                ],
            ],
            [
                'slug' => 'hotel-fratelli',
                'nombre' => 'Hotel Fratelli',
                'url' => 'https://hotelfratelli.com.mx/hoteles-en-aguascalientes',
                'iniciales' => 'HF',
                // Se enlaza desde el servidor del cliente, sin copia local, por
                // decision del equipo. Si el hotel renombra el fichero, aqui se
                // cae al recuadro de iniciales (onerror en la vista).
                'logo' => 'https://hotelfratelli.com.mx/images/logotipo/hotel-fratelli-logo-blanco-color.png',
                'sector' => 'hotelero',
                'ubicacion' => 'Aguascalientes, México',
                'duracion' => null,
                'titulo' => 'De ocupar 1 de cada 10 habitaciones a ocupar 5',
                'resumen' => 'Hotel independiente en Aguascalientes que partía de una ocupación del 10 %. Digitalizamos su operación con un PMS y combinamos SEO con Google Ads.',
                'servicios' => ['desarrollo', 'seo', 'ads'],
                'kpis' => [
                    ['valor' => '10 % → 50 %', 'label' => 'Ocupación sostenida', 'fuente' => 'cliente'],
                    // Search Console del 12 de julio (primer día con datos) al 28 de noviembre
                    // de 2026, sumando la tabla por día: 69 clics y 3,847 impresiones; CTR
                    // 1.8 %, posición media 10.3. Agosto 777 impresiones, noviembre 1,342.
                    ['valor' => '3,847', 'label' => 'Impresiones en búsqueda, de julio a noviembre de 2026', 'fuente' => 'gsc'],
                    ['valor' => '+73 %', 'label' => 'Impresiones al mes, de agosto a noviembre de 2026', 'fuente' => 'gsc'],
                ],
                'reto' => [
                    'titulo' => 'Un hotel con nueve de cada diez habitaciones vacías',
                    'parrafos' => [
                        'La ocupación promedio rondaba el 10 % y el hotel no tenía visibilidad digital: no aparecía en las búsquedas de hospedaje de la ciudad ni tenía campañas activas.',
                    ],
                ],
                'solucion' => [
                    'desarrollo' => [
                        'Digitalización de los datos del hotel con un PMS (sistema de gestión hotelera): reservas, habitaciones y huéspedes en un solo sistema.',
                        'Fichas de habitación por tipo, con precio visible, sobre el sitio del hotel.',
                    ],
                    'seo' => [
                        'Landing de hoteles en Aguascalientes y página propia para la demanda de la Feria de San Marcos, la mayor intención de búsqueda sin explotar.',
                        'Búsquedas de su marca en las primeras posiciones: «hotel fratelli» tiene una posición media de 2.1.',
                        'Presencia en las funciones de IA generativa de Google: 64 impresiones en el periodo medido.',
                    ],
                    'ads' => [
                        'Estrategia de anuncios de pago en Google para atraer tráfico inmediato y calificado mientras el posicionamiento orgánico maduraba.',
                    ],
                ],
                'resultados' => [
                    'titulo' => 'Cinco de cada diez habitaciones, y se mantiene',
                    'parrafo' => 'La ocupación subió del 10 % al 50 % y se sostiene constante. En búsqueda orgánica, de julio a noviembre de 2026 el hotel sumó 3,847 impresiones y 69 clics, con una posición media de 10.3, y sus impresiones mensuales crecieron un 73 % de agosto a noviembre. Las búsquedas de hoteles cerca de la Feria de San Marcos ya lo muestran, por ahora en la segunda página: es el siguiente paso.',
                    'puntos' => [
                        ['titulo' => 'Ocupación estable en 50 %', 'texto' => 'y constante desde que se alcanzó.'],
                        ['titulo' => 'Operación digitalizada:', 'texto' => 'el PMS centraliza reservas y huéspedes; el sitio y los anuncios le traen la demanda.'],
                        ['titulo' => '64 impresiones en IA generativa:', 'texto' => 'el hotel ya aparece en las respuestas con IA de Google.'],
                    ],
                ],
                'evolucion' => [
                    [
                        'titulo' => 'Impresiones orgánicas por mes',
                        'subtitulo' => 'Julio (desde el día 12) a noviembre de 2026 (hasta el día 28)',
                        'fuente' => 'gsc',
                        'serie' => [
                            ['label' => 'Jul', 'valor' => '331'],
                            ['label' => 'Ago', 'valor' => '777'],
                            ['label' => 'Sep', 'valor' => '584'],
                            ['label' => 'Oct', 'valor' => '813'],
                            ['label' => 'Nov', 'valor' => '1,342'],
                        ],
                    ],
                ],
                'cita' => [
                    'texto' => 'Pasamos de ocupar 1 de cada 10 habitaciones a ocupar 5. El SEO y los Ads nos dieron la visibilidad que nunca habíamos tenido.',
                    'autor' => 'Hotel Fratelli',
                    'cargo' => null,
                ],
                'cta' => [
                    'titulo' => '¿Tu hotel depende de las OTAs?',
                    'texto' => 'Revisamos tu Search Console contigo y te decimos qué reservas podrías estar captando directo.',
                ],
            ],
            [
                'slug' => 'hotel-la-finca-del-minero',
                'nombre' => 'Hotel La Finca del Minero',
                'url' => 'https://hotellafincadelminero.com/',
                'iniciales' => 'FM',
                // Mismo criterio que Fratelli: logo blanco enlazado desde el
                // servidor del cliente; si cae, la vista muestra las iniciales.
                'logo' => 'https://hotellafincadelminero.com/images/logo-hotel-la-finca-del-minero-zacatecas-blanco.webp',
                'sector' => 'hotelero',
                'ubicacion' => 'Zacatecas, México',
                'duracion' => 'Primer mes',
                'titulo' => 'Primero en Google por su nombre y citado por la IA de Google desde el primer mes',
                'resumen' => 'Hotel de cuatro estrellas en el Centro Histórico de Zacatecas. Sitio nuevo y SEO orgánico: ya recibe tráfico y consultas desde su primer mes.',
                'servicios' => ['desarrollo', 'seo'],
                // Search Console, filtro "3 meses" a 2026-11-25: los datos
                // empiezan el 25 de octubre, así que es el primer mes del sitio.
                // GSC muestra "1,07 mil": se publica redondeado hacia abajo.
                'kpis' => [
                    ['valor' => '+1,000', 'label' => 'Impresiones en búsqueda, 25 oct a 23 nov de 2026', 'fuente' => 'gsc'],
                    ['valor' => '4.8', 'label' => 'Posición media en Google en el mismo periodo', 'fuente' => 'gsc'],
                    ['valor' => '4.3 %', 'label' => 'CTR en búsqueda en el mismo periodo', 'fuente' => 'gsc'],
                ],
                'reto' => null,
                'solucion' => [
                    'desarrollo' => [
                        'Sitio propio del hotel con fichas por tipo de habitación y precio "desde" visible.',
                        'Páginas de servicios, estacionamiento, reservaciones y contacto, con la reserva directa por WhatsApp.',
                        // PageSpeed Insights, ordenador, 30 nov 2026 (captura del dueño).
                        'Sitio rápido y bien construido según PageSpeed Insights de Google (ordenador, noviembre de 2026): 95 en rendimiento, 93 en accesibilidad, 96 en prácticas recomendadas y 100 en SEO, con el contenido principal cargado en 1.2 segundos.',
                    ],
                    'seo' => [
                        'Página de inicio orientada a las búsquedas de hotel en el Centro de Zacatecas, con preguntas frecuentes.',
                        'Página propia para la búsqueda de hotel con estacionamiento en Zacatecas.',
                    ],
                    'ads' => null,
                ],
                // Top 1 y cita en la IA: búsqueda "hotel finca del minero" en
                // Google, observada el 2026-11-25 (captura del equipo).
                'resultados' => [
                    'titulo' => 'Recibiendo tráfico y consultas desde el primer mes',
                    'parrafo' => 'En su primer mes en Google, del 25 de octubre al 23 de noviembre de 2026, el sitio sumó más de mil impresiones y 46 clics, con una posición media de 4.8 y un CTR del 4.3 % (Google Search Console). Las primeras consultas de clientes potenciales llegan por búsquedas de su marca.',
                    'puntos' => [
                        ['titulo' => 'Primer resultado en Google', 'texto' => 'al buscar el nombre del hotel, por encima de su Facebook y de las agencias de viaje en línea.'],
                        ['titulo' => 'Citado en la visión general con IA', 'texto' => 'de Google para la búsqueda de su marca, con el sitio del hotel como fuente.'],
                    ],
                ],
                'evolucion' => [],
                'cita' => null,
                'cta' => [
                    'titulo' => '¿Tu hotel depende de las OTAs?',
                    'texto' => 'Revisamos tu Search Console contigo y te decimos qué reservas podrías estar captando directo.',
                ],
            ],
            [
                'slug' => 'equiterm-industries',
                'nombre' => 'Equiterm Industries',
                'url' => 'https://equitermindustries.com.mx/',
                'iniciales' => 'EQ',
                'logo' => 'https://equitermindustries.com.mx/images/logo/equiterm-logo-blanco-color-3x.png',
                'sector' => 'mixto',
                'ubicacion' => 'Aguascalientes, México',
                'duracion' => null,
                'titulo' => 'Un sitio hecho a la medida que multiplicó por doce sus clics mensuales en Google',
                'resumen' => 'Comercializadora de calderas, calentadores y tratamiento de agua. Sitio y panel a la medida, SEO preparado para la IA de Google y automatizaciones.',
                'servicios' => ['desarrollo', 'seo', 'ads', 'automatizacion'],
                'kpis' => [
                    // Search Console, 29 de mayo al 28 de noviembre de 2026, sumando la
                    // tabla por día (cuadra con los totales: 751 clics y 28,697 impresiones).
                    // Últimos 92 días: 630 clics y 24,376 impresiones; los 92 anteriores:
                    // 121 clics y 4,321 impresiones.
                    ['valor' => '751', 'label' => 'Clics orgánicos en 6 meses (mayo a noviembre de 2026)', 'fuente' => 'gsc'],
                    ['valor' => '+421 %', 'label' => 'Clics en los últimos 3 meses frente a los 3 anteriores', 'fuente' => 'gsc'],
                    ['valor' => '5,240', 'label' => 'Impresiones en funciones de IA generativa de Google en 6 meses', 'fuente' => 'gsc'],
                ],
                'reto' => [
                    'titulo' => 'Crecer en digital sin comprometer el presupuesto',
                    'parrafos' => [
                        'Empresa en expansión, con productos y servicios industriales y hoteleros, que quería empezar a recibir contactos desde internet con una inversión conservadora y avanzando de forma progresiva.',
                        'No bastaba con una página: necesitaba una plataforma que sostuviera la operación —cotizaciones, catálogo, servicios— y que además estuviera bien construida para que Google, y ahora la IA de Google, la entendieran.',
                    ],
                ],
                'solucion' => [
                    'desarrollo' => [
                        'Sitio y panel de administración a la medida: más de 30 módulos y más de 160 tablas, con ecommerce, servicios, ERP, administración y estadísticas.',
                        'Gestión de cotizaciones integrada, con folio, estado y vigencia por cliente.',
                        'Estructura de datos y marcado preparados para SEO y para los motores de respuesta con IA (AEO), y medición lista para campañas de Google Ads.',
                        // PageSpeed Insights, ordenador, informe del 30 nov 2026 (0:09).
                        'Rendimiento medido con PageSpeed Insights de Google (ordenador, noviembre de 2026): 92 en rendimiento, 92 en prácticas recomendadas y 100 en SEO, con el contenido principal cargado en 1.3 segundos pese a su catálogo.',
                    ],
                    'seo' => [
                        'Páginas de servicio por línea de producto: calderas, calentadores y tratamiento de agua, incluido el mantenimiento como página propia.',
                        'Fichas y contenidos por número de parte y marca (Honeywell, McDonnell & Miller, Clack): búsquedas muy concretas de compradores que ya saben qué pieza necesitan.',
                        'Presencia en las funciones de IA generativa de Google: 5,240 impresiones en seis meses.',
                    ],
                    'ads' => [],
                    'automatizacion' => [
                        'Automatización de procesos administrativos con n8n, conectada al panel y al sitio.',
                        'Envíos automáticos de correos y mensajes: confirmaciones, seguimiento de cotizaciones y avisos internos.',
                        'Generación y envío de reportes sin intervención manual.',
                        'Orquestación de procesos digitales complejos, con varios pasos y sistemas encadenados.',
                    ],
                ],
                'resultados' => [
                    'titulo' => 'Crecimiento sostenido, con la curva hacia arriba',
                    'parrafo' => 'En seis meses, de mayo a noviembre de 2026, el sitio sumó 751 clics y 28,697 impresiones orgánicas, con un CTR medio del 2.6 %. Pasó de 20 clics en junio a 243 en noviembre, y en los últimos tres meses los clics crecieron un 421 % y las impresiones un 464 % frente a los tres anteriores. Además, ya aparece en las respuestas con IA de Google. Los contactos de empresas que antes no la encontraban llegan mes a mes.',
                    'puntos' => [
                        ['titulo' => '+30 módulos y +160 tablas', 'texto' => 'de plataforma propia sosteniendo la operación, no solo la web.'],
                        ['titulo' => '5,240 impresiones en IA generativa:', 'texto' => 'la estructura del sitio ya la entienden los motores de respuesta.'],
                        ['titulo' => 'De 755 a 12,262 impresiones al mes', 'texto' => 'entre junio y noviembre: Google lo muestra en cientos de búsquedas de piezas, equipos y mantenimiento.'],
                    ],
                ],
                'evolucion' => [
                    [
                        'titulo' => 'Clics orgánicos por mes',
                        'subtitulo' => 'Junio a noviembre de 2026 (noviembre hasta el día 28)',
                        'fuente' => 'gsc',
                        'serie' => [
                            ['label' => 'Jun', 'valor' => '20'],
                            ['label' => 'Jul', 'valor' => '23'],
                            ['label' => 'Ago', 'valor' => '84'],
                            ['label' => 'Sep', 'valor' => '168'],
                            ['label' => 'Oct', 'valor' => '212'],
                            ['label' => 'Nov', 'valor' => '243'],
                        ],
                    ],
                    [
                        'titulo' => 'Impresiones orgánicas por mes',
                        'subtitulo' => 'Junio a noviembre de 2026 (noviembre hasta el día 28)',
                        'fuente' => 'gsc',
                        'serie' => [
                            ['label' => 'Jun', 'valor' => '755'],
                            ['label' => 'Jul', 'valor' => '914'],
                            ['label' => 'Ago', 'valor' => '3,019'],
                            ['label' => 'Sep', 'valor' => '4,794'],
                            ['label' => 'Oct', 'valor' => '6,908'],
                            ['label' => 'Nov', 'valor' => '12,262'],
                        ],
                    ],
                ],
                'cita' => [
                    'texto' => 'Con una inversión controlada, empezamos a recibir contactos de empresas que antes no nos encontraban.',
                    'autor' => 'Equiterm Industries',
                    'cargo' => null,
                ],
                'cta' => [
                    'titulo' => '¿Necesitas más que una página web?',
                    'texto' => 'Si tu operación pide cotizaciones, catálogo y procesos, construimos la plataforma y la hacemos visible en Google y en su IA.',
                ],
            ],
            [
                'slug' => 'industria-simari',
                'nombre' => 'Industria Simari',
                'url' => 'https://industriasimari.com.mx/',
                'iniciales' => 'IS',
                'logo' => 'https://industriasimari.com.mx/build/assets/logo_SVG-DFRLlr3G.svg',
                'sector' => 'industrial',
                'ubicacion' => 'Aguascalientes, México',
                'duracion' => null,
                'titulo' => 'Un sitio nuevo que en ocho meses ya trae clientes industriales desde Google',
                'resumen' => 'Diseña, instala y mantiene calderas, calentadores y sistemas de tratamiento de agua. Diseño web y SEO orgánico desde marzo de 2026.',
                'servicios' => ['desarrollo', 'seo'],
                'kpis' => [
                    // Search Console del 26 de marzo (primer día con datos) al 28 de
                    // noviembre de 2026, sumando la tabla por día: 172 clics y 6,667
                    // impresiones; CTR 2.6 %, posición media 17. Abril 352 impresiones,
                    // octubre 1,095.
                    ['valor' => '172', 'label' => 'Clics orgánicos de marzo a noviembre de 2026', 'fuente' => 'gsc'],
                    ['valor' => '6,667', 'label' => 'Impresiones en Google en el mismo periodo', 'fuente' => 'gsc'],
                    ['valor' => '×3', 'label' => 'Impresiones al mes, de abril a octubre de 2026', 'fuente' => 'gsc'],
                ],
                'reto' => [
                    'titulo' => 'Que lo encontraran quienes buscan proveedor',
                    'parrafos' => [
                        'Una empresa con muchas líneas de trabajo —calderas, calentadores solares, refacciones, tratamiento de agua, mantenimiento de chillers, calibración— necesitaba que cada una apareciera cuando una planta busca proveedor en Google, y no solo cuando ya conocían su nombre.',
                    ],
                ],
                'solucion' => [
                    'desarrollo' => [
                        'Sitio nuevo con una página por producto y por servicio: calderas, calentadores solares, instrumentación, refacciones y tratamiento de agua, y nueve servicios con URL propia.',
                        'Sección propia para la línea de equipos Masstercal y Rinnai que distribuye.',
                    ],
                    'seo' => [
                        'Estructura pensada para búsquedas de servicio industrial: mantenimiento, desincrustación de calderas, calibración, chillers o ingeniería hidráulica.',
                        'Contenido por sector atendido: industrial, alimentario, hotelero y metalmecánico.',
                    ],
                    'ads' => null,
                    'automatizacion' => null,
                ],
                'resultados' => [
                    'titulo' => 'Clientes industriales que llegan por el sitio',
                    'parrafo' => 'Desde su lanzamiento en marzo de 2026, el sitio suma 172 clics y 6,667 impresiones orgánicas, con un CTR del 2.6 %. Las impresiones mensuales se triplicaron de abril a octubre y en los últimos tres meses llegaron 80 clics, frente a 59 en los tres anteriores. El cliente nos confirma que por el sitio ya llegaron clientes industriales valiosos.',
                    'puntos' => [
                        ['titulo' => 'De 352 a 1,095 impresiones al mes', 'texto' => 'entre abril y octubre de 2026.'],
                        ['titulo' => 'Una URL por servicio:', 'texto' => 'cada línea de negocio compite por sus propias búsquedas.'],
                    ],
                ],
                'evolucion' => [
                    [
                        'titulo' => 'Impresiones orgánicas por mes',
                        'subtitulo' => 'Abril a noviembre de 2026 (noviembre hasta el día 28)',
                        'fuente' => 'gsc',
                        'serie' => [
                            ['label' => 'Abr', 'valor' => '352'],
                            ['label' => 'May', 'valor' => '420'],
                            ['label' => 'Jun', 'valor' => '481'],
                            ['label' => 'Jul', 'valor' => '950'],
                            ['label' => 'Ago', 'valor' => '1,397'],
                            ['label' => 'Sep', 'valor' => '1,053'],
                            ['label' => 'Oct', 'valor' => '1,095'],
                            ['label' => 'Nov', 'valor' => '917'],
                        ],
                    ],
                    [
                        'titulo' => 'Clics orgánicos por mes',
                        'subtitulo' => 'Abril a noviembre de 2026 (noviembre hasta el día 28)',
                        'fuente' => 'gsc',
                        'serie' => [
                            ['label' => 'Abr', 'valor' => '18'],
                            ['label' => 'May', 'valor' => '14'],
                            ['label' => 'Jun', 'valor' => '16'],
                            ['label' => 'Jul', 'valor' => '18'],
                            ['label' => 'Ago', 'valor' => '26'],
                            ['label' => 'Sep', 'valor' => '23'],
                            ['label' => 'Oct', 'valor' => '36'],
                            ['label' => 'Nov', 'valor' => '20'],
                        ],
                    ],
                ],
                'cita' => null,
                'cta' => [
                    'titulo' => '¿Tus servicios industriales no aparecen en Google?',
                    'texto' => 'Revisamos contigo qué buscan las plantas de tu región y qué páginas te faltan para aparecer.',
                ],
            ],
        ];
    }

    /** @return array<string, mixed>|null */
    public static function porSlug(string $slug): ?array
    {
        foreach (self::todos() as $caso) {
            if ($caso['slug'] === $slug) {
                return $caso;
            }
        }

        return null;
    }

    /**
     * Otros casos distintos del dado, para el bloque "Otros casos" del detalle.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function otros(string $slug): array
    {
        return array_values(array_filter(self::todos(), fn ($c) => $c['slug'] !== $slug));
    }

    /**
     * Conteo por sector y por servicio para los filtros del listado. El diseño
     * pide que los contadores digan la verdad ("Desarrollo web 0") en vez de
     * ocultar los filtros vacíos.
     *
     * @return array{sectores: array<string, int>, servicios: array<string, int>}
     */
    public static function conteos(): array
    {
        $sectores = array_fill_keys(array_keys(self::SECTORES), 0);
        $servicios = array_fill_keys(array_keys(self::SERVICIOS), 0);

        foreach (self::todos() as $caso) {
            $sectores[$caso['sector']]++;
            foreach ($caso['servicios'] as $s) {
                $servicios[$s]++;
            }
        }

        return ['sectores' => $sectores, 'servicios' => $servicios];
    }

    /**
     * Sectores presentes, para el strip de las landings de servicio.
     *
     * @return array<int, array{label: string, tono: string}>
     */
    public static function sectores(): array
    {
        $claves = array_unique(array_column(self::todos(), 'sector'));

        return array_values(array_map(fn ($c) => self::SECTORES[$c], $claves));
    }
}
