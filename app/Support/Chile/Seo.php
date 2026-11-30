<?php

namespace App\Support\Chile;

/**
 * Página /es-cl/agencia-seo (español de Chile). La registra App\Support\PaisChile::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: «agencia seo» es la búsqueda principal en Chile, pero
 * «consultor seo» tiene muy poca dificultad, así que recibe sección propia con
 * las modalidades de trabajo y una FAQ. «Posicionamiento seo» aparece en el
 * texto y en las FAQ como sinónimo. El CPC alto indica intención comercial,
 * por eso la página insiste en qué incluye el servicio y cómo se cotiza. El SEO
 * local se ejemplifica con comunas y ciudades chilenas porque así se busca en
 * el mapa.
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
            'meta_title' => 'Agencia SEO y consultor SEO para Chile | RankPro',
            'meta_description' => 'Agencia SEO y consultor SEO para empresas de Chile: auditoría técnica, posicionamiento SEO, contenidos y SEO local. Equipo en México. Pide tu propuesta.',
            'h1' => 'Agencia SEO para *posicionar* tu empresa en Chile',
            'intro' => 'Hacemos posicionamiento SEO para que tu sitio aparezca cuando alguien en Chile busca lo que ofreces. Somos un equipo en México que trabaja en remoto, con investigación de búsquedas hecha sobre lo que se escribe en Google desde Chile.',
            'cta' => 'Cotizar SEO',
            'mensaje' => 'Hola RankPro, les escribo desde Chile y me interesa cotizar el posicionamiento SEO de mi sitio.',
            'guias' => [
                'que-es-seo' => 'El SEO explicado para empresas',
                'como-hacer-posicionamiento-seo' => 'Posicionamiento SEO: el método completo',
                'consultor-seo' => 'Consultor SEO: funciones y cuándo contratar uno',
                'seo-local' => 'SEO local para aparecer en el mapa de tu comuna',
                'herramientas-seo' => 'Herramientas gratuitas y de pago para revisar tu SEO',
                'cuanto-cuesta-el-posicionamiento-seo' => 'Qué hace variar el valor de un proyecto SEO',
            ],
            'secciones' => [
                [
                    'id' => 'punto-de-partida',
                    'titulo' => '¿Por qué Google muestra a tu *competencia*?',
                    'texto' => [
                        'Muchas empresas en Chile tienen un sitio correcto en lo visual y casi sin visitas desde Google. Suele pasar porque las páginas describen la empresa con sus propias palabras y no con las que usan los clientes al buscar, o porque un solo texto intenta cubrir todos los servicios y termina sin responder bien a ninguno.',
                        'Un buen trabajo de posicionamiento SEO parte por medir. Vemos en qué consultas ya apareces, en qué posición, con qué página y cuántos clics recibes. Esa foto inicial indica qué corregir, qué contenido falta y qué páginas compiten entre sí y conviene fusionar.',
                        'Después miramos el mercado: quiénes ocupan hoy los primeros resultados, qué publican y qué tan difícil sería superarlos. A veces la oportunidad está en búsquedas más específicas, con menos volumen pero con gente lista para pedir una cotización.',
                    ],
                ],
                [
                    'id' => 'incluye',
                    'titulo' => 'Lo que hace nuestra *agencia SEO*',
                    'tarjetas' => [
                        ['t' => 'Auditoría técnica', 'd' => 'Revisamos rastreo, indexación, redirecciones, datos estructurados, velocidad en el celular y enlaces internos. Cada problema llega con su prioridad.'],
                        ['t' => 'Mapa de palabras clave', 'd' => 'Agrupamos las búsquedas según la intención de quien las escribe y asignamos una URL a cada grupo, para que tus páginas no compitan entre ellas.'],
                        ['t' => 'Páginas de servicio', 'd' => 'Reescribimos o creamos las páginas que deben atraer contactos: qué haces, para quién, cómo es el proceso y qué dudas resuelves.'],
                        ['t' => 'Blog con propósito', 'd' => 'Artículos que responden preguntas reales de tus clientes y llevan a la página del servicio relacionado.'],
                        ['t' => 'Autoridad del dominio', 'd' => 'Buscamos menciones en asociaciones gremiales, medios especializados y empresas con las que ya trabajas. No compramos enlaces.'],
                        ['t' => 'Informes legibles', 'd' => 'Clics, impresiones y consultas de Search Console junto a los contactos que llegan desde Google, con comentarios en lenguaje simple.'],
                    ],
                ],
                [
                    'id' => 'consultor',
                    'titulo' => '¿Te conviene un *consultor SEO*?',
                    'texto' => [
                        'En Chile es habitual buscar primero un consultor SEO: un especialista que audite el sitio, explique qué falla y entregue un plan ordenado. Es la opción lógica si ya tienes a alguien que programa o administra la web y lo que te falta es saber qué hacer primero.',
                        'La agencia tiene más sentido cuando, además del diagnóstico, necesitas que alguien ejecute: escribir páginas, corregir errores técnicos, conseguir menciones y revisar resultados de forma continua. Con nosotros puedes contratar solo la consultoría y, si te sirve, pasar después a la gestión completa. En ambas modalidades conversas con quienes hacen el trabajo, no con un intermediario.',
                    ],
                    'lista' => [
                        'Consultoría: auditoría, plan priorizado y sesiones para resolver las dudas de tu equipo.',
                        'Gestión: lo anterior más la ejecución de los cambios y el seguimiento continuo.',
                        'Acompañamiento: revisamos lo que implementa tu equipo y corregimos el rumbo cuando hace falta.',
                    ],
                ],
                [
                    'id' => 'metodo',
                    'titulo' => 'Cómo trabajamos *paso a paso*',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Entender el negocio', 'd' => 'Nos cuentas qué servicios te interesa vender más y nos das acceso de lectura a Search Console y Analytics. Revisamos tu sitio y a tus competidores.'],
                        ['t' => 'Definir prioridades', 'd' => 'Recibes un plan breve que separa lo urgente de lo que puede esperar y explica el motivo de cada decisión.'],
                        ['t' => 'Implementar', 'd' => 'Aplicamos los ajustes técnicos y publicamos las páginas acordadas. Si otra empresa administra tu web, le enviamos instrucciones detalladas.'],
                        ['t' => 'Revisar y corregir', 'd' => 'Contrastamos cada cambio con los datos. Si algo no mejora, lo replanteamos antes de seguir produciendo contenido.'],
                    ],
                ],
                [
                    'id' => 'local',
                    'titulo' => 'Posicionamiento en tu *comuna* y tu región',
                    'texto' => [
                        'Para una consulta dental en Providencia, una ferretería en Temuco o una oficina contable en Viña del Mar, muchos clientes llegan desde el mapa de Google. Ahí manda el Perfil de Empresa: categoría correcta, horarios al día, servicios descritos con claridad, fotos propias y reseñas de clientes reales.',
                        'Si atiendes en varias ciudades, armamos una página por sede solo cuando hay contenido distinto que mostrar, como la dirección, el equipo o los servicios disponibles. Duplicar el texto cambiando el nombre de la ciudad no posiciona y le resta credibilidad al sitio completo.',
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Equipo en *México*, búsquedas de Chile',
                    'texto' => [
                        'Hablamos el mismo idioma, pero no buscamos igual. En Chile se escribe «tienda online», «cotizar» o «despacho a regiones» donde en México se usarían otras palabras, y un sitio adaptado sin cuidado pierde justamente esas búsquedas.',
                        'Por eso cada investigación usa datos de búsqueda de Chile y pedimos que alguien de tu empresa lea los textos antes de publicarlos, para que suenen como hablan tus clientes.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Señales de que te están *vendiendo humo*',
                    'errores' => [
                        'Te asegura el primer lugar antes de revisar tu sitio.',
                        'Reporta palabras clave que nadie busca en Chile.',
                        'No te dice de dónde vienen los enlaces que consigue.',
                        'Publica decenas de páginas casi iguales, una por comuna.',
                        'Se queda con tus accesos o tus textos al terminar el contrato.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué diferencia hay entre una agencia SEO y un consultor SEO?', 'r' => 'El consultor diagnostica y orienta; la agencia, además, ejecuta los cambios y hace seguimiento. Nosotros ofrecemos las dos modalidades y puedes pasar de una a otra.'],
                ['p' => '¿Posicionamiento SEO y posicionamiento web significan lo mismo?', 'r' => 'Sí, en el uso diario se refieren al mismo trabajo: mejorar la visibilidad de tu sitio en los resultados orgánicos de Google, los que no se pagan.'],
                ['p' => '¿Pueden garantizar que salga primero en Google?', 'r' => 'No, y desconfía de quien lo garantice. El buscador cambia y tu competencia también trabaja. Lo que sí acordamos es un plan concreto y acceso permanente a los datos para que veas el avance.'],
                ['p' => '¿Trabajan el SEO de tiendas online?', 'r' => 'Sí. En una tienda online cuidamos especialmente las categorías, las fichas de producto, los filtros que generan URL duplicadas y la velocidad en el celular.'],
                ['p' => '¿Cómo hace SEO para Chile un equipo que está en México?', 'r' => 'Trabajamos en remoto con herramientas que muestran las búsquedas de Chile y validamos el vocabulario con tu equipo. No necesitamos estar en tu ciudad para leer los datos de Google.'],
                ['p' => '¿De qué depende la cotización de un proyecto SEO?', 'r' => 'Del tamaño del sitio, de la competencia en tu rubro y de la cantidad de contenido nuevo que haga falta. La preparamos después de revisar tu caso.'],
            ],
            'cierre' => [
                'titulo' => 'Revisemos por qué tu sitio no aparece',
                'texto' => 'Envíanos la dirección de tu web y el servicio que más quieres vender. Con eso te proponemos un plan SEO a la medida de tu empresa.',
            ],
        ];
    }
}
