<?php

namespace App\Support\Espana;

/**
 * Página /es-es/diseno-web (español de España). La registra App\Support\PaisEspana::paginas().
 * Misma forma y mismas reglas que las páginas de PaisEspana.
 *
 * Por qué este enfoque: en España se busca «diseño web» muchísimo más que
 * «diseño de páginas web» o «desarrollo web», y «tienda online» (nunca «en
 * línea»). La página cubre los tres frentes que damos —web para pymes, tienda
 * online en Shopify o a medida y software a medida— para que cada búsqueda
 * encuentre su sección sin crear tres páginas finas. Sin precios ni plazos:
 * no hay datos confirmados para España.
 */
class DisenoWeb
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'diseno-web',
            'equivale' => '/servicios/desarrollo-web',
            'nombre' => 'Diseño web',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'web',
            'servicio' => 'Diseño web',
            'meta_title' => 'Diseño Web para Pymes en España | RankPro',
            'meta_description' => 'Diseño web para pymes de España: webs corporativas, páginas de servicio y desarrollo a medida, en remoto desde México. Pide tu presupuesto.',
            'h1' => '*Diseño web* para pymes en España',
            'intro' => 'Creamos webs corporativas, tiendas online y herramientas a medida para empresas españolas que necesitan algo más que una tarjeta de visita en internet. El equipo está en México y trabaja contigo en remoto, con los textos en español de España.',
            'cta' => 'Pedir presupuesto',
            'mensaje' => 'Hola RankPro, escribo desde España y quiero un presupuesto de diseño web.',
            'guias' => [
                // Slugs publicados en producción (los de /servicios/desarrollo-web);
                // el controlador descarta los que no existan. Se omite la guía de
                // tienda «en línea» porque su título usa la forma mexicana.
                'cuanto-cuesta-una-pagina-web' => 'De qué depende el precio de una web',
                'como-crear-una-pagina-web' => 'Cómo crear una web paso a paso',
                'que-es-desarrollo-web' => 'Qué es el desarrollo web',
                'desarrollo-de-aplicaciones-web' => 'Desarrollo de aplicaciones web: qué son y cuándo conviene',
            ],
            'secciones' => [
                [
                    'id' => 'punto-de-partida',
                    'titulo' => 'Una web que explique, convenza y se pueda medir',
                    'texto' => [
                        'Lo habitual es que la pyme ya tenga web y que el problema sea otro: nadie recuerda la contraseña del gestor, el diseño se ve antiguo en el móvil o el formulario manda los mensajes a un buzón que no se revisa. Antes de proponer una web nueva conviene averiguar cuál de esas cosas te está costando clientes.',
                        'Un buen diseño web empieza por la persona que llega desde Google, desde un anuncio o desde una recomendación. Tiene que entender en pocos segundos qué haces, si trabajas en su zona o envías a su provincia y cuál es el siguiente paso. La estética importa, pero va detrás de esa claridad.',
                    ],
                ],
                [
                    'id' => 'frentes',
                    'titulo' => 'Tres tipos de proyecto, tres maneras de *construir*',
                    'tarjetas' => [
                        ['t' => 'Web corporativa para pymes', 'd' => 'Páginas de servicio bien separadas, un blog si vas a escribir y un gestor sencillo para cambiar textos e imágenes sin llamar a nadie.'],
                        ['t' => 'Tienda online', 'd' => 'Catálogo, fichas de producto, pago, envíos e impuestos configurados en Shopify o con desarrollo a medida, según cómo gestiones el stock y los pedidos.', 'ir' => 'tienda-online', 'enlace' => 'Ver tiendas online'],
                        ['t' => 'Desarrollo web a medida', 'd' => 'Áreas de cliente, reservas, presupuestadores o paneles internos cuando una plantilla obliga a trabajar como ella quiere y no como tu empresa.', 'ir' => 'software-a-medida', 'enlace' => 'Ver software personalizado'],
                    ],
                ],
                [
                    'id' => 'tienda',
                    'titulo' => 'Crear una tienda online: Shopify o a medida',
                    'texto' => [
                        'Trabajamos con dos caminos y la elección depende de tu forma de trabajar. Una tienda Shopify reduce el mantenimiento técnico: alojamiento, seguridad y actualizaciones corren por cuenta de la plataforma, a cambio de una cuota y de algunas comisiones según el plan.',
                        'El desarrollo a medida tiene sentido cuando vendes con tarifas por cliente, productos configurables o una conexión directa con tu ERP. A cambio, hay que prever el mantenimiento del código y del servidor. Te explicamos lo que implica cada camino antes de elegir; el detalle está en nuestra página de tiendas online.',
                        'En ambos casos revisamos lo que más pesa al comprar: fichas con fotos y medidas reales, gastos de envío visibles desde el principio, métodos de pago habituales en España y textos legales completos, como el aviso legal, la política de privacidad y las condiciones de devolución.',
                    ],
                ],
                [
                    'id' => 'a-medida',
                    'titulo' => 'Cuándo merece la pena el software a medida',
                    'texto' => [
                        'Programar desde cero no siempre es lo más sensato. Si una herramienta existente ya resuelve casi todo lo que necesitas, solemos recomendarla y adaptar el resto. El software a medida tiene sentido cuando tu proceso es la ventaja frente a la competencia o cuando las hojas de cálculo ya no aguantan el volumen de trabajo.',
                        'Para estos proyectos usamos Laravel y entregamos el código en un repositorio a nombre de tu empresa, documentado para que otro equipo pueda continuarlo si algún día lo decides.',
                    ],
                ],
                [
                    'id' => 'incluido',
                    'titulo' => 'Lo que tendrá tu web al publicarse',
                    'lista' => [
                        'Diseño adaptado al móvil, revisado en pantallas pequeñas antes que en el ordenador.',
                        'Carga rápida: imágenes optimizadas y solo el código que hace falta.',
                        'Estructura pensada para el posicionamiento, con una dirección clara para cada servicio o categoría.',
                        'Formularios probados que avisan por correo y dejan constancia de cada mensaje.',
                        'Banner de cookies y medición con Google Analytics y Search Console desde el primer día.',
                        'Dominio, hosting y accesos de administrador a tu nombre.',
                    ],
                ],
                [
                    'id' => 'remoto-web',
                    'titulo' => 'Trabajar a distancia sin perder el hilo',
                    'texto' => [
                        'No tenemos oficina en España y lo decimos claro. El proyecto avanza con videollamadas en una franja acordada, maquetas que puedes revisar y comentar desde el navegador y un documento compartido donde queda apuntado cada cambio aprobado.',
                        'Quien diseña y programa desde México escribe pensando en tu cliente español: «presupuesto», «móvil», «tienda online». Si vendes también fuera, la estructura queda preparada para añadir otros idiomas más adelante.',
                    ],
                ],
                [
                    'id' => 'evitar',
                    'titulo' => 'Errores *frecuentes* al encargar una web',
                    'errores' => [
                        'Elegir la plantilla antes de decidir qué páginas necesitas.',
                        'Dejar el dominio o el hosting a nombre del proveedor.',
                        'Rehacer la web y cambiar todas las direcciones sin redirigir las antiguas.',
                        'Publicar sin probar el formulario ni el proceso de compra.',
                        'Pagar un diseño espectacular que tu equipo no sabe actualizar.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué diferencia hay entre diseño web y desarrollo web?', 'r' => 'El diseño define lo que ve el visitante y cómo se mueve por la página; el desarrollo es la programación que lo hace funcionar. Nosotros nos encargamos de las dos partes en el mismo proyecto.'],
                ['p' => '¿Con qué plataforma hacéis las tiendas online?', 'r' => 'Con Shopify o con desarrollo a medida. Tras conocer tu catálogo y quién mantendrá la tienda te proponemos uno de los dos caminos y te contamos por qué.'],
                ['p' => '¿Podéis mejorar mi web actual en lugar de hacer una nueva?', 'r' => 'Sí. Si la base es sólida, a menudo basta con ordenar los contenidos, acelerar la carga y corregir los formularios. Solo proponemos rehacerla cuando arreglarla saldría más caro.'],
                ['p' => '¿La web será mía cuando terminemos?', 'r' => 'Sí. El dominio, el alojamiento, el código y los accesos de administrador quedan a nombre de tu empresa, sin permanencias ligadas a nosotros.'],
                ['p' => '¿Cómo preparáis el presupuesto de diseño web?', 'r' => 'Primero hablamos de lo que vendes, de las páginas o productos que necesitas y de las integraciones. Con eso definimos el alcance por escrito y te enviamos el presupuesto.'],
            ],
            'cierre' => [
                'titulo' => 'Hablemos de la web que necesita tu empresa',
                'texto' => 'Cuéntanos qué vendes, qué te falla de tu web actual o qué tienda quieres abrir. Te diremos qué haríamos y qué no hace falta.',
            ],
        ];
    }
}
