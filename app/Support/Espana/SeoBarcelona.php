<?php

namespace App\Support\Espana;

/**
 * Página /es-es/agencia-seo-barcelona (español de España). La registra App\Support\PaisEspana::paginas().
 * Misma forma y mismas reglas que las páginas de PaisEspana.
 *
 * Plan de contenido 2026-11-29 (ES-05). Landing de ciudad sin equivalente en
 * México: cuelga de /es-es/agencia-seo (`padre`). No hay oficina en Barcelona
 * y se dice claro. El texto es propio y distinto del de Madrid.
 */
class SeoBarcelona
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'agencia-seo-barcelona',
            'equivale' => null,
            'padre' => 'agencia-seo',
            'nombre' => 'Agencia SEO en Barcelona',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'seo',
            'servicio' => 'Posicionamiento SEO en Barcelona',
            'meta_title' => 'Agencia SEO en Barcelona para Pymes | RankPro',
            'meta_description' => 'Posicionamiento SEO para empresas de Barcelona, en remoto: auditoría, contenidos y seguimiento en Search Console. Pide tu presupuesto.',
            'h1' => '*Agencia SEO* en Barcelona',
            'intro' => 'Trabajamos el posicionamiento web de empresas de Barcelona y su área metropolitana sin tener oficina en la ciudad. Somos una agencia SEO con el equipo en México: hacemos todo en remoto, con datos de búsqueda locales y textos en castellano de España.',
            'cta' => 'Pedir presupuesto SEO',
            'mensaje' => 'Hola RankPro, escribo desde Barcelona y quiero un presupuesto de SEO.',
            'guias' => [
                'que-es-seo' => 'Qué es el SEO',
                'como-hacer-posicionamiento-seo' => 'Cómo hacer posicionamiento SEO paso a paso',
            ],
            'secciones' => [
                [
                    'id' => 'clientes',
                    'titulo' => 'Qué buscan los clientes de Barcelona',
                    'texto' => [
                        'Barcelona es un mercado con dos idiomas, mucho visitante extranjero y una competencia digital madura. Quien busca un servicio puede escribir en castellano, en catalán o en inglés, y a menudo añade el barrio o el municipio: Gràcia, Eixample, Sant Cugat, L\'Hospitalet o Badalona. Una estrategia de SEO en Barcelona tiene que saber cuáles de esas variantes traen clientes de verdad.',
                        'También cambia mucho según el sector. Restaurantes, alojamientos y comercios del centro viven del mapa y de las reseñas; un estudio de arquitectura, una ingeniería o una empresa tecnológica del 22@ compite más por búsquedas especializadas que por cercanía. Antes de proponer nada miramos a qué grupo perteneces.',
                        'Hay un matiz importante sobre el idioma: redactamos en castellano. Si tus clientes buscan sobre todo en catalán, te lo diremos tras el análisis, y la versión catalana deberá revisarla una persona nativa de tu equipo o un traductor de confianza.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Negocio de barrio', 'd' => 'Clínicas, talleres o tiendas con clientela cercana: el peso está en el Perfil de Empresa en Google y en las reseñas.'],
                        ['t' => 'Servicio para toda Cataluña', 'd' => 'Despachos y empresas de servicios que atienden varias comarcas y necesitan páginas por especialidad.'],
                        ['t' => 'Empresa que vende fuera', 'd' => 'Negocios barceloneses que exportan o venden online a toda España y apenas dependen de la búsqueda local.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Cómo trabajamos con empresas de Barcelona (en remoto)',
                    'texto' => [
                        'No vamos a ir a tu local ni a tu oficina del Poblenou, y preferimos que lo sepas desde el primer mensaje. A cambio, todo lo que hacemos queda documentado y accesible: el estado del proyecto, las tareas pendientes, los textos en revisión y los datos de Search Console.',
                        'Las reuniones se celebran por videollamada a primera hora de tu tarde, que es cuando los horarios de México y de Cataluña se solapan con comodidad. Si un tema no requiere hablarlo, se resuelve por escrito y no hace falta convocar a nadie.',
                        'Para el SEO local pedimos algo de ayuda a tu equipo: fotografías recientes del negocio, confirmación de horarios y datos de contacto, y que respondáis a las reseñas o nos deis permiso para proponer respuestas.',
                    ],
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Análisis local', 'd' => 'Estudiamos las búsquedas de tu sector en Barcelona y quién aparece hoy en el mapa y en los resultados.'],
                        ['t' => 'Plan para tu web', 'd' => 'Definimos qué páginas crear o mejorar y cómo tratar los barrios o municipios que te interesan.'],
                        ['t' => 'Ejecución', 'd' => 'Corregimos la parte técnica, escribimos los contenidos y ordenamos tu ficha de Google.'],
                        ['t' => 'Lectura mensual', 'd' => 'Te enseñamos qué búsquedas crecen, qué contactos llegan y qué toca ajustar.'],
                    ],
                ],
                [
                    'id' => 'incluye',
                    'titulo' => 'Qué incluye el SEO en Barcelona',
                    'lista' => [
                        'Auditoría técnica de la web con las incidencias que afectan a la visibilidad local.',
                        'Investigación de palabras clave con variantes por barrio, municipio e idioma.',
                        'Optimización del Perfil de Empresa en Google y coherencia de los datos en directorios.',
                        'Páginas de servicio que explican qué haces y en qué zonas atiendes, sin textos clonados.',
                        'Estrategia de reseñas auténticas y respuesta a las opiniones negativas.',
                        'Seguimiento en Search Console y registro de llamadas o formularios recibidos.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Web nueva en Barcelona', 'd' => 'Si tu web actual no aguanta el trabajo de posicionamiento, también diseñamos una nueva pensada para la ciudad.', 'ir' => 'diseno-web-barcelona', 'enlace' => 'Ver diseño web en Barcelona'],
                        ['t' => 'SEO para toda España', 'd' => 'Si vendes más allá de Cataluña, el servicio general de posicionamiento cubre todo el mercado español.', 'ir' => 'agencia-seo', 'enlace' => 'Ver agencia SEO'],
                    ],
                ],
                [
                    'id' => 'evitar',
                    'titulo' => 'Prácticas que *no* hacemos',
                    'errores' => [
                        'Crear una página por cada barrio con el mismo texto y otro nombre.',
                        'Inventar una dirección en Barcelona para salir en el mapa.',
                        'Publicar reseñas falsas o pedirlas a cambio de descuentos.',
                        'Traducir al catalán con una herramienta automática y publicarlo sin revisión.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Tenéis oficina en Barcelona?', 'r' => 'No. Nuestro equipo está en México y trabaja en remoto con empresas de Barcelona, por videollamada y con todo el seguimiento por escrito.'],
                ['p' => '¿Podéis posicionar mi negocio en el mapa de Google sin estar allí?', 'r' => 'Sí, siempre que tu negocio tenga una dirección real en la zona. Optimizamos tu ficha y la web a distancia con la información que nos facilitas.'],
                ['p' => '¿Escribís los contenidos en catalán?', 'r' => 'Redactamos en castellano. Si el análisis muestra que necesitas una versión en catalán, la estructura queda preparada y la revisión la hace una persona nativa.'],
                ['p' => '¿Qué diferencia hay entre SEO local y SEO general?', 'r' => 'El local busca aparecer cuando alguien cercano necesita tu servicio, con el mapa como pieza clave. El general compite por búsquedas sin ubicación en todo el país.'],
                ['p' => '¿Cuánto cuesta una agencia SEO en Barcelona?', 'r' => 'Depende de la competencia de tu sector en la ciudad y del trabajo que necesite la web. Preparamos el presupuesto tras revisar tu caso.'],
            ],
            'cierre' => [
                'titulo' => '¿Te encuentran en Barcelona cuando te buscan?',
                'texto' => 'Envíanos tu web y dinos en qué barrios o municipios quieres captar clientes. Te contaremos qué vemos y cómo lo plantearíamos.',
            ],
        ];
    }
}
