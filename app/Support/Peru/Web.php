<?php

namespace App\Support\Peru;

/**
 * Página /es-pe/diseno-de-paginas-web (español de Perú). La registra App\Support\PaisPeru::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: es la página con más demanda en Perú según Semrush.
 * Desde el plan del 29/11/2026 la tienda tiene página propia
 * (/es-pe/tienda-virtual): sale del meta_title y del h1 para no competir con
 * ella, y aquí queda solo un resumen con tarjeta que la enlaza. Solo Shopify o
 * a medida, que son las plataformas que RankPro trabaja. El slug y el h1 siguen con «diseño de páginas
 * web», la búsqueda comercial, y el texto recoge «desarrollo web» y «creación
 * de páginas web». Web para empresas, tienda y desarrollo a medida van en una
 * sola página para no repartir la autoridad. El costo se explica por sus
 * factores, sin cifras: no hay precios confirmados en soles.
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
            'meta_title' => 'Diseño de Páginas Web para Empresas en Perú | RankPro',
            'meta_description' => 'Diseño de páginas web para empresas del Perú: webs corporativas rápidas, listas para Google, y desarrollo web a medida. Equipo remoto en México.',
            'h1' => '*Diseño de páginas web* para empresas del Perú',
            'intro' => 'Creamos páginas web para empresas, tiendas virtuales y sistemas a medida para negocios peruanos que necesitan que su sitio consiga clientes, no solo que esté en línea. El equipo trabaja desde México, en remoto, y redacta cada texto pensando en quien compra en el Perú.',
            'cta' => 'Cotizar mi página web',
            'mensaje' => 'Hola RankPro, les escribo desde Perú. Quiero una cotización para una página web o una tienda online.',
            // Slugs publicados en producción (los de /servicios/desarrollo-web);
            // el controlador descarta los que no existan.
            'guias' => [
                'cuanto-cuesta-una-pagina-web' => 'Qué hace variar el precio de una página web',
                'como-crear-una-pagina-web' => 'Creación de páginas web: las etapas del proyecto',
                'como-hacer-una-tienda-en-linea' => 'Cómo lanzar una tienda online paso a paso',
                'que-es-desarrollo-web' => 'Qué abarca el desarrollo web',
                'ejemplos-de-paginas-web' => 'Páginas web que convierten visitas en clientes',
                'desarrollo-de-aplicaciones-web' => 'Cuándo conviene una aplicación web',
            ],
            'secciones' => [
                [
                    'id' => 'punto-de-partida',
                    'titulo' => 'Una web que *trabaje* para tu negocio',
                    'texto' => [
                        'Es común encontrar empresas peruanas con una web que nadie actualiza desde hace años: la hizo un conocido, el hosting vence y nadie sabe quién tiene la clave, el formulario no envía nada o en el celular los textos se salen de la pantalla. Antes de proponer un diseño, revisamos qué está fallando y qué parte de eso te está costando ventas.',
                        'Diseñamos pensando en la persona que llega desde Google, desde un anuncio en Facebook o desde un enlace que le pasaron por WhatsApp. En unos segundos tiene que entender qué vendes, si llegas a su distrito o haces envíos a provincias y cómo te contacta o te compra.',
                    ],
                ],
                [
                    'id' => 'proyectos',
                    'titulo' => 'Tres tipos de *proyecto* que hacemos',
                    'tarjetas' => [
                        ['t' => 'Página web para empresas', 'd' => 'Una página por servicio, formulario y botón de WhatsApp que llegan a quien atiende, blog opcional y un panel sencillo para que tu equipo edite textos e imágenes.'],
                        ['t' => 'Tienda online', 'd' => 'Catálogo, carrito, medios de pago peruanos, tarifas de envío por zona y correos de confirmación, montados en Shopify o con desarrollo a medida según tu operación.', 'ir' => 'tienda-virtual', 'enlace' => 'Ver tienda virtual'],
                        ['t' => 'Desarrollo web a medida', 'd' => 'Portales para clientes, reservas, cotizadores en línea o paneles internos cuando ninguna plantilla encaja con la forma en que trabaja tu empresa.'],
                    ],
                ],
                [
                    'id' => 'tienda-online',
                    'titulo' => 'Tu *tienda virtual*, preparada para vender en el Perú',
                    'texto' => [
                        'Una tienda online que funciona en otros países puede fallar aquí si no acepta cómo paga la gente. Por eso configuramos los medios que tus clientes ya usan: tarjeta a través de pasarelas como Niubiz, Izipay, Culqi o Mercado Pago, y Yape o Plin cuando la pasarela o el flujo de pedido lo permiten.',
                        'Shopify conviene si prefieres no preocuparte por servidores ni actualizaciones, a cambio de una suscripción. El desarrollo a medida entra cuando tus precios, inventarios o integraciones no caben en una plantilla. Todo lo que hacemos en tiendas lo explicamos en detalle en nuestra página de tienda virtual.',
                        'También cuidamos lo que genera confianza al comprar: fotos reales, stock al día, costo de envío visible antes de pagar, políticas de cambios claras y el Libro de Reclamaciones virtual que la normativa de protección al consumidor pide a los negocios que venden en el país.',
                    ],
                ],
                [
                    'id' => 'desarrollo-web',
                    'titulo' => 'Desarrollo web cuando una plantilla se queda corta',
                    'texto' => [
                        'No todo proyecto necesita programarse desde cero. Si hay una herramienta que resuelve casi todo, te la sugerimos y desarrollamos solo la parte que falta. El desarrollo a medida vale la pena cuando tu forma de operar es parte de tu ventaja o cuando las hojas de cálculo ya no alcanzan para controlar pedidos, citas o clientes.',
                        'Trabajamos con Laravel, y el código queda en un repositorio a nombre de tu empresa, con documentación para que otro equipo pueda seguir con él si algún día lo necesitas.',
                    ],
                ],
                [
                    'id' => 'creacion',
                    'titulo' => 'Creación de tu página web, *paso a paso*',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Conversación inicial', 'd' => 'Entendemos qué vendes, a quién y qué problemas tiene tu web actual, si ya existe.'],
                        ['t' => 'Mapa del sitio y textos', 'd' => 'Definimos las páginas, el mensaje de cada una y las búsquedas de Google a las que deben responder.'],
                        ['t' => 'Diseño y programación', 'd' => 'Te mostramos primero la versión para celular, la ajustamos con tus comentarios y luego conectamos formularios, pagos y medición.'],
                        ['t' => 'Lanzamiento y capacitación', 'd' => 'Probamos cada formulario y cada compra, publicamos y enseñamos a tu equipo a administrar el sitio.'],
                    ],
                ],
                [
                    'id' => 'costo',
                    'titulo' => '¿Qué define el costo de una página web?',
                    'texto' => [
                        'No manejamos tarifas cerradas porque cada proyecto es distinto. La cotización depende sobre todo de la cantidad de páginas o productos, de si tú entregas los textos y las fotos o los preparamos nosotros, de las integraciones que necesites (pasarela de pagos, CRM, comprobantes electrónicos, inventario) y de si partimos de una base probada o de un diseño totalmente nuevo. El mantenimiento posterior, si lo hacemos nosotros o tu equipo, también influye.',
                    ],
                ],
                [
                    'id' => 'entrega',
                    'titulo' => 'Qué incluye tu sitio al entregarlo',
                    'lista' => [
                        'Diseño adaptado al celular, que es desde donde entra la mayoría de tus visitas.',
                        'Carga rápida, con imágenes optimizadas y sin complementos innecesarios.',
                        'Estructura lista para el SEO, con una dirección propia por servicio o categoría.',
                        'Formularios y WhatsApp probados, con aviso por correo a quien atiende.',
                        'Google Analytics y Search Console activos desde el primer día.',
                        'Dominio, hosting y usuario administrador a nombre de tu empresa.',
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Diseñamos desde *México* para tu empresa',
                    'texto' => [
                        'No contamos con oficina en el Perú: todo el proyecto se lleva en remoto. Revisas los avances desde tu navegador, comentas sobre la propia maqueta y nos reunimos por videollamada. Como Lima está una hora por delante del centro de México, las reuniones encajan sin esfuerzo en el horario de ambos.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Errores que salen *caros* en una web',
                    'errores' => [
                        'Elegir la plantilla antes de saber qué páginas necesitas.',
                        'Dejar el dominio registrado a nombre del proveedor y no de tu empresa.',
                        'Cambiar de web sin redirigir las direcciones antiguas y perder posiciones.',
                        'Lanzar la tienda sin hacer una compra de prueba completa.',
                        'Pagar por un diseño llamativo que nadie de tu equipo sabe editar.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué diferencia hay entre diseño web y desarrollo web?', 'r' => 'El diseño define cómo se ve la web y cómo se mueve el visitante por ella; el desarrollo es la programación que hace que todo funcione. Nosotros hacemos las dos partes con el mismo equipo.'],
                ['p' => '¿Mi tienda online puede cobrar con Yape o Plin?', 'r' => 'Muchas veces sí, según la pasarela que elijas y cómo se gestionen los pedidos. Lo revisamos al inicio del proyecto y te explicamos las opciones reales para tu caso.'],
                ['p' => '¿Me conviene Shopify o una tienda a medida?', 'r' => 'Depende del tamaño del catálogo, de quién va a mantener la tienda y de las integraciones que necesites. Tras conocer tu negocio te recomendamos una opción y te explicamos el motivo.'],
                ['p' => '¿Pueden mejorar la web que ya tengo?', 'r' => 'Sí. Si la base es sólida, a veces basta con reordenar contenidos, acelerar la carga y arreglar los formularios. Si sale más a cuenta hacerla de nuevo, te lo diremos.'],
                ['p' => '¿La web queda a nombre de mi empresa?', 'r' => 'Sí. Dominio, hosting, código y accesos de administrador quedan a nombre de tu empresa, sin cláusulas que te obliguen a seguir con nosotros.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué página web necesita tu empresa?',
                'texto' => 'Escríbenos qué vendes, qué no te gusta de tu sitio actual o qué tienda online quieres lanzar. Te contaremos cómo lo haríamos y en qué podrías ahorrar.',
            ],
        ];
    }
}
