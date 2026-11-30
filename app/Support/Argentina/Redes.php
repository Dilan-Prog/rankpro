<?php

namespace App\Support\Argentina;

/**
 * Página /es-ar/community-manager (español de Argentina). La registra App\Support\PaisArgentina::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: «community manager» es la búsqueda con más volumen de
 * todos los países, pero una parte grande es gente que busca empleo o cursos.
 * Por eso la página arranca explicando qué hace un community manager y compara
 * el externo con sumar a alguien al equipo, que es la duda real de una empresa;
 * una FAQ aclara que no es un aviso de empleo. Se cubren también «social media
 * marketing», «gestión», «manejo» y «agencia de redes sociales». El equipo está
 * en México: se dice que el material lo graba el cliente, para no prometer
 * visitas. Voseo en todo («grabás», «pasanos»): el tuteo suena extranjero allí.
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
            'meta_title' => 'Community Manager para Empresas en Argentina | RankPro',
            'meta_description' => 'Community manager externo para empresas de Argentina: gestión de redes sociales, contenido para Instagram y TikTok, pauta y social media marketing medible.',
            'h1' => '*Community manager* externo para empresas de Argentina',
            'intro' => 'Nos ocupamos de la gestión de redes sociales de tu marca: el plan de contenido, las publicaciones, las respuestas y la pauta. Funcionamos como tu community manager externo, con un equipo en México que trabaja en remoto y escribe como habla tu público argentino.',
            'cta' => 'Pedir presupuesto de redes',
            'mensaje' => 'Hola RankPro, les escribo desde Argentina. Quiero un presupuesto para el manejo de las redes sociales de mi empresa.',
            'guias' => [
                'que-es-social-media-marketing' => 'Social media marketing: qué es y para qué sirve',
                'community-manager' => 'Qué hace un community manager en el día a día',
                'herramientas-para-community-manager' => 'Las herramientas de trabajo de un community manager',
                'cuanto-cuesta-manejo-de-redes-sociales' => 'Qué influye en el precio del manejo de redes',
                'social-media-ads' => 'Anuncios en redes sociales: cuándo invertir',
            ],
            'secciones' => [
                [
                    'id' => 'que-hace',
                    'titulo' => '¿Qué hace un *community manager*?',
                    'texto' => [
                        'Si buscaste «community manager» en Google, seguro te cruzaste con avisos de empleo y cursos. Es lógico: es uno de los puestos más pedidos del marketing digital en Argentina. Pero si lo que tenés es una empresa, la pregunta de fondo es otra: ¿sumo a alguien al equipo o tercerizo la tarea?',
                        'Un community manager define qué publica la marca, en qué red y con qué tono; produce o coordina las piezas; responde comentarios y mensajes; y mira los números para saber qué sirve y qué no. Es un trabajo que mezcla estrategia, redacción, diseño y atención al cliente, y pocas veces una sola persona domina todo eso.',
                    ],
                ],
                [
                    'id' => 'externo-o-interno',
                    'titulo' => 'Externo o en el equipo: *pros y contras*',
                    'tarjetas' => [
                        ['t' => 'Sumar a alguien al equipo', 'd' => 'Conoce el negocio de cerca y puede grabar en el momento. A cambio, carga solo con ideas, diseño, textos y respuestas, y cuando falta, las cuentas se frenan.'],
                        ['t' => 'Contratar un community manager externo', 'd' => 'Llega con un equipo detrás: estrategia, edición, pauta y análisis. No tenés que capacitarlo ni revisar cada posteo, y el trabajo sigue aunque alguien se tome licencia.'],
                        ['t' => 'Esquema mixto', 'd' => 'Alguien de tu empresa graba y atiende lo urgente; nosotros planificamos, editamos, publicamos y medimos. Es el formato que mejor anda con equipos chicos.'],
                    ],
                ],
                [
                    'id' => 'gestion',
                    'titulo' => 'Qué incluye la *gestión de redes sociales*',
                    'texto' => ['Ajustamos el alcance a lo que ya tenés resuelto. Estas son las piezas habituales del manejo de redes sociales que hacemos:'],
                    'tarjetas' => [
                        ['t' => 'Estrategia y tono', 'd' => 'A quién le habla tu marca, qué temas la distinguen y qué conviene no publicar.'],
                        ['t' => 'Calendario de contenidos', 'd' => 'Cada posteo con su objetivo y su formato, para que lo apruebes antes de que salga.'],
                        ['t' => 'Edición de reels y carruseles', 'd' => 'Lo que grabás con el celular se convierte en piezas prolijas y fáciles de mirar.'],
                        ['t' => 'Textos y diseño', 'd' => 'Copys con voseo y gráficas que respetan la identidad de tu marca.'],
                        ['t' => 'Atención de la comunidad', 'd' => 'Respuestas a comentarios y mensajes con criterios acordados, y derivación a tu equipo cuando hace falta.'],
                        ['t' => 'Pauta en Meta y TikTok', 'd' => 'Campañas pagas cuando hay una oferta clara y un lugar adonde mandar a la gente.'],
                    ],
                ],
                [
                    'id' => 'social-media-marketing',
                    'titulo' => 'Social media marketing con *objetivos de venta*',
                    'texto' => [
                        'El social media marketing no consiste en estar en todas las redes, sino en usar las que mueven a tu cliente. En Argentina, Instagram sigue siendo la vidriera de muchos comercios, TikTok rinde para mostrar procesos y dar la cara, Facebook sostiene públicos adultos y grupos de compraventa, y LinkedIn sirve si le vendés a otras empresas.',
                        'Y casi todo termina en WhatsApp. Por eso ordenamos también el catálogo, las respuestas rápidas y las etiquetas de WhatsApp Business, para que las consultas que generan las redes no se pierdan en el chat.',
                    ],
                ],
                [
                    'id' => 'agencia',
                    'titulo' => 'Una agencia de redes sociales con el equipo en *México*',
                    'texto' => [
                        'Nuestro equipo no viaja a Argentina para producir contenido, y es mejor saberlo desde el principio. Lo que hacemos es prepararte guiones cortos y referencias de cada toma, de modo que vos o alguien del local pueda registrar con el celular lo que pasa en el negocio, el showroom o el taller.',
                        'Si preferís algo más producido, podés contratar un fotógrafo de tu ciudad y nosotros le armamos las indicaciones. Desde México seleccionamos, editamos, redactamos, publicamos y respondemos. Buenos Aires va tres horas adelante, así que la reunión de planificación la hacemos en la mañana mexicana.',
                    ],
                ],
                [
                    'id' => 'ciclo',
                    'titulo' => 'Así funciona *cada mes*',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Planificación', 'd' => 'Repasamos lanzamientos, promociones y fechas fuertes del comercio argentino, como el Hot Sale o las fiestas de fin de año.'],
                        ['t' => 'Material', 'd' => 'Recibís la lista de tomas, tu equipo graba y sube los archivos a una carpeta compartida.'],
                        ['t' => 'Aprobación', 'd' => 'Revisás el calendario completo y dejás los cambios en un único documento.'],
                        ['t' => 'Publicación e informe', 'd' => 'Sale lo aprobado, atendemos la comunidad y cerramos con un informe de qué rindió y qué vamos a ajustar.'],
                    ],
                ],
                [
                    'id' => 'senales',
                    'titulo' => 'Señales de que tus redes *rinden*',
                    'lista' => [
                        'Mensajes directos y chats de WhatsApp que terminan en presupuesto o venta.',
                        'Visitas a tu sitio que llegan desde Instagram o TikTok.',
                        'Publicaciones que la gente guarda o le manda a un conocido.',
                        'Clientes que te cuentan que te conocieron por las redes.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Errores frecuentes en el *manejo de redes*',
                    'errores' => [
                        'Querer estar en todas las redes a la vez y no sostener ninguna.',
                        'Llenar el perfil de descuentos sin contenido que aporte algo.',
                        'Dejar sin respuesta los chats que genera la pauta.',
                        'Comprar seguidores o hacer sorteos que atraen gente sin interés en la marca.',
                        'Perder el acceso porque las cuentas estaban a nombre de un exempleado.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué diferencia hay entre un community manager y una agencia de redes sociales?', 'r' => 'Un community manager suele trabajar solo. En una agencia, la estrategia, el diseño, la pauta y el análisis los cubren personas distintas, y vos tenés un único interlocutor.'],
                ['p' => '¿Esta página es una búsqueda de community managers?', 'r' => 'No. Está pensada para empresas que quieren tercerizar sus redes; no es un aviso de empleo.'],
                ['p' => '¿Ustedes graban el contenido?', 'r' => 'No. Como el equipo está en México, las fotos y los videos los graba tu gente o alguien local con nuestra guía. Nosotros editamos, redactamos y publicamos.'],
                ['p' => '¿Contestan los mensajes de Instagram y WhatsApp?', 'r' => 'Sí, si está dentro del alcance. Acordamos qué consultas respondemos nosotros y cuáles pasan a tu equipo de ventas.'],
                ['p' => '¿Cuánto cuesta el manejo de redes sociales?', 'r' => 'Depende de cuántas redes, cuántas piezas por mes y si incluye atención de mensajes o pauta. Te armamos el presupuesto cuando sabemos qué necesitás.'],
                ['p' => '¿Las cuentas quedan a nombre de mi empresa?', 'r' => 'Siempre. Trabajamos con los accesos que nos das en tus perfiles y en el administrador comercial de Meta, y podés quitarlos cuando quieras.'],
            ],
            'cierre' => [
                'titulo' => '¿Tus redes te traen clientes o solo me gusta?',
                'texto' => 'Pasanos el enlace de tus perfiles y contanos qué vendés. Te decimos en qué red pondríamos el foco primero.',
            ],
        ];
    }
}
