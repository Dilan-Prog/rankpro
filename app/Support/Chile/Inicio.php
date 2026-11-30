<?php

namespace App\Support\Chile;

/**
 * Página /es-cl (español de Chile). La registra App\Support\PaisChile::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: en Chile solo se publican cuatro servicios (los que
 * tienen demanda según Semrush), así que el inicio los presenta como un
 * conjunto y ayuda a elegir por dónde partir según el síntoma. Se dice desde
 * el primer párrafo que el equipo está en México porque no hay oficina,
 * clientes ni casos chilenos que mostrar. La diferencia horaria se explica con
 * el cambio de hora chileno (México ya no lo aplica), que es la primera duda de
 * quien contrata en remoto. Vocabulario local: «celular», «cotización»,
 * «despacho», «partir».
 */
class Inicio
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => '',
            'equivale' => '/',
            'nombre' => 'Chile',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'panel',
            'meta_title' => 'Agencia de Marketing Digital para Chile | RankPro',
            'meta_description' => 'Agencia de marketing digital en remoto para empresas de Chile: SEO, diseño de páginas web, community manager y automatización con n8n. Equipo en México.',
            'h1' => 'Marketing digital en remoto para *empresas chilenas*',
            'intro' => 'Posicionamiento en Google, diseño de páginas web, manejo de redes sociales y automatización para pymes y empresas de Chile. Trabajamos desde México contigo a distancia, con reuniones por videollamada y avances que puedes revisar cuando quieras.',
            'cta' => 'Solicitar cotización',
            'mensaje' => 'Hola RankPro, les escribo desde Chile y quiero saber qué servicio le conviene a mi empresa.',
            'guias' => [],
            'secciones' => [
                [
                    'id' => 'servicios',
                    'titulo' => 'Seis servicios que se *complementan*',
                    'texto' => [
                        'Nos concentramos en lo que más piden las empresas de Chile cuando quieren vender por internet: que las encuentren en Google, tener un sitio que convenza, mantener sus redes activas y dejar de hacer a mano lo que puede resolver un sistema. Puedes partir con uno y sumar otro más adelante.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Agencia SEO', 'd' => 'Trabajo técnico y de contenidos para que tu sitio aparezca en las búsquedas de tus clientes.', 'ir' => 'agencia-seo', 'enlace' => 'Ver cómo trabajamos el SEO'],
                        ['t' => 'Diseño de páginas web', 'd' => 'Sitios corporativos y landings rápidos, claros y cómodos de usar desde el celular.', 'ir' => 'diseno-de-paginas-web', 'enlace' => 'Ver diseño web'],
                        ['t' => 'Community manager', 'd' => 'Planificación, publicaciones y respuesta a mensajes en Instagram, Facebook, LinkedIn y TikTok.', 'ir' => 'community-manager', 'enlace' => 'Ver community manager'],
                        ['t' => 'Automatización de procesos', 'd' => 'Flujos en n8n, chatbot de WhatsApp e integraciones entre las herramientas que ya usas.', 'ir' => 'automatizacion-de-procesos', 'enlace' => 'Ver automatización'],
                        ['t' => 'Tienda online', 'd' => 'Tiendas en Shopify o a medida, con pagos locales, despacho por comuna y medición de cada venta.', 'ir' => 'tienda-online', 'enlace' => 'Ver tienda online'],
                        ['t' => 'Software a medida', 'd' => 'Sistemas internos, portales de clientes e integraciones construidos alrededor de tus procesos.', 'ir' => 'desarrollo-de-software-a-medida', 'enlace' => 'Ver software a medida'],
                    ],
                ],
                [
                    'id' => 'diagnostico',
                    'titulo' => '¿Qué está *frenando* tus ventas?',
                    'texto' => [
                        'Antes de proponerte algo, tratamos de entender en qué punto se pierden hoy los clientes. La respuesta cambia mucho de una empresa a otra y define con qué servicio conviene partir.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Nadie llega a tu sitio', 'd' => 'Si tus clientes buscan en Google lo que vendes y encuentran primero a otros, el trabajo empieza por el SEO.'],
                        ['t' => 'Llegan visitas, pero no escriben', 'd' => 'Cuando hay tráfico y pocas consultas, casi siempre falla la página: mensaje confuso, formularios largos o lentitud en el celular.'],
                        ['t' => 'Tus redes están detenidas', 'd' => 'Una cuenta sin publicaciones recientes o con mensajes sin responder transmite abandono. Un community manager le devuelve el ritmo.'],
                        ['t' => 'El equipo se pierde en tareas repetidas', 'd' => 'Copiar datos entre planillas, contestar la misma pregunta por WhatsApp o armar informes a mano son tareas que se pueden automatizar.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Un equipo en *México* trabajando para Chile',
                    'texto' => [
                        'Lo decimos sin rodeos: no tenemos oficina en Chile. Toda la relación es a distancia, por videollamada, correo y WhatsApp, y cada acuerdo queda anotado con responsables y fechas que tu equipo puede consultar.',
                        'En Santiago la jornada empieza dos o tres horas antes que en el centro de México, según si en Chile rige el horario de verano o el de invierno. Aun así compartimos casi toda la tarde chilena, que es cuando solemos agendar las reuniones.',
                        'Escribimos como se escribe en Chile. Un cliente de Concepción o de Antofagasta tiene que leer «cotización», «celular» y «despacho», no expresiones de otro país que lo hagan dudar de con quién está tratando.',
                    ],
                    'lista' => [
                        'Tu empresa es dueña del dominio, del sitio, de las redes y de las cuentas de Google.',
                        'Te mostramos qué hicimos, por qué y qué viene después.',
                        'Los informes incluyen también lo que no resultó.',
                        'Antes de partir acordamos por escrito el alcance del trabajo.',
                    ],
                ],
                [
                    'id' => 'no-encajamos',
                    'titulo' => 'Cuándo es mejor buscar *otra agencia*',
                    'errores' => [
                        'Si necesitas reuniones presenciales frecuentes en tu oficina o tu local.',
                        'Si alguien te prometió el primer lugar en Google y esperas lo mismo de nosotros.',
                        'Si buscas publicar por publicar, sin un objetivo comercial detrás.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Ustedes tienen oficina en Chile?', 'r' => 'No. Nuestro equipo trabaja desde México y atiende a empresas chilenas en remoto, con videollamadas y seguimiento por escrito.'],
                ['p' => '¿Qué pasa con la diferencia de horario?', 'r' => 'Santiago va dos o tres horas adelante del centro de México: la diferencia cambia porque Chile ajusta su hora en verano y México ya no lo hace. Igual coincidimos en buena parte de la jornada y las reuniones se fijan sin complicaciones.'],
                ['p' => '¿Se puede contratar un solo servicio?', 'r' => 'Claro. Puedes partir con uno solo y sumar otro más adelante. Si vemos que uno depende de otro, por ejemplo una campaña en redes que lleva a un sitio lento, te lo advertimos antes.'],
                ['p' => '¿Quién queda como dueño de las cuentas y del sitio?', 'r' => 'Tu empresa. Nosotros trabajamos con los accesos que nos entregues y, si un día dejamos de trabajar juntos, todo sigue a tu nombre.'],
                ['p' => '¿Qué necesitan para cotizar?', 'r' => 'Primero conversamos sobre tu negocio, tus clientes y lo que quieres conseguir. Con eso armamos una cotización a la medida, sin paquetes cerrados.'],
            ],
            'cierre' => [
                'titulo' => 'Cuéntanos qué necesita tu empresa en Chile',
                'texto' => 'Escríbenos qué vendes y cómo te encuentran hoy tus clientes. Te respondemos con honestidad si podemos ayudarte y con qué servicio partir.',
            ],
        ];
    }
}
