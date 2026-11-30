<?php

namespace App\Support\Argentina;

/**
 * Página /es-ar (español de Argentina). La registra App\Support\PaisArgentina::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: el inicio reparte hacia las cuatro páginas de servicio
 * con demanda en Argentina y apunta a «agencia de marketing digital», la
 * búsqueda general con más volumen allí. Todo va con voseo («tenés», «podés»,
 * «contanos») porque un texto con tuteo suena extranjero en el Río de la Plata
 * y resta confianza justo en la primera página. Se explica pronto que el equipo
 * está en México y la diferencia horaria con Buenos Aires (tres horas), porque
 * es la primera duda de quien contrata en remoto. Sobre los cobros solo se dice
 * que se acuerdan en la propuesta: no hay medios de pago cerrados que prometer.
 */
class Inicio
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => '',
            'equivale' => '/',
            'nombre' => 'Argentina',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'panel',
            'meta_title' => 'Agencia de Marketing Digital para Argentina | RankPro',
            'meta_description' => 'Agencia de marketing digital para empresas de Argentina: SEO, diseño web, tienda online, community manager, automatización y software. Equipo en México.',
            'h1' => 'Agencia de *marketing digital* para empresas argentinas',
            'intro' => 'Posicionamiento en Google, páginas web, tiendas online, redes sociales y automatización para negocios de Argentina. Somos un equipo con base en México que trabaja en remoto, con reuniones por videollamada y cada acuerdo por escrito.',
            'cta' => 'Pedir presupuesto',
            'mensaje' => 'Hola RankPro, les escribo desde Argentina y quiero saber cómo pueden ayudar a mi empresa.',
            'guias' => [],
            'secciones' => [
                [
                    'id' => 'servicios',
                    'titulo' => 'Seis servicios para *vender más* por internet',
                    'texto' => [
                        'Nos enfocamos en las piezas que más pesan cuando una empresa argentina quiere conseguir clientes en la web: que la encuentren, que su sitio convenza, que sus redes generen conversaciones y que el equipo no pierda horas en tareas repetidas. Podés contratar uno solo o combinarlos según el momento del negocio.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Agencia SEO', 'd' => 'Posicionamiento SEO para aparecer en Google cuando buscan lo que vendés.', 'ir' => 'agencia-seo', 'enlace' => 'Ver posicionamiento SEO'],
                        ['t' => 'Diseño web', 'd' => 'Páginas web rápidas, claras y cómodas desde el celular para recibir consultas.', 'ir' => 'diseno-web', 'enlace' => 'Ver diseño web'],
                        ['t' => 'Tienda online', 'd' => 'Tiendas en Shopify o a medida con cuotas, envíos y ventas medidas desde el primer pedido.', 'ir' => 'tienda-online', 'enlace' => 'Ver tienda online'],
                        ['t' => 'Community manager', 'd' => 'Gestión de redes sociales: contenido, comunidad y pauta en Instagram, TikTok y Facebook.', 'ir' => 'community-manager', 'enlace' => 'Ver community manager'],
                        ['t' => 'Automatización de procesos', 'd' => 'Flujos con n8n y chatbot de WhatsApp para dejar de hacer todo a mano.', 'ir' => 'automatizacion-de-procesos', 'enlace' => 'Ver automatización'],
                        ['t' => 'Software a medida', 'd' => 'Sistemas de gestión, portales e integraciones hechos para cómo trabaja tu empresa.', 'ir' => 'desarrollo-de-software-a-medida', 'enlace' => 'Ver software a medida'],
                    ],
                ],
                [
                    'id' => 'empezar',
                    'titulo' => 'Qué conviene *resolver primero*',
                    'texto' => [
                        'Ninguna pyme necesita todos los servicios el mismo día. Antes de proponer algo miramos dónde se está escapando hoy la venta y arrancamos por esa pieza; las demás se suman cuando la primera ya rinde.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Google muestra a la competencia', 'd' => 'Tus clientes ya buscan lo que ofrecés, pero aparecen otros. El trabajo empieza por revisar el sitio y elegir las búsquedas que importan.'],
                        ['t' => 'El sitio no convence', 'd' => 'Si tarda en cargar, se ve desarmado en el celular o no deja claro a qué te dedicás, la visita se va sin escribirte.'],
                        ['t' => 'Las redes no traen consultas', 'd' => 'Publicar seguido no alcanza. Hace falta un plan de contenido y alguien que conteste rápido cada mensaje.'],
                        ['t' => 'El equipo vive copiando datos', 'd' => 'Cuando las mismas tareas se repiten a diario, un flujo automático devuelve horas para atender y vender.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Un equipo en *México* que trabaja con Argentina',
                    'texto' => [
                        'No tenemos oficina en Argentina y lo aclaramos antes de cualquier propuesta. Nos reunimos por videollamada, compartimos un tablero con las tareas abiertas y dejamos asentada cada decisión, así nada depende de la memoria de una llamada.',
                        'Buenos Aires va tres horas por delante del centro de México. Por eso las reuniones se acuerdan en la mañana mexicana, que para vos cae entre el mediodía y la primera parte de la tarde. Los mensajes que llegan en otro momento los respondemos dentro de nuestra jornada.',
                        'Escribimos como se habla allá: con voseo, con «celular» y con «presupuesto». Un texto que suena importado le quita credibilidad a tu marca justo cuando alguien está por decidir.',
                        'La forma de cobro se define al armar la propuesta, según lo que resulte práctico para tu empresa y para nosotros.',
                    ],
                    'lista' => [
                        'El dominio, el sitio, las redes y las cuentas de anuncios quedan a nombre de tu empresa.',
                        'Antes de arrancar firmamos un alcance claro: qué entra y qué queda afuera.',
                        'Los informes cuentan qué funcionó, qué no y qué vamos a cambiar.',
                        'Si un resultado no depende de nosotros, te lo decimos en lugar de prometerlo.',
                    ],
                ],
                [
                    'id' => 'no-encajamos',
                    'titulo' => 'Cuándo *no* te conviene contratarnos',
                    'errores' => [
                        'Si buscás a alguien que se presente en tu local o en tu planta.',
                        'Si esperás que te garanticen el primer puesto en Google: nadie serio puede asegurarlo.',
                        'Si querés publicaciones lindas sin un objetivo comercial detrás.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Ustedes tienen oficina en Argentina?', 'r' => 'No. Somos un equipo radicado en México que trabaja en remoto con empresas argentinas, por videollamada y con seguimiento por escrito.'],
                ['p' => '¿Cómo se organizan con la diferencia horaria?', 'r' => 'Buenos Aires está tres horas adelante del centro de México. Agendamos las reuniones en la mañana mexicana, que en Argentina es mediodía o primera hora de la tarde.'],
                ['p' => '¿Puedo contratar un solo servicio?', 'r' => 'Sí, cada uno se contrata por separado. Si alguno necesita de otro para rendir, como una tienda online que todavía no mide sus ventas, te lo avisamos antes de empezar.'],
                ['p' => '¿Cómo se paga desde Argentina?', 'r' => 'Lo acordamos al preparar la propuesta. Vemos juntos qué forma de pago internacional resulta más práctica para tu empresa.'],
                ['p' => '¿Cuánto sale trabajar con ustedes?', 'r' => 'Depende del servicio y del alcance. Armamos el presupuesto cuando entendemos tu negocio y lo que querés conseguir.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué querés que tu empresa consiga en internet?',
                'texto' => 'Contanos qué vendés y cómo llegan hoy tus clientes. Con eso te decimos con franqueza si podemos ayudarte y por dónde empezaríamos.',
            ],
        ];
    }
}
