<?php

namespace App\Support\Peru;

/**
 * Página /es-pe/agencia-seo (español de Perú). La registra App\Support\PaisPeru::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: según Semrush, «agencia seo» es en Perú la búsqueda
 * más disputada de la región, así que la página no promete posiciones ni
 * plazos y explica qué depende de nosotros y qué no; ser realistas es lo que
 * nos distingue de quien sí lo promete. Recoge además «posicionamiento seo» y
 * «consultor seo» (con una sección que compara consultor y agencia) y dedica
 * un bloque al SEO local de Lima, Arequipa y Trujillo, porque buena parte de
 * las pymes peruanas vende en su ciudad. Sin precios, plazos ni clientes: no
 * hay datos confirmados para Perú.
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
            'meta_title' => 'Agencia SEO en Perú: Posicionamiento SEO | RankPro',
            'meta_description' => 'Agencia SEO para empresas del Perú: auditoría técnica, contenidos y SEO local en Lima, Arequipa y Trujillo. Posicionamiento realista con equipo en México.',
            'h1' => '*Agencia SEO* en Perú que no te vende humo',
            'intro' => 'Hacemos posicionamiento SEO para empresas peruanas que quieren aparecer en Google cuando alguien busca lo que venden, sin promesas de primer lugar ni atajos que luego se pagan caro. Nuestro equipo trabaja desde México, en remoto, y escribe para tus clientes en el Perú.',
            'cta' => 'Pedir una revisión SEO',
            'mensaje' => 'Hola RankPro, les escribo desde Perú. Quiero que revisen el SEO de mi página web, ¿cómo trabajan?',
            // Slugs publicados en producción (los de /servicios/seo-organico);
            // el controlador descarta los que no existan.
            'guias' => [
                'que-es-seo' => 'SEO para empresas: qué es y qué puedes esperar',
                'como-hacer-posicionamiento-seo' => 'El posicionamiento SEO contado por partes',
                'consultor-seo' => 'Consultor SEO o agencia: cómo elegir',
                'seo-local' => 'Cómo aparecer en Google en tu propia ciudad',
                'herramientas-seo' => 'Herramientas para medir tu SEO',
                'cuanto-cuesta-el-posicionamiento-seo' => 'Qué hace variar el costo del SEO',
            ],
            'secciones' => [
                [
                    'id' => 'realidad',
                    'titulo' => 'El SEO en Perú es *competido*, y conviene saberlo',
                    'texto' => [
                        'En casi todos los rubros hay empresas peruanas que llevan años publicando contenido y sumando enlaces. Competir con ellas es posible, pero no se logra con un par de ajustes en la página de inicio. Por eso, antes de aceptar un proyecto, revisamos quién ocupa hoy los primeros resultados para tus búsquedas y te decimos si vemos espacio para ganar terreno o si conviene apuntar primero a búsquedas más específicas.',
                        'Lo que sí depende de nosotros es hacer bien el trabajo: que Google pueda leer tu web sin trabas, que cada servicio tenga una página que responda mejor que la de la competencia y que tu marca gane menciones legítimas. Lo que no controlamos son los cambios del algoritmo ni lo que hagan tus competidores, y no vamos a fingir que sí.',
                    ],
                ],
                [
                    'id' => 'frentes',
                    'titulo' => 'Los cuatro frentes del *posicionamiento SEO*',
                    'tarjetas' => [
                        ['t' => 'SEO técnico', 'd' => 'Indexación, velocidad, versiones duplicadas, redirecciones y datos estructurados: lo que impide que Google entienda tu sitio aunque el contenido sea bueno.'],
                        ['t' => 'Contenido que responde', 'd' => 'Páginas de servicio y artículos escritos a partir de lo que tus clientes buscan de verdad, con el vocabulario que se usa en el Perú.'],
                        ['t' => 'Autoridad', 'd' => 'Menciones y enlaces desde directorios, gremios, medios y socios comerciales que tengan relación real con tu negocio. Nada de granjas de enlaces.'],
                        ['t' => 'SEO local', 'd' => 'Perfil de Empresa en Google, reseñas y páginas por ciudad o distrito para que te encuentren quienes buscan cerca.'],
                    ],
                ],
                [
                    'id' => 'seo-local',
                    'titulo' => 'SEO local en *Lima, Arequipa y Trujillo*',
                    'texto' => [
                        'Quien busca «dentista en Miraflores» o «taller mecánico en Arequipa» quiere resolver hoy y cerca de donde está. Para esas búsquedas, Google mezcla el mapa con los resultados normales, y ahí pesan el Perfil de Empresa bien completado, las reseñas recientes y que tu web confirme la misma dirección y el mismo teléfono.',
                        'En Lima la búsqueda suele ser por distrito: no es lo mismo competir en San Isidro que en Los Olivos o en Surco. En Arequipa y Trujillo hay menos competencia digital en muchos rubros, lo que abre oportunidades para negocios que se mueven antes. Si atiendes varias sedes o ciudades, armamos una página propia para cada una con información útil, no el mismo texto con el nombre cambiado.',
                    ],
                ],
                [
                    'id' => 'consultor',
                    'titulo' => '¿Consultor SEO o agencia?',
                    'texto' => [
                        'Un consultor SEO independiente puede ser la mejor opción si tu equipo ya tiene quien programe y redacte, y solo necesitas a alguien que diagnostique y priorice. Una agencia tiene sentido cuando además hace falta ejecutar: corregir la web, escribir las páginas y conseguir menciones.',
                        'Nosotros trabajamos de las dos maneras. Podemos entregarte una auditoría con prioridades para que la aplique tu gente, o encargarnos de todo el proceso con acceso a tu sitio.',
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Cómo avanza un proyecto *SEO* con nosotros',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Auditoría y competencia', 'd' => 'Revisamos tu web por dentro, los datos de Search Console y a quién te enfrentas en cada búsqueda importante.'],
                        ['t' => 'Plan priorizado', 'd' => 'Ordenamos las tareas por impacto y esfuerzo, y te explicamos qué atacaremos primero y por qué.'],
                        ['t' => 'Ejecución mensual', 'd' => 'Corregimos lo técnico, publicamos o mejoramos páginas y trabajamos la autoridad y el perfil local.'],
                        ['t' => 'Medición honesta', 'd' => 'Cada mes ves clics, búsquedas y contactos que llegan desde Google, con lo que subió, lo que bajó y el siguiente paso.'],
                    ],
                ],
                [
                    'id' => 'incluye',
                    'titulo' => 'Qué recibes cada mes',
                    'lista' => [
                        'Un informe en lenguaje claro, sin capturas de herramientas que nadie entiende.',
                        'La lista de cambios hechos en tu web y el motivo de cada uno.',
                        'Seguimiento de las búsquedas que de verdad traen clientes, no solo de las vistosas.',
                        'Search Console y Google Analytics configurados a nombre de tu empresa.',
                        'Una videollamada para revisar resultados y acordar prioridades.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Lo que suele *hundir* el SEO de una empresa',
                    'errores' => [
                        'Comprar paquetes de enlaces baratos que terminan en una penalización.',
                        'Rediseñar la web sin redirigir las direcciones antiguas.',
                        'Copiar descripciones de proveedores o de otras webs palabra por palabra.',
                        'Juntar todos los servicios en una sola página que no posiciona para ninguno.',
                        'Medir el éxito por visitas y no por contactos o ventas.',
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Trabajamos desde México para todo el Perú',
                    'texto' => [
                        'Somos una agencia SEO con sede en México y sin oficina en el Perú. Las reuniones son por videollamada, y como Lima va una hora adelantada respecto al centro de México, coordinamos sin madrugar ni quedarnos hasta tarde. Todo el trabajo queda registrado en un tablero compartido que puedes revisar cuando quieras.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Ustedes garantizan el primer lugar en Google?', 'r' => 'No, y desconfía de quien lo haga. Google decide el orden de los resultados. Lo que garantizamos es un trabajo técnico y de contenido bien hecho, medido y explicado mes a mes.'],
                ['p' => '¿En cuánto tiempo se notan resultados?', 'r' => 'Depende de la competencia de tu rubro, del estado actual de tu web y de cuánto contenido haya que crear. Tras la auditoría te damos una expectativa razonada, nunca una fecha prometida.'],
                ['p' => '¿Hacen SEO local para negocios fuera de Lima?', 'r' => 'Sí. Trabajamos el Perfil de Empresa, las reseñas y las páginas por ciudad para negocios en Arequipa, Trujillo, Chiclayo, Piura o cualquier otra ciudad del país.'],
                ['p' => '¿Puedo contratarlos solo como consultor SEO?', 'r' => 'Sí. Podemos hacer la auditoría y el plan de prioridades para que lo ejecute tu equipo, y acompañarlos con revisiones periódicas.'],
                ['p' => '¿Necesito una web nueva para empezar?', 'r' => 'No siempre. Muchas webs mejoran bastante con correcciones técnicas y mejor contenido. Si la tuya tiene un problema de fondo que impide posicionar, te lo diremos con argumentos.'],
            ],
            'cierre' => [
                'titulo' => '¿Quieres saber dónde está parado tu sitio en Google?',
                'texto' => 'Cuéntanos tu rubro, tu ciudad y la dirección de tu web. Te diremos qué vemos, qué podemos mejorar y qué tan realista es competir en tus búsquedas.',
            ],
        ];
    }
}
