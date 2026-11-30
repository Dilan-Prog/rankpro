<?php

namespace App\Support\Argentina;

/**
 * Página /es-ar/agencia-seo (español de Argentina). La registra App\Support\PaisArgentina::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: en Argentina «agencia seo» y «posicionamiento seo»
 * tienen el mismo volumen, y «consultor seo» lo sigue de cerca, así que la
 * página los cubre a los tres y explica qué cambia entre contratar a un
 * consultor y a una agencia (en RankPro, un consultor asignado con un equipo
 * detrás). Se menciona Tiendanube porque muchas tiendas argentinas están ahí y
 * preguntan si se puede hacer SEO sobre esa plataforma. Voseo en todo el texto
 * («vendés», «contanos»): el tuteo suena a traducción en el Río de la Plata.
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
            'meta_title' => 'Agencia SEO en Argentina: Posicionamiento SEO | RankPro',
            'meta_description' => 'Agencia SEO para empresas de Argentina: posicionamiento SEO técnico, contenidos y SEO local, con un consultor SEO a cargo de tu sitio. Equipo en México.',
            'h1' => 'Agencia SEO para *posicionar* tu empresa en Argentina',
            'intro' => 'Trabajamos el posicionamiento SEO de sitios argentinos para que aparezcan cuando alguien busca en Google lo que vendés. Un consultor SEO lleva tu proyecto de punta a punta, con el respaldo de un equipo en México que trabaja en remoto.',
            'cta' => 'Pedir presupuesto de SEO',
            'mensaje' => 'Hola RankPro, les escribo desde Argentina. Quiero un presupuesto de posicionamiento SEO para mi sitio.',
            'guias' => [
                'que-es-seo' => 'El SEO, explicado para dueños de empresa',
                'como-hacer-posicionamiento-seo' => 'Posicionamiento SEO: el método completo',
                'consultor-seo' => 'Cuándo sumar un consultor SEO',
                'seo-local' => 'SEO local para negocios con clientes en su ciudad',
                'herramientas-seo' => 'Herramientas para auditar un sitio',
                'cuanto-cuesta-el-posicionamiento-seo' => 'Qué hace variar el precio del SEO',
            ],
            'secciones' => [
                [
                    'id' => 'que-hacemos',
                    'titulo' => '*Posicionamiento SEO* en tres frentes',
                    'texto' => [
                        'Google ordena los resultados según lo bien que puede leer un sitio, lo útil que resulta su contenido y la confianza que le tienen otras páginas. Si uno de esos tres falla, los otros rinden menos. Por eso los trabajamos juntos y no como servicios sueltos.',
                    ],
                    'tarjetas' => [
                        ['t' => 'SEO técnico', 'd' => 'Rastreo, indexación, velocidad, versión para celular y errores que impiden que Google lea bien tus páginas.'],
                        ['t' => 'Contenido que responde', 'd' => 'Páginas de servicio, categorías y artículos armados sobre las preguntas reales de tus clientes argentinos.'],
                        ['t' => 'Autoridad y enlaces', 'd' => 'Menciones desde medios, directorios y sitios del rubro que tengan sentido para tu negocio.'],
                        ['t' => 'SEO local', 'd' => 'Perfil de empresa en Google, reseñas y páginas por zona si atendés en Buenos Aires, Córdoba, Rosario u otra ciudad.'],
                        ['t' => 'Medición', 'd' => 'Search Console y Analytics listos para ver qué búsquedas traen visitas y cuáles terminan en consultas.'],
                    ],
                ],
                [
                    'id' => 'consultor',
                    'titulo' => 'Consultor SEO o *agencia SEO*: qué cambia',
                    'texto' => [
                        'Muchas empresas en Argentina buscan un consultor SEO porque quieren una persona que entienda su negocio y les hable claro. Tiene lógica: el SEO mal explicado se vuelve una caja negra que nadie adentro sabe evaluar.',
                        'La ventaja de una agencia SEO es que detrás de ese interlocutor hay más manos: alguien redacta, alguien revisa el código, alguien sigue los datos. Nosotros combinamos las dos cosas. Tenés un consultor asignado que conoce tu sitio y contesta tus dudas, y un equipo que ejecuta los cambios sin que tengas que coordinarlo.',
                        'Si ya contás con alguien interno que maneja la web, también podemos trabajar como apoyo: auditamos, priorizamos y le dejamos instrucciones concretas para que implemente.',
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Cómo arranca el *trabajo*',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Auditoría inicial', 'd' => 'Revisamos el estado técnico del sitio, el contenido que ya existe y contra quién competís en los resultados.'],
                        ['t' => 'Mapa de búsquedas', 'd' => 'Elegimos las búsquedas con intención de compra que conviene atacar y qué página responde a cada una.'],
                        ['t' => 'Correcciones y contenido', 'd' => 'Arreglamos lo que frena al sitio y escribimos o reescribimos las páginas prioritarias.'],
                        ['t' => 'Seguimiento mensual', 'd' => 'Cada mes repasamos posiciones, clics y consultas, y ajustamos el plan con lo aprendido.'],
                    ],
                ],
                [
                    'id' => 'argentina',
                    'titulo' => 'Buscar en Google desde *Argentina*',
                    'texto' => [
                        'Los resultados cambian según el país, y un sitio que posiciona bien en México no tiene por qué hacerlo en Argentina. Trabajamos con las palabras que usa tu público: si tus clientes buscan «presupuesto», «local» o «envíos a todo el país», esos términos tienen que aparecer en tus páginas.',
                        'También cuidamos que Google entienda a qué país le hablás. Un dominio .com.ar, una dirección argentina visible o los precios en pesos refuerzan esa señal; si tu sitio atiende a varios mercados, lo ordenamos con versiones separadas para cada uno.',
                        'Nuestro equipo está en México, tres horas por detrás de Buenos Aires. Las reuniones de seguimiento las agendamos en la mañana mexicana y el resto lo resolvemos por escrito.',
                    ],
                ],
                [
                    'id' => 'senales',
                    'titulo' => 'Cómo saber si el SEO *está funcionando*',
                    'lista' => [
                        'Tu sitio aparece en Search Console para una variedad cada vez mayor de búsquedas.',
                        'Páginas de servicio o de producto que suben en búsquedas con intención de compra.',
                        'Consultas por formulario o WhatsApp que llegan desde Google orgánico.',
                        'Menos dependencia de la publicidad paga para conseguir contactos.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Lo que suele *frenar* un sitio',
                    'errores' => [
                        'Comprar paquetes de enlaces baratos que terminan en una penalización.',
                        'Publicar artículos genéricos que no responden nada que tu cliente busque.',
                        'Rediseñar el sitio sin redirecciones y perder lo que ya estaba posicionado.',
                        'Mirar solo el ranking y no las consultas que genera.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Cuánto tarda en notarse el posicionamiento SEO?', 'r' => 'Depende de la competencia de tu rubro y del estado del sitio. Las correcciones técnicas se notan antes; el contenido nuevo necesita más tiempo para ganar lugar. No prometemos fechas que no controlamos.'],
                ['p' => '¿Me garantizan el primer lugar en Google?', 'r' => 'No. Nadie controla el algoritmo de Google. Lo que sí te aseguramos es trabajo medible y explicado, con informes que muestran qué cambió y por qué.'],
                ['p' => '¿Tengo que rehacer mi sitio para trabajar el SEO?', 'r' => 'No siempre. Muchas veces alcanza con corregir lo técnico y mejorar el contenido. Si la plataforma limita demasiado, te lo planteamos con argumentos.'],
                ['p' => '¿Trabajan con tiendas en Tiendanube o Shopify?', 'r' => 'Sí. Las dos permiten optimizar categorías y fichas de producto, aunque cada una tiene sus límites técnicos y los revisamos en la auditoría.'],
                ['p' => '¿Cómo se coordina un consultor SEO en México con una empresa argentina?', 'r' => 'Con videollamadas en la mañana de México, que en Buenos Aires es mediodía, y un documento compartido donde queda registrada cada tarea y cada cambio.'],
            ],
            'cierre' => [
                'titulo' => '¿En qué búsquedas te gustaría aparecer?',
                'texto' => 'Pasanos la dirección de tu sitio y contanos a qué clientes querés llegar. Te respondemos con lo primero que revisaríamos.',
            ],
        ];
    }
}
