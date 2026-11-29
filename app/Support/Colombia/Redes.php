<?php

namespace App\Support\Colombia;

/**
 * Página /es-co/agencia-de-redes-sociales (español de Colombia). La registra App\Support\PaisColombia::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisEspana.
 *
 * Por qué este enfoque: en Colombia la búsqueda grande es «community manager»,
 * pero buena parte es gente buscando empleo. Por eso la página explica qué hace
 * un community manager externo frente a contratar a alguien de planta, y usa
 * «agencia de redes sociales» y «manejo de redes sociales» (menos volumen, KD
 * bajo, intención de contratar) como términos principales. Se nombran Instagram,
 * Facebook, TikTok, WhatsApp Business y LinkedIn porque son los canales que pesan
 * allí. El equipo está en México: se dice claro que el material del día a día lo
 * graba el cliente o alguien local, para no prometer visitas que no hacemos.
 */
class Redes
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'agencia-de-redes-sociales',
            'equivale' => '/servicios/social-media',
            'nombre' => 'Redes sociales',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'social',
            'servicio' => 'Manejo de redes sociales',
            'meta_title' => 'Agencia de Redes Sociales en Colombia | RankPro',
            'meta_description' => 'Agencia de redes sociales para empresas de Colombia: community manager externo, contenido para Instagram, TikTok y Facebook, comunidad y reportes claros.',
            'h1' => 'Agencia de *redes sociales* para empresas de Colombia',
            'intro' => 'Nos encargamos del manejo de redes sociales de tu marca: qué decir, en qué canal, cuándo publicarlo y cómo responder a quien escribe. El equipo está en México y trabaja en remoto con empresas colombianas, en un español que tus clientes reconocen como propio.',
            'cta' => 'Pedir cotización de redes',
            'mensaje' => 'Hola RankPro, les escribo desde Colombia. Quiero una cotización para el manejo de las redes sociales de mi empresa.',
            'guias' => [
                'que-es-social-media-marketing' => 'Social media marketing explicado sin rodeos',
                'community-manager' => 'Las funciones de un community manager',
                'herramientas-para-community-manager' => 'Herramientas que usa un community manager',
                'cuanto-cuesta-manejo-de-redes-sociales' => 'De qué depende el costo de manejar redes',
                'social-media-ads' => 'Pauta en redes: cuándo vale la pena',
            ],
            'secciones' => [
                [
                    'id' => 'community-manager',
                    'titulo' => 'Community manager externo o de *planta*',
                    'texto' => [
                        'Mucha gente que busca «community manager» en Colombia está buscando trabajo, y otra parte quiere saber si le conviene tener a alguien dentro de la empresa. Las dos opciones sirven; la diferencia está en qué necesita tu negocio.',
                        'Una persona de planta conoce el día a día y puede grabar en el momento, pero suele cargar sola con todo: ideas, diseño, textos, respuestas, pauta y reportes. Cuando se enferma, sale a vacaciones o renuncia, las cuentas se quedan quietas.',
                        'Un community manager externo, como el que ponemos nosotros, llega con un equipo detrás: alguien piensa la estrategia, alguien edita, alguien revisa los números. Tú no tienes que formarlo ni supervisar cada publicación, y el trabajo no depende de una sola persona.',
                        'También hay un punto medio que funciona bien: alguien de tu empresa graba y atiende lo urgente, y nosotros planeamos, editamos, publicamos y medimos. Es la fórmula más común con las marcas que trabajan con nosotros desde Colombia.',
                    ],
                ],
                [
                    'id' => 'servicio',
                    'titulo' => 'Lo que cubre la gestión de redes sociales',
                    'texto' => ['Armamos el alcance según lo que ya tienes resuelto y lo que te falta. Estas son las piezas con las que solemos trabajar:'],
                    'tarjetas' => [
                        ['t' => 'Estrategia de contenidos', 'd' => 'A quién le hablas, con qué tono, qué temas te diferencian y cuáles conviene evitar.'],
                        ['t' => 'Parrilla de publicaciones', 'd' => 'Cada pieza con su idea, formato y propósito. La revisas y apruebas antes de que salga.'],
                        ['t' => 'Edición de fotos y videos', 'd' => 'Convertimos lo que grabas con el celular en reels, carruseles e historias con buena factura.'],
                        ['t' => 'Copys y diseño', 'd' => 'Textos que suenan a tu marca y gráficas coherentes con tu identidad visual.'],
                        ['t' => 'Atención de comunidad', 'd' => 'Respuesta a comentarios y mensajes con reglas acordadas, y aviso a tu equipo cuando un caso lo necesita.'],
                        ['t' => 'Pauta en Meta y TikTok', 'd' => 'Campañas pagas cuando hay una oferta concreta y un lugar claro al que llevar a la gente.'],
                    ],
                ],
                [
                    'id' => 'canales',
                    'titulo' => 'Los canales que más *pesan* en Colombia',
                    'tarjetas' => [
                        ['t' => 'Instagram', 'd' => 'La vitrina de muchos negocios: producto, antes y después, detrás de cámaras y reseñas en historias.'],
                        ['t' => 'Facebook', 'd' => 'Sigue moviendo grupos, eventos y públicos adultos, y es la base de la pauta en Meta.'],
                        ['t' => 'TikTok', 'd' => 'Ideal para explicar, mostrar procesos y dar la cara. Exige constancia y alguien dispuesto a aparecer.'],
                        ['t' => 'WhatsApp Business', 'd' => 'Donde termina buena parte de las conversaciones. Ordenamos catálogo, respuestas rápidas y etiquetas.'],
                        ['t' => 'LinkedIn', 'd' => 'Para empresas que venden a otras empresas. Los perfiles de los directivos suelen rendir más que la página.'],
                    ],
                ],
                [
                    'id' => 'en-remoto',
                    'titulo' => 'Cómo trabajamos desde México con tu equipo',
                    'texto' => [
                        'No tenemos gente en Colombia que vaya a tu negocio a tomar fotos, y es mejor decirlo de entrada. Lo que sí hacemos es mandarte guiones cortos y una lista de tomas con ejemplos, para que tú o alguien de tu equipo grabe con el celular lo que pasa en el local, la obra o el taller.',
                        'Si quieres material más producido, puedes contratar a un fotógrafo o videógrafo de tu ciudad y nosotros le pasamos el brief. Desde México nos ocupamos de elegir, editar, escribir, publicar y responder, así que tus redes muestran tu negocio real y no fotos de banco.',
                    ],
                ],
                [
                    'id' => 'como-trabajamos',
                    'titulo' => 'El ciclo de cada mes, paso a paso',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Reunión de arranque', 'd' => 'Revisamos lanzamientos, promociones, temporadas y fechas que importan para tu sector en Colombia.'],
                        ['t' => 'Grabación y envío', 'd' => 'Te llega la lista de tomas; tu equipo graba y sube el material a una carpeta compartida.'],
                        ['t' => 'Revisión en bloque', 'd' => 'Ves toda la parrilla junta y dejas los ajustes en un solo documento, no en chats sueltos.'],
                        ['t' => 'Publicación y análisis', 'd' => 'Sale lo aprobado, atendemos la comunidad y cerramos con un reporte de lo que funcionó y lo que cambiaremos.'],
                    ],
                ],
                [
                    'id' => 'resultados',
                    'titulo' => 'Señales de que las redes están trabajando',
                    'lista' => [
                        'Conversaciones en WhatsApp o en mensajes directos que terminan en cotización o venta.',
                        'Tráfico hacia tu sitio web que llega desde cada perfil.',
                        'Contenidos que la gente guarda, comparte o reenvía a un amigo.',
                        'Dudas frecuentes que se repiten y vale la pena responder en la web.',
                        'Personas que llegan a tu negocio diciendo que te vieron en Instagram o TikTok.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Errores que vemos en el manejo de redes',
                    'errores' => [
                        'Abrir perfiles en todas las plataformas y abandonarlos a medias.',
                        'Publicar solo promociones, sin nada que ayude o entretenga.',
                        'Contestar tarde o no contestar los mensajes de WhatsApp que deja la pauta.',
                        'Rifas para ganar seguidores que nunca van a comprar.',
                        'Dejar las cuentas a nombre del sobrino o del proveedor anterior y perder el acceso.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué diferencia hay entre una agencia de redes sociales y un freelance?', 'r' => 'Un freelance suele hacerlo todo solo. En una agencia la estrategia, la edición, la pauta y el análisis los cubren personas distintas, y el trabajo sigue aunque alguien falte.'],
                ['p' => '¿Ustedes graban el contenido?', 'r' => 'No. El equipo está en México, así que las fotos y videos los graba tu equipo o alguien local con nuestra guía. Nosotros editamos, escribimos y publicamos.'],
                ['p' => '¿Cuánto cuesta el manejo de redes sociales?', 'r' => 'Depende de cuántas redes se manejen, cuántas piezas se produzcan y si incluye atención de mensajes o pauta. Te enviamos una cotización cuando entendemos qué necesitas.'],
                ['p' => '¿Responden los mensajes de WhatsApp y Instagram?', 'r' => 'Sí, si entra en el alcance. Acordamos antes qué preguntas contestamos nosotros y cuáles pasan a tu equipo de ventas o servicio.'],
                ['p' => '¿Las cuentas quedan a nombre de mi empresa?', 'r' => 'Siempre. Trabajamos con accesos que nos das sobre tus perfiles y tu Business Manager, y puedes retirarlos cuando quieras.'],
            ],
            'cierre' => [
                'titulo' => '¿Tus redes te traen clientes o solo likes?',
                'texto' => 'Mándanos el enlace de tus perfiles y cuéntanos qué vendes y a quién. Te decimos en qué canal pondríamos la energía primero.',
            ],
        ];
    }
}
