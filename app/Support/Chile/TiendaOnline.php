<?php

namespace App\Support\Chile;

/**
 * Página /es-cl/tienda-online (español de Chile). La registra App\Support\PaisChile::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: «tienda online» tiene KD 68 en Chile, así que la
 * keyword principal es «crear tienda online» (KD 32, Semrush 29/11/2026) y va
 * en el título SEO, el h1, la intro y un h2. RankPro implementa solo Shopify y
 * desarrollo a medida: Jumpseller (plataforma chilena muy usada) y WooCommerce
 * aparecen como comparación neutra, nunca como servicio. Pasarelas y empresas
 * de despacho se nombran con la condición de que exista integración, para no
 * prometer conectores. Vocabulario local: «despacho», «comuna», «boleta».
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
            'servicio' => 'Tiendas online',
            'meta_title' => 'Crear Tienda Online para Empresas en Chile | RankPro',
            'meta_description' => 'Creamos la tienda online de tu empresa en Chile con Shopify o desarrollo a medida: pagos, despachos y medición. Cuéntanos tu proyecto.',
            'h1' => 'Crear *tienda online* para empresas en Chile',
            'intro' => 'Te ayudamos a crear tienda online para tu empresa en Chile con Shopify o con desarrollo a medida, según el tamaño del catálogo y cómo opera tu negocio. Dejamos configurados los pagos, el despacho y la medición, y trabajamos desde México en remoto, con revisiones por videollamada.',
            'cta' => 'Cuéntanos tu tienda',
            'mensaje' => 'Hola RankPro, les escribo desde Chile y quiero crear la tienda online de mi empresa.',
            'guias' => [
                'como-hacer-una-tienda-en-linea' => 'Paso a paso para abrir una tienda por internet',
                'shopify-vs-woocommerce' => 'Shopify frente a otras plataformas: cómo comparar',
                'cuanto-cuesta-una-pagina-web' => 'Qué hace variar el valor de un sitio o una tienda',
            ],
            'secciones' => [
                [
                    'id' => 'conviene',
                    'titulo' => '¿Te conviene *crear tienda online* ahora?',
                    'texto' => [
                        'Una tienda online, que algunos también llaman tienda virtual, no es solo un catálogo con botón de compra. Implica cargar productos con buenas fotos, mantener el stock al día, responder consultas y preparar pedidos. Si hoy vendes por Instagram o WhatsApp y los pedidos ya te superan, probablemente llegó el momento.',
                        'Si en cambio vendes servicios o productos que requieren una conversación previa, quizás te sirva más un sitio que reciba consultas. Preferimos decírtelo antes que armar una tienda que después nadie usa.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Si tu negocio necesita un sitio corporativo', 'd' => 'Para presentar servicios y recibir solicitudes de cotización, un sitio bien estructurado suele rendir más que un carrito de compras.', 'ir' => 'diseno-de-paginas-web', 'enlace' => 'Ver diseño de páginas web'],
                        ['t' => 'Si ya tienes pedidos que ordenar', 'd' => 'Cuando los mensajes con pedidos se acumulan y el stock se controla de memoria, una tienda propia ordena la venta y libera tiempo.'],
                    ],
                ],
                [
                    'id' => 'plataformas',
                    'titulo' => 'Shopify, desarrollo a medida o *Jumpseller*: cómo elegir',
                    'texto' => [
                        'Implementamos dos caminos. Shopify es una plataforma de comercio electrónico madura, con hosting incluido, buena seguridad y un ecosistema enorme de aplicaciones; una tienda Shopify es la opción más directa cuando el catálogo y la operación siguen reglas comunes. El desarrollo a medida lo reservamos para negocios con precios por cliente, venta mayorista, configuradores de producto o integraciones que una plataforma estándar no resuelve bien.',
                        'En Chile también se usa mucho Jumpseller, una plataforma creada en el país, y en otros casos WooCommerce sobre WordPress. Son alternativas válidas para muchos negocios, pero no son las que implementamos. Si ya vendes en una de ellas y te funciona, te lo diremos con franqueza; si estás partiendo, te explicamos por qué recomendamos Shopify o un desarrollo propio para tu caso.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Shopify', 'd' => 'Conviene cuando quieres lanzar con una base probada, administrar todo desde un panel simple y sumar funciones con aplicaciones del ecosistema.'],
                        ['t' => 'Desarrollo a medida', 'd' => 'Conviene cuando la lógica de precios, inventario o despacho es propia de tu negocio y necesitas controlar cada detalle del código.'],
                        ['t' => 'Jumpseller o WooCommerce', 'd' => 'Pueden servirles a otros negocios. No los implementamos, pero si vienes de ahí te ayudamos a evaluar un cambio de plataforma sin perder productos ni posicionamiento.'],
                    ],
                ],
                [
                    'id' => 'pagos-despachos',
                    'titulo' => 'Pagos y *despachos* en Chile',
                    'texto' => [
                        'El comprador chileno espera pagar con tarjeta de débito o crédito y, a veces, con transferencia. Conectamos la tienda con pasarelas habituales en el país, como Webpay de Transbank, Mercado Pago o Flow, siempre que exista una integración disponible para la plataforma que elijas. Antes de partir revisamos contigo las condiciones de cada una, porque cambian según el contrato.',
                        'En el despacho configuramos tarifas por región o por comuna, retiro en tienda y, cuando el operador lo permite, la conexión con Starken, Chilexpress, Blue Express u otra empresa de transporte para generar etiquetas y enviarle el número de seguimiento al cliente. También dejamos prevista la emisión de boleta o factura electrónica mediante tu proveedor, si este ofrece integración.',
                    ],
                    'lista' => [
                        'Costo de despacho visible antes de llegar al pago.',
                        'Correos de confirmación, envío y entrega con el número de seguimiento.',
                        'Políticas de cambio y devolución redactadas de forma clara.',
                        'Compras de prueba completas antes de abrir la tienda al público.',
                    ],
                ],
                [
                    'id' => 'incluye',
                    'titulo' => 'Qué *incluye*',
                    'tarjetas' => [
                        ['t' => 'Estructura del catálogo', 'd' => 'Categorías, colecciones y filtros pensados para que el cliente llegue rápido al producto y Google entienda cada sección.'],
                        ['t' => 'Fichas de producto', 'd' => 'Plantillas con fotos, variantes, medidas, stock y respuestas a las dudas típicas, para reducir las consultas antes de comprar.'],
                        ['t' => 'Diseño pensado para el celular', 'd' => 'Gran parte de las compras se hace desde el teléfono, así que el carrito, los filtros y el pago se diseñan primero para pantallas pequeñas.'],
                        ['t' => 'SEO para categorías y productos', 'd' => 'URL limpias, títulos, datos estructurados de producto y un mapa del sitio listo para enviar a Search Console.'],
                        ['t' => 'Medición de ventas', 'd' => 'Google Analytics con eventos de comercio electrónico y los píxeles de las redes que uses, para saber qué canal trae pedidos.'],
                        ['t' => 'Capacitación', 'd' => 'Una sesión grabada y una guía para que tu equipo cargue productos, cree descuentos y gestione pedidos sin ayuda.'],
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Cómo armamos tu *tienda*',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Revisión del negocio', 'd' => 'Conocemos tu catálogo, tus márgenes, la forma en que despachas hoy y los medios de pago que piden tus clientes.'],
                        ['t' => 'Plataforma y diseño', 'd' => 'Definimos si conviene Shopify o desarrollo a medida y diseñamos la portada, las categorías y la ficha de producto.'],
                        ['t' => 'Configuración y carga', 'd' => 'Conectamos pagos, despacho y documentos tributarios, y cargamos o migramos los productos con sus variantes.'],
                        ['t' => 'Pruebas y apertura', 'd' => 'Hacemos compras de prueba con distintos medios de pago y comunas, corregimos lo necesario y abrimos la tienda.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Tu tienda hecha desde *México*, pensada para Chile',
                    'texto' => [
                        'Trabajamos a distancia con empresas chilenas. Todo se coordina por videollamada y por escrito, y las cuentas de la plataforma, el dominio y la pasarela se abren a nombre de tu empresa, no de la agencia.',
                        'Los textos de la tienda se escriben como compra la gente en Chile: se habla de despacho, de comuna y de boleta, y los valores se muestran con IVA incluido, que es lo que el cliente espera ver.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Errores frecuentes al abrir una *tienda online*',
                    'errores' => [
                        'Mostrar el costo de despacho recién en el último paso de la compra.',
                        'Subir productos sin descripción ni fotos propias.',
                        'Abrir la tienda sin haber probado cada medio de pago.',
                        'Elegir la plataforma por moda y no por cómo funciona el negocio.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Con qué plataformas crean tiendas online?', 'r' => 'Con Shopify y con desarrollo a medida. Plataformas como Jumpseller o WooCommerce pueden servirles a otros negocios, pero no son las que implementamos.'],
                ['p' => '¿Puedo recibir pagos con Webpay?', 'r' => 'Sí, siempre que la plataforma elegida cuente con una integración para Webpay de Transbank. Lo confirmamos al definir la plataforma, junto con las demás pasarelas que quieras ofrecer.'],
                ['p' => '¿La tienda calcula el despacho por comuna?', 'r' => 'Sí. Configuramos tarifas por región o comuna, retiro en tienda y, cuando existe integración, el cálculo automático con la empresa de despacho que uses.'],
                ['p' => '¿Pueden migrar mi tienda desde otra plataforma?', 'r' => 'Sí. Trasladamos productos, clientes y, cuando la plataforma de origen lo permite, el historial de pedidos, con redirecciones para conservar las visitas que llegan desde Google.'],
                ['p' => '¿A nombre de quién quedan las cuentas?', 'r' => 'De tu empresa. La tienda, el dominio, la pasarela de pago y, si es un desarrollo propio, el repositorio del código quedan bajo tu control.'],
                ['p' => '¿Cómo se cotiza una tienda online?', 'r' => 'Según la plataforma, la cantidad de productos, las integraciones de pago y despacho, y si necesitas migrar datos. Te enviamos la cotización después de revisar tu catálogo.'],
            ],
            'cierre' => [
                'titulo' => 'Conversemos sobre tu tienda online',
                'texto' => 'Cuéntanos qué vendes, cómo despachas hoy y por dónde te llegan los pedidos. Con eso te recomendamos la plataforma y los pasos para abrir tu tienda.',
            ],
        ];
    }
}
