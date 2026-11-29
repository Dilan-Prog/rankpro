<?php

namespace App\Support\Colombia;

/**
 * Página /es-co/publicidad-en-google (español de Colombia). La registra App\Support\PaisColombia::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisEspana.
 *
 * Por qué «publicidad en google» y no «agencia sem»: en Colombia casi nadie
 * busca «agencia sem» ni «agencia google ads», y quien busca «google ads» suele
 * querer entrar a la herramienta. El estudio de Semrush recomienda atacar con
 * «publicidad en google» y apoyarse en «agencia de publicidad digital», que en
 * Colombia tiene más volumen que en España. El texto insiste en medir
 * conversiones (formularios, llamadas, WhatsApp) antes de subir la inversión,
 * porque es lo que distingue una gestión seria de «poner anuncios».
 */
class Publicidad
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'publicidad-en-google',
            'equivale' => '/servicios/sem-google-ads',
            'nombre' => 'Publicidad en Google',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'panel',
            'servicio' => 'Publicidad en Google Ads',
            'meta_title' => 'Publicidad en Google para empresas en Colombia | RankPro',
            'meta_description' => 'Publicidad en Google para empresas de Colombia: campañas de búsqueda, Performance Max, remarketing y YouTube, con conversiones bien medidas. Pide tu propuesta.',
            'h1' => '*Publicidad en Google* para empresas de Colombia',
            'intro' => 'Armamos y gestionamos tus campañas de Google Ads para que lleguen solicitudes reales: formularios, llamadas y conversaciones de WhatsApp. Somos una agencia de publicidad digital con el equipo en México y trabajamos en remoto con empresas colombianas, siempre dentro de tu propia cuenta.',
            'cta' => 'Pedir propuesta de pauta',
            'mensaje' => 'Hola RankPro, les escribo desde Colombia y quiero una propuesta de publicidad en Google para mi empresa.',
            'guias' => [
                'que-es-google-ads' => 'Google Ads explicado sin tecnicismos',
                'como-hacer-una-campana-google-ads' => 'Guía para montar tu primera campaña',
                'cuanto-cuesta-google-ads' => 'De qué depende la inversión en Google Ads',
                'ejemplos-de-google-ads' => 'Formatos de anuncio con ejemplos reales',
            ],
            'secciones' => [
                [
                    'id' => 'por-que',
                    'titulo' => 'Pautar en Google con *intención*',
                    'texto' => [
                        'Cuando alguien en Bogotá, Medellín o Barranquilla escribe en Google lo que necesita, ya tiene un problema que resolver. La publicidad en Google te permite aparecer justo en ese momento, con un anuncio que responde a esa búsqueda y lleva a una página pensada para convertir.',
                        'El problema es que la plataforma también facilita gastar sin control. Muchas cuentas que revisamos tienen campañas creadas con la configuración sugerida, anuncios que salen en todo el país aunque la empresa atiende una sola ciudad y conversiones que cuentan cualquier visita como un logro. Así es imposible saber qué está funcionando.',
                        'Nuestro trabajo consiste en ordenar esa pauta: qué búsquedas vale la pena pagar, qué mensaje mostrar a cada público y cómo comprobar que cada peso invertido se traduce en contactos que tu equipo comercial puede atender.',
                    ],
                ],
                [
                    'id' => 'formatos',
                    'titulo' => 'Campañas que elegimos según tu *negocio*',
                    'texto' => ['No usamos todos los formatos en todas las cuentas. Partimos de lo que vendes y de cómo te compran tus clientes:'],
                    'tarjetas' => [
                        ['t' => 'Red de Búsqueda', 'd' => 'La base para la mayoría de empresas de servicios: anuncios de texto que salen cuando alguien busca exactamente lo que ofreces.'],
                        ['t' => 'Performance Max', 'd' => 'Útil para tiendas en línea y negocios con conversiones bien registradas. La activamos cuando el sistema ya tiene datos confiables de los que aprender.'],
                        ['t' => 'Remarketing', 'd' => 'Para volver a mostrar tu oferta a quien visitó tu sitio y no se decidió, algo clave cuando la compra se piensa con calma.'],
                        ['t' => 'YouTube', 'd' => 'Para marcas que necesitan darse a conocer o explicar un producto con video antes de que la gente lo busque por su nombre.'],
                    ],
                ],
                [
                    'id' => 'medicion',
                    'titulo' => 'Primero medir, luego invertir más',
                    'texto' => [
                        'En Colombia buena parte de los clientes prefiere escribir por WhatsApp o llamar en lugar de llenar un formulario. Si la cuenta solo registra formularios, el informe muestra menos resultados de los que realmente hubo y las decisiones se toman a ciegas.',
                        'Antes de proponerte aumentar la inversión configuramos la medición completa: envíos de formularios, clics en el botón de WhatsApp, llamadas desde el anuncio y desde el sitio, y compras si tienes tienda en línea. Cada conversión se prueba a mano para confirmar que se registra una sola vez y en el lugar correcto.',
                        'Con esos datos, las estrategias de puja automáticas de Google Ads trabajan a favor tuyo y no en contra, porque optimizan hacia lo que de verdad le interesa a tu empresa.',
                    ],
                ],
                [
                    'id' => 'como-trabajamos',
                    'titulo' => 'Así arrancamos contigo',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Diagnóstico de la cuenta', 'd' => 'Revisamos tu cuenta actual, o creamos una nueva a tu nombre, y dejamos por escrito lo que encontramos.'],
                        ['t' => 'Medición y objetivos', 'd' => 'Definimos qué cuenta como resultado para tu negocio y dejamos funcionando el registro de formularios, llamadas y WhatsApp.'],
                        ['t' => 'Puesta en marcha', 'd' => 'Lanzamos las campañas acordadas con un tope de gasto diario que tú apruebas antes de activar nada.'],
                        ['t' => 'Optimización continua', 'd' => 'Depuramos términos de búsqueda, probamos anuncios nuevos y contrastamos la calidad de los contactos con tu equipo de ventas.'],
                    ],
                ],
                [
                    'id' => 'transparencia',
                    'titulo' => 'Tu cuenta sigue siendo tuya',
                    'lista' => [
                        'La cuenta de Google Ads queda a nombre de tu empresa y nosotros entramos con acceso de administrador.',
                        'La inversión en pauta la pagas directo a Google con tu medio de pago; nuestra gestión va por separado.',
                        'Ningún cambio grande de presupuesto o de mensaje sale sin tu visto bueno.',
                        'Si un día decides gestionar la pauta por tu lado, conservas el historial, las audiencias y la configuración.',
                    ],
                ],
                [
                    'id' => 'fallas',
                    'titulo' => 'Fallas comunes que vemos en cuentas colombianas',
                    'errores' => [
                        'Mostrar anuncios en todo el país cuando la empresa solo atiende una ciudad o una región.',
                        'No medir los clics en WhatsApp, que suelen ser el canal de contacto principal.',
                        'Activar Performance Max sin conversiones confiables y dejar que el algoritmo adivine.',
                        'Enviar todo el tráfico a la página de inicio en lugar de a una página por servicio.',
                        'Aceptar las recomendaciones automáticas de Google sin revisar a qué presupuesto comprometen.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué diferencia hay entre Google Ads y la publicidad en Google?', 'r' => 'Google Ads es la plataforma donde se crean y administran los anuncios. La publicidad en Google es el resultado: tus anuncios en el buscador, en YouTube, en Gmail o en sitios asociados. Nosotros gestionamos esa plataforma por ti.'],
                ['p' => '¿Ustedes pueden trabajar con una empresa colombiana desde México?', 'r' => 'Sí. Todo el trabajo en Google Ads se hace en línea, así que el lugar donde está el equipo no cambia nada. Nos coordinamos por videollamada, correo y WhatsApp, y los anuncios se escriben en el español que usan tus clientes.'],
                ['p' => '¿Cuánto debo invertir en pauta?', 'r' => 'Depende de la competencia en tu sector, de la zona donde vendes y de cuántos contactos necesitas. Antes de lanzar revisamos el costo por clic estimado de tus búsquedas y te proponemos un punto de partida razonable.'],
                ['p' => '¿Es mejor Performance Max o campañas de búsqueda?', 'r' => 'Para la mayoría de empresas de servicios conviene empezar por búsqueda, porque da más control sobre qué se paga. Performance Max funciona mejor cuando ya hay conversiones bien medidas y, en tiendas en línea, un catálogo ordenado.'],
                ['p' => '¿Pueden revisar una cuenta que ya maneja otra agencia?', 'r' => 'Sí. Con un acceso de lectura analizamos la estructura, la medición y los términos de búsqueda, y te decimos con claridad qué conservaríamos y qué cambiaríamos.'],
            ],
            'cierre' => [
                'titulo' => '¿Tu pauta está trayendo clientes o solo clics?',
                'texto' => 'Escríbenos qué vende tu empresa, en qué ciudades atiendes y si ya tienes campañas activas. Con eso te decimos por dónde conviene empezar.',
            ],
        ];
    }
}
