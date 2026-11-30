<?php

namespace App\Support\Peru;

/**
 * Página /es-pe/tienda-virtual (español de Perú). La registra App\Support\PaisPeru::paginas().
 * Misma forma y mismas reglas que el resto de páginas de App\Support\Peru.
 *
 * Por qué este enfoque (PE-01, plan de contenido del 29/11/2026): «tienda
 * virtual» tiene 2,400 búsquedas al mes en Perú con KD 15, así que la tienda
 * sale de /es-pe/diseno-de-paginas-web y tiene página propia. En el Perú se
 * dice «tienda virtual» más que «tienda online», y el texto usa las dos. Solo
 * ofrecemos Shopify y desarrollo a medida, que son las plataformas que RankPro
 * trabaja: WooCommerce aparece solo para decir que no lo implementamos. Lo
 * local que pesa al vender aquí: Yape y Plin, pasarelas peruanas, envíos a
 * provincias, comprobantes electrónicos y el Libro de Reclamaciones, que se
 * menciona sin asesorar y enlaza a la página legal de /es-pe. Sin precios,
 * plazos ni clientes: no hay datos confirmados para Perú.
 */
class TiendaVirtual
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'tienda-virtual',
            'equivale' => '/servicios/tiendas-en-linea',
            'nombre' => 'Tienda virtual',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'web',
            'servicio' => 'Tiendas virtuales',
            'meta_title' => 'Tienda Virtual para Empresas en Perú | RankPro',
            'meta_description' => 'Creamos la tienda virtual de tu empresa en Perú: catálogo, Yape, pasarelas de pago, envíos y medición, en Shopify o a medida. Cotiza tu proyecto.',
            'h1' => '*Tienda virtual* para empresas en Perú',
            'intro' => 'Si quieres vender por internet sin depender de los mensajes sueltos de WhatsApp ni de las comisiones de un marketplace, armamos la tienda virtual de tu empresa en Shopify o con desarrollo a medida. Sale con catálogo, cobros con los medios que usan tus clientes peruanos, tarifas de envío por zona, Libro de Reclamaciones y medición de ventas. El equipo trabaja desde México, en remoto, y te acompaña también después del lanzamiento.',
            'cta' => 'Cotizar mi tienda virtual',
            'mensaje' => 'Hola RankPro, les escribo desde Perú. Quiero una cotización para crear la tienda virtual de mi empresa.',
            // Slugs publicados en producción (los de /servicios/tiendas-en-linea);
            // el controlador descarta los que no existan.
            'guias' => [
                'como-hacer-una-tienda-en-linea' => 'Cómo crear una tienda virtual paso a paso',
                'shopify-vs-woocommerce' => 'Shopify frente a otras plataformas de comercio',
                'cuanto-cuesta-una-pagina-web' => 'Qué mueve el costo de un proyecto web',
            ],
            'secciones' => [
                [
                    'id' => 'que-tienda',
                    'titulo' => 'Qué *tienda virtual* necesitas',
                    'texto' => [
                        'Antes de hablar de plataformas conviene mirar cómo vendes hoy. Hay negocios que reciben pedidos por Instagram, los anotan en un cuaderno y confirman el pago con una captura de Yape; otros ya tienen un catálogo grande y pierden ventas porque el cliente no encuentra la talla o el color. Cada punto de partida pide una tienda distinta, y la primera conversación sirve para ubicar el tuyo.',
                        'Crear una tienda virtual tiene sentido cuando el cliente ya sabe lo que quiere y le resulta más cómodo comprar solo, a la hora que sea: ropa, calzado, cosméticos, repuestos, útiles de oficina, alimentos envasados o cualquier producto con precio fijo. Si en cambio cada venta necesita asesoría o un precio que se arma caso por caso, a veces basta con un catálogo y un botón de WhatsApp bien puesto, y te lo diremos antes de cotizar.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Primera tienda', 'd' => 'Para la marca que hoy vende solo por redes y quiere un lugar propio donde el pedido llegue completo, pagado y con la dirección de entrega correcta.'],
                        ['t' => 'Catálogo amplio', 'd' => 'Filtros por categoría, talla o marca, buscador que entiende errores de tipeo y fichas con fotos reales para que el cliente decida sin preguntar.'],
                        ['t' => 'Venta a empresas', 'd' => 'Precios por cliente, pedidos mínimos y pago contra factura cuando le vendes a otros negocios además de al público.'],
                    ],
                ],
                [
                    'id' => 'plataforma',
                    'titulo' => 'Shopify o *desarrollo a medida*',
                    'texto' => [
                        'Trabajamos con dos caminos y te recomendamos uno según tu caso. Shopify es la opción para la mayoría de las tiendas: la plataforma se encarga de servidores, seguridad y actualizaciones, y tu equipo carga productos, cambia precios y arma promociones desde un panel sencillo. Le damos un diseño propio, una estructura pensada para Google y solo las aplicaciones que de verdad usarás, porque cada una suma una suscripción y puede volver más lenta la tienda.',
                        'El desarrollo a medida entra cuando tu operación no cabe en una plantilla: listas de precios distintas por cliente, productos que se configuran por partes, conexión con el sistema de facturación o el ERP que ya usas, o reglas de despacho muy propias. Lo programamos en Laravel, el código queda en un repositorio a nombre de tu empresa y el panel se diseña alrededor de cómo trabaja tu gente.',
                        'Quizá te hayan hablado de WooCommerce. Es una alternativa conocida sobre WordPress, pero no es lo que implementamos: preferimos entregar una tienda que podamos mantener bien, antes que sumar una tecnología más al catálogo.',
                    ],
                ],
                [
                    'id' => 'pagos-envios',
                    'titulo' => 'Pagos y envíos en *Perú*',
                    'texto' => [
                        'Una tienda que no cobra como paga la gente se queda con carritos abandonados. Configuramos el pago con tarjeta a través de la pasarela que mejor encaje con tu negocio, como Niubiz, Izipay, Culqi o Mercado Pago, y revisamos contigo si Yape o Plin pueden integrarse en el flujo de compra o si conviene confirmarlos de forma manual al inicio. Antes de activar cada medio repasamos sus comisiones, porque afectan el margen de cada pedido.',
                        'Para los envíos definimos tarifas por distrito en Lima Metropolitana y por departamento para provincias, con la opción de recojo en tienda si tienes local. Cuando el volumen lo justifica, conectamos la tienda con tu courier para generar las guías sin digitar dos veces la dirección. El cliente ve el costo de envío antes de pagar, que es lo que más evita reclamos.',
                        'Si emites boletas o facturas electrónicas, dejamos resuelto cómo el comprador ingresa su DNI o RUC y cómo llegan esos datos a tu sistema de comprobantes.',
                    ],
                ],
                [
                    'id' => 'libro-de-reclamaciones',
                    'titulo' => 'Libro de reclamaciones en tu tienda',
                    'texto' => [
                        'Quien vende al consumidor en el Perú debe ofrecer un Libro de Reclamaciones, y en una tienda virtual ese libro también va en formato virtual, visible y fácil de encontrar. Lo integramos con un formulario que guarda cada registro, envía una copia al cliente y avisa a la persona de tu equipo que debe responder. La forma exacta de cumplir la norma la define tu empresa con su asesor legal; nosotros nos ocupamos de que la parte técnica funcione.',
                        'Junto al libro publicamos las políticas de cambios y devoluciones, los términos de compra y el aviso de privacidad, con un lenguaje que cualquier comprador entienda a la primera.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Así se ve el nuestro', 'd' => 'RankPro también tiene su Libro de Reclamaciones para Perú: puedes revisarlo como referencia de lo que tu tienda necesita mostrar.', 'ir' => 'libro-de-reclamaciones', 'enlace' => 'Ver nuestro libro de reclamaciones'],
                        ['t' => '¿Aún no necesitas vender en línea?', 'd' => 'Si lo que buscas es presentar tu empresa y recibir pedidos de cotización, una web corporativa bien hecha puede rendir más que un carrito de compras.', 'ir' => 'diseno-de-paginas-web', 'enlace' => 'Ver diseño de páginas web'],
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Cómo armamos tu *tienda*',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Catálogo y operación', 'd' => 'Revisamos tus productos, cómo recibes los pagos, quién despacha y qué parte del proceso hoy se hace a mano.'],
                        ['t' => 'Plataforma y diseño', 'd' => 'Elegimos entre Shopify o a medida, te mostramos la tienda primero en la pantalla del celular y la ajustamos con tus comentarios.'],
                        ['t' => 'Carga y conexiones', 'd' => 'Subimos o migramos los productos, conectamos pagos, envíos y comprobantes, y dejamos la medición lista.'],
                        ['t' => 'Compras de prueba', 'd' => 'Hacemos pedidos reales de punta a punta, corregimos lo que falle y capacitamos a tu equipo antes de abrir.'],
                    ],
                ],
                [
                    'id' => 'entrega',
                    'titulo' => 'Lo que recibes con tu tienda',
                    'lista' => [
                        'Diseño propio, cómodo de usar con una sola mano en el celular.',
                        'Categorías y fichas de producto con textos propios, listas para posicionar en Google.',
                        'Pasarela de pago, medios locales y tarifas de envío probados con pedidos reales.',
                        'Libro de Reclamaciones virtual, políticas de cambios y términos de compra publicados.',
                        'Google Analytics 4 con los eventos de comercio: producto visto, carrito, inicio de pago y compra.',
                        'Cuenta de la tienda, dominio y pasarela registrados a nombre de tu empresa.',
                    ],
                ],
                [
                    'id' => 'equipo-remoto',
                    'titulo' => 'Un equipo en *México* para tu tienda en el Perú',
                    'texto' => [
                        'No tenemos oficina en el Perú. El proyecto se lleva por videollamada, con un tablero donde ves qué está hecho y qué falta, y cada decisión queda anotada por escrito. Revisas la tienda en tu propio celular mientras la construimos, sin instalar nada.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Lo que hace fracasar una *tienda online*',
                    'errores' => [
                        'Subir cientos de productos antes de comprobar que alguien compra los primeros.',
                        'Esconder el costo de envío hasta el último paso del pago.',
                        'Copiar la descripción del proveedor, igual a la de todas las demás tiendas.',
                        'Abrir sin Libro de Reclamaciones ni política de cambios a la vista.',
                        'Elegir la plataforma por la mensualidad, sin contar comisiones ni aplicaciones extra.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué necesito para crear una tienda virtual?', 'r' => 'Un catálogo con fotos y precios, una forma de cobrar y una manera de entregar los pedidos. Si te falta alguna pieza, te ayudamos a definirla antes de empezar a construir.'],
                ['p' => '¿Mi tienda virtual puede cobrar con Yape?', 'r' => 'Depende de la pasarela que elijas y de cómo quieras confirmar los pedidos. Lo revisamos al inicio y te explicamos qué opción es viable para tu negocio.'],
                ['p' => '¿Por qué trabajan con Shopify y no con WooCommerce?', 'r' => 'Porque preferimos dominar bien dos caminos, Shopify y el desarrollo a medida, en lugar de ofrecer todo a medias. Así podemos mantener y mejorar tu tienda con seguridad.'],
                ['p' => '¿Puedo administrar la tienda sin ayuda?', 'r' => 'Sí. Te enseñamos a subir productos, cambiar precios, revisar pedidos y crear descuentos, y te dejamos una guía escrita para consultar cuando la necesites.'],
                ['p' => '¿Pueden pasar mi tienda actual a Shopify?', 'r' => 'Sí. Migramos productos y clientes y, cuando la plataforma de origen lo permite, el historial de pedidos, con redirecciones para no perder lo ganado en Google.'],
                ['p' => '¿La tienda queda a nombre de mi empresa?', 'r' => 'Sí. La cuenta de Shopify o el repositorio del código, el dominio y la pasarela de pago se registran a nombre de tu empresa desde el primer día.'],
            ],
            'cierre' => [
                'titulo' => '¿Listo para abrir tu tienda virtual?',
                'texto' => 'Cuéntanos qué vendes, cómo cobras hoy y a qué zonas del Perú despachas. Te diremos qué tienda te conviene y por dónde empezaríamos.',
            ],
        ];
    }
}
