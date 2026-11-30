<?php

namespace App\Support\Chile;

/**
 * Página /es-cl/community-manager (español de Chile). La registra App\Support\PaisChile::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: «community manager» es de lejos la búsqueda más grande
 * del servicio en Chile, pero una parte es gente buscando empleo. Por eso la
 * página abre comparando el community manager externo con uno contratado, para
 * captar a quien decide entre las dos opciones y no a quien busca trabajo.
 * «Agencia de redes sociales» y «manejo de redes sociales» se cubren en títulos
 * y FAQ. Se aclara que no hacemos producción en terreno, porque el equipo está
 * en México.
 */
class Redes
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'community-manager',
            'equivale' => '/servicios/social-media',
            'nombre' => 'Community manager',
            'actualizado' => '2026-11-30',
            'ilustracion' => 'social',
            'servicio' => 'Manejo de redes sociales',
            'meta_title' => 'Community manager externo para empresas en Chile | RankPro',
            'meta_description' => 'Community manager externo y agencia de redes sociales para empresas de Chile: estrategia, contenido, manejo de redes sociales e informes. Equipo en México.',
            'h1' => 'Community manager *externo* para empresas de Chile',
            'intro' => 'Nos hacemos cargo del manejo de redes sociales de tu empresa: planificación, contenido, publicación y respuesta a la comunidad. Somos una agencia de redes sociales con equipo en México que trabaja en remoto para marcas chilenas.',
            'cta' => 'Cotizar manejo de redes',
            'mensaje' => 'Hola RankPro, les escribo desde Chile y busco un community manager para las redes de mi empresa.',
            'guias' => [
                'que-es-social-media-marketing' => 'Marketing en redes sociales: conceptos básicos',
                'community-manager' => 'Qué hace un community manager en el día a día',
                'herramientas-para-community-manager' => 'Herramientas útiles para gestionar redes',
                'cuanto-cuesta-manejo-de-redes-sociales' => 'Qué influye en el valor del manejo de redes',
                'social-media-ads' => 'Anuncios en redes: cuándo conviene invertir',
            ],
            'secciones' => [
                [
                    'id' => 'externo',
                    'titulo' => '¿Contratar un community manager o *externalizarlo*?',
                    'texto' => [
                        'Si buscas «community manager» en Chile vas a encontrar tanto agencias como ofertas de trabajo. Son dos caminos distintos. Contratar a una persona te da a alguien dedicado, pero también supone selección, sueldo fijo, equipos, capacitación y un reemplazo cuando sale de vacaciones o renuncia.',
                        'Un community manager externo, como el que ofrecemos, trae un equipo detrás: estrategia, redacción, diseño y análisis. Pagas por un servicio definido, no por un cargo, y si cambian tus necesidades ajustas el alcance sin tener que despedir ni volver a contratar.',
                        'No es la mejor opción para todos. Si tu marca necesita cubrir eventos en terreno a diario o responder en tiempo real a toda hora, quizá te convenga alguien interno, y podemos apoyarlo con estrategia y contenido.',
                    ],
                    'lista' => [
                        'Interno: dedicación completa y presencia física, con costos fijos y dependencia de una sola persona.',
                        'Externo: un equipo con varias especialidades, alcance flexible y continuidad aunque alguien se ausente.',
                        'Mixto: tu equipo genera material en terreno y nosotros lo planificamos, editamos y publicamos.',
                    ],
                ],
                [
                    'id' => 'incluye',
                    'titulo' => 'Qué cubre el *manejo de redes sociales*',
                    'tarjetas' => [
                        ['t' => 'Estrategia por red', 'd' => 'Definimos qué rol cumple cada red para tu marca: Instagram para mostrar, LinkedIn para generar confianza en otras empresas, TikTok para llegar a públicos nuevos.'],
                        ['t' => 'Calendario editorial', 'd' => 'Planificamos las publicaciones con temas, formatos y fechas relevantes para Chile, como Fiestas Patrias o el inicio del año escolar.'],
                        ['t' => 'Contenido', 'd' => 'Textos, piezas gráficas, carruseles y edición de videos cortos con material que nos envíes o que preparemos contigo.'],
                        ['t' => 'Comunidad', 'd' => 'Respondemos comentarios y mensajes directos con criterios acordados, y te derivamos los que requieren una respuesta de tu equipo.'],
                        ['t' => 'Pauta en redes', 'd' => 'Si hace falta, administramos campañas en Meta para conseguir tráfico, mensajes o ventas, con el presupuesto que tú defines.'],
                        ['t' => 'Informe periódico', 'd' => 'Alcance, interacciones, mensajes recibidos y, sobre todo, cuántas conversaciones terminaron en una consulta o una venta.'],
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Cómo partimos con tus *redes*',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Diagnóstico de cuentas', 'd' => 'Revisamos tus perfiles, lo que publicas, cómo responde tu audiencia y qué hace tu competencia en redes.'],
                        ['t' => 'Línea editorial', 'd' => 'Acordamos tono de voz, temas, formatos y reglas para responder, y lo dejamos en una guía que tu equipo también puede usar.'],
                        ['t' => 'Producción y publicación', 'd' => 'Preparamos el contenido con anticipación y te lo enviamos para aprobación antes de publicarlo.'],
                        ['t' => 'Medición y ajustes', 'd' => 'Revisamos con regularidad qué publicaciones generaron conversaciones y ventas, y ajustamos el plan con esos datos.'],
                    ],
                ],
                [
                    'id' => 'agencia',
                    'titulo' => 'Una agencia de redes sociales enfocada en *ventas*',
                    'texto' => [
                        'Los seguidores y los «me gusta» sirven como señal, pero no pagan las cuentas. Por eso medimos lo que pasa después: cuántas personas escribieron por mensaje directo o WhatsApp, cuántas pidieron una cotización y cuántas llegaron al sitio web desde una publicación.',
                        'Para lograrlo, enlazamos las redes con tu página y tu WhatsApp, usamos enlaces etiquetados y, cuando corresponde, llevamos las conversaciones a una planilla o un CRM. Así sabes qué contenido trae clientes y cuál solo entretiene.',
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Gestión desde *México* con mirada chilena',
                    'texto' => [
                        'No vamos a tu local a sacar fotos, y es mejor aclararlo desde el principio. Trabajamos con el material que tú o un fotógrafo de tu ciudad nos envían, y te damos indicaciones concretas para grabar con el celular videos que se vean profesionales.',
                        'Los textos se escriben para tu público chileno, con sus fechas, sus referencias y su forma de hablar, sin modismos de otros países. La atención de mensajes se organiza en horario de Chile, que va adelantado respecto del centro de México.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Malas prácticas que dañan tus *redes*',
                    'errores' => [
                        'Comprar seguidores para que la cuenta se vea más grande.',
                        'Publicar lo mismo en todas las redes sin adaptar el formato.',
                        'Dejar mensajes directos sin respuesta por mucho tiempo.',
                        'Medir solo los «me gusta» y no las consultas.',
                        'Usar imágenes de bancos genéricos que nadie asocia con tu marca.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué hace un community manager externo?', 'r' => 'Planifica, crea y publica el contenido de tus redes, responde a la comunidad y mide los resultados, pero como servicio contratado a una agencia y no como empleado de tu empresa.'],
                ['p' => '¿Conviene más un community manager externo que uno contratado?', 'r' => 'Depende de tu caso. Si necesitas presencia diaria en terreno, alguien interno funciona mejor. Si buscas estrategia, contenido y análisis sin armar un equipo propio, la opción externa suele ser más práctica.'],
                ['p' => '¿Ustedes responden los mensajes de mis clientes?', 'r' => 'Sí, dentro del horario acordado y con criterios que definimos contigo. Las consultas que requieren información interna, como stock o reclamos complejos, te las derivamos de inmediato.'],
                ['p' => '¿Qué redes sociales manejan?', 'r' => 'Instagram, Facebook, LinkedIn y TikTok. Te recomendamos concentrarte en las que usan tus clientes en lugar de abrir cuentas en todas.'],
                ['p' => '¿Necesito invertir en publicidad en redes?', 'r' => 'No siempre. El contenido orgánico construye la marca, y la pauta acelera los resultados cuando hay una oferta clara. Te decimos cuándo vale la pena y con qué objetivo.'],
                ['p' => '¿Cómo calculan la cotización del manejo de redes?', 'r' => 'Según la cantidad de redes, el volumen de publicaciones, si incluye videos, la atención de mensajes y la pauta. La armamos después de revisar tus cuentas.'],
            ],
            'cierre' => [
                'titulo' => 'Pongamos tus redes a trabajar para tu negocio',
                'texto' => 'Cuéntanos qué redes usas hoy y qué te gustaría lograr con ellas. Te proponemos un plan de contenido y atención hecho para tu marca.',
            ],
        ];
    }
}
