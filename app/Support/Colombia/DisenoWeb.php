<?php

namespace App\Support\Colombia;

/**
 * Página /es-co/diseno-de-paginas-web (español de Colombia). La registra App\Support\PaisColombia::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisEspana.
 *
 * Por qué este enfoque: en Colombia la búsqueda grande es «páginas web», con
 * intención mezclada (gente que quiere hacerla sola y gente que quiere
 * contratarla), y la comercial es «diseño de páginas web», muy disputada. Por
 * eso el slug y el h1 van por «diseño de páginas web» y el texto recoge
 * «desarrollo web» (el término menos competido), «creación de páginas web» y
 * las tres formas de nombrar la tienda («tienda virtual», «tienda online»,
 * «tienda en línea»). Se cubren los tres frentes que damos —web de empresa,
 * tienda en Shopify o a la medida y software a la medida— en una sola página
 * para no repartir la autoridad en tres páginas finas. «Costo página web» se
 * responde explicando de qué depende, sin cifras: no hay precios confirmados
 * en pesos colombianos.
 */
class DisenoWeb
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
            'meta_title' => 'Diseño de Páginas Web para Empresas en Colombia | RankPro',
            'meta_description' => 'Diseño de páginas web para empresas de Colombia: sitios corporativos, tiendas virtuales en Shopify o a la medida y software a la medida, desde México.',
            'h1' => '*Diseño de páginas web* para empresas en Colombia',
            'intro' => 'Hacemos páginas web corporativas, tiendas virtuales y desarrollos a la medida para empresas colombianas que quieren que su sitio traiga contactos y ventas, no solo que exista. Nuestro equipo está en México y trabaja contigo en remoto, con textos escritos para tus clientes en Colombia.',
            'cta' => 'Pedir cotización',
            'mensaje' => 'Hola RankPro, les escribo desde Colombia y quiero cotizar el diseño de una página web.',
            'guias' => [
                // Slugs publicados en producción (los de /servicios/desarrollo-web);
                // el controlador descarta los que no existan. Aquí «tienda en
                // línea» sí vale: en Colombia se usa igual que en México.
                'cuanto-cuesta-una-pagina-web' => 'Costo de una página web: qué lo hace subir o bajar',
                'como-crear-una-pagina-web' => 'Creación de una página web, explicada por etapas',
                'como-hacer-una-tienda-en-linea' => 'Cómo montar una tienda en línea desde cero',
                'que-es-desarrollo-web' => 'Desarrollo web: qué es y qué incluye',
                'ejemplos-de-paginas-web' => 'Ejemplos de páginas web que sí convierten',
                'desarrollo-de-aplicaciones-web' => 'Aplicaciones web: cuándo vale la pena hacer una',
            ],
            'secciones' => [
                [
                    'id' => 'para-que-sirve',
                    'titulo' => 'Páginas web que trabajan para tu *negocio*',
                    'texto' => [
                        'Muchas empresas en Colombia ya tienen sitio, pero no les sirve: lo hizo un sobrino o un freelance que ya no contesta, no se deja editar, en el celular hay que hacer zoom para leerlo o el botón de WhatsApp lleva a un número viejo. Antes de hablar de colores revisamos qué está fallando y cuánto de eso te está quitando clientes.',
                        'El diseño de páginas web, para nosotros, arranca por quien llega: alguien que te encontró en Google, vio un anuncio en Instagram o recibió tu enlace por chat. En pocos segundos debe saber qué ofreces, si atiendes su ciudad o haces envíos hasta allá y qué tiene que hacer después.',
                    ],
                ],
                [
                    'id' => 'tipos-de-proyecto',
                    'titulo' => 'Lo que podemos construir para tu empresa',
                    'tarjetas' => [
                        ['t' => 'Página web para empresas', 'd' => 'Una página por cada servicio, sección de contacto que funcione de verdad, blog si piensas publicar y un administrador fácil para que tu equipo cambie textos y fotos.'],
                        ['t' => 'Tienda virtual', 'd' => 'Catálogo, carrito, pasarela de pagos, costos de envío y facturas configurados según cómo manejes inventario y despachos.', 'ir' => 'tiendas-virtuales', 'enlace' => 'Ver diseño de tiendas virtuales'],
                        ['t' => 'Desarrollo a la medida', 'd' => 'Portales de clientes, sistemas de reservas, cotizadores o paneles internos cuando ninguna plantilla se ajusta a la forma en que opera tu empresa.', 'ir' => 'software-a-medida', 'enlace' => 'Ir a software a medida'],
                    ],
                ],
                [
                    'id' => 'como-trabajamos',
                    'titulo' => 'Así va la creación de tu *página web*',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Diagnóstico', 'd' => 'Conversamos sobre lo que vendes, a quién y qué te falla hoy. Si ya tienes sitio, lo revisamos por dentro antes de proponer nada.'],
                        ['t' => 'Estructura y contenidos', 'd' => 'Definimos qué páginas habrá, qué dice cada una y qué palabras busca tu cliente en Google para llegar a ellas.'],
                        ['t' => 'Diseño y desarrollo', 'd' => 'Ves primero la versión para celular, la comentas en el navegador y, con tu visto bueno, programamos y conectamos formularios, pagos y medición.'],
                        ['t' => 'Publicación y entrega', 'd' => 'Probamos cada formulario y cada compra, publicamos, enseñamos a tu equipo a administrarlo y te dejamos todos los accesos.'],
                    ],
                ],
                [
                    'id' => 'tienda-virtual',
                    'titulo' => 'Tienda online en Shopify o a la medida',
                    'texto' => [
                        'Trabajamos con dos caminos y cuál te conviene depende de tu operación. Una tienda Shopify te quita casi toda la parte técnica: el hosting, la seguridad y las actualizaciones las maneja la plataforma, a cambio de una suscripción mensual y, según el plan, comisiones por venta.',
                        'La tienda a la medida conviene cuando vendes con listas de precios por cliente, productos configurables o conexión con tu sistema contable. La contracara: hay que prever el mantenimiento del código y del servidor. El detalle está en nuestra página de tiendas virtuales.',
                        'Sea cual sea, cuidamos lo que define una compra: fotos y medidas reales en cada producto, costo de envío visible desde el carrito, medios de pago que tus clientes ya usan, como tarjeta, PSE o Nequi según la pasarela, y políticas claras de cambios, garantías y tratamiento de datos.',
                    ],
                ],
                [
                    'id' => 'software',
                    'titulo' => 'Cuándo tiene sentido un software a la medida',
                    'texto' => [
                        'Programar algo desde cero no siempre es buena idea. Si ya existe una herramienta que resuelve casi todo, te la recomendamos y solo desarrollamos lo que falta. El software a la medida se justifica cuando tu proceso es lo que te diferencia de la competencia o cuando Excel ya no da abasto con los pedidos, las citas o los clientes.',
                        'En estos proyectos de desarrollo web trabajamos con Laravel y el código queda en un repositorio a nombre de tu empresa, documentado para que otro equipo pueda continuarlo.',
                    ],
                ],
                [
                    'id' => 'precio',
                    'titulo' => 'De qué depende el costo de una página web',
                    'texto' => [
                        'No hay un precio único, porque no hay dos proyectos iguales. Lo que más mueve la cotización es cuántas páginas o productos hay que montar, si los textos y las fotos los aportas tú o los preparamos nosotros, qué integraciones necesitas (pasarela de pagos, CRM, facturación electrónica, inventario) y si el diseño parte de una base probada o se hace completamente desde cero.',
                        'También pesa quién mantendrá el sitio después: tu equipo o nosotros.',
                    ],
                ],
                [
                    'id' => 'entrega',
                    'titulo' => 'Lo que recibes con tu sitio',
                    'lista' => [
                        'Diseño responsive que se ve y se usa bien en el celular, que es desde donde llega la mayoría de visitas.',
                        'Velocidad de carga cuidada: imágenes livianas y nada de código que sobre.',
                        'Estructura lista para posicionar en Google, con una URL propia para cada servicio o categoría.',
                        'Formularios y botón de WhatsApp probados, con aviso al correo de quien atiende.',
                        'Google Analytics y Search Console instalados desde la publicación.',
                        'Dominio, hosting y usuario administrador a nombre de tu empresa.',
                    ],
                ],
                [
                    'id' => 'en-remoto',
                    'titulo' => 'Un equipo en México, conectado con Colombia',
                    'texto' => [
                        'No tenemos oficina en Colombia y preferimos decirlo de entrada. Avanzamos por videollamada en horarios que acordamos contigo, compartimos maquetas que puedes revisar desde el navegador y llevamos un documento donde queda anotado cada cambio aprobado.',
                        'Escribimos para tus clientes colombianos, con su vocabulario: «cotización», «celular», «tienda virtual». Y si luego vendes en otro país, el sitio admite nuevas versiones.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Errores que encarecen una *web*',
                    'errores' => [
                        'Escoger la plantilla antes de saber qué páginas hacen falta.',
                        'Registrar el dominio a nombre de quien hizo la página y no de la empresa.',
                        'Cambiar de sitio sin redirigir las direcciones viejas y perder lo ganado en Google.',
                        'Salir al aire sin probar el formulario, el carrito o el pago.',
                        'Pagar un diseño muy vistoso que nadie en tu equipo sabe actualizar.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Diseño web y desarrollo web son lo mismo?', 'r' => 'No. El diseño decide cómo se ve la página y cómo se mueve el visitante por ella; el desarrollo es la programación que hace que todo funcione. En nuestros proyectos van juntos, con el mismo equipo.'],
                ['p' => '¿Con qué plataforma hacen las tiendas virtuales?', 'r' => 'Con Shopify o con desarrollo a la medida. Después de conocer tu catálogo y quién va a mantener la tienda te recomendamos uno de los dos y te explicamos el porqué.'],
                ['p' => '¿Pueden arreglar mi página actual en vez de hacer una nueva?', 'r' => 'Sí. Si la base está bien, muchas veces basta con reorganizar el contenido, mejorar la velocidad y corregir los formularios. Si te sale más barato empezar de nuevo, te lo decimos con argumentos.'],
                ['p' => '¿La página queda a mi nombre?', 'r' => 'Sí. Dominio, hosting, código y accesos de administrador quedan a nombre de tu empresa, sin cláusulas que te amarren a nosotros.'],
                ['p' => '¿Cómo arman la cotización?', 'r' => 'Tras una conversación sobre tu negocio, el número de páginas o productos y las integraciones que pides, dejamos el alcance por escrito y te enviamos la propuesta.'],
            ],
            'cierre' => [
                'titulo' => 'Cuéntanos qué página necesita tu empresa',
                'texto' => 'Escríbenos qué vendes, qué no te funciona de tu sitio actual o qué tienda virtual quieres lanzar. Te diremos qué haríamos y qué te puedes ahorrar.',
            ],
        ];
    }
}
