<?php

namespace App\Support\Chile;

/**
 * Página /es-cl/automatizacion-de-procesos (español de Chile). La registra App\Support\PaisChile::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: en Chile «n8n» se busca mucho más que «automatización
 * de procesos», así que va en el h1, en el título SEO y en una sección que
 * explica qué es y por qué lo usamos (incluso cuándo no conviene migrar).
 * «Chatbot whatsapp» tiene sección y FAQ propias porque es la automatización
 * que más se entiende a primera vista. Se menciona el tratamiento de datos
 * personales porque los flujos mueven datos de clientes.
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
            'meta_title' => 'Automatización de procesos con n8n en Chile | RankPro',
            'meta_description' => 'Automatización de procesos con n8n, chatbot de WhatsApp e integraciones para empresas de Chile. Menos tareas manuales y datos en orden. Equipo en México.',
            'h1' => 'Automatización de procesos con *n8n* para Chile',
            'intro' => 'Conectamos las herramientas que ya usa tu empresa para que los datos se muevan solos: formularios, correo, planillas, CRM y WhatsApp. Trabajamos con n8n desde México, en remoto, y dejamos cada flujo documentado para tu equipo.',
            'cta' => 'Cotizar automatización',
            'mensaje' => 'Hola RankPro, les escribo desde Chile y quiero automatizar algunos procesos de mi empresa.',
            'guias' => [
                'que-es-la-automatizacion-de-procesos' => 'Qué es automatizar procesos y por dónde partir',
                'n8n-que-es' => 'n8n para empresas: usos y primeros flujos',
                'chatbot-whatsapp-business' => 'Cómo armar un chatbot de WhatsApp Business',
                'automatizacion-de-marketing' => 'Automatización de marketing para pymes',
            ],
            'secciones' => [
                [
                    'id' => 'senales',
                    'titulo' => 'Tareas que tu equipo no debería hacer *a mano*',
                    'texto' => [
                        'En muchas pymes chilenas la jornada se va en copiar datos: el contacto que llegó por el formulario pasa al correo, del correo a una planilla y de la planilla al CRM. Cada traspaso toma minutos, se olvida cuando hay mucho trabajo y deja errores que después cuesta encontrar.',
                        'La automatización de procesos consiste en que esos pasos ocurran solos, en el orden correcto y con registro de todo. No reemplaza a tu equipo: le quita el trabajo mecánico para que se dedique a vender, atender y resolver.',
                    ],
                    'lista' => [
                        'Un cliente escribe y nadie le responde hasta el día siguiente.',
                        'El informe de la semana se arma juntando datos de tres sistemas.',
                        'Las cotizaciones se preparan copiando la anterior y cambiando datos.',
                        'Nadie sabe con certeza de qué campaña vino cada venta.',
                    ],
                ],
                [
                    'id' => 'n8n',
                    'titulo' => 'Por qué trabajamos con *n8n*',
                    'texto' => [
                        'n8n es una plataforma de automatización que conecta cientos de aplicaciones mediante flujos visuales. A diferencia de otras herramientas, se puede instalar en un servidor propio: tus datos no pasan por terceros y no pagas por cada ejecución, algo que pesa cuando los flujos crecen.',
                        'También permite escribir código cuando una integración lo necesita y sumar modelos de inteligencia artificial para clasificar mensajes, resumir documentos o extraer datos de un PDF. Si tu empresa ya usa Zapier o Make y le funciona bien, te lo diremos; no migramos por migrar.',
                    ],
                ],
                [
                    'id' => 'casos-uso',
                    'titulo' => 'Qué podemos *automatizar* en tu empresa',
                    'tarjetas' => [
                        ['t' => 'Captación de contactos', 'd' => 'Cada formulario, mensaje o anuncio crea el registro en tu CRM, avisa al vendedor que corresponde y guarda el origen de la campaña.'],
                        ['t' => 'Chatbot de WhatsApp', 'd' => 'Un asistente que responde preguntas frecuentes, toma datos, agenda y entrega la conversación a una persona cuando hace falta.'],
                        ['t' => 'Documentos y cotizaciones', 'd' => 'Generación automática de cotizaciones, contratos o informes en PDF a partir de los datos que ya tienes.'],
                        ['t' => 'Indicadores al día', 'd' => 'Ventas, campañas y atención resumidas en una planilla o un tablero que se actualiza solo.'],
                        ['t' => 'Seguimiento de clientes', 'd' => 'Recordatorios, encuestas posteriores a la venta y avisos cuando un cliente lleva tiempo sin comprar.'],
                        ['t' => 'Conexión entre sistemas', 'd' => 'Integramos tu tienda online, el ERP, el correo y las planillas para que los datos coincidan en todos lados.'],
                        ['t' => 'Cuando un flujo no alcanza', 'd' => 'Si el proceso necesita sus propias pantallas, permisos y base de datos, lo resolvemos con un sistema desarrollado para tu empresa.', 'ir' => 'desarrollo-de-software-a-medida', 'enlace' => 'Ver software a medida'],
                    ],
                ],
                [
                    'id' => 'chatbot',
                    'titulo' => 'Un chatbot de WhatsApp que no *frustra* a tus clientes',
                    'texto' => [
                        'Muchas consultas comerciales en Chile llegan por WhatsApp. Un chatbot bien hecho responde lo repetitivo al instante, a cualquier hora, y pide los datos necesarios antes de pasar la conversación a tu equipo. Uno mal hecho encierra al cliente en menús sin salida.',
                        'Lo construimos sobre la API oficial de WhatsApp Business, con opciones claras, la posibilidad de hablar con una persona en cualquier momento y registro de cada conversación en tu CRM o en una planilla.',
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Cómo armamos cada *flujo*',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Mapear el proceso', 'd' => 'Conversamos con quienes hacen la tarea y dibujamos cada paso, cada herramienta y cada excepción tal como ocurre hoy.'],
                        ['t' => 'Elegir qué automatizar', 'd' => 'Priorizamos los pasos que consumen más tiempo o generan más errores. No todo conviene automatizar, y te lo decimos.'],
                        ['t' => 'Construir y probar', 'd' => 'Armamos el flujo en n8n, lo probamos con casos reales y añadimos alertas para saber de inmediato si algo falla.'],
                        ['t' => 'Documentar y entregar', 'd' => 'Dejamos una explicación de cada flujo, capacitamos a tu equipo y acordamos cómo será el soporte.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Automatización hecha desde *México*, en tu horario',
                    'texto' => [
                        'Todo el trabajo se hace a distancia, con accesos que tú controlas y puedes revocar. Las reuniones se agendan en la franja que comparten ambos horarios laborales, que es amplia, y los flujos quedan instalados en una cuenta o un servidor de tu empresa.',
                        'Si el flujo maneja datos personales de tus clientes, definimos contigo qué se guarda, dónde y por cuánto tiempo, y evitamos copiar información que no se necesita.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Errores comunes al *automatizar*',
                    'errores' => [
                        'Automatizar un proceso desordenado sin revisarlo antes.',
                        'Armar flujos que solo entiende quien los creó.',
                        'No tener alertas cuando una integración deja de funcionar.',
                        'Poner un chatbot sin opción de hablar con una persona.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué es n8n y por qué lo recomiendan?', 'r' => 'Es una herramienta para conectar aplicaciones y automatizar tareas con flujos visuales. La recomendamos porque se puede alojar en un servidor propio, admite código cuando hace falta y en esa modalidad no cobra por ejecución.'],
                ['p' => '¿Necesito saber programar para usar los flujos?', 'r' => 'No. Los flujos funcionan solos y te dejamos documentación clara. Si quieres hacer cambios simples, te enseñamos a hacerlos en el editor visual de n8n.'],
                ['p' => '¿El chatbot de WhatsApp puede usar mi número actual?', 'r' => 'Puede, siempre que ese número pase a la API de WhatsApp Business. Te explicamos qué implica el cambio antes de hacerlo, porque afecta cómo usas la aplicación en el celular.'],
                ['p' => '¿Qué pasa si un flujo falla?', 'r' => 'Cada flujo tiene alertas que nos avisan a nosotros y a tu equipo. Revisamos la causa, corregimos y dejamos registro de lo ocurrido.'],
                ['p' => '¿Pueden conectar mi tienda online o mi sistema de gestión?', 'r' => 'En la mayoría de los casos sí, si el sistema tiene API o permite exportar datos. Lo revisamos antes de cotizar para no prometer una integración que no se puede hacer.'],
                ['p' => '¿Cómo se cotiza un proyecto de automatización?', 'r' => 'Según la cantidad de flujos, las herramientas que hay que conectar y si incluye chatbot o inteligencia artificial. Partimos por el proceso que más tiempo consume.'],
            ],
            'cierre' => [
                'titulo' => 'Elijamos el primer proceso que vas a dejar de hacer a mano',
                'texto' => 'Cuéntanos qué tarea le quita más horas a tu equipo cada semana. Te proponemos cómo automatizarla y qué herramientas conectar.',
            ],
        ];
    }
}
