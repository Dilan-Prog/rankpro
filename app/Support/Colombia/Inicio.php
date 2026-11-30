<?php

namespace App\Support\Colombia;

/**
 * Página /es-co (español de Colombia). La registra App\Support\PaisColombia::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisEspana.
 *
 * Por qué este enfoque: el inicio reparte hacia las nueve páginas de servicio
 * y deja claro desde el primer párrafo que el equipo está en México, porque no
 * hay oficina, clientes ni casos en Colombia que mostrar. Se usan las
 * expresiones con volumen en Colombia según Semrush («agencia de marketing
 * digital», «agencia de publicidad digital», «páginas web») y el vocabulario
 * local («celular», «cotización», «ustedes»). La diferencia horaria se explica
 * porque es la primera duda de quien contrata en remoto fuera de su país.
 */
class Inicio
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => '',
            'equivale' => '/',
            'nombre' => 'Colombia',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'panel',
            'meta_title' => 'Agencia de Marketing Digital en Colombia | RankPro',
            'meta_description' => 'Agencia de marketing digital y publicidad digital para empresas de Colombia: SEO, Google Ads, redes, páginas web, apps y automatización. Equipo en México.',
            'h1' => 'Agencia de *marketing digital* para empresas de Colombia',
            'intro' => 'SEO, publicidad en Google, redes sociales, páginas web, aplicaciones, automatización y analítica para empresas colombianas. Nuestro equipo está en México y trabaja con el tuyo en remoto, en tu mismo horario o casi.',
            'cta' => 'Pedir cotización',
            'mensaje' => 'Hola RankPro, les escribo desde Colombia y me gustaría saber cómo nos pueden ayudar.',
            'guias' => [],
            'secciones' => [
                [
                    'id' => 'servicios',
                    'titulo' => 'Lo que hacemos por *tu empresa*',
                    'texto' => [
                        'Somos una agencia de publicidad digital y de marketing que se ocupa tanto de atraer visitas como de lo que pasa después: la página que las recibe, el seguimiento de cada contacto y los datos para decidir. Puedes contratar un solo servicio o varios que se apoyan entre sí.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Agencia SEO', 'd' => 'Para que Google muestre tu sitio cuando alguien busca lo que ofreces.', 'ir' => 'agencia-seo', 'enlace' => 'Ver SEO'],
                        ['t' => 'Publicidad en Google', 'd' => 'Campañas en Google Ads que pagan por clics de gente con intención de comprar.', 'ir' => 'publicidad-en-google', 'enlace' => 'Ver publicidad en Google'],
                        ['t' => 'Agencia de redes sociales', 'd' => 'Contenido, pauta y respuesta a mensajes en Instagram, Facebook y TikTok.', 'ir' => 'agencia-de-redes-sociales', 'enlace' => 'Ver redes sociales'],
                        ['t' => 'Diseño de páginas web', 'd' => 'Páginas web y tiendas en línea rápidas, claras y fáciles de usar en el celular.', 'ir' => 'diseno-de-paginas-web', 'enlace' => 'Ver diseño de páginas web'],
                        ['t' => 'Automatización de procesos', 'd' => 'Flujos con n8n, bots de WhatsApp e IA que liberan a tu equipo de tareas repetidas.', 'ir' => 'automatizacion-de-procesos', 'enlace' => 'Ver automatización'],
                        ['t' => 'Desarrollo de aplicaciones', 'd' => 'Apps para tus clientes o herramientas internas, desde la idea hasta su lanzamiento.', 'ir' => 'desarrollo-de-aplicaciones', 'enlace' => 'Ver desarrollo de aplicaciones'],
                        ['t' => 'Analítica web', 'd' => 'GA4, Tag Manager y tableros para saber de dónde salen tus ventas.', 'ir' => 'analitica-web', 'enlace' => 'Ver analítica web'],
                        ['t' => 'Tiendas virtuales', 'd' => 'Tu catálogo a la venta en Shopify o con desarrollo propio, con pagos por PSE y tarjeta.', 'ir' => 'tiendas-virtuales', 'enlace' => 'Ver tiendas virtuales'],
                        ['t' => 'Software a medida', 'd' => 'Sistemas internos, portales y conexiones para procesos que un programa genérico no cubre.', 'ir' => 'software-a-medida', 'enlace' => 'Ver desarrollo de software'],
                    ],
                ],
                [
                    'id' => 'empezar',
                    'titulo' => 'Por dónde *empezar*',
                    'texto' => [
                        'Una pyme rara vez necesita todo a la vez. Lo sensato es arrancar por la pieza que hoy está frenando las ventas y sumar las demás cuando esa ya funcione.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Tu sitio no aparece en Google', 'd' => 'La gente ya busca lo que vendes, pero encuentra a la competencia. Ahí el primer paso es revisar la página y trabajar el SEO.'],
                        ['t' => 'Necesitas contactos pronto', 'd' => 'Una campaña pequeña en Google Ads muestra qué búsquedas y qué mensajes traen consultas reales antes de invertir más.'],
                        ['t' => 'Tu página web ya no te representa', 'd' => 'Si carga lento, se ve mal en el celular o no explica bien qué ofreces, cualquier inversión en tráfico se desperdicia.'],
                        ['t' => 'Atiendes todo a mano', 'd' => 'Cuando el equipo pasa el día copiando datos o respondiendo lo mismo por WhatsApp, automatizar libera tiempo para vender.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Cómo es trabajar con un equipo en *México*',
                    'texto' => [
                        'No tenemos oficina en Colombia y preferimos decirlo desde el comienzo. Las reuniones son por videollamada y todo lo acordado queda por escrito, con tareas, responsables y fechas visibles para tu equipo.',
                        'El horario casi no es un problema: Bogotá va una hora por delante del centro de México, así que la jornada laboral coincide en buena parte del día. Puedes escribirnos en la mañana y tener respuesta antes del almuerzo.',
                        'Los textos se escriben como se habla en Colombia. Una página que dice «computador» y «cotización» genera más confianza que una que suena traducida de otro país.',
                    ],
                    'lista' => [
                        'Las cuentas de Google Ads, Analytics, dominio y redes quedan a nombre de tu empresa.',
                        'Cada cambio viene con la explicación de por qué se hace.',
                        'Los reportes muestran también lo que no funcionó y qué se va a ajustar.',
                        'El alcance se define por escrito antes de empezar.',
                    ],
                ],
                [
                    'id' => 'no-encajamos',
                    'titulo' => 'Cuándo *no* somos la opción adecuada',
                    'errores' => [
                        'Necesitas a alguien que vaya a tu oficina o a tus puntos de venta.',
                        'Esperas que alguien te garantice el primer lugar en Google: nadie honesto puede prometerlo.',
                        'Buscas solo publicaciones bonitas sin ningún objetivo de ventas detrás.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Ustedes tienen oficina en Colombia?', 'r' => 'No. El equipo está en México y trabaja en remoto con empresas colombianas, por videollamada y con seguimiento por escrito.'],
                ['p' => '¿Cómo manejan la diferencia horaria?', 'r' => 'Es pequeña: Bogotá va una hora por delante del centro de México. Las reuniones se agendan dentro del horario laboral de ambos países sin esfuerzo.'],
                ['p' => '¿Puedo contratar un solo servicio?', 'r' => 'Sí. Cada servicio se contrata por separado. Si uno depende de otro, por ejemplo una campaña que necesita medir bien los contactos, te lo explicamos antes de empezar.'],
                ['p' => '¿A nombre de quién quedan las cuentas y la página web?', 'r' => 'De tu empresa. Las cuentas publicitarias, la analítica, el dominio y los contenidos son tuyos, y nosotros trabajamos con los accesos que nos des.'],
                ['p' => '¿Cuánto cuesta trabajar con ustedes?', 'r' => 'Depende del servicio y del alcance. Preparamos la cotización después de conocer tu negocio y lo que quieres lograr.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué quieres lograr con tu empresa en Colombia?',
                'texto' => 'Cuéntanos qué vendes y cómo te encuentran hoy tus clientes. Con eso te decimos con franqueza si te podemos ayudar y por dónde arrancar.',
            ],
        ];
    }
}
