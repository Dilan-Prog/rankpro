<?php

namespace App\Support\Ecuador;

/**
 * Página /es-ec/agencia-seo (español de Ecuador). La registra App\Support\PaisEcuador::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: según Semrush, «agencia seo» en Ecuador tiene mucho
 * volumen y poca dificultad, así que es la página más trabajada del país. Cubre
 * los términos vecinos («posicionamiento web», «posicionamiento en Google»,
 * «consultor seo», «auditoría seo», «seo local», «empresa de seo») y tiene una
 * sección que explica por qué en Ecuador el SEO bien hecho todavía destaca, sin
 * prometer posiciones ni plazos. El SEO local se ancla en Quito, Guayaquil y
 * Cuenca porque ahí está la mayoría de las búsquedas con intención local.
 */
class Seo
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'agencia-seo',
            'equivale' => '/servicios/seo-organico',
            'nombre' => 'Agencia SEO',
            'actualizado' => '2026-11-30',
            'ilustracion' => 'seo',
            'servicio' => 'Posicionamiento SEO',
            'meta_title' => 'Agencia SEO en Ecuador: posicionamiento web | RankPro',
            'meta_description' => 'Agencia SEO para empresas de Ecuador: auditoría, posicionamiento en Google, SEO local en Quito, Guayaquil y Cuenca, y contenidos medidos. Equipo en México.',
            'h1' => '*Agencia SEO* para posicionar tu empresa en Ecuador',
            'intro' => 'Hacemos posicionamiento web para que tu negocio aparezca en Google cuando alguien en Ecuador busca lo que ofreces, ya sea en Quito, Guayaquil, Cuenca o cualquier otra ciudad. El equipo está en México, trabaja contigo en remoto y basa cada decisión en búsquedas reales del mercado ecuatoriano.',
            'cta' => 'Quiero mi propuesta SEO',
            'mensaje' => 'Hola RankPro, les escribo desde Ecuador. Quisiera una propuesta de posicionamiento SEO para mi negocio.',
            // Slugs publicados en producción (los de /servicios/seo-organico); el
            // controlador descarta los que no existan.
            'guias' => [
                'que-es-seo' => 'SEO para empresas: en qué consiste y qué resuelve',
                'como-hacer-posicionamiento-seo' => 'Posicionamiento SEO en orden, de la auditoría al contenido',
                'consultor-seo' => 'Consultor SEO: qué esperar de una asesoría',
                'seo-local' => 'Cómo aparecer en el mapa de Google en tu ciudad',
                'herramientas-seo' => 'Herramientas para medir el SEO de un sitio',
                'cuanto-cuesta-el-posicionamiento-seo' => 'Qué hace variar la inversión en SEO',
            ],
            'secciones' => [
                [
                    'id' => 'oportunidad',
                    'titulo' => 'En Ecuador el SEO bien hecho todavía *se nota*',
                    'texto' => [
                        'En buena parte de los sectores ecuatorianos, la competencia en Google es menos intensa que en países donde las empresas llevan muchos años invirtiendo en posicionamiento. Abundan sitios sin títulos pensados para buscar, con todos los servicios amontonados en una sola página o con fichas de Google a medio llenar.',
                        'Esa situación es una oportunidad para quien decide trabajar en serio. Cuando tu web responde con claridad a lo que la gente escribe, carga bien en el celular y tiene una estructura ordenada, tiene más posibilidades de subir que en un mercado saturado. No es magia ni hay atajos: es que hay menos sitios haciendo bien la tarea.',
                        'Lo que no hacemos es prometerte un puesto concreto. Google decide, la competencia reacciona y cada sector tiene su propio ritmo. Lo que sí podemos mostrarte, desde el diagnóstico, es qué búsquedas tienen demanda en tu rubro y qué tan disputadas están.',
                    ],
                ],
                [
                    'id' => 'que-hacemos',
                    'titulo' => 'Qué hace nuestra *agencia SEO* por tu sitio',
                    'tarjetas' => [
                        ['t' => 'Auditoría SEO', 'd' => 'Revisamos indexación, errores de rastreo, páginas duplicadas, velocidad y enlaces internos, y ordenamos lo encontrado según su impacto.'],
                        ['t' => 'Mapa de palabras clave', 'd' => 'Agrupamos las búsquedas por intención (informarse, comparar, contratar) y asignamos cada grupo a una sola URL de tu sitio.'],
                        ['t' => 'Páginas de servicio', 'd' => 'Redactamos o reescribimos cada página para que explique qué vendes, para quién es y qué dudas resuelve antes del primer contacto.'],
                        ['t' => 'Artículos con propósito', 'd' => 'Publicamos contenido que responde preguntas frecuentes de tus clientes y lleva al servicio correspondiente.'],
                        ['t' => 'Autoridad del dominio', 'd' => 'Buscamos menciones en cámaras, asociaciones, medios del sector y socios reales. Nunca compramos paquetes de enlaces.'],
                        ['t' => 'Seguimiento con datos', 'd' => 'Usamos Search Console y Analytics para ver impresiones, clics y consultas que llegan desde Google, no solo posiciones.'],
                    ],
                ],
                [
                    'id' => 'local',
                    'titulo' => 'SEO local en *Quito, Guayaquil y Cuenca*',
                    'texto' => [
                        'Cuando alguien escribe «dentista cerca de mí» o «ferretería en Guayaquil», Google muestra primero un mapa con tres negocios. Para entrar ahí, lo decisivo es el Perfil de Empresa en Google: la categoría principal correcta, los servicios descritos con las palabras que usa la gente, horarios al día, fotos del local y reseñas de clientes reales respondidas con educación.',
                        'También cuidamos que el nombre, la dirección y el teléfono coincidan en tu web, en tus redes y en los directorios donde apareces. Las diferencias pequeñas, como un número viejo o una dirección escrita de dos formas, restan confianza al buscador.',
                        'Si tienes sucursales en varias ciudades, por ejemplo una en Quito y otra en Cuenca, armamos una página por sede solo cuando cada una tiene algo propio: su equipo, sus servicios, su forma de llegar. Copiar el mismo texto cambiando la ciudad no funciona y puede perjudicar al sitio completo.',
                    ],
                ],
                [
                    'id' => 'pasos',
                    'titulo' => 'Cómo avanzamos con tu posicionamiento',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Diagnóstico inicial', 'd' => 'Con acceso de lectura a tus herramientas revisamos el sitio, la ficha de Google y a los competidores que aparecen por encima de ti.'],
                        ['t' => 'Prioridades por escrito', 'd' => 'Recibes una lista corta: qué atacamos primero, qué queda para después y por qué. Nada de informes de cien páginas.'],
                        ['t' => 'Ejecución en la web', 'd' => 'Aplicamos los cambios técnicos y publicamos el contenido aprobado. Si otro proveedor maneja tu sitio, le dejamos instrucciones exactas.'],
                        ['t' => 'Revisión y ajuste', 'd' => 'Comparamos cada cambio con su efecto en Search Console y corregimos el rumbo antes de seguir produciendo.'],
                    ],
                ],
                [
                    'id' => 'consultoria',
                    'titulo' => 'Agencia, consultor SEO o equipo propio',
                    'texto' => [
                        'Hay empresas que solo necesitan un consultor SEO: alguien externo que diagnostique, explique y deje un plan para que su equipo lo ejecute. Funciona bien cuando ya tienes programador o redactor y te falta el criterio para ordenar el trabajo.',
                        'Otras prefieren que una empresa de SEO se encargue de todo, desde la parte técnica hasta los textos y las menciones. Con nosotros puedes arrancar con la auditoría y decidir después si sigues con la gestión completa. En ambos casos, quien te asesora es quien hace el trabajo.',
                    ],
                ],
                [
                    'id' => 'mexico',
                    'titulo' => 'Desde México, pensando en el *buscador ecuatoriano*',
                    'texto' => [
                        'Hablamos el mismo idioma, pero no buscamos igual. En Ecuador se escribe «cotización», «tienda en línea» o «local comercial» con matices que no siempre coinciden con México, y un texto adaptado sin cuidado pierde esas búsquedas.',
                        'Por eso los estudios de palabras clave se hacen con datos de Ecuador, y una persona de tu empresa revisa los textos antes de publicarlos para confirmar que suenan como hablan tus clientes.',
                    ],
                    'lista' => [
                        'Acceso a Search Console, Analytics y al Perfil de Empresa en Google, si ya existen.',
                        'Un contacto en tu empresa que conozca el negocio y apruebe el contenido.',
                        'Permiso para editar el sitio o los datos de quien lo administra.',
                    ],
                ],
                [
                    'id' => 'alertas',
                    'titulo' => 'Señales de un mal *servicio SEO*',
                    'errores' => [
                        'Te aseguran el primer lugar antes de mirar tu web.',
                        'Te reportan posiciones de términos que nadie busca en Ecuador.',
                        'Consiguen enlaces sin decirte de qué sitios vienen.',
                        'Crean decenas de páginas casi iguales para cada ciudad o barrio.',
                        'Se quedan con el acceso a tus cuentas cuando termina el contrato.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué es el posicionamiento web y en qué se diferencia de la publicidad?', 'r' => 'El posicionamiento web, o SEO, busca que tu sitio aparezca en los resultados orgánicos de Google sin pagar por cada clic. La publicidad compra ese espacio mientras dure la inversión; el SEO construye visibilidad que se mantiene con trabajo continuo.'],
                ['p' => '¿Por qué contratar una agencia SEO en Ecuador si la competencia es baja?', 'r' => 'Justamente porque hay espacio para destacar. Que pocos competidores trabajen bien su sitio no quiere decir que Google te elija solo: hay que ordenar la web, responder a las búsquedas correctas y ganar confianza frente a otros sitios.'],
                ['p' => '¿Ustedes hacen solo la auditoría SEO?', 'r' => 'Sí. Podemos entregarte el diagnóstico con un plan priorizado para que lo aplique tu equipo o tu proveedor web. Si luego quieres que sigamos con la ejecución, lo acordamos aparte.'],
                ['p' => '¿Cómo funciona el SEO local para un negocio en Guayaquil o Quito?', 'r' => 'Se trabaja sobre todo el Perfil de Empresa en Google, las reseñas y la coherencia de tus datos en la web. Así aumentan las probabilidades de salir en el mapa cuando alguien busca cerca de tu local.'],
                ['p' => '¿Me garantizan aparecer primero en Google?', 'r' => 'No, y desconfía de quien lo haga. Nadie controla el algoritmo. Lo que te garantizamos es un plan claro, trabajo visible y acceso a los mismos datos que usamos para decidir.'],
                ['p' => '¿Cómo se trabaja con una agencia que está en México?', 'r' => 'En remoto, con videollamadas y seguimiento por escrito. Ecuador va una hora por delante del centro de México, así que coincidimos en casi todo el horario laboral.'],
            ],
            'cierre' => [
                'titulo' => 'Descubre qué búsquedas puede ganar tu negocio',
                'texto' => 'Mándanos la dirección de tu sitio y dinos qué servicio te interesa vender más. Revisamos tu situación y te proponemos por dónde empezar.',
            ],
        ];
    }
}
