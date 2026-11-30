<?php

namespace App\Support\Peru;

/**
 * Página /es-pe (español de Perú). La registra App\Support\PaisPeru::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: en Perú solo publicamos los servicios con demanda
 * real según Semrush (SEO, diseño web, community manager y automatización;
 * desde el plan del 29/11/2026, también tienda virtual y apps), así que el
 * inicio reparte hacia esas páginas y no promete nada más. Se dice desde el principio que el equipo está en México y
 * que no hay oficina ni clientes peruanos que mostrar, porque es lo primero
 * que se pregunta quien contrata en remoto. La hora de diferencia con Lima se
 * explica en concreto. Vocabulario local: «celular», «computadora»,
 * «cotización», «tienda online», «planilla».
 */
class Inicio
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => '',
            'equivale' => '/',
            'nombre' => 'Perú',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'panel',
            'meta_title' => 'Agencia de Marketing Digital en Perú | RankPro',
            'meta_description' => 'Agencia de marketing digital para empresas del Perú: SEO, diseño de páginas web, tienda online, community manager y automatización con n8n. Equipo en México.',
            'h1' => 'Agencia de *marketing digital* para empresas del Perú',
            'intro' => 'Posicionamiento en Google, páginas web y tiendas online, manejo de redes sociales y automatización de procesos para negocios de Lima y de cualquier región del país. Trabajamos desde México, en remoto, con apenas una hora de diferencia respecto a Lima.',
            'cta' => 'Pedir una cotización',
            'mensaje' => 'Hola RankPro, les escribo desde Perú. Quisiera saber qué me recomiendan para mi negocio.',
            'guias' => [],
            'secciones' => [
                [
                    'id' => 'servicios',
                    'titulo' => 'Servicios para *vender más* en internet',
                    'texto' => [
                        'Nos enfocamos en lo que una empresa peruana suele necesitar para conseguir clientes por internet: que la encuentren, que su web convenza, que pueda cobrar en línea, que sus redes estén atendidas y que el seguimiento no dependa de la memoria de nadie. Puedes contratar uno solo o combinarlos cuando tenga sentido.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Agencia SEO', 'd' => 'Trabajo técnico y de contenidos para que Google te muestre cuando buscan lo que vendes.', 'ir' => 'agencia-seo', 'enlace' => 'Conocer el servicio SEO'],
                        ['t' => 'Diseño de páginas web', 'd' => 'Webs para empresas, tiendas virtuales y desarrollos a medida pensados primero para el celular.', 'ir' => 'diseno-de-paginas-web', 'enlace' => 'Conocer diseño web'],
                        ['t' => 'Community manager', 'd' => 'Un equipo externo que planifica, publica y contesta en tus redes sociales.', 'ir' => 'community-manager', 'enlace' => 'Conocer community manager'],
                        ['t' => 'Automatización de procesos', 'd' => 'Flujos en n8n y chatbot de WhatsApp para que lo repetitivo se haga solo.', 'ir' => 'automatizacion-de-procesos', 'enlace' => 'Conocer automatización'],
                        ['t' => 'Tienda virtual', 'd' => 'Tu catálogo en Shopify o a medida, con Yape, pasarelas peruanas y envíos a provincias.', 'ir' => 'tienda-virtual', 'enlace' => 'Conocer tienda virtual'],
                        ['t' => 'Desarrollo de apps', 'd' => 'Aplicaciones para Android e iOS que tus clientes o tu equipo usan a diario en el celular.', 'ir' => 'desarrollo-de-aplicaciones-moviles', 'enlace' => 'Conocer desarrollo de apps'],
                    ],
                ],
                [
                    'id' => 'primer-paso',
                    'titulo' => '¿Qué conviene *resolver primero*?',
                    'texto' => [
                        'Pocas empresas necesitan todos los servicios desde el inicio. Lo útil es identificar qué está frenando hoy las ventas y atacar eso antes de sumar más frentes.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Te buscan, pero encuentran a otros', 'd' => 'Si tus clientes escriben en Google lo que ofreces y aparece la competencia, el punto de partida es una revisión SEO de tu sitio.'],
                        ['t' => 'Tu web espanta en lugar de vender', 'd' => 'Una página lenta, confusa o difícil de usar desde el celular desperdicia cualquier visita que consigas, venga de donde venga.'],
                        ['t' => 'Tus redes están abandonadas', 'd' => 'Perfiles sin publicaciones recientes y mensajes sin contestar transmiten que el negocio no está activo, aunque lo esté.'],
                        ['t' => 'Todo pasa por WhatsApp y a mano', 'd' => 'Si tu equipo copia pedidos del chat a una hoja de cálculo y responde lo mismo decenas de veces, automatizar le devuelve horas.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Un equipo en *México* que trabaja con el Perú',
                    'texto' => [
                        'No tenemos oficina en Perú ni clientes peruanos que mostrarte todavía, y preferimos que lo sepas antes de escribirnos. Lo que sí ofrecemos es un método de trabajo en remoto que ya usamos a diario: videollamadas agendadas, un tablero con tareas y responsables, y cada acuerdo anotado por escrito.',
                        'La diferencia horaria juega a favor. Lima va una hora por delante del centro de México, de modo que casi toda la jornada laboral coincide: lo que nos envías temprano por la mañana lo vemos el mismo día.',
                        'Redactamos con las palabras que usan tus clientes peruanos: «celular», «computadora», «tienda virtual».',
                    ],
                    'lista' => [
                        'Dominio, analítica, redes y cuentas publicitarias quedan a nombre de tu empresa.',
                        'Antes de empezar, el alcance queda definido por escrito.',
                        'Cada informe cuenta también lo que salió mal y cómo se corrige.',
                        'Si un servicio no te conviene todavía, te lo decimos.',
                    ],
                ],
                [
                    'id' => 'no-encajamos',
                    'titulo' => 'Cuándo es mejor que busques *otra agencia*',
                    'errores' => [
                        'Necesitas que alguien visite tu local o haga fotos presenciales con frecuencia.',
                        'Quieres que te aseguren el primer puesto en Google: ninguna agencia seria puede garantizarlo.',
                        'Buscas publicaciones para llenar el perfil sin ningún objetivo comercial detrás.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Ustedes tienen oficina en el Perú?', 'r' => 'No. Nuestro equipo está en México y atiende a empresas peruanas en remoto, con reuniones por videollamada y todo el seguimiento por escrito.'],
                ['p' => '¿Qué pasa con la diferencia de horario con Lima?', 'r' => 'Es de una hora: Lima va adelantada respecto al centro de México. Las reuniones se acomodan sin problema dentro del horario de oficina de los dos países.'],
                ['p' => '¿Puedo contratar solo un servicio?', 'r' => 'Claro. Cada servicio se contrata por separado. Si uno necesita de otro para rendir, por ejemplo una web nueva antes de invertir en SEO, te lo explicamos con tiempo.'],
                ['p' => '¿Atienden empresas fuera de Lima?', 'r' => 'Sí. Como todo es en remoto, da igual si tu negocio está en Lima, Arequipa, Trujillo, Piura o Cusco. Lo que cambia es cómo trabajamos la búsqueda local de cada ciudad.'],
                ['p' => '¿Cómo preparan la cotización?', 'r' => 'Primero conversamos sobre tu negocio, lo que vendes y qué quieres conseguir. Con eso definimos el alcance por escrito y te enviamos la propuesta.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué quieres mejorar en tu negocio?',
                'texto' => 'Escríbenos qué vendes, en qué ciudad y cómo te llegan hoy los clientes. Te responderemos con sinceridad si podemos ayudarte y por qué servicio empezaríamos.',
            ],
        ];
    }
}
