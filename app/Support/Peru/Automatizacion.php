<?php

namespace App\Support\Peru;

/**
 * Página /es-pe/automatizacion-de-procesos (español de Perú). La registra App\Support\PaisPeru::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: en Perú «n8n» se busca muchísimo más que
 * «automatización de procesos», así que n8n va en el título y tiene una
 * sección que explica qué es para quien llega sin conocerlo. WhatsApp es el
 * canal donde se vende en el Perú, por eso el «chatbot whatsapp» tiene bloque
 * propio y con la regla de pasar a una persona cuando hace falta. La IA se
 * presenta con sus límites. La Ley 29733 se menciona sin asesorar: la
 * decisión jurídica es del cliente. Sin precios, plazos ni clientes: no hay
 * datos confirmados para Perú.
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
            'meta_title' => 'Automatización de Procesos con n8n en Perú | RankPro',
            'meta_description' => 'Automatización de procesos con n8n para empresas del Perú: chatbot de WhatsApp, pedidos y contactos al CRM e informes automáticos. Equipo remoto en México.',
            'h1' => 'Automatización de procesos con *n8n* para empresas del Perú',
            'intro' => 'Cuando tu equipo pasa horas pasando pedidos de WhatsApp a una hoja de cálculo, avisando a mano al vendedor o armando el mismo reporte cada lunes, hay trabajo que puede hacerse solo. Montamos flujos con n8n que unen las herramientas que ya usas, chatbots de WhatsApp que atienden lo básico e IA solo donde aporta. Lo hacemos en remoto desde México para negocios peruanos.',
            'cta' => 'Cotizar una automatización',
            'mensaje' => 'Hola RankPro, les escribo desde Perú. Me interesa automatizar un proceso o tener un chatbot de WhatsApp, ¿cómo trabajan?',
            // Slugs publicados en producción (los de la página mexicana); el
            // controlador descarta los que no existan.
            'guias' => [
                'que-es-la-automatizacion-de-procesos' => 'Qué es automatizar un proceso, sin tecnicismos',
                'n8n-que-es' => 'n8n para empresas: usos y ventajas',
                'chatbot-whatsapp-business' => 'Cómo armar un chatbot de WhatsApp Business',
                'automatizacion-de-marketing' => 'Primeros pasos en automatización de marketing',
            ],
            'secciones' => [
                [
                    'id' => 'que-es-n8n',
                    'titulo' => 'Qué es *n8n* y por qué lo usamos',
                    'texto' => [
                        'n8n es una herramienta para conectar aplicaciones y automatizar tareas mediante flujos visuales: «cuando entra un pedido por la web, créalo en el CRM, avisa al vendedor y guarda el comprobante en Drive». Tiene conectores para cientos de servicios y, cuando falta alguno, se puede llamar a cualquier sistema que tenga API.',
                        'Lo elegimos porque puede instalarse en un servidor propio de tu empresa, de modo que los datos de tus clientes no pasan por plataformas de terceros, y porque no cobra por cada tarea ejecutada como otras herramientas. Además, los flujos quedan a la vista: cualquier persona técnica puede abrirlos y entender qué hace cada paso.',
                    ],
                ],
                [
                    'id' => 'chatbot-whatsapp',
                    'titulo' => 'Chatbot de *WhatsApp* que vende, no que estorba',
                    'texto' => [
                        'En el Perú, buena parte de las ventas empieza con un «hola, ¿precio?» por WhatsApp. Un chatbot bien hecho responde al instante las preguntas de siempre (horarios, delivery, medios de pago, stock), pide los datos necesarios y deja la conversación lista para que una persona cierre la venta.',
                        'La regla que seguimos: el cliente siempre puede pasar a hablar con alguien de tu equipo. Un bot que no entiende y no deja salir hace perder ventas. Trabajamos con la API oficial de WhatsApp Business, y cada conversación puede registrarse en tu CRM con su origen.',
                    ],
                ],
                [
                    'id' => 'flujos',
                    'titulo' => 'Procesos que solemos *automatizar*',
                    'tarjetas' => [
                        ['t' => 'Contactos al CRM', 'd' => 'Los formularios de la web, de Facebook o de Google Ads se validan, se etiquetan por origen y entran al CRM sin que nadie los digite.'],
                        ['t' => 'Aviso al vendedor', 'd' => 'Quien debe atender recibe en su celular el nombre, lo que pidió el cliente y desde dónde escribió.'],
                        ['t' => 'Pedidos y stock', 'd' => 'Una venta en la tienda online descuenta inventario, avisa a almacén y envía al cliente la confirmación.'],
                        ['t' => 'Reportes solos', 'd' => 'Ventas, anuncios y atención se juntan desde varias fuentes y llegan a gerencia por correo con el mismo formato.'],
                    ],
                ],
                [
                    'id' => 'ia',
                    'titulo' => 'Inteligencia artificial, con los pies en la tierra',
                    'texto' => [
                        'La IA sirve para tareas concretas: clasificar mensajes por tema, resumir conversaciones largas, extraer datos de un PDF o proponer una respuesta que una persona revisa. No la usamos para inventar precios ni para decidir por tu equipo, y siempre te mostramos dónde interviene dentro del flujo.',
                    ],
                ],
                [
                    'id' => 'metodo',
                    'titulo' => 'Cómo trabajamos una *automatización*',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Mapa del proceso', 'd' => 'Anotamos contigo cada paso tal como se hace hoy, quién lo hace y dónde se traba.'],
                        ['t' => 'Diseño del flujo', 'd' => 'Proponemos qué se automatiza, qué sigue en manos de tu equipo y qué pasa si algo falla.'],
                        ['t' => 'Construcción y pruebas', 'd' => 'Montamos el flujo en n8n y lo probamos con casos reales antes de activarlo.'],
                        ['t' => 'Entrega y soporte', 'd' => 'Documentamos cómo funciona, capacitamos a tu equipo y vigilamos los primeros envíos.'],
                    ],
                ],
                [
                    'id' => 'datos',
                    'titulo' => 'Datos personales y seguridad',
                    'texto' => [
                        'Automatizar implica mover datos de clientes entre sistemas. En el Perú, la Ley 29733 de Protección de Datos Personales regula cómo se recogen y se tratan, y la decisión sobre cómo cumplirla corresponde a tu empresa y a tu asesor legal. Lo que hacemos nosotros es ayudarte técnicamente: accesos con permisos mínimos, credenciales guardadas de forma segura, registros de cada ejecución y servidores a nombre de tu empresa.',
                    ],
                ],
                [
                    'id' => 'antes',
                    'titulo' => 'Antes de automatizar, revisa esto',
                    'errores' => [
                        'Automatizar un proceso desordenado: solo hará el desorden más rápido.',
                        'Poner un chatbot sin salida hacia una persona.',
                        'Depender de un flujo que nadie de tu equipo sabe revisar.',
                        'Conectar herramientas con la cuenta personal de un empleado.',
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Desde *México*, con horario compatible',
                    'texto' => [
                        'No contamos con oficina en el Perú y no hace falta: el levantamiento del proceso se hace por videollamada compartiendo pantalla, y los flujos se revisan juntos en línea. Como Lima va una hora por delante del centro de México, si algo falla en la mañana lo atendemos dentro de tu jornada.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué necesito para usar n8n en mi empresa?', 'r' => 'Un servidor propio o la versión en la nube de n8n, y acceso a las herramientas que quieres conectar. Te ayudamos a elegir la opción y la dejamos instalada a nombre de tu empresa.'],
                ['p' => '¿El chatbot de WhatsApp reemplaza a mis vendedores?', 'r' => 'No. Atiende las preguntas repetidas y ordena los datos del cliente, pero las ventas las cierra tu equipo. Lo que cambia es que llegan a cada conversación con el contexto listo.'],
                ['p' => '¿Puedo seguir usando mi número de WhatsApp actual?', 'r' => 'En muchos casos sí, migrándolo a la API de WhatsApp Business. Hay condiciones que revisamos contigo antes, porque el número pasa a funcionar de otra manera.'],
                ['p' => '¿Qué pasa si un flujo deja de funcionar?', 'r' => 'Cada flujo tiene alertas de error. Si algo falla, el sistema avisa y se puede retomar sin perder datos. Durante el soporte acordado lo revisamos nosotros.'],
                ['p' => '¿Ustedes trabajan con mi CRM o mi sistema actual?', 'r' => 'Casi siempre. Si tu herramienta tiene API o permite exportar e importar datos, n8n puede conectarse. Lo confirmamos en la primera conversación.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué tarea repetitiva te gustaría dejar de hacer?',
                'texto' => 'Cuéntanos qué proceso te quita más tiempo y qué herramientas usas hoy. Te diremos si vale la pena automatizarlo y cómo lo resolveríamos.',
            ],
        ];
    }
}
