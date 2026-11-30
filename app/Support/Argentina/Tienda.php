<?php

namespace App\Support\Argentina;

/**
 * Página /es-ar/tienda-online (español de Argentina). La registra App\Support\PaisArgentina::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: «tienda online» es la búsqueda de e-commerce con más
 * volumen en Argentina (Semrush 29/11/2026) y hasta ahora competía dentro de
 * /es-ar/diseno-web; esta página se queda con esa intención y la de diseño web
 * pasa a enlazarla. Solo ofrecemos Shopify y desarrollo a medida, que son las
 * plataformas que trabajamos: Tiendanube y WooCommerce se nombran porque el
 * lector las va a comparar, pero aclarando que no las implementamos. Se dice
 * «tienda online» (nunca «en línea»), «cuotas», «retiro en sucursal» y
 * «facturación electrónica», como se habla allí. Voseo en todo («contanos»).
 */
class Tienda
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
            'servicio' => 'Tienda online',
            'meta_title' => 'Tienda Online para tu Empresa en Argentina | RankPro',
            'meta_description' => 'Armamos la tienda online de tu empresa en Shopify o a medida: catálogo, medios de pago, envíos y medición. Equipo en México. Contanos tu proyecto.',
            'h1' => '*Tienda online* para tu empresa en Argentina',
            'intro' => 'Armamos la tienda online de empresas argentinas que quieren vender por internet con un catálogo ordenado, cobros en cuotas, envíos a todo el país y números claros de qué se vende y por dónde llega cada compra. Trabajamos en Shopify o con desarrollo a medida, desde nuestro equipo en México y en remoto.',
            'cta' => 'Contanos tu tienda',
            'mensaje' => 'Hola RankPro, les escribo desde Argentina. Quiero crear la tienda online de mi empresa y me gustaría contarles el proyecto.',
            'guias' => [
                'como-hacer-una-tienda-en-linea' => 'Cómo crear una tienda online',
                'shopify-vs-woocommerce' => 'Shopify, WooCommerce o Tiendanube: comparación',
                'cuanto-cuesta-una-pagina-web' => 'Qué define el precio de una página web',
            ],
            'secciones' => [
                [
                    'id' => 'plataformas',
                    'titulo' => 'Shopify, a medida, ¿y *Tiendanube* o WooCommerce?',
                    'texto' => [
                        'Cuando alguien quiere crear una tienda online en Argentina, casi siempre compara tres o cuatro nombres. Te contamos con franqueza con cuáles trabajamos y con cuáles no, para que decidas con la información completa.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Tienda Shopify', 'd' => 'Es la plataforma con la que hacemos la mayoría de las tiendas. Es estable, tiene un ecosistema enorme de aplicaciones y te deja vender también fuera del país sin rehacer nada.'],
                        ['t' => 'Desarrollo a medida', 'd' => 'Lo proponemos cuando tu forma de vender no entra en una plataforma: precios por cliente, venta mayorista con aprobación, configuradores de producto o conexión profunda con tu sistema de gestión.'],
                        ['t' => 'Tiendanube', 'd' => 'Es muy popular entre las pymes argentinas y puede andar bien para arrancar solo. No la implementamos: si ya la elegiste, conviene buscar un partner especializado en esa plataforma.'],
                        ['t' => 'WooCommerce', 'd' => 'Funciona sobre WordPress y exige ocuparse del hosting, las actualizaciones y la seguridad. Tampoco es lo que implementamos; si tu tienda está ahí, podemos evaluar con vos la migración a Shopify.'],
                    ],
                ],
                [
                    'id' => 'que-incluye',
                    'titulo' => 'Qué incluye *crear tu tienda online*',
                    'texto' => [
                        'No entregamos una plantilla con tu logo arriba. Una tienda virtual que vende tiene detrás un trabajo de orden, redacción y medición que la mayoría de los compradores nunca ve, pero que se nota en cada pedido.',
                    ],
                    'lista' => [
                        'Estructura de categorías y filtros pensada a partir de cómo busca productos tu cliente.',
                        'Fichas de producto con fotos livianas, variantes de talle o color y descripciones escritas para vender y para aparecer en Google.',
                        'Diseño de la tienda adaptado primero al celular, con el carrito y el pago a un toque de distancia.',
                        'Configuración de medios de pago, cuotas, envíos, impuestos y políticas de cambio.',
                        'Correos automáticos de confirmación, envío y carrito abandonado redactados con voseo.',
                        'Medición de ventas en Google Analytics y conexión con el catálogo de Meta para campañas.',
                        'Capacitación grabada para que tu equipo cargue productos y gestione pedidos sin depender de nosotros.',
                    ],
                ],
                [
                    'id' => 'pagos-y-envios',
                    'titulo' => 'Medios de *pago* y envíos',
                    'texto' => [
                        'En Argentina la compra se define muchas veces en el checkout: si no aparece la opción de pagar en cuotas o el costo del envío llega como sorpresa al final, el carrito queda abandonado. Por eso dedicamos una etapa entera a ordenar cómo se cobra y cómo se entrega.',
                        'Para los pagos trabajamos con las pasarelas que operan en el país y que se integran con Shopify, como Mercado Pago, además de transferencia bancaria con confirmación manual cuando el negocio la necesita. Revisamos con vos qué tarjetas y planes de cuotas conviene mostrar y cómo se ven en el celular.',
                        'Para los envíos configuramos tarifas por zona, retiro en tu local o en sucursal del operador y, si el volumen lo justifica, la integración con el operador logístico que ya usás a través de su aplicación para Shopify. Antes de recomendar una integración verificamos que exista y que funcione con tu cuenta.',
                    ],
                ],
                [
                    'id' => 'gestion',
                    'titulo' => 'Tu tienda conectada con el *resto del negocio*',
                    'texto' => [
                        'Una tienda que obliga a cargar dos veces el stock o a pasar los pedidos a mano al sistema de facturación termina generando errores. Cuando hace falta, conectamos la tienda con tu sistema de gestión, tu planilla de stock o tu facturación electrónica, para que cada venta descuente unidades y quede registrada sin intervención.',
                        'Si la conexión que necesitás no existe como aplicación, la desarrollamos a medida o la resolvemos con un flujo automático. Lo definimos en el relevamiento para que no aparezca como problema el día del lanzamiento.',
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'De la idea al *primer pedido*',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Relevamiento del catálogo', 'd' => 'Repasamos productos, variantes, formas de cobro y de entrega, y cómo llegan hoy tus clientes.'],
                        ['t' => 'Plataforma y diseño', 'd' => 'Confirmamos si conviene Shopify o un desarrollo propio y te mostramos las pantallas clave para que las apruebes.'],
                        ['t' => 'Carga y configuración', 'd' => 'Cargamos productos, conectamos pagos y envíos y hacemos compras de prueba de punta a punta.'],
                        ['t' => 'Lanzamiento y ajustes', 'd' => 'Publicamos, revisamos los primeros pedidos con tu equipo y corregimos lo que la práctica muestre.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Tu tienda online armada desde *México*',
                    'texto' => [
                        'Todo el proyecto se hace en remoto: no tenemos oficina en Argentina y no hace falta. Revisás la tienda en una versión de prueba, dejás los comentarios en un documento compartido y nos reunimos por videollamada para cerrar cada etapa.',
                        'La diferencia con Buenos Aires es de tres horas, así que las revisiones las agendamos en la mañana de México. La cuenta de Shopify, el dominio y los datos de tus clientes quedan a nombre de tu empresa desde el principio.',
                    ],
                ],
                [
                    'id' => 'sitio',
                    'titulo' => '¿Y si todavía no *vendés por internet*?',
                    'texto' => [
                        'Si lo que buscás es presentar tu empresa y recibir consultas, quizá todavía no necesites un carrito. Un sitio institucional bien hecho puede ser el primer paso, y más adelante se le suma la tienda.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Diseño web', 'd' => 'Páginas web rápidas y claras para empresas que quieren recibir consultas desde Google, redes o WhatsApp.', 'ir' => 'diseno-web', 'enlace' => 'Ver diseño web'],
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Errores que frenan las *ventas*',
                    'errores' => [
                        'Publicar productos con una sola foto y sin talles ni medidas.',
                        'Esconder el costo del envío hasta el último paso del checkout.',
                        'No mostrar las cuotas disponibles en la ficha del producto.',
                        'Lanzar la tienda sin medir y no saber qué campaña trajo cada venta.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Trabajan con Tiendanube?', 'r' => 'No. Las tiendas que hacemos son en Shopify o desarrolladas a medida. Si ya tenés Tiendanube y querés cambiar, evaluamos con vos la migración.'],
                ['p' => '¿Por qué Shopify y no otra plataforma?', 'r' => 'Porque es estable, no exige mantener servidores, tiene aplicaciones para casi todo y permite vender en otros países con la misma tienda. Si tu caso necesita algo propio, lo desarrollamos a medida.'],
                ['p' => '¿Puedo cobrar en cuotas con Mercado Pago?', 'r' => 'Sí. Mercado Pago se integra con Shopify y permite ofrecer cuotas según los planes que tengas habilitados en tu cuenta.'],
                ['p' => '¿Cuánto cuesta crear una tienda online?', 'r' => 'Depende de la plataforma, la cantidad de productos, el diseño y las integraciones que haga falta sumar. Te pasamos el presupuesto cuando conocemos el catálogo y cómo vendés.'],
                ['p' => '¿Voy a poder administrar la tienda por mi cuenta?', 'r' => 'Sí. Te dejamos el panel configurado y una capacitación grabada para cargar productos, cambiar precios y gestionar pedidos.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué querés vender por internet?',
                'texto' => 'Contanos qué productos tenés, cómo los vendés hoy y a qué zonas querés llegar. Te respondemos con una propuesta de plataforma y por dónde arrancar.',
            ],
        ];
    }
}
