<?php

namespace App\Support\Espana;

/**
 * Página /es-es/agencia-seo-madrid (español de España). La registra App\Support\PaisEspana::paginas().
 * Misma forma y mismas reglas que las páginas de PaisEspana.
 *
 * Plan de contenido 2026-11-29 (ES-07). Landing de ciudad sin equivalente en
 * México: cuelga de /es-es/agencia-seo (`padre`). Sin oficina en Madrid. Texto
 * propio, distinto de Barcelona: aquí el eje es la competencia del mercado.
 * «diseño web madrid» (KD alto) no tiene landing todavía.
 */
class SeoMadrid
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'agencia-seo-madrid',
            'equivale' => null,
            'padre' => 'agencia-seo',
            'nombre' => 'Agencia SEO en Madrid',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'panel',
            'servicio' => 'Posicionamiento SEO en Madrid',
            'meta_title' => 'Agencia SEO en Madrid para Pymes | RankPro',
            'meta_description' => 'Posicionamiento SEO para empresas de Madrid, en remoto: auditoría, contenidos, autoridad y seguimiento mensual. Pide tu presupuesto.',
            'h1' => '*Agencia SEO* en Madrid',
            'intro' => 'Madrid concentra a muchas de las empresas que más invierten en buscadores, y eso se nota en cada resultado. Como agencia SEO que trabaja en remoto desde México, ayudamos a pymes madrileñas a elegir las búsquedas que pueden ganar y a construir una web que compita con argumentos, no con atajos.',
            'cta' => 'Pedir presupuesto SEO',
            'mensaje' => 'Hola RankPro, escribo desde Madrid y quiero un presupuesto de SEO.',
            'guias' => [
                'como-hacer-posicionamiento-seo' => 'Cómo hacer posicionamiento SEO paso a paso',
                'herramientas-seo' => 'Herramientas SEO',
            ],
            'secciones' => [
                [
                    'id' => 'competencia',
                    'titulo' => 'Competencia *SEO* en Madrid',
                    'texto' => [
                        'En la capital es habitual que las primeras posiciones de una búsqueda comercial las ocupen grandes marcas con sede en la ciudad, comparadores y directorios profesionales. Intentar desbancarlos de frente en la consulta más genérica suele ser una carrera larga y cara para una pyme.',
                        'El posicionamiento web en Madrid funciona mejor con otra táctica: encontrar las búsquedas en las que la intención está clara y la competencia es menor. Un despacho que se especializa en un tipo de procedimiento, una clínica que trata una dolencia concreta o una empresa de reformas que se centra en cierto tipo de vivienda tienen más opciones que quien quiere aparecer para todo.',
                        'La geografía también cuenta. La Comunidad de Madrid reúne distritos muy distintos y municipios con identidad propia, como Alcobendas, Pozuelo, Getafe o Las Rozas. Solo tiene sentido crear contenido para una zona si la gente la menciona al buscar y si de verdad das servicio allí.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Búsquedas especializadas', 'd' => 'Consultas largas y precisas que revelan una necesidad concreta y atraen a menos competidores fuertes.'],
                        ['t' => 'Zonas con demanda propia', 'd' => 'Distritos o municipios que la gente incluye en sus búsquedas y donde tienes clientes reales.'],
                        ['t' => 'Contenido que compara', 'd' => 'Páginas que ayudan a elegir entre opciones, un terreno donde los directorios suelen quedarse cortos.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Cómo trabajamos en remoto',
                    'texto' => [
                        'No tenemos oficina en Madrid ni en ninguna otra ciudad española. El equipo está en México y coordina el proyecto con videollamadas en una franja pactada y un tablero compartido donde ves en qué se está trabajando cada semana.',
                        'Esto exige orden por ambas partes. Te pediremos una persona de contacto que conozca el negocio, que valide los textos y que nos avise de cambios en servicios, horarios o promociones. A cambio, recibes explicaciones por escrito de cada decisión y acceso a todos los datos.',
                    ],
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Estudio de mercado', 'd' => 'Medimos qué búsquedas tienen demanda en Madrid y analizamos a quién te enfrentas en cada una.'],
                        ['t' => 'Selección de objetivos', 'd' => 'Elegimos un grupo de consultas alcanzables y otro de largo recorrido, y te explicamos el motivo.'],
                        ['t' => 'Trabajo sobre la web', 'd' => 'Mejoras técnicas, páginas nuevas o reescritas y enlaces internos hacia lo que más vendes.'],
                        ['t' => 'Informe mensual', 'd' => 'Posiciones, clics, contactos y próximos pasos, con lo que no ha funcionado incluido.'],
                    ],
                ],
                [
                    'id' => 'incluye',
                    'titulo' => 'Qué incluye el posicionamiento en Madrid',
                    'texto' => ['Cada proyecto se ajusta a su punto de partida, pero estas son las piezas que suelen formar parte del trabajo:'],
                    'lista' => [
                        'Revisión técnica para que el buscador rastree e indexe tus páginas importantes.',
                        'Mapa de palabras clave con la competencia madrileña de cada término.',
                        'Contenidos de servicio y artículos que resuelven dudas previas a la contratación.',
                        'Campaña de autoridad con menciones en medios, asociaciones sectoriales y socios reales.',
                        'Ficha de Google cuidada si recibes clientes en un local de la comunidad.',
                        'Seguimiento mensual de resultados ligados a contactos y ventas.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Posicionamiento en toda España', 'd' => 'Para negocios madrileños que también captan clientes en otras provincias.', 'ir' => 'agencia-seo', 'enlace' => 'Ver agencia SEO'],
                    ],
                ],
                [
                    'id' => 'riesgos',
                    'titulo' => 'Atajos que salen *caros* en un mercado tan disputado',
                    'errores' => [
                        'Comprar enlaces en redes de blogs para ganar autoridad rápido.',
                        'Publicar decenas de artículos genéricos escritos sin revisión.',
                        'Duplicar la misma página cambiando solo el nombre del distrito.',
                        'Medir el éxito por posiciones de palabras sin búsquedas reales.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Tenéis oficina en Madrid?', 'r' => 'No. El equipo está en México y trabajamos con empresas madrileñas en remoto, con videollamadas pactadas y seguimiento por escrito.'],
                ['p' => '¿Es más difícil posicionar una web en Madrid?', 'r' => 'En las búsquedas genéricas suele haber más competencia que en otras ciudades. Por eso empezamos por consultas concretas donde una pyme puede destacar.'],
                ['p' => '¿Trabajáis también con municipios de la Comunidad de Madrid?', 'r' => 'Sí. Si das servicio en municipios como Alcobendas o Getafe y la gente los incluye al buscar, se valora crear contenido específico para ellos.'],
                ['p' => '¿Cuándo se empiezan a notar los resultados?', 'r' => 'Depende de la competencia, del estado de la web y de la autoridad de partida. Las primeras mejoras técnicas suelen reflejarse antes que los contenidos nuevos.'],
                ['p' => '¿Cuánto cuesta el SEO para una empresa de Madrid?', 'r' => 'Depende del sector, de la competencia y del trabajo que necesite tu web. Te enviamos un presupuesto tras analizar tu situación.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué búsquedas podrías ganar en Madrid?',
                'texto' => 'Cuéntanos a qué se dedica tu empresa y en qué zonas trabajas. Te diremos dónde vemos margen para crecer y dónde no merece la pena competir.',
            ],
        ];
    }
}
