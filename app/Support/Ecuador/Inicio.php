<?php

namespace App\Support\Ecuador;

/**
 * Página /es-ec (español de Ecuador). La registra App\Support\PaisEcuador::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: en Ecuador solo publicamos cinco servicios, así que el
 * inicio reparte hacia esos cinco y pone el SEO primero, porque según Semrush
 * es donde hay más búsquedas y menos competencia. Se dice desde el arranque que
 * el equipo está en México y que no hay oficina ni clientes en Ecuador que
 * mostrar. Vocabulario ecuatoriano («celular», «cotización», «tienda en línea»,
 * «ustedes») y la hora de diferencia con Quito y Guayaquil, que es la primera
 * duda de quien contrata a una agencia de otro país.
 */
class Inicio
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => '',
            'equivale' => '/',
            'nombre' => 'Ecuador',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'panel',
            'meta_title' => 'Agencia de Marketing Digital en Ecuador | RankPro',
            'meta_description' => 'Agencia de marketing digital para empresas de Ecuador: SEO, diseño de páginas web, community manager y automatización con n8n. Equipo remoto desde México.',
            'h1' => 'Marketing digital en remoto para *empresas de Ecuador*',
            'intro' => 'Ayudamos a negocios ecuatorianos a que los encuentren en Google, a tener una página web que convierta visitas en consultas, a sostener sus redes sociales y a quitarle trabajo repetido a su equipo. Somos una agencia con el equipo en México y trabajamos contigo a distancia, con apenas una hora de diferencia.',
            'cta' => 'Solicitar cotización',
            'mensaje' => 'Hola RankPro, les escribo desde Ecuador. Me gustaría saber cuál de sus servicios le conviene a mi empresa.',
            'guias' => [],
            'secciones' => [
                [
                    'id' => 'servicios',
                    'titulo' => 'Cinco servicios para *crecer en línea*',
                    'texto' => [
                        'Nos enfocamos en lo que mueve las ventas de una pyme en Ecuador: aparecer cuando te buscan, recibir bien a quien llega, mantener viva la conversación en redes y responder rápido por WhatsApp. Cada servicio se contrata por su cuenta, aunque rinden más cuando se apoyan unos a otros.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Agencia SEO', 'd' => 'Posicionamiento en Google para que te encuentren quienes ya buscan lo que vendes.', 'ir' => 'agencia-seo', 'enlace' => 'Conocer el servicio SEO'],
                        ['t' => 'Diseño de páginas web', 'd' => 'Sitios para empresas que cargan bien en el celular y explican tu oferta.', 'ir' => 'diseno-de-paginas-web', 'enlace' => 'Conocer el diseño web'],
                        ['t' => 'Tienda virtual', 'd' => 'Tu catálogo en Shopify o a medida, con cobro, envíos y medición para vender a todo el país.', 'ir' => 'tienda-virtual', 'enlace' => 'Conocer la tienda virtual'],
                        ['t' => 'Community manager', 'd' => 'Un equipo externo que planifica, publica y atiende tus redes sociales cada mes.', 'ir' => 'community-manager', 'enlace' => 'Conocer el servicio de redes'],
                        ['t' => 'Automatización de procesos', 'd' => 'Flujos con n8n y chatbot de WhatsApp para que los datos se muevan sin copiar a mano.', 'ir' => 'automatizacion-de-procesos', 'enlace' => 'Conocer la automatización'],
                    ],
                ],
                [
                    'id' => 'oportunidad',
                    'titulo' => 'Por qué empezar por el *buscador*',
                    'texto' => [
                        'En muchos sectores ecuatorianos todavía hay pocas empresas que cuiden su presencia en Google con método. Eso abre una ventana: un sitio bien armado, con páginas claras para cada servicio y un Perfil de Empresa completo, puede destacar frente a competidores que nunca han revisado su web.',
                        'No significa que sea automático ni que alguien pueda garantizarte un puesto. Significa que el esfuerzo bien dirigido suele notarse antes que en mercados donde todos llevan años invirtiendo en SEO. Por eso, cuando un cliente no sabe por dónde arrancar, casi siempre le sugerimos revisar primero cómo lo ve el buscador.',
                    ],
                ],
                [
                    'id' => 'distancia',
                    'titulo' => 'Trabajar a distancia con un equipo en *México*',
                    'texto' => [
                        'No tenemos oficina ni representantes en Ecuador, y preferimos que lo sepas antes de escribirnos. Todo el trabajo se coordina por videollamada, correo y un tablero compartido donde ves en qué estamos, qué falta y quién se encarga de cada cosa.',
                        'La diferencia horaria juega a favor: Quito y Guayaquil van una hora por delante del centro de México, así que la mayor parte de la jornada laboral coincide. Si nos escribes a media mañana, normalmente te respondemos el mismo día.',
                        'Escribimos para el público ecuatoriano. Una página que habla de «celular», «cotización» o «tienda en línea» suena cercana; una que usa palabras de otro país hace dudar al cliente antes de que llegue a leer la oferta.',
                    ],
                    'lista' => [
                        'Dominio, hosting, Google Analytics y perfiles en redes quedan registrados a nombre de tu empresa.',
                        'Antes de comenzar acordamos por escrito qué entra en el trabajo y qué no.',
                        'Cada informe cuenta lo que dio resultado y también lo que vamos a corregir.',
                        'Hablas directamente con quienes hacen el trabajo, sin intermediarios.',
                    ],
                ],
                [
                    'id' => 'no-somos',
                    'titulo' => 'Cuándo te conviene *otra agencia*',
                    'errores' => [
                        'Si necesitas a alguien que visite tu local para tomar fotos o atender eventos en persona.',
                        'Si buscas una promesa de primer lugar en Google: ese resultado no lo controla nadie.',
                        'Si solo quieres publicaciones vistosas sin una meta comercial que las justifique.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Ustedes atienden a empresas de cualquier ciudad de Ecuador?', 'r' => 'Sí. Como trabajamos en remoto desde México, da igual si tu negocio está en Quito, Guayaquil, Cuenca o en otra ciudad. Solo necesitamos conexión para las reuniones y acceso a tus herramientas.'],
                ['p' => '¿Qué tan complicado es coordinar con la hora de México?', 'r' => 'Muy poco. Ecuador continental va una hora adelante del centro de México, de modo que compartimos casi todo el horario de oficina y las reuniones se agendan sin madrugar ni trasnochar.'],
                ['p' => '¿Tengo que contratar todos los servicios juntos?', 'r' => 'No. Puedes empezar solo con SEO, con la página web, con redes o con una automatización. Si un servicio necesita algo de otro para funcionar, te lo advertimos al inicio.'],
                ['p' => '¿Cómo preparan la cotización?', 'r' => 'Primero conversamos sobre tu negocio, lo que vendes y lo que quieres lograr. Con eso definimos el alcance y te enviamos una propuesta por escrito, ajustada a tu caso.'],
                ['p' => '¿Qué pasa con mis cuentas si dejamos de trabajar juntos?', 'r' => 'Siguen siendo tuyas. Trabajamos con los accesos que nos das, y al terminar los retiras sin perder nada de lo construido.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué necesita hoy tu negocio en Ecuador?',
                'texto' => 'Escríbenos contándonos qué vendes, en qué ciudad y cómo te llegan los clientes ahora. Te diremos con sinceridad si podemos ayudarte y cuál sería el primer paso.',
            ],
        ];
    }
}
