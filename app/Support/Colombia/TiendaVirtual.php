<?php

namespace App\Support\Colombia;

/**
 * Página /es-co/tiendas-virtuales (español de Colombia). La registra App\Support\PaisColombia::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisEspana.
 *
 * Por qué este enfoque (plan de contenido 29/11/2026): en Colombia se dice
 * «tienda virtual» (8,100 búsquedas/mes en Semrush), y la keyword comercial con
 * poca dificultad es «diseño de tiendas online» (2,400, KD 8). El h1 y el slug van
 * por «tiendas virtuales» y «diseño de tiendas online» entra en la intro y en un
 * h2. Solo se ofrecen Shopify y desarrollo a medida, que es lo que RankPro
 * implementa; WooCommerce se nombra solo para decir que no lo hacemos. No se
 * nombran pasarelas concretas: solo los medios de pago que el cliente reconoce.
 */
class TiendaVirtual
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'tiendas-virtuales',
            'equivale' => '/servicios/tiendas-en-linea',
            'nombre' => 'Tiendas virtuales',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'web',
            'servicio' => 'Diseño de tiendas virtuales',
            'meta_title' => 'Diseño de Tiendas Virtuales en Colombia | RankPro',
            'meta_description' => 'Diseño de tiendas virtuales para empresas en Colombia en Shopify o a medida: pagos locales, envíos y medición. Cotiza tu tienda.',
            'h1' => 'Diseño de *tiendas virtuales* para empresas en Colombia',
            'intro' => 'Hacemos el diseño de tiendas online para empresas colombianas que quieren vender por internet con un catálogo ordenado, medios de pago que sus clientes ya conocen y un costo de envío claro desde el carrito. Construimos en Shopify o con desarrollo a medida, y trabajamos en remoto desde México con textos pensados para quien compra en Colombia.',
            'cta' => 'Cotizar mi tienda virtual',
            'mensaje' => 'Hola RankPro, les escribo desde Colombia y quiero cotizar una tienda virtual.',
            'guias' => [
                // Slugs de la página mexicana de tiendas; el controlador descarta
                // los que no existan.
                'como-hacer-una-tienda-en-linea' => 'Pasos para montar una tienda virtual',
                'shopify-vs-woocommerce' => 'Shopify frente a otras plataformas',
                'cuanto-cuesta-una-pagina-web' => 'Qué hace variar el valor de un sitio',
            ],
            'secciones' => [
                [
                    'id' => 'que-necesitas',
                    'titulo' => '¿Qué *tienda virtual* necesitas?',
                    'texto' => [
                        'No todas las tiendas virtuales resuelven el mismo problema. Una marca de ropa con tallas y colores necesita filtros y fotos por variante. Una distribuidora que vende a otros negocios necesita listas de precios por cliente y pedidos mínimos. Un emprendimiento que hoy vende por chat necesita, antes que nada, dejar de anotar pedidos a mano.',
                        'Por eso la primera conversación no gira alrededor de plantillas sino de tu operación: cuántas referencias manejas, quién actualiza el inventario, cómo despachas y qué preguntas te hacen los compradores antes de pagar. Con esas respuestas sabemos qué tipo de tienda conviene armar y qué funciones sobran.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Catálogo corto, venta directa', 'd' => 'Pocas referencias, buenas fotos y una ficha que despeje dudas. Encaja si hoy vendes por Instagram o WhatsApp y quieres que el cliente pague sin esperar a que le contesten.'],
                        ['t' => 'Marca con muchas variantes', 'd' => 'Tallas, colores, presentaciones y colecciones que se filtran sin enredos. El inventario se lleva por variante para no vender lo que ya salió de bodega.'],
                        ['t' => 'Venta a otros negocios', 'd' => 'Precios según el tipo de cliente, cantidades mínimas, solicitud de cotización desde el carrito y cuentas de empresa con su historial de compras.'],
                        ['t' => 'Tienda conectada a tus sistemas', 'd' => 'Si el inventario, la facturación electrónica o el CRM viven en otro programa, la tienda se integra con él para que nadie pase datos de una pantalla a otra.'],
                    ],
                ],
                [
                    'id' => 'plataforma',
                    'titulo' => 'Shopify o *desarrollo a medida*',
                    'texto' => [
                        'Trabajamos por dos caminos. El primero es Shopify, una plataforma que se encarga del alojamiento, la seguridad y las actualizaciones, con un administrador sencillo para cargar productos y revisar pedidos. A cambio pagas una suscripción a Shopify y, según el plan y la pasarela, comisiones por transacción. Para la mayoría de tiendas que arrancan, o que quieren crecer sin depender de un programador, es la vía más práctica.',
                        'El segundo es el desarrollo a medida, normalmente con Laravel. Se justifica cuando tu forma de vender no cabe en una plataforma estándar: reglas de precio complejas, un configurador de producto, un portal para distribuidores o una integración profunda con el sistema que ya usa tu empresa. El código queda en un repositorio a tu nombre, con documentación para que otro equipo pueda seguirlo.',
                        'Seguramente has oído hablar de WooCommerce y de otras plataformas. Son alternativas conocidas, pero no son las que implementamos, y preferimos aclararlo desde el comienzo. Si ya tienes una tienda en otra herramienta y quieres pasarte a Shopify, sí planeamos contigo el traslado de productos, clientes y direcciones antiguas.',
                    ],
                ],
                [
                    'id' => 'pagos-envios',
                    'titulo' => 'Pagos y envíos en *Colombia*',
                    'texto' => [
                        'Un comprador abandona el carrito cuando no encuentra su medio de pago o cuando el valor del envío aparece al final como sorpresa. Por eso estas dos piezas se resuelven antes del diseño y no al cierre del proyecto.',
                        'En pagos, configuramos la pasarela que elijas entre las compatibles con tu plataforma, para recibir tarjetas de crédito y débito, PSE y, si la pasarela lo admite, billeteras como Nequi. Si vendes contra entrega en algunas ciudades, lo dejamos como opción aparte para que puedas controlarlo.',
                        'En envíos, las tarifas se calculan por ciudad, por peso o con una regla de envío gratis a partir del valor que tú definas, con mensajes claros sobre cobertura y tiempos estimados acordados con tu transportadora.',
                    ],
                    'lista' => [
                        'Costo de envío visible desde la ficha o el carrito, no solo en el último paso.',
                        'Correos de confirmación y de despacho con el número de guía.',
                        'Políticas de cambios, garantía, devoluciones y tratamiento de datos personales escritas en lenguaje claro.',
                        'Compras de prueba con cada medio de pago antes de abrir la tienda al público.',
                    ],
                ],
                [
                    'id' => 'incluye',
                    'titulo' => 'Diseño de tiendas online: *qué incluye*',
                    'texto' => [
                        'Cada proyecto se ajusta a tu catálogo, pero estas piezas casi siempre forman parte del trabajo que entregamos.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Estructura del catálogo', 'd' => 'Categorías, colecciones y filtros organizados según como busca tu cliente, no según como está acomodada tu bodega.'],
                        ['t' => 'Fichas de producto', 'd' => 'Una plantilla con fotos, medidas, variantes, dudas habituales y señales de confianza que tu equipo puede repetir en cada referencia nueva.'],
                        ['t' => 'Primero el celular', 'd' => 'Casi todas las compras empiezan en el teléfono, así que la tienda se diseña para pantallas pequeñas y luego se adapta al computador.'],
                        ['t' => 'SEO de la tienda', 'd' => 'Direcciones limpias, títulos por categoría, datos estructurados de producto y mapa del sitio para que Google entienda el catálogo.'],
                        ['t' => 'Medición de ventas', 'd' => 'GA4 con eventos de comercio electrónico para saber qué canal trae compras y en qué paso del pago se va la gente.'],
                        ['t' => 'Capacitación grabada', 'd' => 'Una sesión para que tu equipo cree productos, gestione pedidos y cambie banners sin tener que pedir ayuda cada vez.'],
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Cómo armamos tu tienda',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Levantamiento', 'd' => 'Revisamos tu catálogo, tus márgenes, la forma de despachar y las tiendas de la competencia que ya visitan tus compradores.'],
                        ['t' => 'Prototipo', 'd' => 'Te mostramos el inicio, una categoría y una ficha de producto en el navegador para que las comentes antes de cargar todo.'],
                        ['t' => 'Montaje y pruebas', 'd' => 'Subimos productos, conectamos pagos y envíos, y hacemos compras de prueba desde distintos teléfonos y navegadores.'],
                        ['t' => 'Apertura', 'd' => 'Publicamos, revisamos contigo los primeros pedidos y ajustamos lo que el uso real ponga en evidencia.'],
                    ],
                ],
                [
                    'id' => 'despues',
                    'titulo' => 'Cuando la tienda ya está *abierta*',
                    'texto' => [
                        'Abrir la tienda es la mitad del camino. La otra mitad consiste en atraer compradores y entender qué hacen una vez entran. Estos servicios suelen acompañar al comercio electrónico.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Campañas de Shopping', 'd' => 'Anuncios de producto y de búsqueda en Google para llegar a quien ya está comparando opciones antes de comprar.', 'ir' => 'publicidad-en-google', 'enlace' => 'Conocer el servicio de Google Ads'],
                        ['t' => 'Medición del embudo', 'd' => 'Eventos de compra bien configurados y un tablero que muestra qué productos se ven, cuáles se agregan y cuáles se pagan.', 'ir' => 'analitica-web', 'enlace' => 'Revisar cómo medimos las ventas'],
                        ['t' => 'Sitio corporativo', 'd' => 'Si además de vender necesitas presentar la empresa, sus servicios o su equipo, el sitio y la tienda pueden convivir bajo el mismo dominio.', 'ir' => 'diseno-de-paginas-web', 'enlace' => 'Ir a la página de diseño web'],
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Errores que frenan una *tienda virtual*',
                    'errores' => [
                        'Subir cientos de productos sin fotos propias ni descripciones útiles.',
                        'Ocultar el valor del envío hasta el momento de pagar.',
                        'Abrir sin haber probado una compra completa con cada medio de pago.',
                        'Copiar la descripción del fabricante igual que lo hacen decenas de tiendas más.',
                        'Dejar la cuenta de la plataforma a nombre de quien la configuró y no de la empresa.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Tienda virtual y tienda online son lo mismo?', 'r' => 'Sí. En Colombia se dice más «tienda virtual», pero las dos expresiones nombran lo mismo: un sitio donde el cliente elige productos, paga y recibe su pedido.'],
                ['p' => '¿Por qué no trabajan con WooCommerce?', 'r' => 'Porque nos especializamos en Shopify y en desarrollo a medida, que es donde podemos responder por el resultado. Si tu tienda ya funciona en otra plataforma, te explicamos qué implicaría trasladarla.'],
                ['p' => '¿Puedo administrar la tienda por mi cuenta?', 'r' => 'Sí. Te la entregamos con una capacitación para crear productos, cambiar precios, revisar pedidos y actualizar banners. Si prefieres que nosotros la mantengamos, lo acordamos aparte.'],
                ['p' => '¿La tienda se puede conectar con mi facturación electrónica o mi inventario?', 'r' => 'En muchos casos sí, con una aplicación de la plataforma o con una integración a medida. Lo revisamos al inicio según el programa que uses y te decimos qué es posible.'],
                ['p' => '¿Cómo se arma la cotización de una tienda virtual?', 'r' => 'Depende del número de productos y variantes, de las integraciones, de si tú aportas fotos y textos y de si eliges Shopify o desarrollo a medida. Después de conocer tu operación te enviamos la propuesta por escrito.'],
                ['p' => '¿Tienen sede en Colombia?', 'r' => 'No. Trabajamos desde México, en remoto, con reuniones por videollamada en tu horario y un registro escrito de cada decisión del proyecto.'],
            ],
            'cierre' => [
                'titulo' => 'Cuéntanos qué quieres vender por internet',
                'texto' => 'Dinos qué productos manejas, cómo despachas hoy y si ya tienes una tienda funcionando. Te proponemos la plataforma y el alcance que tengan sentido para tu negocio.',
            ],
        ];
    }
}
