<?php

namespace App\Support\Espana;

/**
 * Página /es-es/diseno-web-barcelona (español de España). La registra App\Support\PaisEspana::paginas().
 * Misma forma y mismas reglas que las páginas de PaisEspana.
 *
 * Plan de contenido 2026-11-29 (ES-06). Landing de ciudad sin equivalente en
 * México: cuelga de /es-es/diseno-web (`padre`). Sin oficina en Barcelona.
 * Texto propio, distinto de la landing SEO de Barcelona.
 */
class DisenoBarcelona
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'diseno-web-barcelona',
            'equivale' => null,
            'padre' => 'diseno-web',
            'nombre' => 'Diseño web en Barcelona',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'web',
            'servicio' => 'Diseño web en Barcelona',
            'meta_title' => 'Diseño Web en Barcelona para Empresas | RankPro',
            'meta_description' => 'Diseño web para empresas de Barcelona: webs rápidas, claras y preparadas para SEO. Trabajo en remoto y en español de España. Pide tu presupuesto.',
            'h1' => '*Diseño web* en Barcelona',
            'intro' => 'Diseñamos webs para empresas de Barcelona que quieren explicar mejor lo que hacen y recibir más contactos. Nuestro servicio de diseño web en Barcelona se presta en remoto: el equipo está en México, no tenemos estudio en la ciudad y lo coordinamos todo por videollamada y por escrito.',
            'cta' => 'Pedir presupuesto de diseño web',
            'mensaje' => 'Hola RankPro, escribo desde Barcelona y quiero un presupuesto de diseño web.',
            'guias' => [
                'como-crear-una-pagina-web' => 'Cómo crear una web paso a paso',
                'cuanto-cuesta-una-pagina-web' => 'De qué depende el precio de una web',
            ],
            'secciones' => [
                [
                    'id' => 'necesitas',
                    'titulo' => 'Qué web necesita tu empresa',
                    'texto' => [
                        'En una ciudad con tanta cultura de diseño, la tentación es encargar una web llamativa y dejar el contenido para el final. Nosotros lo hacemos al revés: primero decidimos qué tiene que entender el visitante y qué queremos que haga, y después buscamos la forma visual que mejor lo cuenta.',
                        'El tipo de web depende de cómo te llegan los clientes. Un estudio creativo necesita un portafolio que cargue rápido aunque tenga muchas imágenes; una academia o una clínica, páginas claras por servicio y un formulario sencillo; un hotel o un restaurante con turistas, una versión en inglés bien cuidada.',
                        'Si ya tienes web, valoramos si merece la pena rediseñarla o basta con mejorarla. Rehacer desde cero no siempre compensa, sobre todo cuando la web actual ya aparece en Google para búsquedas que te traen trabajo.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Web de servicios', 'd' => 'Para despachos, clínicas, academias o empresas técnicas que venden confianza y necesitan explicar cada servicio por separado.'],
                        ['t' => 'Portafolio visual', 'd' => 'Para estudios de arquitectura, interiorismo, fotografía o diseño que necesitan enseñar proyectos sin sacrificar la velocidad.'],
                        ['t' => 'Web para visitantes', 'd' => 'Para negocios con clientela internacional que necesitan varias versiones de idioma y reservas o consultas fáciles.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Cómo trabajamos en remoto',
                    'texto' => [
                        'No quedaremos en una cafetería del Born para enseñarte bocetos. Todo el proceso es digital: compartimos las maquetas en un enlace, dejas tus comentarios sobre la propia pantalla y cada versión aprobada queda registrada.',
                        'Las videollamadas se programan por la tarde de Barcelona, cuando coincide la jornada con México. El resto del tiempo te mantenemos informado por escrito, de modo que puedes revisar el avance cuando te venga bien.',
                    ],
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Briefing', 'd' => 'Hablamos de tus servicios, tu público y las webs que te gustan y las que no, para fijar el punto de partida.'],
                        ['t' => 'Estructura y textos', 'd' => 'Proponemos el mapa de páginas y redactamos o adaptamos los contenidos antes de diseñar.'],
                        ['t' => 'Diseño visual', 'd' => 'Presentamos las pantallas principales en versión móvil y de escritorio para que las comentes.'],
                        ['t' => 'Desarrollo y publicación', 'd' => 'Programamos, probamos formularios y velocidad, configuramos la medición y publicamos.'],
                    ],
                ],
                [
                    'id' => 'incluye',
                    'titulo' => 'Qué incluye el diseño web',
                    'lista' => [
                        'Diseño propio adaptado a tu marca, sin plantillas reconocibles a simple vista.',
                        'Versión para pantallas pequeñas trabajada con el mismo detalle que la de escritorio.',
                        'Estructura preparada para el SEO, con títulos, direcciones y enlaces internos cuidados.',
                        'Imágenes comprimidas y código ligero para que la web cargue con rapidez.',
                        'Opción de varios idiomas preparada desde la estructura, aunque empieces solo con uno.',
                        'Formularios, aviso de cookies y medición con Google Analytics funcionando al publicar.',
                        'Formación para que tu equipo cambie textos e imágenes por su cuenta.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Posicionamiento en Barcelona', 'd' => 'Cuando la web esté publicada, podemos trabajar para que aparezca en las búsquedas locales de tu sector.', 'ir' => 'agencia-seo-barcelona', 'enlace' => 'Ver agencia SEO en Barcelona'],
                        ['t' => 'Diseño web para toda España', 'd' => 'Webs corporativas y desarrollos a medida para empresas de cualquier provincia.', 'ir' => 'diseno-web', 'enlace' => 'Ver diseño web'],
                    ],
                ],
                [
                    'id' => 'idiomas',
                    'titulo' => 'Castellano, catalán e *inglés*',
                    'texto' => [
                        'Muchas webs barcelonesas necesitan más de un idioma. La estructura técnica la dejamos lista para ello, con las etiquetas que indican a Google qué versión mostrar a cada usuario. Los textos los redactamos en castellano; las versiones en catalán o en inglés conviene que las revise una persona nativa antes de publicarlas.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Tenéis estudio de diseño en Barcelona?', 'r' => 'No. El equipo está en México y trabajamos con empresas de Barcelona en remoto, con maquetas compartidas, videollamadas y seguimiento por escrito.'],
                ['p' => '¿Podéis hacer la web en varios idiomas?', 'r' => 'Sí. Preparamos la estructura multidioma y redactamos en castellano; las versiones en catalán o inglés las revisa una persona nativa.'],
                ['p' => '¿Con qué gestor de contenidos trabajáis?', 'r' => 'Depende del proyecto. Para webs corporativas solemos usar WordPress o un desarrollo propio, siempre con un panel que tu equipo pueda manejar.'],
                ['p' => '¿Rediseñar la web hará que pierda posiciones?', 'r' => 'No tiene por qué. Antes de publicar revisamos qué páginas reciben tráfico y redirigimos las direcciones antiguas a las nuevas.'],
                ['p' => '¿Cómo se prepara el presupuesto?', 'r' => 'Tras una primera conversación sobre las páginas, los idiomas y las funciones que necesitas. Te enviamos el alcance y el presupuesto por escrito.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué debería transmitir la web de tu empresa?',
                'texto' => 'Cuéntanos a qué te dedicas en Barcelona y qué no te convence de tu web actual. Te propondremos por dónde empezaríamos.',
            ],
        ];
    }
}
