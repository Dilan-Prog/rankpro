<?php

namespace App\Support\Colombia;

/**
 * Página /es-co/agencia-seo-bogota (español de Colombia). La registra App\Support\PaisColombia::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisEspana.
 *
 * Por qué este enfoque (plan de contenido 29/11/2026): «agencia seo bogota» tiene
 * 1,300 búsquedas/mes, KD 22 y un CPC de 15.55 USD, la búsqueda local más valiosa
 * de Colombia. No tiene equivalente en México, así que cuelga de agencia-seo
 * (`padre`) y no emite hreflang. Como no hay oficina en Bogotá, la página lo dice
 * y se centra en cómo busca la gente en una ciudad tan grande y repartida por
 * localidades, sin inventar clientes ni casos locales.
 */
class SeoBogota
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'agencia-seo-bogota',
            'equivale' => null,
            'padre' => 'agencia-seo',
            'nombre' => 'Agencia SEO en Bogotá',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'seo',
            'servicio' => 'Posicionamiento SEO en Bogotá',
            'meta_title' => 'Agencia SEO en Bogotá para Empresas | RankPro',
            'meta_description' => 'Posicionamiento SEO para empresas de Bogotá, en remoto: auditoría, contenidos y autoridad con informes claros. Solicita tu cotización.',
            'h1' => 'Agencia SEO en *Bogotá*',
            'intro' => 'Si buscas una agencia SEO en Bogotá que trabaje sobre datos y no sobre promesas, te contamos cómo lo hacemos. Hacemos el posicionamiento SEO de empresas bogotanas desde México, en remoto, con auditoría técnica, contenidos y autoridad, y con informes que explican qué cambió y por qué.',
            'cta' => 'Solicitar cotización SEO',
            'mensaje' => 'Hola RankPro, les escribo desde Bogotá y quiero una cotización de SEO para mi empresa.',
            'guias' => [
                'seo-local' => 'SEO local para negocios que atienden en su ciudad',
                'que-es-seo' => 'Qué es el SEO y para qué le sirve a una empresa',
            ],
            'secciones' => [
                [
                    'id' => 'como-buscan',
                    'titulo' => 'Cómo buscan los clientes en *Bogotá*',
                    'texto' => [
                        'Bogotá es una ciudad enorme y repartida, y eso se nota en Google. Mucha gente no escribe solo el servicio: agrega la localidad o el barrio, como Chapinero, Usaquén, Suba o Kennedy, o usa «cerca de mí» porque no quiere cruzar la ciudad en hora pico. Una consulta que parece igual cambia de resultados según desde dónde se haga.',
                        'Al mismo tiempo, en la capital se concentran muchas empresas que venden a otras empresas: firmas de abogados y contadores, compañías de software, laboratorios, constructoras o proveedores industriales. Sus compradores no buscan por barrio; comparan opciones, leen con calma y quieren entender el servicio antes de pedir una reunión.',
                        'Por eso la primera tarea es separar los dos tipos de búsqueda que te traen clientes. Las de cercanía se trabajan en el mapa y en páginas con información concreta de atención. Las de comparación se ganan con páginas de servicio completas y contenido que responde las preguntas que tus compradores harían en una primera llamada.',
                    ],
                ],
                [
                    'id' => 'competencia',
                    'titulo' => 'Competir en una ciudad con mucha *oferta*',
                    'texto' => [
                        'En casi cualquier sector bogotano hay decenas de empresas peleando por las mismas palabras. Ir directo por la más genérica suele ser lento y caro. Funciona mejor empezar por consultas más específicas, que dicen exactamente lo que vendes y para quién, y desde ahí ganar terreno hacia las más amplias.',
                        'También revisamos quién aparece hoy en los primeros resultados: si son directorios, portales de comparación, medios o competidores directos. Esa mezcla dice qué tipo de página espera Google para cada búsqueda y evita invertir en un formato que no tiene opción de salir.',
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Cómo trabajamos en *remoto*',
                    'texto' => [
                        'No tenemos oficina en Bogotá ni en otra ciudad de Colombia; el equipo está en México. Para el SEO eso pesa menos de lo que parece, porque el trabajo ocurre en tu sitio, en Search Console y en el Perfil de Empresa, no en una sala de juntas.',
                        'Arrancamos con una videollamada para entender qué servicios te interesa vender más y en qué zonas atiendes. Luego nos das acceso de lectura a tus herramientas, y a partir de ahí cada avance queda en un tablero compartido con su responsable. Bogotá va una hora adelante del centro de México, así que coordinamos dentro de la jornada de ambos sin complicaciones.',
                    ],
                    'lista' => [
                        'Una reunión de seguimiento al mes, con informe escrito antes de la llamada.',
                        'Un canal directo para dudas puntuales entre reuniones.',
                        'Acceso permanente a los datos: nada queda solo en nuestras cuentas.',
                    ],
                ],
                [
                    'id' => 'incluye',
                    'titulo' => 'Qué incluye el *SEO* para tu empresa bogotana',
                    'tarjetas' => [
                        ['t' => 'Auditoría inicial', 'd' => 'Revisión técnica del sitio, de su indexación y de las páginas que hoy reciben visitas, con una lista de arreglos ordenada por efecto esperado.'],
                        ['t' => 'Mapa de búsquedas', 'd' => 'Las consultas de tu sector en Bogotá agrupadas por intención, con la URL que debe responder a cada grupo.'],
                        ['t' => 'Perfil de Empresa', 'd' => 'Categorías, servicios, horarios y fotos revisados, y una forma ordenada de pedir reseñas a clientes reales.'],
                        ['t' => 'Páginas de servicio', 'd' => 'Textos nuevos o reescritos para cada servicio que quieres vender, con las preguntas que tu comprador se hace antes de llamar.'],
                        ['t' => 'Autoridad del dominio', 'd' => 'Menciones en gremios, cámaras, medios del sector y aliados con los que tienes relación. No compramos enlaces.'],
                        ['t' => 'Informe que se entiende', 'd' => 'Impresiones, clics y contactos que llegan por búsqueda orgánica, con una explicación de lo que subió, lo que bajó y el siguiente paso.'],
                    ],
                ],
                [
                    'id' => 'zonas',
                    'titulo' => 'Si atiendes varias zonas de la *ciudad*',
                    'texto' => [
                        'Tener una sede en el norte y otra en el sur no significa crear una página por cada barrio. Creamos páginas por ubicación solo cuando hay algo distinto que contar: dirección, horarios, equipo o servicios propios. Duplicar textos cambiando el nombre de la localidad suele restarle credibilidad al sitio completo.',
                        'Si atiendes a domicilio o vendes a toda la ciudad sin punto físico, el trabajo se enfoca en páginas de servicio sólidas y en una zona de cobertura bien declarada en el Perfil de Empresa.',
                    ],
                    'tarjetas' => [
                        ['t' => 'El servicio completo de SEO', 'd' => 'Lo que hacemos para empresas de todo el país, incluida la consultoría sin gestión mensual.', 'ir' => 'agencia-seo', 'enlace' => 'Ver la agencia SEO en Colombia'],
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Necesito una agencia SEO que esté en Bogotá?', 'r' => 'No necesariamente. Lo importante es que el estudio de búsquedas se haga con datos de Bogotá y que alguien de tu empresa valide el contexto local. Nosotros trabajamos en remoto desde México con ese método.'],
                ['p' => '¿Pueden posicionar mi negocio en una localidad específica?', 'r' => 'Podemos mejorar tu visibilidad para las búsquedas de la zona donde atiendes, sobre todo en el mapa. El resultado también depende de la distancia de quien busca y de la competencia cercana.'],
                ['p' => '¿Qué necesitan de mi parte para empezar?', 'r' => 'Acceso a Search Console, Analytics y al Perfil de Empresa si ya existen, permiso para editar el sitio o el contacto de quien lo maneja, y una persona que conozca el negocio.'],
                ['p' => '¿Trabajan con empresas que venden a otras empresas?', 'r' => 'Sí. En esos casos el foco está menos en el mapa y más en páginas de servicio detalladas y contenido que responde las dudas de compradores que comparan con calma.'],
                ['p' => '¿Cómo preparan la cotización?', 'r' => 'Revisamos tu sitio, tu sector y la competencia en Bogotá. Con eso definimos el alcance mensual y te enviamos la propuesta por escrito.'],
            ],
            'cierre' => [
                'titulo' => 'Revisemos cómo te encuentran hoy en Bogotá',
                'texto' => 'Envíanos la dirección de tu sitio y dinos qué servicio quieres que más clientes bogotanos encuentren. Te respondemos con un primer diagnóstico y una propuesta.',
            ],
        ];
    }
}
