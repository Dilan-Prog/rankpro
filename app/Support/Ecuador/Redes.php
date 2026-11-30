<?php

namespace App\Support\Ecuador;

/**
 * Página /es-ec/community-manager (español de Ecuador). La registra App\Support\PaisEcuador::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: en Ecuador «community manager» es la búsqueda grande y
 * poco disputada, pero una parte viene de gente que busca empleo o que duda si
 * contratar a alguien en planilla. Por eso la página abre comparando el
 * community manager externo con el interno y luego cubre «manejo de redes
 * sociales» y «social media marketing», que traen intención de contratar.
 * Como el equipo está en México, se aclara que las fotos y videos los graba el
 * cliente o alguien de su ciudad, para no prometer visitas que no hacemos.
 */
class Redes
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'community-manager',
            'equivale' => '/servicios/social-media',
            'nombre' => 'Community manager',
            'actualizado' => '2026-11-30',
            'ilustracion' => 'social',
            'servicio' => 'Manejo de redes sociales',
            'meta_title' => 'Community Manager para empresas en Ecuador | RankPro',
            'meta_description' => 'Community manager externo para empresas de Ecuador: manejo de redes sociales, contenido para Instagram, TikTok y Facebook, y social media marketing medible.',
            'h1' => '*Community manager* externo para empresas de Ecuador',
            'intro' => 'Te ofrecemos un community manager con equipo detrás: planificamos el contenido, lo publicamos, respondemos a tu comunidad y medimos qué trae clientes. Trabajamos desde México, en remoto, para marcas ecuatorianas que quieren redes constantes sin cargar todo sobre una sola persona.',
            'cta' => 'Cotizar manejo de redes',
            'mensaje' => 'Hola RankPro, les escribo desde Ecuador. Me interesa contratar un community manager para las redes de mi negocio.',
            // Slugs publicados en producción (los de /servicios/social-media); el
            // controlador descarta los que no existan.
            'guias' => [
                'que-es-social-media-marketing' => 'Social media marketing: qué es y cómo se aplica',
                'community-manager' => 'Qué hace un community manager en una empresa',
                'herramientas-para-community-manager' => 'Las herramientas de trabajo de un community manager',
                'cuanto-cuesta-manejo-de-redes-sociales' => 'Qué define la inversión en manejo de redes',
                'social-media-ads' => 'Anuncios en redes sociales: cuándo usarlos',
            ],
            'secciones' => [
                [
                    'id' => 'externo-o-interno',
                    'titulo' => '¿Contratar un community manager en planilla o *externo*?',
                    'texto' => [
                        'Si llegaste buscando «community manager», puede que estés pensando en sumar a alguien en relación de dependencia o que quieras entender qué hace este perfil. Ambas dudas son válidas, y la respuesta depende del tamaño de tu negocio y de cuánto contenido necesitas.',
                        'Tener a una persona en planilla da cercanía: conoce a los clientes, está en el local y puede grabar en el momento. A cambio, esa persona suele hacer de todo a la vez (ideas, diseño, textos, respuestas, anuncios, informes) y cuando se ausenta o se va, las redes se detienen.',
                        'Con un community manager externo contratas un servicio, no un puesto. Detrás hay gente que se reparte la estrategia, la edición, la pauta y el análisis, de modo que el trabajo sigue aunque alguien falte. Tú no tienes que capacitar ni supervisar cada publicación.',
                        'Muchas marcas combinan las dos cosas: alguien de su equipo graba y atiende lo urgente, y nosotros nos ocupamos de planificar, editar, publicar y medir.',
                    ],
                ],
                [
                    'id' => 'manejo',
                    'titulo' => 'Qué incluye el *manejo de redes sociales*',
                    'tarjetas' => [
                        ['t' => 'Plan de contenido', 'd' => 'Definimos a quién le hablas, los temas que te distinguen, el tono de la marca y los formatos de cada red.'],
                        ['t' => 'Calendario mensual', 'd' => 'Cada publicación con su objetivo y su fecha. Lo apruebas completo antes de que empiece el mes.'],
                        ['t' => 'Edición de material', 'd' => 'Transformamos los videos y fotos que grabas con el celular en reels, carruseles e historias cuidadas.'],
                        ['t' => 'Textos y gráficas', 'd' => 'Redacción que suena a tu negocio y piezas visuales alineadas con tu identidad.'],
                        ['t' => 'Atención a la comunidad', 'd' => 'Respondemos comentarios y mensajes con criterios acordados y derivamos a tu equipo lo que necesita una persona.'],
                        ['t' => 'Campañas pagadas', 'd' => 'Anuncios en Meta y TikTok cuando hay una oferta clara y una página o un WhatsApp listo para recibir a la gente.'],
                    ],
                ],
                [
                    'id' => 'social-media',
                    'titulo' => 'Social media marketing con *objetivos* de venta',
                    'texto' => [
                        'El social media marketing no se trata de publicar todos los días por cumplir. Se trata de usar las redes para que más personas conozcan tu marca, confíen en ella y terminen escribiéndote. Por eso cada mes revisamos qué publicaciones generaron mensajes, visitas a tu web o pedidos, y no solo cuántos «me gusta» sumaron.',
                        'En Ecuador, buena parte de esas conversaciones termina en WhatsApp. Ordenamos el perfil de WhatsApp Business con catálogo, respuestas rápidas y etiquetas, para que cuando alguien llegue desde Instagram o Facebook encuentre una atención ágil.',
                    ],
                    'lista' => [
                        'Instagram como vitrina de productos, servicios y testimonios en historias.',
                        'Facebook para comunidades locales, eventos y la base de los anuncios en Meta.',
                        'TikTok para mostrar procesos, explicar y poner rostro a la marca.',
                        'LinkedIn cuando vendes a otras empresas y tus directivos pueden dar la cara.',
                    ],
                ],
                [
                    'id' => 'mes',
                    'titulo' => 'Cómo trabajamos cada mes',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Planificación', 'd' => 'Repasamos contigo promociones, lanzamientos y fechas importantes para tu sector en Ecuador.'],
                        ['t' => 'Material del negocio', 'd' => 'Te enviamos una guía de tomas; tu equipo graba con el celular y sube los archivos a una carpeta compartida.'],
                        ['t' => 'Aprobación', 'd' => 'Revisas el calendario completo de una sola vez y dejas tus cambios en un mismo documento.'],
                        ['t' => 'Publicación e informe', 'd' => 'Publicamos, atendemos a la comunidad y te entregamos un resumen de lo que funcionó y lo que cambiaremos.'],
                    ],
                ],
                [
                    'id' => 'distancia',
                    'titulo' => 'Tus redes desde *México*, con tu negocio real',
                    'texto' => [
                        'Nuestro equipo está en México y no tenemos personal en Ecuador que pueda ir a tu local a fotografiar. Lo decimos claro para evitar malentendidos. Lo que hacemos es enviarte guiones breves y ejemplos de tomas para que tú o alguien de tu equipo grabe lo que pasa en el negocio.',
                        'Si quieres una producción más elaborada, puedes contratar a un fotógrafo de tu ciudad y nosotros le pasamos las indicaciones. Así tus redes muestran tu marca de verdad y no imágenes de catálogo. La hora de diferencia es mínima: Quito y Guayaquil van solo una hora por delante del centro de México.',
                    ],
                ],
                [
                    'id' => 'fallas',
                    'titulo' => 'Lo que *frena* a las redes de una marca',
                    'errores' => [
                        'Abrir cuentas en todas las plataformas y no sostener ninguna.',
                        'Publicar solo ofertas, sin contenido que enseñe o entretenga.',
                        'Dejar sin respuesta los mensajes que llegan por los anuncios.',
                        'Sortear premios para ganar seguidores que no compran.',
                        'Tener las cuentas a nombre de un proveedor o empleado anterior.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué hace un community manager por mi empresa?', 'r' => 'Planifica qué publicar, prepara los contenidos, los publica, responde a la comunidad y analiza los resultados. En nuestro caso lo hace un equipo, no una sola persona.'],
                ['p' => '¿Conviene más un community manager externo que uno en planilla?', 'r' => 'Depende. Si necesitas a alguien grabando a diario en tu local, una persona interna ayuda. Si buscas estrategia, edición, pauta y análisis sin formar a nadie, un servicio externo suele rendir más.'],
                ['p' => '¿Ustedes van a grabar a mi negocio?', 'r' => 'No. Trabajamos desde México, así que el material lo graba tu equipo o un fotógrafo local siguiendo nuestra guía. Nosotros editamos, redactamos y publicamos.'],
                ['p' => '¿También responden los mensajes de WhatsApp e Instagram?', 'r' => 'Si lo incluimos en el alcance, sí. Antes acordamos qué consultas respondemos nosotros y cuáles pasan directo a tu equipo de ventas.'],
                ['p' => '¿De qué depende la cotización del manejo de redes sociales?', 'r' => 'De cuántas redes manejamos, cuántas piezas se producen al mes y si incluye atención de mensajes o anuncios pagados. Te la enviamos cuando entendemos lo que necesitas.'],
            ],
            'cierre' => [
                'titulo' => '¿Tus redes generan conversaciones o solo alcance?',
                'texto' => 'Envíanos el enlace de tus perfiles y cuéntanos qué vendes. Te diremos qué red trabajaríamos primero y con qué tipo de contenido.',
            ],
        ];
    }
}
