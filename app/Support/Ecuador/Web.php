<?php

namespace App\Support\Ecuador;

/**
 * Página /es-ec/diseno-de-paginas-web (español de Ecuador). La registra App\Support\PaisEcuador::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: en Ecuador «tienda online» se busca más que «diseño de
 * páginas web», así que la tienda tiene sección propia junto a la página para
 * empresas y el desarrollo a medida (también buscado como «desarrollo web» y
 * «creación de páginas web»). Se usa «tienda online» y «tienda en línea», que
 * es como se dice allí. Los pagos se mencionan sin nombrar pasarelas concretas
 * ni cifras: no hemos integrado ninguna ecuatoriana y no hay precios que publicar.
 */
class Web
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'diseno-de-paginas-web',
            'equivale' => '/servicios/desarrollo-web',
            'nombre' => 'Diseño de páginas web',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'web',
            'servicio' => 'Diseño y desarrollo web',
            'meta_title' => 'Diseño de Páginas Web para Empresas en Ecuador | RankPro',
            'meta_description' => 'Diseño de páginas web y desarrollo web a medida para empresas de Ecuador: sitios rápidos en celular y listos para Google. Equipo en México.',
            'h1' => 'Diseño de *páginas web* para empresas en Ecuador',
            'intro' => 'Creamos páginas web para empresas, tiendas online y desarrollos a medida pensados para clientes ecuatorianos: rápidos en el celular, fáciles de entender y preparados para que Google los encuentre. Nuestro equipo trabaja desde México y te acompaña en remoto desde la primera idea hasta la publicación.',
            'cta' => 'Cotizar mi página web',
            'mensaje' => 'Hola RankPro, les escribo desde Ecuador. Necesito una página web o una tienda online para mi negocio, ¿me ayudan con una cotización?',
            // Slugs publicados en producción (los de /servicios/desarrollo-web);
            // el controlador descarta los que no existan.
            'guias' => [
                'cuanto-cuesta-una-pagina-web' => 'Qué influye en la inversión de una página web',
                'como-crear-una-pagina-web' => 'Creación de páginas web: las etapas del proyecto',
                'como-hacer-una-tienda-en-linea' => 'Guía para abrir una tienda online',
                'que-es-desarrollo-web' => 'Qué abarca el desarrollo web',
                'ejemplos-de-paginas-web' => 'Páginas web que convierten: ejemplos comentados',
                'desarrollo-de-aplicaciones-web' => 'Cuándo conviene una aplicación web a medida',
            ],
            'secciones' => [
                [
                    'id' => 'problema',
                    'titulo' => 'Una web que *trabaja* para tu negocio',
                    'texto' => [
                        'Muchas empresas en Ecuador tienen una página que se hizo hace tiempo, que nadie actualiza y que en el celular se ve cortada. El cliente entra desde un anuncio o desde Google, no encuentra qué vendes ni cómo contactarte, y se va con la competencia en pocos segundos.',
                        'El diseño de páginas web que hacemos empieza por la pregunta comercial: qué quieres que haga la persona cuando llegue. A partir de ahí decidimos qué secciones van, en qué orden, qué texto lleva cada una y dónde colocar el botón de WhatsApp o el formulario para que pedir una cotización sea sencillo.',
                    ],
                ],
                [
                    'id' => 'tipos',
                    'titulo' => 'Tres tipos de proyecto que *desarrollamos*',
                    'tarjetas' => [
                        ['t' => 'Página web para empresas', 'd' => 'Sitio institucional con una página por servicio, información de contacto clara, formulario y botón de WhatsApp. Ideal para consultorios, estudios, constructoras o empresas de servicios.'],
                        ['t' => 'Tienda online', 'd' => 'Catálogo con fichas de producto, carrito, pagos y avisos de pedido. Pensada para vender a todo Ecuador sin depender solo de las redes sociales.', 'ir' => 'tienda-virtual', 'enlace' => 'Ver el servicio de tienda virtual'],
                        ['t' => 'Desarrollo web a medida', 'd' => 'Portales de clientes, cotizadores, sistemas de reservas o paneles internos cuando una plantilla no alcanza para lo que necesita tu operación.'],
                    ],
                ],
                [
                    'id' => 'tienda',
                    'titulo' => 'Tu *tienda online* lista para vender',
                    'texto' => [
                        'Vender por Instagram o WhatsApp funciona hasta que los pedidos se multiplican y empiezan los errores: precios desactualizados, stock que no cuadra, clientes que preguntan lo mismo una y otra vez. Una tienda en línea ordena todo eso en un solo lugar.',
                        'Elegimos la plataforma según tu caso: algunas empresas necesitan algo sencillo de administrar y otras requieren conectar el inventario con el sistema que ya usan. En cualquier caso, la tienda queda a tu nombre y tu equipo aprende a subir productos, cambiar fotos y revisar pedidos por su cuenta.',
                        'Si lo tuyo es vender por internet, tenemos una página dedicada a la tienda virtual con el detalle de plataformas, pagos y envíos en Ecuador.',
                    ],
                    'lista' => [
                        'Fichas de producto con fotos, variantes y descripciones que también ayudan al SEO.',
                        'Métodos de pago y opciones de envío configurados según cómo despachas.',
                        'Correos o mensajes automáticos de confirmación para cada compra.',
                        'Medición de ventas en Analytics para saber qué canal trae cada pedido.',
                    ],
                ],
                [
                    'id' => 'calidad',
                    'titulo' => 'Lo que cuidamos en cada sitio',
                    'texto' => [
                        'Una página bonita que tarda en abrir o que Google no entiende sirve de poco. Por eso cada proyecto de creación de páginas web incluye una base técnica que no se ve, pero que marca la diferencia en visitas y consultas.',
                    ],
                    'lista' => [
                        'Diseño pensado primero para el celular, que es desde donde entra la mayoría.',
                        'Imágenes optimizadas y código limpio para que cargue rápido incluso con una conexión lenta.',
                        'Estructura de títulos, URLs y metadatos lista para trabajar el posicionamiento.',
                        'Certificado de seguridad, copias de respaldo y panel sencillo para editar textos.',
                        'Analítica instalada desde el primer día para medir qué páginas generan contactos.',
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Las etapas de tu proyecto web',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Reunión de descubrimiento', 'd' => 'Conversamos sobre tu empresa, tus clientes y tus competidores, y definimos qué debe lograr el sitio.'],
                        ['t' => 'Estructura y contenidos', 'd' => 'Te presentamos el mapa de páginas y los textos principales para que los revises antes de pasar al diseño.'],
                        ['t' => 'Diseño y desarrollo', 'd' => 'Construimos el sitio en un entorno de prueba donde puedes navegarlo desde tu celular o computadora y dejar comentarios.'],
                        ['t' => 'Publicación y entrega', 'd' => 'Lo subimos a tu dominio, revisamos que todo funcione y te enseñamos a administrarlo.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Un equipo en México para tu web en *Ecuador*',
                    'texto' => [
                        'No tenemos oficina en Ecuador: todo el proyecto se coordina por videollamada y por escrito, con un tablero donde ves el avance. Como Quito y Guayaquil van una hora por delante del centro de México, las reuniones encajan sin problema en tu jornada.',
                        'Los textos se escriben para tu público. Hablamos de cotización, de envíos a provincia y de pagar con tarjeta o transferencia, porque así lo piensa un comprador ecuatoriano.',
                    ],
                ],
                [
                    'id' => 'evitar',
                    'titulo' => 'Errores que encarecen una *página web*',
                    'errores' => [
                        'Registrar el dominio a nombre del diseñador y no de la empresa.',
                        'Elegir una plantilla por lo vistosa y no por lo que tienes que vender.',
                        'Publicar sin revisar cómo se ve y carga en un celular común.',
                        'Lanzar la tienda sin probar el proceso de pago de principio a fin.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué diferencia hay entre diseño de páginas web y desarrollo web?', 'r' => 'El diseño se ocupa de cómo se ve y se recorre el sitio; el desarrollo, de que funcione por dentro. En nuestros proyectos van juntos, y cuando hace falta una función especial hablamos de desarrollo web a medida.'],
                ['p' => '¿Pueden hacer una tienda online para vender en todo Ecuador?', 'r' => 'Sí. Configuramos el catálogo, los pagos y las opciones de envío según cómo despachas tus pedidos, ya sea dentro de tu ciudad o a otras provincias.'],
                ['p' => '¿Podré editar la página yo mismo?', 'r' => 'Sí. Te dejamos un panel sencillo y te mostramos cómo cambiar textos, fotos y productos. Si prefieres que lo hagamos nosotros, también se puede acordar.'],
                ['p' => '¿Ustedes también se encargan del dominio y el hosting?', 'r' => 'Te ayudamos a contratarlos o a usar los que ya tienes, pero siempre quedan registrados a nombre de tu empresa para que no dependas de nadie.'],
                ['p' => '¿De qué depende la cotización de una página web?', 'r' => 'De la cantidad de páginas, de si incluye tienda o funciones a medida y de quién prepara los textos y fotos. Te enviamos la propuesta después de entender tu proyecto.'],
            ],
            'cierre' => [
                'titulo' => '¿Lista tu empresa para estrenar sitio web?',
                'texto' => 'Cuéntanos qué vendes, si ya tienes una página y qué te gustaría que hiciera mejor. Te respondemos con una propuesta pensada para tu negocio.',
            ],
        ];
    }
}
