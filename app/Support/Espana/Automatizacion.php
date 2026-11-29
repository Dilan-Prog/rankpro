<?php

namespace App\Support\Espana;

/**
 * Página /es-es/automatizacion-de-procesos (español de España). La registra App\Support\PaisEspana::paginas().
 * Misma forma y mismas reglas que las páginas de PaisEspana.
 *
 * Enfoque: en España «n8n» se busca mucho más que «automatización de procesos»,
 * y «automatización con IA» empieza a crecer. La página une las tres búsquedas
 * (n8n, chatbot de WhatsApp e IA) en torno a un mismo servicio y explica cuándo
 * la IA no compensa: es lo que distingue una agencia seria de una que vende moda.
 * El RGPD se menciona sin asesorar: la decisión legal es del cliente.
 * Sin precios, plazos ni clientes: no hay datos confirmados.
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
            'meta_title' => 'Automatización de Procesos con n8n e IA | RankPro',
            'meta_description' => 'Automatización de procesos con n8n para empresas de España: contactos al CRM, chatbot de WhatsApp e IA solo donde aporta. Equipo en remoto desde México.',
            'h1' => '*Automatización de procesos* con n8n e IA para empresas de España',
            'intro' => 'Conectamos las herramientas que ya usas para que cada contacto entre solo en el CRM, el comercial reciba el aviso al momento y los informes se preparen sin copiar datos a mano. Trabajamos con n8n, en remoto desde México, y añadimos inteligencia artificial únicamente donde ahorra trabajo de verdad.',
            'cta' => 'Pedir presupuesto',
            'mensaje' => 'Hola RankPro, escribo desde España y quiero automatizar un proceso de mi empresa.',
            // Slugs publicados en producción (los de la página mexicana); el
            // controlador descarta los que no existan.
            'guias' => [
                'que-es-la-automatizacion-de-procesos' => 'Qué es la automatización de procesos',
                'n8n-que-es' => 'n8n: qué es y para qué sirve',
                'chatbot-whatsapp-business' => 'Cómo montar un chatbot de WhatsApp',
                'automatizacion-de-marketing' => 'Automatización de marketing',
            ],
            'secciones' => [
                [
                    'id' => 'senales',
                    'titulo' => 'Cuándo merece la pena *automatizar*',
                    'texto' => [
                        'Pocas empresas deciden automatizar procesos por curiosidad. Suele ocurrir después de un susto: una solicitud que pasó días en un buzón compartido, un pedido duplicado o un lunes entero dedicado a pegar cifras en una hoja de cálculo.',
                        'La pregunta útil no es qué herramienta comprar, sino qué tarea se repite, sigue siempre los mismos pasos y hoy depende de que alguien se acuerde. Ahí rinde un flujo automático; negociar o calmar a un cliente molesto sigue siendo cosa de personas.',
                    ],
                ],
                [
                    'id' => 'flujos',
                    'titulo' => 'Qué flujos montamos',
                    'tarjetas' => [
                        ['t' => 'Entrada de contactos', 'd' => 'Formularios web, Meta, Google Ads o correo llegan a un único circuito que limpia el dato y lo registra en el CRM con su origen.'],
                        ['t' => 'Aviso al comercial', 'd' => 'La persona responsable recibe la solicitud con contexto suficiente para llamar sin buscar nada en otra pantalla.'],
                        ['t' => 'Chatbot de WhatsApp', 'd' => 'Respuestas a dudas repetidas, recogida de datos básicos y paso a una persona cuando la conversación lo requiere.'],
                        ['t' => 'Informes periódicos', 'd' => 'Ventas, campañas o incidencias reunidas desde varias fuentes y enviadas a quien las necesita, siempre con el mismo formato.'],
                        ['t' => 'Sincronización', 'd' => 'Tienda, agenda, documentos y hojas de cálculo con la misma información, sin que nadie la teclee dos veces.'],
                    ],
                ],
                [
                    'id' => 'n8n',
                    'titulo' => 'Por qué elegimos n8n',
                    'texto' => [
                        'n8n es una plataforma para crear flujos visuales que unen aplicaciones mediante sus API. Puede funcionar en la nube del propio fabricante o instalarse en un servidor de tu empresa, algo valioso cuando los datos de clientes no deberían pasar por terceros sin necesidad.',
                        'Otra ventaja es que cada flujo se puede abrir, leer y exportar. Lo dejamos documentado en tu instancia para que otro técnico pueda mantenerlo sin depender de nosotros. Y si basta con una integración nativa entre dos programas, lo decimos y no montamos nada encima.',
                    ],
                ],
                [
                    'id' => 'ia',
                    'titulo' => 'Automatización con IA: dónde *sí* y dónde *no*',
                    'texto' => [
                        'La automatización con IA se ha convertido en un reclamo comercial, y conviene separar la promesa del uso razonable. Un modelo de lenguaje interpreta bien el texto libre, pero falla cuando la respuesta debe ser exacta cada vez. Por eso es un paso más del flujo, con reglas antes y después, no el centro de todo.',
                    ],
                    'lista' => [
                        'Clasificar correos o mensajes entrantes por tema y urgencia.',
                        'Extraer nombre, empresa y necesidad de un texto escrito sin formato.',
                        'Resumir una conversación larga antes de pasarla al comercial.',
                    ],
                    'errores' => [
                        'Calcular importes, descuentos o condiciones contractuales.',
                        'Responder a clientes sin supervisión sobre temas delicados.',
                        'Procesar datos sensibles sin haber valorado antes dónde se tratan.',
                    ],
                ],
                [
                    'id' => 'whatsapp',
                    'titulo' => 'Un chatbot de WhatsApp que sabe cuándo apartarse',
                    'texto' => [
                        'En España casi todo el mundo usa WhatsApp, y muchos clientes prefieren escribir ahí antes que rellenar un formulario. Un chatbot bien planteado atiende lo previsible: estado de un pedido, documentación necesaria o reserva de una llamada.',
                        'Lo importante es la salida: si el cliente pide hablar con alguien o la pregunta se sale del guion, la conversación pasa a tu equipo con el historial. Usamos la API oficial de WhatsApp Business, porque las soluciones no autorizadas ponen en riesgo el número.',
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Cómo trabajamos contigo',
                    'texto' => ['El equipo está en México y todo se coordina en remoto: videollamadas en una franja pactada y el resto por escrito, con cada decisión documentada.'],
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Mapa del proceso', 'd' => 'Dibujamos contigo cómo circula hoy la información, quién toca cada paso y dónde se atasca.'],
                        ['t' => 'Propuesta', 'd' => 'Un esquema del flujo, las aplicaciones implicadas y lo que queda fuera, para aprobarlo antes de construir.'],
                        ['t' => 'Construcción y pruebas', 'd' => 'Montamos el flujo con datos de prueba, revisamos casos raros y lo activamos cuando tu equipo da el visto bueno.'],
                        ['t' => 'Vigilancia', 'd' => 'Cada ejecución queda registrada, los fallos se reintentan y, si algo se rompe, salta una alerta.'],
                    ],
                ],
                [
                    'id' => 'datos',
                    'titulo' => 'Datos personales y RGPD',
                    'texto' => [
                        'Un flujo que mueve nombres, teléfonos o correos trata datos personales, así que el RGPD entra en juego. No somos asesores legales: quien lleve la protección de datos de tu empresa decide las bases de tratamiento y los contratos con proveedores, y nosotros adaptamos el flujo a esa decisión.',
                    ],
                    'lista' => [
                        'Solo circulan los campos que el proceso necesita.',
                        'Se indica en qué servidores y servicios pasa cada dato.',
                        'Los registros de ejecución pueden borrarse de forma periódica.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué es n8n?', 'r' => 'Es una herramienta que enlaza aplicaciones mediante flujos visuales. Admite alojamiento propio y permite exportar cada flujo.'],
                ['p' => '¿Qué procesos de mi empresa se pueden automatizar?', 'r' => 'Los que se repiten y siguen reglas claras: registrar contactos, avisar al equipo, preparar informes, sincronizar programas o generar documentos. En la primera conversación revisamos cuál compensa más.'],
                ['p' => '¿Usáis inteligencia artificial en todos los flujos?', 'r' => 'No. Solo la incluimos cuando hay texto libre que interpretar o resumir. Para todo lo que exige exactitud, una regla fija resulta más barata y más fiable.'],
                ['p' => '¿El chatbot de WhatsApp sustituye a mi equipo de atención?', 'r' => 'No es esa la idea. Resuelve preguntas previsibles y recoge datos; cuando el cliente lo pide o el caso se complica, pasa la conversación a una persona.'],
                ['p' => '¿Cómo trabajáis desde México con una empresa española?', 'r' => 'Todo en remoto: reuniones por videollamada en una franja acordada y seguimiento por escrito. Los flujos se construyen en tus cuentas y quedan documentados.'],
                ['p' => '¿Cuánto cuesta automatizar un proceso?', 'r' => 'Depende de cuántas aplicaciones intervienen y de la complejidad de las reglas. Preparamos el presupuesto cuando conocemos el proceso concreto.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué tarea repite tu equipo cada semana?',
                'texto' => 'Descríbenos el proceso con tus palabras y qué programas intervienen. Te diremos si tiene sentido automatizarlo y por dónde empezaríamos.',
            ],
        ];
    }
}
