<?php

namespace App\Support\Chile;

/**
 * Página /es-cl/diseno-de-paginas-web (español de Chile). La registra App\Support\PaisChile::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: desde el 29/11/2026 «tienda online» tiene página propia
 * (/es-cl/tienda-online), así que sale del título SEO y del h1 para no competir
 * con ella; aquí queda una sección corta y la tarjeta que enlaza a la nueva. «Diseño de páginas web», «desarrollo web» y «creación de páginas web»
 * se reparten entre secciones y FAQ. Las pasarelas se nombran como ejemplos con
 * la condición de que exista conector, para no prometer integraciones.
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
            'meta_title' => 'Diseño de páginas web para empresas en Chile | RankPro',
            'meta_description' => 'Diseño de páginas web, desarrollo web y tiendas online para empresas de Chile: sitios rápidos en el celular y fáciles de administrar. Equipo en México.',
            'h1' => 'Diseño de *páginas web* para empresas de Chile',
            'intro' => 'Diseñamos y programamos sitios corporativos y tiendas online para empresas chilenas que quieren convertir visitas en consultas o ventas. Nuestro equipo trabaja desde México, en remoto, y te entrega un sitio que puedes administrar sin depender de nosotros.',
            'cta' => 'Cotizar mi sitio web',
            'mensaje' => 'Hola RankPro, les escribo desde Chile y quiero cotizar una página web para mi empresa.',
            'guias' => [
                // Slugs publicados en producción (los de /servicios/desarrollo-web).
                'cuanto-cuesta-una-pagina-web' => 'Qué factores definen el valor de una página web',
                'como-crear-una-pagina-web' => 'Creación de páginas web: las etapas del proyecto',
                'como-hacer-una-tienda-en-linea' => 'Guía para armar una tienda online',
                'que-es-desarrollo-web' => 'Qué abarca el desarrollo web',
                'ejemplos-de-paginas-web' => 'Páginas web bien resueltas y por qué funcionan',
                'desarrollo-de-aplicaciones-web' => 'Cuándo una aplicación web es mejor que un sitio',
            ],
            'secciones' => [
                [
                    'id' => 'problema',
                    'titulo' => 'Una web que se ve bien no siempre *vende*',
                    'texto' => [
                        'Es frecuente encontrar sitios con buena estética que casi no generan contactos. Tardan en cargar en el celular, esconden el botón de WhatsApp, no dicen con claridad qué vende la empresa ni a quién, o tienen formularios tan largos que la gente los abandona a la mitad.',
                        'El diseño de páginas web que hacemos parte de una pregunta simple: ¿qué tiene que hacer la persona cuando llega? Pedir una cotización, comprar, agendar o llamar. Todo lo demás, desde la estructura del menú hasta el orden de cada bloque, se decide para facilitar ese paso.',
                    ],
                ],
                [
                    'id' => 'tipos',
                    'titulo' => 'Qué sitios *desarrollamos*',
                    'tarjetas' => [
                        ['t' => 'Sitio corporativo', 'd' => 'Para empresas de servicios que necesitan explicar lo que hacen y recibir consultas: una página por servicio, información verificable y formulario directo.'],
                        ['t' => 'Tienda online', 'd' => 'Catálogo, carrito, medios de pago y despacho, con fichas de producto pensadas para que el cliente compre sin tener que preguntar.', 'ir' => 'tienda-online', 'enlace' => 'Ver tienda online'],
                        ['t' => 'Landing de campaña', 'd' => 'Una página enfocada en una sola oferta, para recibir el tráfico de anuncios o de redes y medir cuántas visitas se convierten.'],
                        ['t' => 'Rediseño', 'd' => 'Renovamos un sitio existente sin perder las visitas que ya trae: mantenemos las URL que posicionan y redirigimos las demás.'],
                    ],
                ],
                [
                    'id' => 'tienda-online',
                    'titulo' => 'Tiendas online pensadas para *comprar en Chile*',
                    'texto' => [
                        'Una tienda online funciona cuando el cliente encuentra el producto, entiende el valor total con despacho incluido y paga con el medio que acostumbra. Trabajamos con Shopify o con desarrollo a medida, e integramos la pasarela que prefieras, por ejemplo Webpay, Mercado Pago o Flow, siempre que tenga conector para la plataforma elegida.',
                        'También resolvemos el despacho: tarifas por región o comuna, retiro en tienda y conexión con empresas de envío cuando lo permiten. Así evitas que una persona de Arica o de Punta Arenas descubra el costo real recién al final de la compra.',
                    ],
                    'lista' => [
                        'Categorías y filtros que no generan páginas duplicadas en Google.',
                        'Fichas con fotos, medidas, stock y preguntas frecuentes del producto.',
                        'Carrito y pago en pocos pasos, cómodos desde el celular.',
                        'Correos automáticos de confirmación y de carrito abandonado.',
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'De la idea al sitio *publicado*',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Levantamiento', 'd' => 'Conversamos sobre tu negocio, tus clientes y lo que debe lograr el sitio. Revisamos la web actual, si existe, y las de tu competencia.'],
                        ['t' => 'Estructura y contenido', 'd' => 'Definimos las páginas, el texto de cada una y el recorrido hasta el contacto o la compra. Lo apruebas antes de diseñar.'],
                        ['t' => 'Diseño y programación', 'd' => 'Construimos el sitio, lo probamos en celular, tablet y computador, y revisamos velocidad, formularios y medición.'],
                        ['t' => 'Lanzamiento y entrega', 'd' => 'Publicamos, configuramos Search Console y Analytics y te enseñamos a editar textos, imágenes y productos por tu cuenta.'],
                    ],
                ],
                [
                    'id' => 'desarrollo',
                    'titulo' => 'Desarrollo web con una base *sólida*',
                    'texto' => [
                        'Detrás de cada página hay decisiones técnicas que no se ven y que pesan con el tiempo: un hosting adecuado, código liviano, imágenes optimizadas, certificado de seguridad y copias de respaldo. Las cuidamos para que el sitio cargue rápido y resista los picos de tráfico, como el CyberDay o una campaña fuerte.',
                        'Cuando necesitas algo más que un sitio, como un portal de clientes, un cotizador en línea o una conexión con tu sistema de inventario, lo resolvemos con desarrollo a medida. Antes te explicamos si de verdad lo necesitas o si basta con una herramienta que ya existe.',
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Un equipo en *México* que diseña para clientes chilenos',
                    'texto' => [
                        'Todo el proyecto se maneja a distancia. Las reuniones son por videollamada, los avances se revisan en un enlace de prueba y los comentarios quedan registrados en un mismo lugar, para que nadie dependa de la memoria.',
                        'Los textos se escriben en el español de tus clientes. Un sitio que habla de «cotizar», «despacho» y «computador» se siente cercano; uno que suena a otro país genera dudas justo cuando alguien está por comprar.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Errores que encarecen una *página web*',
                    'errores' => [
                        'Elegir una plantilla por su apariencia sin pensar en el contenido que necesitas.',
                        'Lanzar el sitio sin medir formularios, clics a WhatsApp ni ventas.',
                        'Cambiar todas las URL en un rediseño y perder las visitas de Google.',
                        'Quedar amarrado a un proveedor que no te entrega los accesos del sitio.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué incluye la creación de una página web con ustedes?', 'r' => 'Estructura, textos, diseño, programación, pruebas en distintos dispositivos, configuración básica de SEO y medición, y una capacitación para que administres el contenido.'],
                ['p' => '¿Diseño de páginas web y desarrollo web son lo mismo?', 'r' => 'Se complementan. El diseño define cómo se ve y cómo se recorre el sitio; el desarrollo web lo construye y lo hace funcionar. Nosotros hacemos ambas partes.'],
                ['p' => '¿Pueden hacer una tienda online con Webpay?', 'r' => 'Sí, siempre que la plataforma elegida tenga integración disponible. Te recomendamos la combinación de plataforma y pasarela que mejor se ajuste a tu catálogo y a tu volumen de ventas.'],
                ['p' => '¿Podré editar el sitio sin llamar a un programador?', 'r' => 'Sí. Te entregamos un panel para cambiar textos, imágenes y productos, junto con una guía escrita y una sesión de capacitación.'],
                ['p' => '¿El sitio queda preparado para Google?', 'r' => 'Queda con una base técnica correcta: URL limpias, títulos y descripciones, datos estructurados, mapa del sitio y buena velocidad. El posicionamiento continuo es un servicio aparte.'],
                ['p' => '¿Cómo cotizan una página web?', 'r' => 'Según la cantidad de páginas, si lleva tienda online, las integraciones necesarias y quién aporta los textos y las fotos. Te enviamos la cotización después de una primera conversación.'],
            ],
            'cierre' => [
                'titulo' => 'Hablemos del sitio que necesita tu empresa',
                'texto' => 'Cuéntanos qué vendes y qué quieres que haga la gente al entrar. Con eso te proponemos el tipo de sitio y los pasos para tenerlo listo.',
            ],
        ];
    }
}
