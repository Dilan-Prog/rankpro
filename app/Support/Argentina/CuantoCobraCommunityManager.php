<?php

namespace App\Support\Argentina;

/**
 * Página /es-ar/cuanto-cobra-un-community-manager (español de Argentina). La registra App\Support\PaisArgentina::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: «cuanto cobra un community manager» tiene volumen y poca
 * competencia en Argentina (Semrush 29/11/2026), pero la intención pide cifras y
 * no tenemos tarifas reales del mercado argentino que podamos respaldar. Por eso
 * la página es una guía de los factores que mueven el precio, sin ningún monto ni
 * rango, y lo dice abiertamente: inventar números sería peor que no darlos. No
 * tiene equivalente en México: cuelga de /es-ar/community-manager (`padre`), que
 * la enlaza en su bloque «Más sobre…», y ella enlaza de vuelta al servicio.
 * Voseo en todo («pedís», «fijate»): el tuteo suena extranjero en Argentina.
 */
class CuantoCobraCommunityManager
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'cuanto-cobra-un-community-manager',
            'equivale' => null,
            'padre' => 'community-manager',
            'nombre' => 'Cuánto cobra un community manager',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'social',
            'servicio' => 'Community manager',
            'meta_title' => '¿Cuánto Cobra un Community Manager en Argentina?',
            'meta_description' => 'Qué cobra un community manager en Argentina y de qué depende: redes, piezas, pauta y atención. Cómo comparar presupuestos sin perderte.',
            'h1' => '¿Cuánto cobra un *community manager* en Argentina?',
            'intro' => 'Si estás buscando cuánto cobra un community manager en Argentina, seguramente encontraste respuestas que se contradicen entre sí. En esta guía te explicamos qué factores hacen que dos presupuestos de redes sociales sean tan distintos, qué conviene que incluya el servicio y cómo comparar propuestas de un freelance y de una agencia. La escribe el equipo de RankPro, que trabaja desde México en remoto con empresas argentinas.',
            'cta' => 'Contanos qué necesitás',
            'mensaje' => 'Hola RankPro, les escribo desde Argentina. Leí la guía sobre lo que cobra un community manager y quiero un presupuesto para las redes de mi empresa.',
            'guias' => [
                'cuanto-cuesta-manejo-de-redes-sociales' => 'Qué influye en el precio del manejo de redes',
                'community-manager' => 'Qué hace un community manager en el día a día',
            ],
            'secciones' => [
                [
                    'id' => 'sin-tarifas',
                    'titulo' => 'Por qué esta guía *no tiene números*',
                    'texto' => [
                        'No publicamos tarifas genéricas porque no existe un precio del community manager que sirva para cualquier empresa. Lo que se cobra depende del alcance, y el alcance cambia muchísimo entre un comercio de barrio que quiere estar presente en Instagram y una marca que pauta todos los días en varias redes.',
                        'Además, en Argentina los valores se mueven seguido y cualquier monto que pongamos acá quedaría desactualizado en poco tiempo, o peor, te haría comparar propuestas que no se parecen en nada. Preferimos darte las herramientas para leer un presupuesto que una cifra que no podemos respaldar.',
                        'Lo que sí podemos hacer es explicarte qué mirar. Con eso, cuando pidas propuestas, vas a poder entender por qué una sale más que otra y si la diferencia está justificada.',
                    ],
                ],
                [
                    'id' => 'de-que-depende',
                    'titulo' => 'Cuánto cobra un community manager: *de qué depende* el precio',
                    'texto' => [
                        'Estos son los factores que más pesan en lo que te van a pedir. Si dos propuestas no aclaran estos puntos, todavía no son comparables.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Cantidad de redes', 'd' => 'Gestionar solo Instagram no es lo mismo que sumar TikTok, Facebook y LinkedIn. Cada red pide formatos, horarios y tonos propios, y adaptar el contenido lleva trabajo extra.'],
                        ['t' => 'Volumen y tipo de piezas', 'd' => 'Una historia con texto se resuelve rápido; un reel con guion, edición y subtítulos lleva horas. Importa tanto cuántas piezas por mes como qué tan elaboradas son.'],
                        ['t' => 'Producción del material', 'd' => 'Si el material lo graba tu equipo, el trabajo es editar y publicar. Si hay que organizar sesiones de fotos o video, aparece un costo de producción aparte.'],
                        ['t' => 'Pauta publicitaria', 'd' => 'Armar y optimizar campañas en Meta o TikTok es un trabajo distinto de publicar contenido. Fijate si la gestión de la pauta está incluida y si el presupuesto de anuncios va por separado.'],
                        ['t' => 'Atención de la comunidad', 'd' => 'Responder comentarios y mensajes directos todos los días, incluso fines de semana, cambia por completo la dedicación. No es lo mismo que contestar una vez por jornada.'],
                        ['t' => 'Estrategia e informes', 'd' => 'Un plan con objetivos, un calendario aprobado y un informe que explique qué funcionó suman tiempo de análisis que un servicio básico no siempre tiene.'],
                    ],
                ],
                [
                    'id' => 'freelance-o-agencia',
                    'titulo' => '*Freelance* o agencia',
                    'texto' => [
                        'Las dos opciones pueden funcionar bien. La diferencia no está en quién es mejor, sino en qué tipo de trabajo cubre cada una y qué riesgos asumís.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Community manager freelance', 'd' => 'Suele ser una sola persona que planifica, diseña, redacta y responde. Tenés trato directo y flexibilidad, pero todo depende de su disponibilidad y de cuánto domine cada tarea.'],
                        ['t' => 'Agencia de redes sociales', 'd' => 'Reparte el trabajo entre perfiles distintos: estrategia, diseño, edición, pauta y análisis. Hay más estructura y continuidad, y normalmente más procesos de aprobación.'],
                        ['t' => 'Lo que conviene preguntar', 'd' => 'Quién hace cada parte, qué pasa si esa persona se toma licencia y a nombre de quién quedan las cuentas y los archivos.'],
                    ],
                ],
                [
                    'id' => 'que-deberia-incluir',
                    'titulo' => 'Qué *debería incluir* un buen presupuesto',
                    'texto' => [
                        'Más allá del monto, un presupuesto serio deja por escrito qué vas a recibir. Si algo de esta lista no aparece, preguntalo antes de firmar:',
                    ],
                    'lista' => [
                        'Las redes que se gestionan y la cantidad de publicaciones por formato.',
                        'Quién produce las fotos y los videos, y si la edición está incluida.',
                        'Si responden comentarios y mensajes, en qué horario y con qué criterios.',
                        'Si la gestión de anuncios forma parte del servicio y cómo se paga la inversión en pauta.',
                        'Cómo se aprueba el contenido antes de publicarse.',
                        'Qué informe recibís y con qué frecuencia.',
                        'Que las cuentas, los accesos y los archivos queden a nombre de tu empresa.',
                    ],
                ],
                [
                    'id' => 'comparar',
                    'titulo' => 'Cómo *comparar* propuestas',
                    'texto' => [
                        'Armá una tabla simple con los puntos anteriores en las filas y cada propuesta en una columna. Muchas veces la más económica deja afuera la atención de mensajes o la edición de videos, y la más cara incluye pauta y estrategia que quizá todavía no necesitás.',
                        'Pedí ejemplos de trabajos anteriores parecidos a tu rubro y preguntá cómo miden los resultados. Una propuesta que solo habla de seguidores y me gusta suele mirar lo que menos importa; las que hablan de consultas, mensajes y ventas están más cerca de tu negocio.',
                    ],
                ],
                [
                    'id' => 'nuestro-caso',
                    'titulo' => 'Cómo lo resolvemos desde *México*',
                    'texto' => [
                        'En RankPro somos un equipo con base en México que gestiona las redes de empresas argentinas en remoto. Antes de pasar un presupuesto te preguntamos justamente por estos factores: qué redes usás, cuánto material podés grabar, si querés que respondamos los mensajes y si hay inversión en anuncios.',
                        'Con esas respuestas armamos una propuesta cerrada, con el alcance detallado, para que puedas compararla con cualquier otra en igualdad de condiciones.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Community manager para empresas', 'd' => 'Plan de contenido, edición, publicación, atención de la comunidad y pauta para marcas argentinas.', 'ir' => 'community-manager', 'enlace' => 'Ver community manager para empresas'],
                    ],
                ],
                [
                    'id' => 'senales-de-alerta',
                    'titulo' => 'Señales de *alerta* en un presupuesto',
                    'errores' => [
                        'Prometer una cantidad de seguidores nuevos por mes.',
                        'No aclarar quién es dueño de las cuentas ni de los archivos.',
                        'Un precio cerrado sin preguntar nada sobre tu negocio.',
                        'Incluir sorteos o compra de seguidores como estrategia.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Por qué no publican un precio de referencia?', 'r' => 'Porque el valor depende de las redes, las piezas, la pauta y la atención que incluya cada servicio. Un número genérico te llevaría a comparar propuestas que no son equivalentes.'],
                ['p' => '¿Conviene pagar por hora o por mes?', 'r' => 'Para la gestión continua de redes lo habitual es un abono mensual con un alcance definido. El pago por hora puede servir para tareas puntuales, como una auditoría de perfiles.'],
                ['p' => '¿La inversión en anuncios está incluida en lo que cobra el community manager?', 'r' => 'Normalmente no. La gestión de la pauta es un servicio y el dinero que se invierte en Meta o TikTok se paga aparte, directamente a la plataforma.'],
                ['p' => '¿Qué es más barato, un freelance o una agencia?', 'r' => 'Depende de lo que compares. Un freelance puede salir menos si el alcance es acotado; una agencia suele cubrir más tareas con más personas. Compará siempre el mismo alcance.'],
                ['p' => '¿Ustedes cobran lo mismo a todas las empresas?', 'r' => 'No. Armamos cada presupuesto según las redes, el volumen de piezas, la atención de mensajes y la pauta que necesite tu marca.'],
            ],
            'cierre' => [
                'titulo' => '¿Querés saber cuánto saldría en tu caso?',
                'texto' => 'Contanos qué redes usás, qué vendés y cuánto material podés grabar. Te mandamos una propuesta con el alcance detallado para que la compares con tranquilidad.',
            ],
        ];
    }
}
