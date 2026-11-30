<?php

namespace App\Support\Peru;

/**
 * Página /es-pe/desarrollo-de-aplicaciones-moviles (español de Perú). La registra App\Support\PaisPeru::paginas().
 * Misma forma y mismas reglas que el resto de páginas de App\Support\Peru.
 *
 * Por qué este enfoque (PE-03, plan de contenido del 29/11/2026): Perú es el
 * país con más búsquedas de apps fuera de México y España (210 al mes para
 * «desarrollo de aplicaciones moviles», KD 27), y «crear una app» suma 320.
 * La keyword exacta va en el slug, el meta_title, la meta y el nombre (que se
 * ven en buscadores, menú y migas), pero NO en el texto visible: la regla
 * `prohibido` de es-pe veta «móvil(es)» porque allá el aparato es «celular»,
 * y la regla no distingue el adjetivo. Por eso el H1, la intro y un H2 dicen
 * «desarrollo de aplicaciones» para celular. Enlaza a automatización porque
 * muchas apps internas terminan conectadas a flujos de n8n. Sin precios,
 * plazos ni clientes: no hay datos confirmados para Perú.
 */
class Apps
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'desarrollo-de-aplicaciones-moviles',
            'equivale' => '/servicios/desarrollo-de-aplicaciones-moviles',
            'nombre' => 'Desarrollo de aplicaciones móviles',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'app',
            'servicio' => 'Desarrollo de apps',
            'meta_title' => 'Desarrollo de Aplicaciones Móviles en Perú | RankPro',
            'meta_description' => 'Desarrollo de aplicaciones móviles para empresas en Perú: diseño, desarrollo, publicación y mantenimiento. Trabajo remoto desde México. Cotiza tu app.',
            'h1' => '*Desarrollo de aplicaciones* para celular en Perú',
            'intro' => 'Hacemos desarrollo de aplicaciones para empresas peruanas que quieren llegar al celular de sus clientes o darle a su equipo una herramienta de trabajo que funcione en la calle. Nos ocupamos del diseño de pantallas, la programación para Android e iOS, la publicación en Google Play y App Store y el mantenimiento posterior. El equipo está en México y trabaja contigo en remoto.',
            'cta' => 'Cotizar mi app',
            'mensaje' => 'Hola RankPro, les escribo desde Perú. Quiero crear una app para mi empresa y me gustaría una cotización.',
            // Slugs publicados en producción (los de la página mexicana de
            // apps); el controlador descarta los que no existan.
            'guias' => [
                'como-crear-una-app' => 'Crear una app: la ruta completa',
                'como-crear-una-app-para-mi-negocio' => 'Una app para tu negocio, desde la idea',
                'cuanto-cuesta-crear-una-app' => 'Qué hace subir o bajar el costo de una app',
                'ciclo-de-desarrollo-de-una-app' => 'Fases del desarrollo de una aplicación',
            ],
            'secciones' => [
                [
                    'id' => 'necesitas-app',
                    'titulo' => '¿Necesitas una *app*?',
                    'texto' => [
                        'Es la primera pregunta que nos hacemos contigo, y no siempre la respuesta es sí. Una aplicación ocupa espacio en el teléfono del usuario y compite con las que ya tiene instaladas; si la abre una sola vez, el esfuerzo de crear una app no se recupera. Por eso queremos saber quién la usaría, con qué frecuencia y qué le ahorraría hacer.',
                        'Suele valer la pena cuando el usuario vuelve seguido, cuando necesita iniciar sesión para ver sus propios datos, cuando le sirven los avisos en la pantalla del teléfono o cuando hay que usar la cámara, la ubicación o trabajar en zonas donde la señal se cae. Si lo que buscas es mostrar tus servicios y recibir consultas, una buena página web cumple mejor ese papel, y te lo diremos así.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Para tus clientes', 'd' => 'Pedidos y delivery, reservas de citas, programas de puntos o un portal donde cada cliente revisa su estado de cuenta y sus compras.'],
                        ['t' => 'Para tu equipo de campo', 'd' => 'Vendedores que toman pedidos en ruta, técnicos que registran visitas con fotos y firma, o repartidores que confirman cada entrega.'],
                        ['t' => 'Para operar por dentro', 'd' => 'Inventarios con lector de códigos, control de asistencia o aprobaciones que hoy dependen de papeles y llamadas.'],
                    ],
                ],
                [
                    'id' => 'que-incluye',
                    'titulo' => 'Qué incluye el *desarrollo de aplicaciones*',
                    'texto' => [
                        'El proyecto no termina cuando la app aparece en la tienda. Lo que entregamos cubre desde la primera pantalla dibujada hasta las actualizaciones que piden los sistemas operativos cada cierto tiempo.',
                    ],
                    'lista' => [
                        'Diseño de la experiencia: recorrido del usuario, prototipo navegable y pruebas con personas reales antes de programar.',
                        'Desarrollo para Android e iOS con una base de código compartida, para mantener una sola aplicación en lugar de dos.',
                        'Panel de administración web para que tu equipo gestione contenidos, usuarios y pedidos sin tocar código.',
                        'Integración con lo que ya usas: pasarelas de pago peruanas, tu CRM, tu sistema de facturación o tu inventario.',
                        'Publicación en Google Play y App Store, incluidas las fichas, capturas y la atención a las revisiones de cada tienda.',
                        'Medición de uso para saber qué pantallas se abren, dónde se traban los usuarios y qué funciones nadie toca.',
                        'Mantenimiento y soporte después del lanzamiento, con correcciones y ajustes a nuevas versiones de Android e iOS.',
                    ],
                ],
                [
                    'id' => 'tecnologia',
                    'titulo' => 'Nativa, híbrida o aplicación web',
                    'texto' => [
                        'Para la mayoría de los proyectos usamos un desarrollo multiplataforma: una sola base de código que se convierte en la app de Android y en la de iPhone, con rendimiento suficiente para pedidos, reservas, catálogos o formularios de campo. Así el mantenimiento cuesta menos y las mejoras llegan a todos los usuarios a la vez.',
                        'Cuando la aplicación necesita sacar todo el provecho del hardware, como procesar video, usar sensores de forma intensiva o funcionar con mucha información sin conexión, evaluamos un desarrollo nativo. Y si el uso es esporádico, a veces una aplicación web instalable desde el navegador resuelve lo mismo sin pasar por las tiendas. Te explicamos la diferencia con ejemplos y elegimos juntos.',
                        'En todos los casos el servidor y la API se programan en Laravel, con el código en un repositorio a nombre de tu empresa.',
                    ],
                ],
                [
                    'id' => 'como-trabajamos',
                    'titulo' => 'Cómo trabajamos',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Idea y alcance', 'd' => 'Definimos quién usará la app, qué tarea principal resuelve y qué funciones quedan para una segunda versión.'],
                        ['t' => 'Prototipo', 'd' => 'Diseñamos las pantallas y las pruebas en tu propio teléfono antes de escribir una línea de código.'],
                        ['t' => 'Desarrollo por entregas', 'd' => 'Recibes versiones de prueba instalables con cada avance, para opinar con la app en la mano y no sobre papel.'],
                        ['t' => 'Lanzamiento y mejora', 'd' => 'Publicamos en las tiendas, revisamos los datos de uso y priorizamos contigo los siguientes cambios.'],
                    ],
                ],
                [
                    'id' => 'conectada',
                    'titulo' => 'Una app conectada al resto de tu *negocio*',
                    'texto' => [
                        'Una aplicación aislada obliga a alguien a copiar datos de un lado a otro. Por eso la diseñamos para que cada pedido, registro o reserva llegue solo a donde tiene que llegar: al CRM, a la hoja de control del almacén, al vendedor por WhatsApp o al reporte semanal de gerencia. Muchas de esas conexiones las resolvemos con flujos de n8n.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Automatización de procesos', 'd' => 'Si lo que más te quita tiempo es pasar información entre sistemas, quizá convenga empezar por automatizar antes que por la app.', 'ir' => 'automatizacion-de-procesos', 'enlace' => 'Ver automatización de procesos'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Desarrollo en remoto desde *México*',
                    'texto' => [
                        'No tenemos oficina en el Perú, y para una app no hace falta. Las versiones de prueba te llegan por enlace para instalarlas en tu teléfono, las revisiones se hacen por videollamada y cada decisión queda registrada en un tablero compartido. La diferencia horaria con Lima es de apenas una hora.',
                        'Las cuentas de desarrollador de Google Play y de Apple se crean a nombre de tu empresa, no de la nuestra, para que la app siempre sea tuya.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Errores que encarecen una *app*',
                    'errores' => [
                        'Querer todas las funciones en la primera versión, en lugar de lanzar lo esencial y aprender.',
                        'Publicar la app con la cuenta de desarrollador del proveedor.',
                        'Olvidar el panel de administración y depender del programador para cada cambio de texto.',
                        'No reservar presupuesto para actualizar la app cuando cambian Android o iOS.',
                        'Lanzar sin medir y no saber por qué los usuarios la desinstalan.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Cuánto cuesta crear una app en Perú?', 'r' => 'Depende del número de pantallas, de si necesita panel de administración, de las integraciones y de si se publica en una o en las dos tiendas. Te enviamos la cotización después de definir el alcance contigo.'],
                ['p' => '¿Hacen apps para Android y para iPhone?', 'r' => 'Sí. Normalmente usamos una base de código compartida para las dos plataformas, y evaluamos un desarrollo nativo solo cuando el proyecto lo exige.'],
                ['p' => '¿Quién publica la app en Google Play y App Store?', 'r' => 'Nosotros nos encargamos del proceso, pero usando cuentas de desarrollador a nombre de tu empresa, para que conserves la propiedad de la aplicación.'],
                ['p' => '¿Qué pasa después del lanzamiento?', 'r' => 'Acordamos un plan de mantenimiento para corregir errores, adaptarla a nuevas versiones de los sistemas operativos y sumar mejoras según cómo la usen tus clientes.'],
                ['p' => '¿La app puede conectarse con mi sistema actual?', 'r' => 'En la mayoría de los casos sí, si tu sistema tiene API o permite exportar datos. Lo revisamos al inicio para no prometer algo que luego no funcione.'],
            ],
            'cierre' => [
                'titulo' => '¿Tienes en mente una app para tu empresa?',
                'texto' => 'Cuéntanos quién la usaría y qué problema le resolvería. Te diremos con franqueza si conviene una app, una web o una automatización, y cómo la haríamos.',
            ],
        ];
    }
}
