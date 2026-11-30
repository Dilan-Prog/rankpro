<?php

namespace App\Support\Ecuador;

/**
 * Página /es-ec/automatizacion-de-procesos (español de Ecuador). La registra App\Support\PaisEcuador::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: en Ecuador «n8n» se busca muchísimo más que
 * «automatización de procesos», así que n8n va en el título, en el h1 y en una
 * sección que explica qué es y cuándo conviene. WhatsApp es el canal de ventas
 * principal, por eso el «chatbot whatsapp» tiene bloque propio. La IA se
 * presenta con límites. La Ley Orgánica de Protección de Datos Personales se
 * nombra sin asesorar: la decisión legal es del cliente. Sin precios, plazos ni
 * clientes, porque no hay datos confirmados para Ecuador.
 */
class Automatizacion
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'automatizacion-de-procesos',
            'equivale' => '/servicios/automatizacion-de-procesos',
            'nombre' => 'Automatización de procesos',
            'actualizado' => '2026-11-30',
            'ilustracion' => 'flujo',
            'servicio' => 'Automatización de procesos',
            'meta_title' => 'Automatización con n8n y WhatsApp en Ecuador | RankPro',
            'meta_description' => 'Automatización de procesos con n8n para empresas de Ecuador: chatbot de WhatsApp, prospectos directo al CRM e IA con límites claros. Equipo remoto en México.',
            'h1' => 'Automatización de procesos con *n8n* para empresas de Ecuador',
            'intro' => 'Cuando tu equipo dedica horas a pasar datos de WhatsApp a una hoja de cálculo, a reenviar correos o a armar el mismo informe cada lunes, hay trabajo que puede hacerse solo. Construimos flujos con n8n que conectan las herramientas que ya usas, montamos chatbots de WhatsApp que ordenan las consultas y aplicamos IA únicamente donde aporta. Somos un equipo en México que trabaja en remoto con empresas ecuatorianas.',
            'cta' => 'Cotizar una automatización',
            'mensaje' => 'Hola RankPro, les escribo desde Ecuador. Quiero automatizar una parte de mi negocio con n8n o WhatsApp, ¿cómo podemos empezar?',
            // Slugs publicados en producción (los de la página mexicana); el
            // controlador descarta los que no existan.
            'guias' => [
                'que-es-la-automatizacion-de-procesos' => 'Qué significa automatizar procesos en una empresa',
                'n8n-que-es' => 'n8n para negocios: qué es y qué permite hacer',
                'chatbot-whatsapp-business' => 'Cómo armar un chatbot para WhatsApp Business',
                'automatizacion-de-marketing' => 'Primeros pasos en automatización de marketing',
            ],
            'secciones' => [
                [
                    'id' => 'n8n',
                    'titulo' => 'Qué es *n8n* y por qué lo usamos',
                    'texto' => [
                        'n8n es una plataforma para crear flujos de trabajo conectando aplicaciones. Cada flujo se arma con bloques, llamados nodos, que hacen una tarea concreta: leer un formulario, buscar un cliente en el CRM, escribir una fila en Google Sheets o mandar un aviso por WhatsApp. Al unirlos, el proceso completo corre sin que nadie intervenga.',
                        'Puede usarse en la nube del propio n8n o instalarse en un servidor de tu empresa. La segunda opción interesa a quienes quieren que los datos de sus clientes pasen por el menor número posible de servicios externos, y además evita depender de cuántas tareas ejecutas al mes.',
                        'Lo elegimos porque es transparente. Cada flujo se ve como un diagrama, se puede abrir, revisar, exportar y modificar. Lo dejamos en tus cuentas y con notas en cada paso, así tu equipo técnico puede hacerse cargo más adelante si lo prefieres. Y cuando dos programas ya se conectan entre sí sin ayuda, te lo decimos en vez de venderte un flujo innecesario.',
                    ],
                ],
                [
                    'id' => 'whatsapp',
                    'titulo' => 'Chatbot de *WhatsApp* que ordena tus ventas',
                    'texto' => [
                        'En Ecuador la venta se conversa por WhatsApp: el cliente ve una publicación, escribe y espera que le contesten pronto. Si los chats se acumulan, el interés se enfría y la compra se va a otro lado. Un chatbot de WhatsApp bien diseñado saluda, pregunta lo necesario (qué busca, en qué ciudad está, cómo prefiere pagar) y le pasa esa información ya ordenada a tu asesor.',
                        'Lo que evitamos es el bot que atrapa a la gente en menús sin fin. Siempre hay una opción visible para hablar con una persona, que recibe el historial completo. Usamos la API oficial de WhatsApp Business, porque las herramientas no autorizadas ponen en riesgo tu número.',
                    ],
                    'lista' => [
                        'Contesta preguntas habituales sobre horarios, cobertura de envíos o formas de pago.',
                        'Registra cada contacto nuevo en el CRM con el canal por el que llegó.',
                        'Envía recordatorios a quienes pidieron una cotización y no respondieron.',
                    ],
                ],
                [
                    'id' => 'casos',
                    'titulo' => 'Procesos que solemos *automatizar*',
                    'tarjetas' => [
                        ['t' => 'Captura de prospectos', 'd' => 'Los contactos del sitio web, de los formularios de Facebook o de Google Ads llegan validados al CRM con su fuente, sin digitarlos.'],
                        ['t' => 'Reparto entre asesores', 'd' => 'Cada consulta se asigna al vendedor que toca y le llega un aviso al celular con los datos del cliente.'],
                        ['t' => 'Pedidos y documentos', 'd' => 'Un pedido confirmado genera su documento, lo archiva donde corresponde y notifica a quien prepara el despacho.'],
                        ['t' => 'Reportes sin copiar celdas', 'd' => 'Datos de ventas, anuncios y atención se juntan solos y llegan a gerencia con el mismo formato cada semana.'],
                    ],
                ],
                [
                    'id' => 'ia',
                    'titulo' => 'Inteligencia artificial donde de verdad ayuda',
                    'texto' => [
                        'La IA es útil dentro de un flujo cuando hay que entender texto escrito de cualquier manera, como un mensaje largo de un cliente. No es buena idea dejarle decisiones que requieren exactitud, porque puede equivocarse con total confianza. Por eso la usamos como una pieza vigilada, con reglas y revisión humana donde importa.',
                    ],
                    'lista' => [
                        'Extraer nombre, ciudad y producto de un mensaje escrito sin orden.',
                        'Clasificar solicitudes para enviarlas al área que corresponde.',
                        'Redactar un borrador de respuesta que el asesor revisa antes de mandar.',
                    ],
                    'errores' => [
                        'Calcular precios, descuentos o condiciones de pago.',
                        'Atender reclamos sin que una persona lo supervise.',
                        'Procesar datos sensibles sin saber en qué servidores terminan.',
                    ],
                ],
                [
                    'id' => 'etapas',
                    'titulo' => 'Cómo construimos cada flujo desde México',
                    'texto' => ['El equipo de RankPro trabaja desde México y coordina contigo a distancia: videollamadas para las decisiones y mensajes escritos para que quede registro de cada acuerdo. Quito y Guayaquil van una hora por delante, así que compartimos casi toda la jornada.'],
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Mapear lo que pasa hoy', 'd' => 'Seguimos contigo el recorrido de un pedido o de un prospecto y marcamos dónde se pierde tiempo o información.'],
                        ['t' => 'Proponer el diagrama', 'd' => 'Te mostramos el flujo con las herramientas involucradas y lo ajustamos hasta que tu equipo lo apruebe.'],
                        ['t' => 'Probar antes de encender', 'd' => 'Lo armamos con datos de prueba, provocamos los casos raros y solo lo activamos cuando confirmas que funciona.'],
                        ['t' => 'Vigilar la ejecución', 'd' => 'Cada corrida queda registrada; si un paso falla, se reintenta y, si sigue fallando, te llega una alerta.'],
                    ],
                ],
                [
                    'id' => 'datos',
                    'titulo' => 'Datos personales y la ley ecuatoriana',
                    'texto' => [
                        'Un flujo que mueve nombres, números de celular o correos de clientes está tratando datos personales, y en Ecuador eso lo regula la Ley Orgánica de Protección de Datos Personales. No damos asesoría legal: el consentimiento y la política de privacidad los define quien lleve ese tema en tu empresa. Nosotros construimos el flujo para que cumpla con lo que ustedes decidan.',
                    ],
                    'lista' => [
                        'Mover solo los campos que el proceso necesita.',
                        'Dejar documentado en qué servicios se guarda cada dato.',
                        'Borrar los registros de ejecución con la frecuencia que nos indiques.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué puedo automatizar con n8n en mi negocio?', 'r' => 'Casi cualquier tarea repetida entre programas: llevar formularios al CRM, pasar pedidos de WhatsApp a una hoja de cálculo, conectar tu tienda en línea con el inventario o enviar informes automáticos. Cada flujo queda visible como un diagrama.'],
                ['p' => '¿n8n es gratis o tiene costo?', 'r' => 'Tiene una versión que puedes instalar en tu propio servidor y otra en la nube con planes de pago. Te ayudamos a elegir según el volumen de tareas y cómo prefieres manejar tus datos.'],
                ['p' => '¿Un chatbot de WhatsApp va a reemplazar a mi equipo de ventas?', 'r' => 'No. Resuelve las preguntas repetidas y organiza la información del cliente, pero la negociación y los casos complejos los atiende tu gente, que recibe la conversación completa.'],
                ['p' => '¿Ustedes pueden conectar los sistemas que ya tenemos?', 'r' => 'Si el sistema tiene API o una integración disponible, por lo general sí. Si no la tiene, lo revisamos al principio y te explicamos qué alternativas existen.'],
                ['p' => '¿Cómo trabajan con empresas de Ecuador estando en México?', 'r' => 'Todo es remoto: reuniones por videollamada, acuerdos por escrito y flujos documentados en tus propias cuentas, que puedes revisar cuando quieras.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué tarea repetida te gustaría quitarle a tu equipo?',
                'texto' => 'Descríbenos cómo se hace hoy ese proceso y qué herramientas intervienen. Te contamos si conviene automatizarlo y qué flujo armaríamos primero.',
            ],
        ];
    }
}
