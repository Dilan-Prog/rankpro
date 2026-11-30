<?php

namespace App\Support\Argentina;

/**
 * Página /es-ar/automatizacion-de-procesos (español de Argentina). La registra App\Support\PaisArgentina::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: en Argentina «n8n» se busca muchísimo más que
 * «automatización de procesos», y «chatbot whatsapp» tiene volumen propio,
 * así que n8n va en el h1 y el chatbot tiene sección y FAQ. Se explica por qué
 * n8n frente a Zapier o Make sin vender la herramienta por encima del problema.
 * Se usa «planilla» (no «hoja de cálculo») y «turnos», que es como se dice allí.
 * Voseo en todo («usás», «contanos»): el tuteo suena extranjero en Argentina.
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
            'meta_title' => 'Automatización de Procesos con n8n, Argentina | RankPro',
            'meta_description' => 'Automatización de procesos para empresas de Argentina: flujos con n8n, chatbot de WhatsApp e IA que conectan tus sistemas. Equipo en México.',
            'h1' => '*Automatización de procesos* con n8n para empresas de Argentina',
            'intro' => 'Conectamos las herramientas que tu empresa ya usa para que los datos viajen solos: formularios, planillas, CRM, correo y WhatsApp. Armamos los flujos con n8n y los chatbots de WhatsApp desde nuestro equipo en México, que trabaja en remoto con negocios argentinos.',
            'cta' => 'Pedir presupuesto de automatización',
            'mensaje' => 'Hola RankPro, les escribo desde Argentina. Quiero automatizar procesos de mi empresa y me gustaría un presupuesto.',
            'guias' => [
                'que-es-la-automatizacion-de-procesos' => 'Automatizar procesos: conceptos básicos',
                'n8n-que-es' => 'n8n para empresas: qué es y qué permite',
                'chatbot-whatsapp-business' => 'Cómo armar un chatbot de WhatsApp',
                'automatizacion-de-marketing' => 'Primeros pasos en automatización de marketing',
            ],
            'secciones' => [
                [
                    'id' => 'sintomas',
                    'titulo' => 'Señales de que *conviene automatizar*',
                    'texto' => [
                        'La automatización de procesos no arranca con una herramienta, sino con una tarea que se repite y que nadie disfruta. Si alguna de estas situaciones te resulta conocida, hay margen para mejorar:',
                    ],
                    'lista' => [
                        'Alguien pasa a mano los datos de cada formulario a una planilla o al CRM.',
                        'Las consultas que entran de noche o el fin de semana esperan hasta el lunes.',
                        'El informe semanal se arma pegando números de varios sistemas.',
                        'Los vendedores se enteran tarde de que entró un cliente nuevo.',
                        'Tu equipo contesta las mismas preguntas por WhatsApp una y otra vez.',
                    ],
                ],
                [
                    'id' => 'n8n',
                    'titulo' => '¿Por qué trabajamos con *n8n*?',
                    'texto' => [
                        'n8n es una plataforma para conectar aplicaciones mediante flujos visuales: cuando ocurre algo en un sistema, se dispara una serie de pasos en otros. Se puede instalar en un servidor propio, lo que significa que tus datos no tienen que pasar por terceros y que no pagás por cada ejecución.',
                        'Frente a Zapier o Make, n8n admite lógica más compleja, código cuando hace falta y control total sobre dónde corre. Si tu caso es simple y ya usás otra de esas plataformas, te lo decimos y lo resolvemos ahí mismo.',
                    ],
                ],
                [
                    'id' => 'ejemplos',
                    'titulo' => 'Flujos que *armamos* seguido',
                    'tarjetas' => [
                        ['t' => 'Chatbot de WhatsApp', 'd' => 'Responde dudas frecuentes, toma los datos del cliente y deriva a una persona cuando la consulta lo pide.'],
                        ['t' => 'Contactos directo al CRM', 'd' => 'Cada formulario o mensaje entra al CRM con su origen y avisa al vendedor que corresponde.'],
                        ['t' => 'Seguimiento automático', 'd' => 'Recordatorios por correo o WhatsApp para presupuestos sin respuesta o turnos por confirmar.'],
                        ['t' => 'Informes sin copiar y pegar', 'd' => 'Ventas, anuncios y Analytics reunidos en un tablero que se actualiza solo.'],
                        ['t' => 'IA para clasificar', 'd' => 'Modelos de lenguaje que leen correos o mensajes, los etiquetan y resumen lo importante.'],
                        ['t' => 'Cuando hace falta un sistema propio', 'd' => 'Si el proceso no entra en ninguna herramienta existente, desarrollamos el software a medida y lo conectamos con tus flujos.', 'ir' => 'desarrollo-de-software-a-medida', 'enlace' => 'Ver software a medida'],
                    ],
                ],
                [
                    'id' => 'chatbot',
                    'titulo' => 'Un *chatbot de WhatsApp* que no espanta clientes',
                    'texto' => [
                        'Un chatbot de WhatsApp mal hecho es peor que no tener ninguno: menús eternos, respuestas que no vienen al caso y ninguna forma de hablar con una persona. Diseñamos el bot a partir de las preguntas reales que recibe tu negocio y siempre dejamos una salida hacia tu equipo.',
                        'Trabajamos con la API oficial de WhatsApp Business, así que el número queda a nombre de tu empresa y cumple las reglas de Meta. Podemos sumarle IA para entender preguntas escritas de cualquier manera, con límites claros sobre lo que el bot puede contestar.',
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Cómo encaramos un *proyecto*',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Mapeo del proceso', 'd' => 'Anotamos paso por paso cómo se hace hoy la tarea, quién interviene y dónde se traba.'],
                        ['t' => 'Diseño del flujo', 'd' => 'Proponemos qué se automatiza, qué queda en manos de una persona y qué sistemas se conectan.'],
                        ['t' => 'Construcción y pruebas', 'd' => 'Armamos el flujo en n8n y lo probamos con datos reales antes de soltarlo.'],
                        ['t' => 'Puesta en marcha', 'd' => 'Lo activamos, lo monitoreamos y te dejamos documentación para entender qué hace cada paso.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Automatizaciones hechas desde *México*',
                    'texto' => [
                        'Todo el trabajo es remoto: con accesos a tus herramientas, videollamadas para entender el proceso y un documento donde queda cada flujo explicado. No hace falta ir a tu empresa para conectar sistemas.',
                        'Buenos Aires está tres horas por delante del centro de México, así que las sesiones de relevamiento las agendamos en nuestra mañana. Cada flujo tiene alertas: si algo falla fuera de horario, queda avisado y lo revisamos al comenzar la jornada.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Errores al *automatizar*',
                    'errores' => [
                        'Automatizar un proceso desordenado y multiplicar el desorden.',
                        'Depender de un flujo que nadie en la empresa sabe qué hace.',
                        'Un bot que no deja hablar con una persona.',
                        'Conectar todo a una cuenta personal que después nadie puede recuperar.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué es n8n y por qué lo usan?', 'r' => 'Es una herramienta para conectar aplicaciones con flujos automáticos. La elegimos porque se puede alojar en tu propio servidor y no cobra por ejecución.'],
                ['p' => '¿Hace falta saber programar para usar las automatizaciones?', 'r' => 'No. Los flujos corren solos. Te dejamos documentación y, si querés, capacitamos a alguien del equipo para hacer cambios simples.'],
                ['p' => '¿El chatbot de WhatsApp funciona con mi número actual?', 'r' => 'En general sí, aunque pasar a la API oficial tiene requisitos de Meta. Revisamos tu caso antes de prometer nada.'],
                ['p' => '¿Qué sistemas pueden conectar?', 'r' => 'Casi cualquiera que tenga API: CRM, planillas de Google, correo, tiendas online, sistemas de gestión y formularios web. Si algo no tiene API, buscamos otra vía o te lo decimos.'],
                ['p' => '¿Cuánto cuesta automatizar un proceso?', 'r' => 'Depende de cuántos pasos y sistemas involucra. Después de mapear el proceso te pasamos un presupuesto cerrado.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué tarea te gustaría no volver a hacer a mano?',
                'texto' => 'Contanos cómo se hace hoy, paso por paso, aunque sea en un audio. Te respondemos con una idea de cómo automatizarla.',
            ],
        ];
    }
}
