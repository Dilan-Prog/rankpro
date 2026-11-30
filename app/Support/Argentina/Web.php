<?php

namespace App\Support\Argentina;

/**
 * Página /es-ar/diseno-web (español de Argentina). La registra App\Support\PaisArgentina::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: en Argentina «tienda online» busca tanto como «páginas
 * web», así que la tienda tiene sección propia y está en el h1. Se dice
 * «tienda online» y nunca «tienda en línea», que allí no se usa (por eso el
 * texto del enlace a la guía es propio aunque el slug sea el mexicano).
 * Tiendanube se nombra como alternativa real a Shopify porque es la plataforma
 * más extendida entre las pymes argentinas, sin presentarnos como partners.
 * Voseo en todo («querés», «mandanos»): el tuteo suena extranjero allí.
 */
class Web
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'diseno-web',
            'equivale' => '/servicios/desarrollo-web',
            'nombre' => 'Diseño web',
            'actualizado' => '2026-11-30',
            'ilustracion' => 'web',
            'servicio' => 'Diseño y desarrollo web',
            'meta_title' => 'Diseño Web y Tienda Online en Argentina | RankPro',
            'meta_description' => 'Diseño web y desarrollo web para empresas de Argentina: páginas web rápidas y tienda online en Shopify, Tiendanube o a medida. Equipo en México, en remoto.',
            'h1' => 'Diseño de *páginas web* y tiendas online en Argentina',
            'intro' => 'Hacemos páginas web y tiendas online para empresas argentinas que necesitan un sitio que cargue rápido, se entienda desde el celular y convierta visitas en consultas o ventas. El diseño web y el desarrollo los resuelve nuestro equipo en México, en remoto.',
            'cta' => 'Pedir presupuesto web',
            'mensaje' => 'Hola RankPro, les escribo desde Argentina. Quiero un presupuesto para mi página web o mi tienda online.',
            'guias' => [
                // Slugs publicados en producción (los de /servicios/desarrollo-web).
                // El texto de la guía de tiendas es propio: «en línea» no se usa en Argentina.
                'cuanto-cuesta-una-pagina-web' => 'Qué define el precio de una página web',
                'como-crear-una-pagina-web' => 'Crear una página web, etapa por etapa',
                'como-hacer-una-tienda-en-linea' => 'Cómo crear una tienda online',
                'que-es-desarrollo-web' => 'Qué abarca el desarrollo web',
                'ejemplos-de-paginas-web' => 'Páginas web que venden: ejemplos comentados',
                'desarrollo-de-aplicaciones-web' => 'Aplicaciones web: cuándo convienen',
            ],
            'secciones' => [
                [
                    'id' => 'tipos',
                    'titulo' => 'Qué tipo de *sitio* necesitás',
                    'texto' => [
                        'Antes de hablar de colores, definimos qué tiene que lograr el sitio. De eso dependen la estructura, la plataforma y cuánto conviene invertir.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Sitio institucional', 'd' => 'Para empresas de servicios que necesitan explicar qué hacen y recibir consultas por formulario o WhatsApp.'],
                        ['t' => 'Landing page', 'd' => 'Una sola página enfocada en una oferta, pensada para campañas en Google o Meta.'],
                        ['t' => 'Tienda online', 'd' => 'Catálogo, carrito, medios de pago y envíos, con fichas de producto escritas para vender y posicionar.'],
                        ['t' => 'Desarrollo web a medida', 'd' => 'Portales, reservas, áreas de clientes o integraciones que una plantilla no resuelve.'],
                    ],
                ],
                [
                    'id' => 'tienda-online',
                    'titulo' => 'Crear una *tienda online*: Shopify, Tiendanube o a medida',
                    'texto' => [
                        'Si querés crear una tienda online en Argentina, la primera decisión es la plataforma. Tiendanube es muy usada en el país, se integra con pasarelas de cobro y operadores logísticos locales y suele ser una buena opción para arrancar o para catálogos simples.',
                        'Una tienda Shopify conviene cuando pensás vender también fuera de Argentina, necesitás muchas aplicaciones o buscás un diseño más flexible. El desarrollo a medida tiene sentido cuando el negocio tiene reglas propias: listas de precios por cliente, venta mayorista o conexión con tu sistema de gestión.',
                        'No empujamos una plataforma por costumbre. Te mostramos qué ganás y qué resignás con cada alternativa, y elegimos juntos.',
                    ],
                ],
                [
                    'id' => 'celular',
                    'titulo' => 'Diseño de páginas web pensado para el *celular*',
                    'texto' => [
                        'Buena parte de las visitas que recibe una pyme llegan desde el teléfono, a veces con una conexión irregular. Por eso diseñamos primero la versión para celular: botones que se tocan sin errar, textos que se leen sin hacer zoom y el acceso a WhatsApp siempre a mano.',
                        'Después la llevamos a la computadora, donde sumamos detalle sin cambiar el recorrido. Comprimimos imágenes, cargamos solo lo necesario y revisamos cada plantilla con datos de velocidad reales, porque una página lenta pierde visitas antes de mostrar lo que ofrecés.',
                    ],
                ],
                [
                    'id' => 'que-incluye',
                    'titulo' => 'Lo que incluye nuestro *diseño web*',
                    'lista' => [
                        'Estructura de páginas armada a partir de lo que busca tu cliente, no del organigrama de la empresa.',
                        'Diseño adaptado al celular desde el primer boceto.',
                        'Textos claros, con voseo y vocabulario argentino.',
                        'Velocidad de carga revisada con PageSpeed antes de publicar.',
                        'SEO básico: títulos, descripciones, direcciones limpias y sitemap.',
                        'Analytics con medición de formularios, clics en WhatsApp y ventas.',
                        'Capacitación para que tu equipo edite contenidos sin depender de nosotros.',
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Del boceto a la *publicación*',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Relevamiento', 'd' => 'Conversamos sobre tu negocio, tus clientes y los sitios que te gustan o te molestan.'],
                        ['t' => 'Estructura y diseño', 'd' => 'Armamos el mapa del sitio y las pantallas principales para que las apruebes antes de programar.'],
                        ['t' => 'Desarrollo y carga', 'd' => 'Programamos, cargamos productos o contenidos y probamos en distintos celulares y computadoras.'],
                        ['t' => 'Lanzamiento', 'd' => 'Publicamos, conectamos la medición y te acompañamos en los primeros ajustes.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Un sitio hecho desde *México* para tu público argentino',
                    'texto' => [
                        'El equipo de diseño y desarrollo trabaja en México. Las revisiones se hacen sobre una versión de prueba que abrís desde tu computadora o tu celular, y los comentarios quedan anotados en un documento compartido.',
                        'Como Buenos Aires está tres horas adelante, las presentaciones de diseño las agendamos en la mañana de México. Así te queda el resto del día para revisar con calma.',
                        'El dominio, el hosting y la tienda quedan registrados a nombre de tu empresa. Si algún día querés cambiar de proveedor, te llevás todo.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Errores comunes en *páginas web*',
                    'errores' => [
                        'Elegir una plantilla vistosa que después nadie puede editar.',
                        'Fotos pesadas que hacen esperar al visitante que entra desde el celular.',
                        'Formularios que llegan a un correo abandonado.',
                        'Publicar sin medir y no saber de dónde salen las ventas.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Trabajan con Tiendanube?', 'r' => 'Sí. Si Tiendanube es la mejor opción para tu negocio, diseñamos y configuramos la tienda ahí. Recomendamos la plataforma que convenga, sin compromiso con ninguna.'],
                ['p' => '¿Qué diferencia hay entre diseño web y desarrollo web?', 'r' => 'El diseño web define cómo se ve y cómo se recorre el sitio; el desarrollo web es la programación que lo hace funcionar. Nosotros resolvemos las dos partes.'],
                ['p' => '¿Voy a poder editar la página web por mi cuenta?', 'r' => 'Sí. Te entregamos un panel para cambiar textos, fotos y productos, y una capacitación grabada para tu equipo.'],
                ['p' => '¿Rediseñan sitios que ya existen?', 'r' => 'Sí. Primero revisamos qué páginas traen visitas desde Google para no perderlas al cambiar, y armamos las redirecciones necesarias.'],
                ['p' => '¿Cuánto cuesta una tienda online?', 'r' => 'Depende de la plataforma, la cantidad de productos y las integraciones. Te pasamos el presupuesto cuando conocemos el catálogo y cómo vendés.'],
            ],
            'cierre' => [
                'titulo' => '¿Tu sitio está a la altura de lo que vendés?',
                'texto' => 'Mandanos el enlace de tu página actual, o contanos la idea si todavía no la tenés. Te respondemos con una propuesta de por dónde arrancar.',
            ],
        ];
    }
}
