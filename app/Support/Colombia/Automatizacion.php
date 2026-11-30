<?php

namespace App\Support\Colombia;

/**
 * Página /es-co/automatizacion-de-procesos (español de Colombia). La registra App\Support\PaisColombia::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisEspana.
 *
 * Enfoque: en Colombia «n8n» se busca tanto como en México y muy por encima de
 * «automatización de procesos», así que n8n va en el título y tiene sección propia.
 * WhatsApp es el canal donde de verdad se vende en Colombia, por eso el chatbot
 * tiene su propio bloque y no queda como una tarjeta más. La IA se explica con
 * límites claros para no sonar a moda. La Ley 1581 de 2012 se cita sin asesorar:
 * la decisión jurídica es del cliente. Sin precios, plazos ni clientes: no hay
 * datos confirmados para Colombia.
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
            'actualizado' => '2026-11-29',
            'ilustracion' => 'flujo',
            'servicio' => 'Automatización de procesos',
            'meta_title' => 'Automatización de Procesos con n8n en Colombia | RankPro',
            'meta_description' => 'Automatización de procesos con n8n para empresas en Colombia: prospectos al CRM, chatbot de WhatsApp y IA cuando sirve. Equipo remoto que trabaja desde México.',
            'h1' => '*Automatización* de procesos con n8n para empresas en Colombia',
            'intro' => 'Si en tu empresa alguien pasa la mañana copiando datos de WhatsApp a una hoja de Excel o reenviando solicitudes al vendedor de turno, ese trabajo se puede hacer solo. Diseñamos flujos con n8n que conectan tus herramientas actuales, ponemos un chatbot de WhatsApp donde tiene sentido y usamos IA únicamente cuando simplifica algo. Somos un equipo en México que atiende en remoto a empresas colombianas.',
            'cta' => 'Cotizar mi automatización',
            'mensaje' => 'Hola RankPro, les escribo desde Colombia. Quiero automatizar un proceso de mi empresa, ¿me cuentan cómo trabajan?',
            // Slugs publicados en producción (los de la página mexicana); el
            // controlador descarta los que no existan.
            'guias' => [
                'que-es-la-automatizacion-de-procesos' => 'Automatización de procesos explicada desde cero',
                'n8n-que-es' => 'Guía de n8n para empresas',
                'chatbot-whatsapp-business' => 'Pasos para crear un chatbot en WhatsApp Business',
                'automatizacion-de-marketing' => 'Marketing automatizado: por dónde empezar',
            ],
            'secciones' => [
                [
                    'id' => 'sintomas',
                    'titulo' => 'Señales de que tu equipo está haciendo trabajo de *máquina*',
                    'texto' => [
                        'Hay tareas que nadie eligió hacer a mano, simplemente se fueron quedando así. Un asesor revisa el correo cada rato para ver si entró una cotización, otra persona pasa los pedidos del chat al sistema contable, y el informe semanal se arma juntando pantallazos. Nada de eso necesita criterio humano, solo constancia.',
                        'El costo no es solo el tiempo. Cuando un paso depende de la memoria de alguien, tarde o temprano falla: el cliente que escribió un viernes en la noche recibe respuesta el martes, o un dato llega mal escrito al CRM y ya nadie sabe de qué campaña vino. La automatización de procesos ataca justo esa parte repetitiva y deja a tu gente lo que de verdad pide juicio.',
                    ],
                ],
                [
                    'id' => 'flujos',
                    'titulo' => 'Flujos que dejamos funcionando',
                    'tarjetas' => [
                        ['t' => 'Prospectos centralizados', 'd' => 'Lo que llega del sitio web, de los formularios de Meta o de Google Ads se valida, se le pone etiqueta de origen y se crea en el CRM sin que nadie lo digite.'],
                        ['t' => 'Asignación y alertas', 'd' => 'El asesor que corresponde recibe una notificación en el celular con el nombre, lo que pidió el cliente y el canal por el que llegó.'],
                        ['t' => 'Pedidos y cotizaciones', 'd' => 'Una solicitud aprobada genera el documento, lo guarda en la carpeta correcta y avisa a bodega o a quien despacha.'],
                        ['t' => 'Informes automáticos', 'd' => 'Ventas, pauta y atención se consolidan desde varias fuentes y llegan al correo de gerencia con la misma estructura cada vez.'],
                        ['t' => 'Cuando un flujo no alcanza', 'd' => 'Si el proceso necesita pantallas propias, usuarios con permisos o reglas que ninguna herramienta permite, lo resolvemos con un sistema desarrollado para tu empresa.', 'ir' => 'software-a-medida', 'enlace' => 'Conocer el desarrollo a medida'],
                    ],
                ],
                [
                    'id' => 'n8n',
                    'titulo' => 'n8n: la herramienta con la que construimos',
                    'texto' => [
                        'n8n es un editor de flujos en el que cada paso es un nodo: recibir un formulario, consultar una API, escribir en una base de datos, enviar un mensaje. Se puede usar en la nube de n8n o instalar en un servidor propio, y esa segunda opción le interesa a las empresas que prefieren que la información de sus clientes no pase por más plataformas de las necesarias.',
                        'Nos gusta porque no esconde nada. Cualquier flujo se abre y se entiende viendo el diagrama, se exporta y se versiona. Lo montamos en tus cuentas, con notas en cada nodo, para que el día que quieras llevarlo con tu propio equipo técnico no tengas que empezar de nuevo. Y si dos programas ya se integran solos, te lo decimos antes de proponer un flujo que no hace falta.',
                    ],
                ],
                [
                    'id' => 'whatsapp',
                    'titulo' => 'Chatbot de *WhatsApp* para vender, no para estorbar',
                    'texto' => [
                        'En Colombia buena parte de las ventas se cierran por WhatsApp: el cliente ve un anuncio, escribe al número y espera respuesta rápida. Cuando los mensajes se acumulan, se pierden pedidos. Un chatbot de WhatsApp bien hecho saluda, pregunta lo básico (qué producto, en qué ciudad, para cuándo) y entrega esa información ordenada al asesor.',
                        'Lo que no debe hacer es encerrar al cliente en un menú interminable. Siempre dejamos una salida visible para hablar con una persona, y la conversación pasa con todo el historial. Trabajamos con la API oficial de WhatsApp Business, porque las herramientas no autorizadas exponen tu número a bloqueos.',
                    ],
                    'lista' => [
                        'Respuestas a preguntas frecuentes sobre envíos, medios de pago o cobertura.',
                        'Registro del contacto en el CRM desde el primer mensaje.',
                        'Recordatorios a clientes que dejaron una cotización sin responder.',
                    ],
                ],
                [
                    'id' => 'ia',
                    'titulo' => 'Inteligencia artificial con los pies en la tierra',
                    'texto' => [
                        'La automatización con IA suena muy bien en los anuncios, pero en un flujo real conviene tratarla como una pieza más y no como la solución a todo. Un modelo de lenguaje entiende textos desordenados y redacta borradores con soltura; en cambio, puede equivocarse con una cifra o inventar un dato con total seguridad. Por eso la rodeamos de reglas y revisiones.',
                    ],
                    'lista' => [
                        'Leer un mensaje libre y sacar nombre, ciudad y producto de interés.',
                        'Clasificar solicitudes entrantes por tipo para mandarlas al área correcta.',
                        'Proponer un borrador de respuesta que el asesor revisa antes de enviar.',
                    ],
                    'errores' => [
                        'Dejar que decida descuentos, totales o condiciones de un contrato.',
                        'Ponerla a contestar reclamos sin que una persona supervise.',
                        'Enviarle datos sensibles de clientes sin saber dónde se procesan.',
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Así trabajamos desde México',
                    'texto' => ['El equipo de RankPro está en México y coordina todo en remoto con tu empresa: videollamadas para las decisiones importantes y comunicación escrita para que quede constancia de lo acordado.'],
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Entender el proceso', 'd' => 'Recorremos contigo el camino que sigue hoy un pedido o un prospecto, paso a paso, y marcamos dónde se pierde información.'],
                        ['t' => 'Diseñar el flujo', 'd' => 'Te mostramos el diagrama con las herramientas que intervienen y lo que queda por fuera, y lo ajustamos hasta que lo apruebes.'],
                        ['t' => 'Construir y probar', 'd' => 'Armamos el flujo con datos ficticios, forzamos los casos raros y lo encendemos solo cuando tu equipo confirma que funciona.'],
                        ['t' => 'Monitorear', 'd' => 'Cada ejecución deja registro; si un paso falla se reintenta y, si persiste, llega una alerta para revisarlo.'],
                    ],
                ],
                [
                    'id' => 'datos',
                    'titulo' => 'Datos personales y Ley 1581 de 2012',
                    'texto' => [
                        'Si un flujo mueve nombres, teléfonos o correos de tus clientes, está tratando datos personales, y en Colombia eso lo regula la Ley 1581 de 2012. No damos asesoría jurídica: la autorización de los titulares y tu política de tratamiento las define quien maneje ese tema en tu empresa. Lo que sí hacemos es construir el flujo para que respete lo que ustedes decidan.',
                    ],
                    'lista' => [
                        'Pasar por el flujo solo los campos que el proceso usa.',
                        'Documentar en qué servicios y servidores queda cada dato.',
                        'Programar la limpieza de los registros de ejecución cuando lo pidas.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Para qué sirve n8n en una empresa?', 'r' => 'Para unir programas que no se hablan entre sí: el formulario con el CRM, WhatsApp con la hoja de pedidos, la tienda en línea con contabilidad. Cada conexión queda como un diagrama que se puede revisar y modificar.'],
                ['p' => '¿Ustedes pueden conectar el software que ya usamos?', 'r' => 'Si tiene API o una integración disponible, normalmente sí. Cuando un sistema no permite conexión, lo revisamos al inicio y te decimos con franqueza qué alternativas hay.'],
                ['p' => '¿El chatbot de WhatsApp reemplaza a mis asesores?', 'r' => 'No. Se encarga de las preguntas repetidas y de ordenar los datos del cliente; la venta y los casos complicados siguen en manos de tu equipo, que recibe la conversación completa.'],
                ['p' => '¿Siempre usan inteligencia artificial?', 'r' => 'Solo cuando hay texto libre que interpretar o resumir. Para cálculos, validaciones o reglas fijas un paso normal del flujo es más confiable y más fácil de mantener.'],
                ['p' => '¿Cómo es trabajar con un equipo que está en México?', 'r' => 'Todo se hace en remoto, por videollamada y por escrito. Los flujos quedan en tus cuentas, documentados, y tu equipo puede consultarlos cuando quiera.'],
            ],
            'cierre' => [
                'titulo' => 'Cuéntanos qué proceso te está quitando más tiempo',
                'texto' => 'Explícanos cómo se hace hoy y qué herramientas usa tu equipo. Te respondemos si vale la pena automatizarlo y cuál sería el primer flujo a construir.',
            ],
        ];
    }
}
