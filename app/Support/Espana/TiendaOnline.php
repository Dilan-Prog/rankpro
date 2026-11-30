<?php

namespace App\Support\Espana;

/**
 * Página /es-es/tienda-online (español de España). La registra App\Support\PaisEspana::paginas().
 * Misma forma y mismas reglas que las páginas de PaisEspana.
 *
 * Plan de contenido 2026-11-29 (ES-01): la keyword es «agencia ecommerce», con
 * «diseño de tiendas online» y «crear tienda online» como secundarias. Solo se
 * ofrecen Shopify y desarrollo a medida, que son las plataformas que trabaja
 * RankPro; WooCommerce aparece solo como comparación, nunca como servicio.
 * Sin precios, plazos, comisiones concretas ni clientes en España.
 */
class TiendaOnline
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'tienda-online',
            'equivale' => '/servicios/tiendas-en-linea',
            'nombre' => 'Tienda online',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'web',
            'servicio' => 'Diseño y desarrollo de tiendas online',
            'meta_title' => 'Agencia de Tiendas Online para Pymes en España | RankPro',
            'meta_description' => 'Agencia ecommerce para pymes españolas: tiendas online en Shopify o a medida, con catálogo, pagos, envíos y medición. En remoto desde México.',
            'h1' => 'Agencia de *tiendas online* para pymes en España',
            'intro' => 'Somos una agencia ecommerce que diseña y desarrolla tiendas online para pymes españolas, en Shopify o programadas a medida cuando el negocio lo pide. El equipo está en México y trabaja contigo en remoto, con cada ficha, aviso y correo de la tienda escrito en español de España.',
            'cta' => 'Cuéntanos tu tienda',
            'mensaje' => 'Hola RankPro, escribo desde España y quiero contaros mi proyecto de tienda online.',
            'guias' => [
                // Slugs de la página mexicana de tiendas; el controlador descarta
                // los que no existan.
                'como-crear-una-tienda-en-linea' => 'Cómo crear una tienda online',
                'shopify-vs-woocommerce' => 'Shopify frente a WooCommerce',
            ],
            'secciones' => [
                [
                    'id' => 'necesidad',
                    'titulo' => 'Qué *tienda online* necesita tu negocio',
                    'texto' => [
                        'Abrir una tienda no consiste en subir productos a una plantilla bonita. Antes hay que saber quién compra, desde dónde, con qué dispositivo y qué le hace dudar en el último paso. Una ferretería que vende recambios a profesionales y una marca de cosmética que vende a particulares necesitan catálogos, fichas y carritos muy diferentes.',
                        'Por eso el diseño de tiendas online empieza con preguntas sencillas: cuántas referencias tienes, si cambian a menudo, si vendes por unidades o por cajas, si hay tarifas distintas para clientes mayoristas y quién prepara los pedidos. Con esas respuestas sabemos qué parte del proyecto es estándar y cuál merece un trabajo más fino.',
                        'Si ya vendes en otro canal, como una tienda física, un marketplace o pedidos por teléfono, lo tenemos en cuenta desde el principio. La tienda online tiene que convivir con ese día a día y no obligar a tu equipo a apuntar las cosas dos veces.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Primera tienda', 'd' => 'Para quien quiere crear una tienda online sin experiencia previa: catálogo inicial ordenado, pagos habituales y un panel que se aprende en una tarde.'],
                        ['t' => 'Tienda que se ha quedado corta', 'd' => 'Para negocios que ya venden y sufren con filtros pobres, fichas incompletas o un proceso de compra que se abandona a mitad.'],
                        ['t' => 'Venta a empresas', 'd' => 'Para catálogos con precios por cliente, pedidos mínimos, presupuestos previos o facturas con datos fiscales completos.'],
                    ],
                ],
                [
                    'id' => 'plataforma',
                    'titulo' => 'Shopify o desarrollo a medida: cómo lo decidimos',
                    'texto' => [
                        'Trabajamos con dos caminos y los conocemos bien. Shopify es la opción más sensata para la mayoría de las pymes: el alojamiento, la seguridad y las actualizaciones las gestiona la plataforma, el panel es claro y hay aplicaciones para casi cualquier necesidad corriente. Como agencia Shopify, nos ocupamos de configurar el tema, las colecciones, los envíos y los impuestos, y de que todo se vea bien en el móvil.',
                        'El desarrollo ecommerce a medida tiene sentido cuando tu forma de vender no cabe en una plataforma general: configuradores de producto, tarifas que dependen de cada cliente, integraciones profundas con tu ERP o reglas logísticas poco comunes. En ese caso programamos la tienda con Laravel y el código queda en un repositorio a nombre de tu empresa.',
                        'Sabemos que en España mucha gente pregunta por WooCommerce. Es una alternativa conocida, pero no es lo que implementamos: preferimos dominar dos opciones y responder de ellas antes que ofrecer todas a medias. Si ya tienes una tienda en otra plataforma, te ayudamos a valorar si conviene migrarla y cómo hacerlo sin perder las direcciones que ya posicionan.',
                    ],
                    'lista' => [
                        'Shopify cuando la prioridad es vender pronto y mantener poco.',
                        'Desarrollo a medida cuando el proceso de venta es tu diferencia.',
                        'Una recomendación por escrito, con lo que ganas y lo que asumes en cada caso.',
                    ],
                ],
                [
                    'id' => 'incluye',
                    'titulo' => 'Qué incluye el proyecto con nuestra *agencia ecommerce*',
                    'tarjetas' => [
                        ['t' => 'Estructura del catálogo', 'd' => 'Categorías, variantes y filtros pensados para cómo busca tu cliente, no para cómo se organiza tu almacén.'],
                        ['t' => 'Fichas de producto', 'd' => 'Plantillas con fotografías, medidas, materiales, plazos de entrega orientativos que defines tú y respuestas a las dudas que más se repiten.'],
                        ['t' => 'Carrito y pago', 'd' => 'Un proceso de compra corto, con los gastos de envío visibles antes del último paso y sin registros obligatorios innecesarios.'],
                        ['t' => 'Diseño adaptado', 'd' => 'Una imagen coherente con tu marca, revisada primero en pantallas pequeñas, que es donde llega la mayor parte de las visitas.'],
                        ['t' => 'SEO de la tienda', 'd' => 'Direcciones limpias, títulos por categoría, datos estructurados de producto y redirecciones si vienes de otra web.'],
                        ['t' => 'Medición de ventas', 'd' => 'Eventos de comercio electrónico en Google Analytics y conversiones conectadas con tus campañas desde el lanzamiento.'],
                    ],
                ],
                [
                    'id' => 'espana',
                    'titulo' => 'Pagos, envíos y cookies en España',
                    'texto' => [
                        'El comprador español espera ciertas cosas y las echa de menos cuando faltan. Tarjeta, Bizum o PayPal suelen estar entre los métodos preferidos, y la confianza crece cuando se ven claros el coste del envío, la política de devoluciones y quién está detrás de la tienda. Configuramos las pasarelas que elijas y probamos cada una con pedidos de prueba antes de abrir.',
                        'Con los envíos hay que pensar en la península, Baleares, Canarias, Ceuta y Melilla, que no siempre comparten tarifas ni impuestos. Dejamos preparadas las zonas, las reglas de envío gratuito si las usas y los correos de seguimiento que recibe el cliente.',
                        'Por último, el aviso de cookies y los textos legales. La tienda necesita aviso legal, política de privacidad, condiciones de venta y un banner de consentimiento que funcione de verdad con la analítica. Nosotros los integramos y ajustamos la medición a lo que permita cada visitante; el contenido jurídico lo valida tu asesoría.',
                    ],
                ],
                [
                    'id' => 'conecta',
                    'titulo' => 'Lo que suele acompañar a la tienda',
                    'texto' => ['Una tienda publicada necesita visitas y datos fiables. Estos servicios encajan bien con ella, aunque se contratan aparte:'],
                    'tarjetas' => [
                        ['t' => 'Diseño web', 'd' => 'Si además de vender necesitas una web corporativa con páginas de servicio, la diseñamos con el mismo criterio.', 'ir' => 'diseno-web', 'enlace' => 'Ver diseño web'],
                        ['t' => 'Campañas en Google Ads', 'd' => 'Shopping y búsqueda para empezar a vender mientras el posicionamiento orgánico madura.', 'ir' => 'agencia-sem', 'enlace' => 'Ver campañas SEM'],
                        ['t' => 'Analítica web', 'd' => 'GA4 y Tag Manager configurados para saber qué productos, campañas y dispositivos generan ingresos.', 'ir' => 'analitica-web', 'enlace' => 'Ver analítica web'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Cómo trabajamos en remoto',
                    'texto' => ['No tenemos oficina en España: el equipo está en México y el proyecto se coordina por videollamada y por escrito. Así se organiza:'],
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Conversación inicial', 'd' => 'Repasamos tu catálogo, tus canales actuales y lo que esperas de la tienda en una videollamada en horario acordado.'],
                        ['t' => 'Propuesta y alcance', 'd' => 'Recibes por escrito la plataforma recomendada, las páginas, las integraciones y lo que queda fuera.'],
                        ['t' => 'Diseño y montaje', 'd' => 'Revisas maquetas y una versión de prueba desde tu navegador, y dejas tus comentarios sobre cada pantalla.'],
                        ['t' => 'Lanzamiento y ajustes', 'd' => 'Publicamos, comprobamos pedidos reales y corregimos lo que aparezca en las primeras compras.'],
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Fallos que *frenan* una tienda nueva',
                    'errores' => [
                        'Mostrar los gastos de envío solo al final del pago.',
                        'Copiar las descripciones del fabricante en todas las fichas.',
                        'Lanzar sin haber hecho un pedido de prueba con cada método de pago.',
                        'Dejar la cuenta de la plataforma a nombre de quien la montó.',
                        'Cambiar de plataforma sin redirigir las direcciones antiguas.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué hace una agencia ecommerce?', 'r' => 'Diseña, configura y pone en marcha la tienda online, y se ocupa de lo que la rodea: catálogo, pagos, envíos, posicionamiento y medición de ventas.'],
                ['p' => '¿Trabajáis con WooCommerce?', 'r' => 'No. Implementamos tiendas en Shopify o desarrolladas a medida. Si ya usas WooCommerce, podemos valorar contigo si compensa migrar y cómo hacerlo sin perder tráfico.'],
                ['p' => '¿Puedo gestionar la tienda yo mismo después?', 'r' => 'Sí. Te enseñamos a subir productos, cambiar precios y revisar pedidos, y te dejamos una guía breve con los pasos más habituales.'],
                ['p' => '¿Cuánto cuesta crear una tienda online?', 'r' => 'Depende del número de productos, de la plataforma y de las integraciones. Preparamos el presupuesto después de conocer tu catálogo y tu forma de vender.'],
                ['p' => '¿La tienda queda a nombre de mi empresa?', 'r' => 'Sí. La cuenta de la plataforma, el dominio, el código si lo hay y los accesos de administrador son tuyos desde el primer día.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué quieres vender por internet?',
                'texto' => 'Escríbenos por WhatsApp o por correo con lo que vendes, cuántos productos tienes y cómo te llegan hoy los pedidos. Te diremos qué camino tomaríamos y por qué.',
            ],
        ];
    }
}
