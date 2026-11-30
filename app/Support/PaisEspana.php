<?php

namespace App\Support;

/**
 * Textos de /es-es (español de España). Los consume App\Support\Paises.
 *
 * Texto propio: no se copia de las páginas de México. Sin precios, plazos,
 * clientes, oficina, horario ni facturación en España: no hay datos confirmados.
 * Siempre se dice que el equipo está en México y trabaja en remoto.
 */
class PaisEspana
{
    /**
     * Cada sección admite `texto` (párrafos), `tarjetas`, `lista` (aciertos) y
     * `errores`. En las FAQ, `r` es idéntico en la página y en el FAQPage.
     * `actualizado` es el lastmod del sitemap: se sube a mano al cambiar texto.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function paginas(): array
    {
        return [
            '' => self::inicio(),
            'agencia-seo' => self::seo(),
            'agencia-sem' => self::sem(),
            'gestion-redes-sociales' => self::redes(),
            // Páginas añadidas tras el piloto, una clase por página en
            // App\Support\Espana para poder redactarlas en paralelo.
            'diseno-web' => Espana\DisenoWeb::pagina(),
            'automatizacion-de-procesos' => Espana\Automatizacion::pagina(),
            'desarrollo-de-apps' => Espana\Apps::pagina(),
            'analitica-web' => Espana\Analitica::pagina(),
            // Plan de contenido 2026-11-29. Las que llevan `padre` no tienen
            // equivalente en México: no salen en el menú y las enlaza su padre.
            'tienda-online' => Espana\TiendaOnline::pagina(),
            'software-a-medida' => Espana\SoftwareMedida::pagina(),
            'consultor-seo' => Espana\ConsultorSeo::pagina(),
            'auditoria-seo' => Espana\AuditoriaSeo::pagina(),
            'agencia-seo-barcelona' => Espana\SeoBarcelona::pagina(),
            'agencia-seo-madrid' => Espana\SeoMadrid::pagina(),
            'diseno-web-barcelona' => Espana\DisenoBarcelona::pagina(),
            'diseno-web-wordpress' => Espana\WordPress::pagina(),
        ];
    }

    /** @return array<string, mixed> */
    private static function inicio(): array
    {
        return [
            'slug' => '',
            'equivale' => '/',
            'nombre' => 'España',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'panel',
            'meta_title' => 'Agencia de Marketing Digital para España | RankPro',
            'meta_description' => 'Agencia de marketing digital en remoto para España: SEO, campañas SEM, redes sociales, diseño web, apps, automatización y analítica para pymes.',
            'h1' => 'Agencia de *marketing digital* para empresas de España',
            'intro' => 'Posicionamiento web, Google Ads, redes sociales, diseño web, apps, automatización y analítica para pymes españolas. Nuestro equipo está en México y trabaja contigo en remoto.',
            'cta' => 'Cuéntanos tu caso',
            'mensaje' => 'Hola RankPro, escribo desde España y quiero contaros mi caso.',
            'guias' => [],
            'secciones' => [
                [
                    'id' => 'servicios',
                    'titulo' => 'En qué podemos *ayudarte*',
                    'texto' => ['Nueve servicios que se contratan por separado o juntos, cuando uno refuerza al otro. Si solo necesitas una pieza, empezamos por esa.'],
                    'tarjetas' => [
                        ['t' => 'Agencia SEO', 'd' => 'Que tu web aparezca cuando alguien busca lo que vendes: parte técnica, contenidos y autoridad.', 'ir' => 'agencia-seo', 'enlace' => 'Ver posicionamiento SEO'],
                        ['t' => 'Agencia SEM', 'd' => 'Campañas en Google Ads con la conversión bien medida antes de subir la inversión.', 'ir' => 'agencia-sem', 'enlace' => 'Ver campañas SEM'],
                        ['t' => 'Gestión de redes sociales', 'd' => 'Plan de contenidos, publicación y atención a la comunidad con un criterio claro.', 'ir' => 'gestion-redes-sociales', 'enlace' => 'Ver gestión de redes'],
                        ['t' => 'Diseño web', 'd' => 'Webs corporativas y páginas de servicio pensadas para explicar bien lo que haces y captar clientes.', 'ir' => 'diseno-web', 'enlace' => 'Ver diseño web'],
                        ['t' => 'Desarrollo de apps', 'd' => 'Aplicaciones para tus clientes o para tu equipo, desde la idea hasta su publicación.', 'ir' => 'desarrollo-de-apps', 'enlace' => 'Ver desarrollo de apps'],
                        ['t' => 'Automatización de procesos', 'd' => 'Flujos con n8n, chatbots de WhatsApp e IA para quitar tareas repetitivas.', 'ir' => 'automatizacion-de-procesos', 'enlace' => 'Ver automatización'],
                        ['t' => 'Analítica web', 'd' => 'GA4, Tag Manager y Looker Studio configurados para que puedas fiarte de tus datos.', 'ir' => 'analitica-web', 'enlace' => 'Ver analítica web'],
                        ['t' => 'Tienda online', 'd' => 'Tiendas en Shopify o a medida con catálogo, pagos y envíos pensados para el comprador español.', 'ir' => 'tienda-online', 'enlace' => 'Ver tiendas online'],
                        ['t' => 'Software a medida', 'd' => 'ERP, CRM y herramientas internas cuando las aplicaciones genéricas ya no se adaptan a tu forma de trabajar.', 'ir' => 'software-a-medida', 'enlace' => 'Ver software personalizado'],
                    ],
                ],
                [
                    'id' => 'por-donde',
                    'titulo' => 'Por dónde conviene empezar',
                    'texto' => ['No hace falta estar en todas partes. El primer paso depende de cómo te encuentran hoy tus clientes.'],
                    'tarjetas' => [
                        ['t' => 'Ya te buscan y no apareces', 'd' => 'Hay demanda, pero la recoge otra empresa. Lo razonable es revisar la web y trabajar el SEO.'],
                        ['t' => 'Necesitas probar una oferta', 'd' => 'Una campaña SEM acotada enseña pronto qué mensajes y qué búsquedas traen contactos válidos.'],
                        ['t' => 'Vendes algo que hay que ver', 'd' => 'Si el producto entra por los ojos o la gente compara opiniones, las redes pesan más.'],
                        ['t' => 'No sabes qué funciona', 'd' => 'Antes de invertir más, se ordena la medición: de dónde llega cada contacto y cuál acaba en venta.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Cómo se trabaja con un equipo en *México*',
                    'texto' => [
                        'Preferimos decirlo desde el principio: no tenemos oficina en España. Las reuniones se hacen por videollamada en un hueco acordado y lo demás queda por escrito, para que la diferencia horaria no frene el trabajo.',
                        'Los textos se escriben en español de España. Parece un detalle, pero quien busca una «tienda online» o un «presupuesto» no usa las mismas palabras que un cliente mexicano, y una web que suena de fuera genera dudas.',
                    ],
                    'lista' => [
                        'Las cuentas de Google Ads, Analytics y redes están a nombre de tu empresa.',
                        'Cada tarea tiene un responsable y una explicación de por qué se hace.',
                        'Los informes muestran también lo que no ha funcionado.',
                        'El alcance se acuerda por escrito antes de comenzar.',
                    ],
                ],
                [
                    'id' => 'no',
                    'titulo' => 'Cuándo *no* somos la opción adecuada',
                    'errores' => [
                        'Necesitas reuniones presenciales o a alguien en tu oficina.',
                        'Buscas una garantía de primera posición: nadie puede darla con honestidad.',
                        'Quieres publicar textos en catalán, gallego o euskera: hoy trabajamos en castellano.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Tenéis oficina en España?', 'r' => 'No. El equipo está en México y trabaja en remoto con empresas españolas, por videollamada y con seguimiento por escrito.'],
                ['p' => '¿Cómo se gestiona la diferencia horaria?', 'r' => 'Se acuerda una franja para las reuniones y el resto del trabajo se coordina por escrito, sin depender de coincidir a la misma hora.'],
                ['p' => '¿Puedo contratar un solo servicio?', 'r' => 'Sí. Cada servicio se contrata por separado. Si uno depende de otro, por ejemplo una campaña que necesita medir bien las conversiones, te lo explicamos antes.'],
                ['p' => '¿Cuánto cuesta trabajar con vosotros?', 'r' => 'Depende del servicio y del alcance. Preparamos el presupuesto después de conocer tu situación.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué quieres conseguir en España?',
                'texto' => 'Cuéntanos qué vendes y cómo llegan ahora tus clientes. Con eso podemos decirte si encajamos.',
            ],
        ];
    }

    /** @return array<string, mixed> */
    private static function seo(): array
    {
        return [
            'slug' => 'agencia-seo',
            'equivale' => '/servicios/seo-organico',
            'nombre' => 'Agencia SEO',
            'actualizado' => '2026-11-25',
            'ilustracion' => 'seo',
            'servicio' => 'Posicionamiento SEO',
            'meta_title' => 'Agencia SEO para Pymes en España | RankPro',
            'meta_description' => 'Agencia SEO en remoto para pymes de España: auditoría, posicionamiento web, contenidos y seguimiento en Search Console. Pide tu presupuesto.',
            'h1' => 'Agencia SEO para *pymes* en España',
            'intro' => 'Mejoramos el posicionamiento web de tu empresa para que te encuentren quienes ya buscan lo que ofreces. Trabajamos en remoto desde México, con textos en español de España.',
            'cta' => 'Pedir presupuesto SEO',
            'mensaje' => 'Hola RankPro, escribo desde España y quiero un presupuesto de SEO.',
            'guias' => [
                'que-es-seo' => 'Qué es el SEO',
                'como-hacer-posicionamiento-seo' => 'Cómo hacer posicionamiento SEO paso a paso',
                'herramientas-seo' => 'Herramientas SEO',
            ],
            'secciones' => [
                [
                    'id' => 'situacion',
                    'titulo' => 'Qué suele pasar en la web de una pyme',
                    'texto' => [
                        'Muchas pymes tienen una web correcta que no trae clientes. Está bien diseñada, pero habla de la empresa y no de lo que busca la gente; agrupa todos los servicios en una página o repite el mismo párrafo cambiando el nombre de la provincia.',
                        'El posicionamiento en buscadores empieza por entender esa distancia. Primero se mira qué consultas muestran ya tu web, en qué puesto y con qué página. Después se decide qué conviene corregir, qué falta por escribir y qué sobra.',
                        'También hay que valorar a quién te enfrentas. En algunas búsquedas dominan los directorios y las grandes marcas; en otras compiten negocios de tu tamaño. Para una pyme suele rendir más ganar primero búsquedas concretas que pelear por la palabra más popular del sector.',
                    ],
                ],
                [
                    'id' => 'trabajos',
                    'titulo' => 'Qué hace nuestra *agencia SEO*',
                    'tarjetas' => [
                        ['t' => 'Auditoría', 'd' => 'Se revisan rastreo, indexación, páginas duplicadas, velocidad y enlaces internos, con las incidencias ordenadas por efecto y esfuerzo.'],
                        ['t' => 'Búsquedas', 'd' => 'Un mapa de términos por intención: informarse, comparar o contratar. Cada grupo se asigna a una única página.'],
                        ['t' => 'Páginas de servicio', 'd' => 'Textos claros para quien decide: qué incluye, para quién es, cómo se trabaja y qué dudas aparecen antes de pedir presupuesto.'],
                        ['t' => 'Contenidos', 'd' => 'Artículos que responden preguntas reales de tus clientes y llevan de forma natural al servicio relacionado.'],
                        ['t' => 'Autoridad', 'd' => 'Menciones en medios, asociaciones o proveedores con relación real. Sin comprar paquetes de enlaces.'],
                        ['t' => 'Seguimiento', 'd' => 'Clics, impresiones y consultas en Search Console, junto a los contactos que llegan desde el buscador.'],
                    ],
                ],
                [
                    'id' => 'vocabulario',
                    'titulo' => 'SEO escrito para quien busca en España',
                    'texto' => [
                        'El idioma es el mismo, pero las búsquedas no. En España son habituales «posicionamiento web», «diseño web» o «tienda online»; en México se usan más otras expresiones. Traducir una página mexicana cambiando el país dejaría fuera justo las palabras que importan.',
                        'Por eso el estudio se hace con datos de España y el texto lo repasa tu equipo, que conoce cómo hablan sus clientes. Si vendes en varias comunidades, se comprueba si la búsqueda cambia de verdad antes de crear páginas por zona.',
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Cómo avanza el proyecto',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Punto de partida', 'd' => 'Accesos de lectura, objetivos y una revisión de la web, de la competencia y de los datos disponibles.'],
                        ['t' => 'Prioridades', 'd' => 'Una lista breve con lo que se hará primero y lo que se deja para más adelante, con su motivo.'],
                        ['t' => 'Ejecución', 'd' => 'Se corrigen las incidencias y se publican las páginas acordadas. Si lo implementa tu proveedor, recibe instrucciones concretas.'],
                        ['t' => 'Revisión', 'd' => 'Se compara cada cambio con sus datos. Lo que no mejora se replantea en lugar de acumular más artículos.'],
                    ],
                ],
                [
                    'id' => 'local',
                    'titulo' => 'Si tu negocio atiende en una ciudad',
                    'texto' => [
                        'Una clínica, una reforma o un despacho dependen mucho del mapa. En esos casos se trabaja el Perfil de Empresa en Google, con categorías, servicios, fotografías y reseñas auténticas, y se cuida que los datos coincidan con los de la web.',
                        'Si vendes a toda España, ese esfuerzo no es prioritario. Es mejor dedicarlo a páginas por categoría, por sector o por problema, que son las que ayudan a comparar y a decidir.',
                    ],
                ],
                [
                    'id' => 'necesitamos',
                    'titulo' => 'Qué te pediremos',
                    'lista' => [
                        'Acceso a Search Console y a la analítica, si existen.',
                        'Una persona que resuelva dudas del negocio y valide los textos.',
                        'Margen para modificar la web o el contacto de quien la mantiene.',
                        'Información sobre qué clientes te interesan y cuáles no.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Señales de *alerta* al contratar SEO',
                    'errores' => [
                        'Prometen el primer puesto sin haber visto tu web.',
                        'Entregan posiciones de palabras que nadie busca.',
                        'No explican de dónde salen los enlaces.',
                        'Publican decenas de páginas casi iguales por provincia.',
                        'Al terminar, no te quedas con los accesos ni con los contenidos.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué hace una agencia SEO?', 'r' => 'Mejora la web para que los buscadores la entiendan y la muestren a quien busca tus servicios. Incluye la parte técnica, los contenidos y la autoridad del sitio.'],
                ['p' => '¿Es lo mismo posicionamiento web que SEO?', 'r' => 'Se usan como sinónimos. Posicionamiento web es la forma habitual de llamar en España al SEO u optimización para buscadores.'],
                ['p' => '¿Cuánto cuesta el SEO para una pyme?', 'r' => 'Depende del tamaño de la web, de la competencia y de cuánto contenido haga falta. El presupuesto se prepara tras revisar tu caso.'],
                ['p' => '¿Podéis garantizar la primera posición?', 'r' => 'No. Los resultados los decide el buscador y cambian con la competencia. Nos comprometemos con un trabajo definido y con enseñarte sus datos.'],
                ['p' => '¿Puede una agencia de México posicionar una web española?', 'r' => 'El trabajo se hace en remoto con datos de búsqueda de España. Conviene que alguien de tu equipo valide los textos y el contexto local.'],
            ],
            'cierre' => [
                'titulo' => 'Revisemos qué frena tu posicionamiento',
                'texto' => 'Envíanos tu web y el servicio que más te interesa vender. Es el punto de partida para preparar un presupuesto.',
            ],
        ];
    }

    /** @return array<string, mixed> */
    private static function sem(): array
    {
        return [
            'slug' => 'agencia-sem',
            'equivale' => '/servicios/sem-google-ads',
            'nombre' => 'Agencia SEM',
            'actualizado' => '2026-11-25',
            'ilustracion' => 'panel',
            'servicio' => 'Gestión de campañas SEM y Google Ads',
            'meta_title' => 'Agencia SEM y Google Ads para España | RankPro',
            'meta_description' => 'Agencia SEM en remoto para empresas de España: auditoría, campañas en Google Ads, medición de conversiones e informes claros. Pide tu presupuesto.',
            'h1' => 'Agencia SEM y de *Google Ads* para España',
            'intro' => 'Gestionamos campañas en Google Ads para empresas españolas que quieren contactos o ventas, no solo visitas. Lo hacemos en remoto desde México y dentro de tu propia cuenta.',
            'cta' => 'Pedir presupuesto SEM',
            'mensaje' => 'Hola RankPro, escribo desde España y quiero un presupuesto de SEM.',
            'guias' => [
                'que-es-google-ads' => 'Qué es Google Ads y cómo funciona',
                'como-hacer-una-campana-google-ads' => 'Cómo hacer una campaña en Google Ads paso a paso',
                'ejemplos-de-google-ads' => 'Ejemplos de anuncios de Google Ads',
            ],
            'secciones' => [
                [
                    'id' => 'antes',
                    'titulo' => 'Antes de subir la inversión',
                    'texto' => [
                        'El clic de servicios profesionales en España puede ser caro. Cuando cada visita pesa en el presupuesto, los fallos pequeños se notan: una concordancia demasiado abierta, un formulario que no registra envíos o un anuncio que lleva a la portada.',
                        'Por eso una agencia SEM no debería empezar por crear más campañas. Lo primero es saber qué se está comprando: qué búsquedas activan los anuncios, en qué zonas, a qué horas y cuántas de esas visitas terminan en un cliente que te interesa.',
                        'Con esa base se decide si hay que corregir, reducir o ampliar. A veces la respuesta es gastar menos durante un tiempo y arreglar la página de destino.',
                    ],
                ],
                [
                    'id' => 'incluye',
                    'titulo' => 'Qué cubre la *gestión*',
                    'tarjetas' => [
                        ['t' => 'Estructura', 'd' => 'Campañas separadas por servicio, margen o zona, para que una no se coma el presupuesto de otra.'],
                        ['t' => 'Palabras clave', 'd' => 'Selección por intención y revisión periódica de términos reales para excluir los que no encajan.'],
                        ['t' => 'Anuncios', 'd' => 'Mensajes en español de España, con tu propuesta concreta y sin reclamos que luego no se cumplen.'],
                        ['t' => 'Página de destino', 'd' => 'Recomendaciones para que lo prometido en el anuncio se vea nada más entrar y pedir información resulte fácil.'],
                        ['t' => 'Conversiones', 'd' => 'Llamadas, formularios o compras registrados y comprobados uno a uno antes de optimizar con ellos.'],
                        ['t' => 'Informe', 'd' => 'Qué se ha gastado, qué ha traído, qué se cambia y por qué. En un lenguaje que entienda dirección.'],
                    ],
                ],
                [
                    'id' => 'campanas',
                    'titulo' => 'Qué tipo de campaña encaja con tu empresa',
                    'texto' => ['No todas las cuentas necesitan los mismos formatos. Esta es una guía general para orientarte:'],
                    'tarjetas' => [
                        ['t' => 'Búsqueda', 'd' => 'Para servicios que se buscan cuando surge la necesidad: un abogado, una reforma, un software.'],
                        ['t' => 'Shopping', 'd' => 'Para tiendas online con un catálogo ordenado, precios visibles y stock actualizado.'],
                        ['t' => 'Máximo rendimiento', 'd' => 'Cuando ya hay conversiones fiables. Sin ellas, la automatización aprende de datos equivocados.'],
                        ['t' => 'Remarketing', 'd' => 'Para decisiones largas, siempre con las audiencias que permita el consentimiento del usuario.'],
                    ],
                ],
                [
                    'id' => 'consentimiento',
                    'titulo' => 'Medición y consentimiento de cookies',
                    'texto' => [
                        'En España no toda visita se puede medir igual. Si la persona rechaza las cookies, parte de la información no llega, y comparar esos datos con los de otro país lleva a conclusiones equivocadas.',
                        'Al comenzar revisamos cómo se comunica tu aviso de cookies con Google Ads y Analytics y qué eventos se pierden. La configuración legal la valida quien lleve tu protección de datos; nosotros ajustamos las etiquetas a esa decisión.',
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Del acceso a la primera optimización',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Acceso y auditoría', 'd' => 'Entramos en tu cuenta con permisos de administración y documentamos su estado.'],
                        ['t' => 'Objetivo', 'd' => 'Se fija qué cuenta como resultado y cuánto puedes pagar por él según tu margen.'],
                        ['t' => 'Lanzamiento', 'd' => 'Se activan las campañas acordadas con límites de gasto que tú apruebas.'],
                        ['t' => 'Ajuste', 'd' => 'Se revisan búsquedas, pujas y anuncios, y se cruza la calidad de los contactos con tu equipo comercial.'],
                    ],
                ],
                [
                    'id' => 'cuenta',
                    'titulo' => 'Lo que queda en tus manos',
                    'lista' => [
                        'La cuenta publicitaria y su historial, desde el primer día.',
                        'El pago de la inversión, que se hace directamente a Google.',
                        'La última palabra sobre el presupuesto y los mensajes.',
                        'Los accesos y la documentación si decides seguir por tu cuenta.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Errores que *encarecen* una cuenta',
                    'errores' => [
                        'Contar como conversión una visita a la página de contacto.',
                        'Anunciarse en toda España cuando solo se atiende una provincia.',
                        'Aplicar todas las recomendaciones automáticas sin revisarlas.',
                        'Juzgar una campaña por los clics y no por las ventas.',
                        'Cambiar pujas a diario sin dejar datos suficientes para decidir.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué es una agencia SEM?', 'r' => 'Es una agencia que planifica y gestiona publicidad en buscadores, sobre todo en Google Ads: búsquedas, anuncios, pujas, medición e informes.'],
                ['p' => '¿Cuánto hay que invertir en Google Ads?', 'r' => 'Depende del coste por clic de tu sector, de la zona y de cuántos contactos necesitas. Se estima con datos antes de lanzar.'],
                ['p' => '¿La inversión va incluida en vuestros honorarios?', 'r' => 'No. La inversión publicitaria se paga directamente a Google desde tu cuenta y la gestión se presupuesta aparte.'],
                ['p' => '¿Podéis revisar una cuenta que ya funciona?', 'r' => 'Sí. Se analiza su estructura, la medición y los términos de búsqueda, y se propone qué mantener y qué cambiar.'],
                ['p' => '¿SEM o SEO para empezar?', 'r' => 'El SEM sirve para probar una oferta con rapidez y el SEO para construir visibilidad con el tiempo. Según tu urgencia, uno puede ir antes que el otro.'],
            ],
            'cierre' => [
                'titulo' => '¿Sabes qué búsquedas estás pagando?',
                'texto' => 'Cuéntanos qué vendes, en qué zona y si ya tienes cuenta de Google Ads. Con eso vemos por dónde empezar.',
            ],
        ];
    }

    /** @return array<string, mixed> */
    private static function redes(): array
    {
        return [
            'slug' => 'gestion-redes-sociales',
            'equivale' => '/servicios/social-media',
            'nombre' => 'Gestión de redes sociales',
            'actualizado' => '2026-11-25',
            'ilustracion' => 'social',
            'servicio' => 'Gestión de redes sociales',
            'meta_title' => 'Gestión de Redes Sociales para Empresas en España | RankPro',
            'meta_description' => 'Gestión de redes sociales en remoto para empresas de España: estrategia, calendario, publicación, comunidad e informes. Pide tu presupuesto.',
            'h1' => '*Gestión de redes sociales* para empresas en España',
            'intro' => 'Planificamos, publicamos y medimos las redes de tu empresa con un criterio de negocio. El equipo trabaja en remoto desde México y escribe en español de España.',
            'cta' => 'Pedir presupuesto de redes',
            'mensaje' => 'Hola RankPro, escribo desde España y quiero un presupuesto de redes sociales.',
            'guias' => [
                'community-manager' => 'Qué hace un community manager',
                'calendario-de-contenido-redes-sociales' => 'Calendario de contenido para redes sociales',
            ],
            'secciones' => [
                [
                    'id' => 'para-que',
                    'titulo' => 'Para qué quiere tu empresa las redes',
                    'texto' => [
                        'Publicar por costumbre cansa a quien lo hace y a quien lo recibe. Antes de elegir formatos conviene decidir qué papel juegan las redes: dar confianza a quien ya te conoce, mostrar producto, atender dudas o generar contactos.',
                        'Esa decisión cambia todo lo demás. Un fabricante que vende a otras empresas no necesita el mismo ritmo que una cafetería, y un comercio con producto nuevo cada semana no debería copiar el calendario de una asesoría.',
                        'También ayuda a decir que no. Llevar bien una o dos redes suele ser más sensato que abrir cinco perfiles que acaban parados.',
                        'Por último, hay que acordar quién decide. Si cada texto pasa por tres personas, el calendario se retrasa; si no lo revisa nadie, se cuelan errores sobre productos, precios o condiciones.',
                    ],
                ],
                [
                    'id' => 'incluye',
                    'titulo' => 'Qué puede incluir el servicio',
                    'texto' => ['El alcance se adapta a lo que tu equipo ya hace. Estas son las piezas habituales:'],
                    'tarjetas' => [
                        ['t' => 'Estrategia', 'd' => 'Público, mensajes, tono y temas. También qué asuntos no se tratan y quién aprueba los delicados.'],
                        ['t' => 'Calendario', 'd' => 'Un plan con la idea, el formato y el objetivo de cada publicación, que validas antes de que salga.'],
                        ['t' => 'Redacción y diseño', 'd' => 'Textos cercanos a como habla tu cliente y piezas coherentes con tu marca.'],
                        ['t' => 'Publicación', 'd' => 'Programación en cada canal, con el formato adecuado y no el mismo recorte en todos.'],
                        ['t' => 'Comunidad', 'd' => 'Criterios para responder comentarios y mensajes, y aviso cuando algo requiere a tu equipo.'],
                        ['t' => 'Publicidad social', 'd' => 'Campañas en Meta, TikTok o LinkedIn cuando hay una oferta clara y una página preparada.'],
                    ],
                ],
                [
                    'id' => 'redes',
                    'titulo' => 'Qué red tiene *sentido* en cada caso',
                    'tarjetas' => [
                        ['t' => 'Instagram', 'd' => 'Producto, espacios y trabajos terminados. Funciona cuando hay algo que enseñar con frecuencia.'],
                        ['t' => 'LinkedIn', 'd' => 'Empresas que venden a empresas. Las personas del equipo suelen pesar más que la página corporativa.'],
                        ['t' => 'TikTok', 'd' => 'Demostraciones y explicaciones en vídeo, siempre que alguien de la casa esté dispuesto a salir.'],
                        ['t' => 'Facebook', 'd' => 'Negocios de barrio, eventos y públicos que siguen informándose allí.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Qué se hace en remoto y qué grabas tú',
                    'texto' => [
                        'No vamos a tu local a hacer fotos, y preferimos aclararlo. Lo que hacemos es enviarte una lista corta de planos y vídeos que puedes grabar con el móvil, con ejemplos, y encargarnos de la selección, la edición y el texto.',
                        'Si necesitas sesiones profesionales, puedes contar con un fotógrafo de tu zona y nosotros preparamos el guion. Así el material es real y el calendario no depende de bancos de imágenes.',
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Cómo organizamos el mes',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Planificación', 'd' => 'Se repasan novedades, campañas y fechas relevantes para tu sector y tu zona.'],
                        ['t' => 'Aprobación', 'd' => 'Recibes las piezas juntas y las comentas en un solo lugar, sin cadenas de mensajes.'],
                        ['t' => 'Publicación y atención', 'd' => 'Se publica lo aprobado y se siguen las conversaciones según lo pactado.'],
                        ['t' => 'Lectura de datos', 'd' => 'Se mira qué generó conversación, visitas o contactos y se ajusta el plan siguiente.'],
                    ],
                ],
                [
                    'id' => 'medir',
                    'titulo' => 'Qué miramos además de los seguidores',
                    'lista' => [
                        'Mensajes y consultas con interés real.',
                        'Visitas a la web que llegan desde cada red.',
                        'Publicaciones que la gente guarda o comparte.',
                        'Preguntas repetidas que conviene resolver en la web.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Lo que suele *salir mal*',
                    'errores' => [
                        'Usar expresiones de otro país con clientes españoles.',
                        'Llenar el calendario de efemérides sin relación con la marca.',
                        'Comprar seguidores o sortear premios a quien nunca comprará.',
                        'Dejar sin respuesta las quejas públicas.',
                        'Perder el acceso porque el perfil lo creó un proveedor anterior.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué incluye la gestión de redes sociales?', 'r' => 'Puede incluir estrategia, calendario, redacción, diseño, publicación, atención a la comunidad e informes. El alcance se define en el presupuesto.'],
                ['p' => '¿Es lo mismo que contratar un community manager?', 'r' => 'No del todo. El community manager atiende y publica; la gestión completa suma estrategia, piezas gráficas, publicidad y análisis.'],
                ['p' => '¿Cuánto cuesta la gestión de redes?', 'r' => 'Depende de los canales, del número de piezas y de si se atiende la comunidad. Lo presupuestamos al conocer tus necesidades.'],
                ['p' => '¿Las cuentas siguen siendo nuestras?', 'r' => 'Sí. Trabajamos con permisos sobre los perfiles de tu empresa, y puedes retirarlos en cualquier momento.'],
                ['p' => '¿Respondéis mensajes en horario español?', 'r' => 'La franja de atención se acuerda antes de empezar, teniendo en cuenta la diferencia horaria con México.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué debería pasar cuando alguien ve tu perfil?',
                'texto' => 'Enséñanos tus redes y dinos qué te gustaría conseguir. Te diremos en qué canal pondríamos el esfuerzo.',
            ],
        ];
    }
}
