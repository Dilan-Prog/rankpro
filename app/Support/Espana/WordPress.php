<?php

namespace App\Support\Espana;

/**
 * Página /es-es/diseno-web-wordpress (español de España). La registra App\Support\PaisEspana::paginas().
 * Misma forma y mismas reglas que las páginas de PaisEspana.
 *
 * Plan de contenido 2026-11-29 (ES-08). Sin equivalente en México: cuelga de
 * /es-es/diseno-web (`padre`). Habla de webs corporativas en WordPress; las
 * tiendas se derivan a /es-es/tienda-online (Shopify o a medida), porque
 * WooCommerce no es una plataforma que implementemos.
 */
class WordPress
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'diseno-web-wordpress',
            'equivale' => null,
            'padre' => 'diseno-web',
            'nombre' => 'Diseño web con WordPress',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'velocidad',
            'servicio' => 'Diseño web con WordPress',
            'meta_title' => 'Diseño Web con WordPress para Pymes | RankPro',
            'meta_description' => 'Diseño web en WordPress para pymes de España: rápido, seguro y fácil de editar por tu equipo. Migraciones y mantenimiento. Pide tu presupuesto.',
            'h1' => '*Diseño web* con WordPress para pymes',
            'intro' => 'WordPress es el gestor de contenidos más extendido y tiene buenas razones para serlo, pero una web en WordPress mal montada se vuelve lenta e insegura en poco tiempo. Hacemos diseño web WordPress para pymes de España con un criterio sencillo: pocas extensiones, código limpio y un panel que tu equipo sepa usar. Trabajamos en remoto desde México.',
            'cta' => 'Pedir presupuesto',
            'mensaje' => 'Hola RankPro, escribo desde España y quiero un presupuesto para una web en WordPress.',
            'guias' => [
                'como-crear-una-pagina-web' => 'Cómo crear una web paso a paso',
                'que-es-desarrollo-web' => 'Qué es el desarrollo web',
            ],
            'secciones' => [
                [
                    'id' => 'cuando',
                    'titulo' => 'Cuándo WordPress es buena idea',
                    'texto' => [
                        'WordPress brilla cuando la web tiene que crecer en contenido y la actualiza gente sin perfil técnico. Un blog activo, una sección de noticias, fichas de proyectos o un catálogo de servicios que cambia a menudo encajan muy bien con su editor de bloques.',
                        'También es una buena elección cuando quieres independencia. Hay muchísimos profesionales que conocen la herramienta, así que no te quedas atado a un único proveedor si algún día decides cambiar.',
                        'No siempre es lo que recomendamos. Si vas a vender online con un catálogo amplio, una tienda en Shopify o desarrollada a medida suele darte menos trabajo de mantenimiento. Y si necesitas un área privada con lógica compleja, quizá encaje mejor una aplicación programada desde cero.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Encaja bien', 'd' => 'Webs corporativas, despachos, asociaciones, medios pequeños y proyectos con un blog que se publica con regularidad.'],
                        ['t' => 'Encaja regular', 'd' => 'Portales con muchos usuarios registrados, reservas complejas o integraciones a medida con sistemas internos.'],
                        ['t' => 'Para vender online', 'd' => 'Si tu objetivo principal es la venta, te proponemos una tienda en Shopify o a medida en lugar de WordPress.', 'ir' => 'tienda-online', 'enlace' => 'Ver tiendas online'],
                    ],
                ],
                [
                    'id' => 'incluye',
                    'titulo' => 'Qué incluye la *web en WordPress*',
                    'texto' => ['El proyecto completo, desde la estructura hasta la formación de tu equipo, con estas piezas:'],
                    'lista' => [
                        'Tema ligero o desarrollado a medida, sin constructores visuales que engorden el código.',
                        'Bloques personalizados para que tu equipo componga páginas sin romper el diseño.',
                        'Solo las extensiones imprescindibles, todas con mantenimiento activo y buena reputación.',
                        'Configuración SEO básica: títulos, mapa del sitio, direcciones limpias y datos estructurados.',
                        'Formularios conectados a tu correo y registro de cada mensaje recibido.',
                        'Aviso de cookies integrado con la medición de Google Analytics.',
                        'Una sesión de formación grabada y una guía breve de uso del panel.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Web nueva', 'd' => 'Diseñamos y programamos la web desde el mapa de páginas hasta la publicación en tu alojamiento.'],
                        ['t' => 'Migración', 'd' => 'Pasamos tu web actual a WordPress, o de un WordPress antiguo a uno limpio, conservando las direcciones que posicionan.'],
                        ['t' => 'Rediseño', 'd' => 'Renovamos la imagen y la estructura de una web existente sin perder el contenido acumulado.'],
                    ],
                ],
                [
                    'id' => 'velocidad',
                    'titulo' => 'Velocidad y seguridad',
                    'texto' => [
                        'La mayor parte de los problemas de WordPress no vienen del propio sistema, sino de lo que se le añade. Temas multipropósito cargados de funciones que nadie usa, decenas de extensiones solapadas y un alojamiento barato saturado son la receta de una web lenta.',
                        'Para que cargue rápido trabajamos con imágenes en formatos modernos, caché bien configurada, el mínimo de scripts de terceros y un alojamiento adecuado al tráfico que esperas. Medimos el resultado con datos reales de usuarios, no solo con pruebas de laboratorio.',
                        'En seguridad aplicamos lo básico con disciplina: actualizaciones al día, usuarios con los permisos justos, doble factor para administradores, copias de seguridad automáticas guardadas fuera del servidor y protección frente a intentos de acceso repetidos.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Mantenimiento', 'd' => 'Actualizaciones revisadas, copias de seguridad comprobadas y vigilancia de la web una vez publicada.'],
                        ['t' => 'Recuperación', 'd' => 'Si tu WordPress ha sido atacado o ha dejado de funcionar, lo limpiamos y reforzamos para que no vuelva a pasar.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Un equipo en México para tu web española',
                    'texto' => [
                        'No tenemos oficina en España. Diseñamos y programamos desde México, compartimos contigo una versión de prueba de la web para que la revises desde tu navegador y nos reunimos por videollamada cuando hay decisiones que tomar. Los textos y el panel quedan en español de España.',
                    ],
                ],
                [
                    'id' => 'evitar',
                    'titulo' => 'Errores *habituales* con WordPress',
                    'errores' => [
                        'Instalar una extensión para cada pequeña función.',
                        'Comprar un tema multipropósito y usar una mínima parte.',
                        'No actualizar por miedo a que algo se rompa.',
                        'Guardar las copias de seguridad en el mismo servidor que la web.',
                        'Compartir un único usuario administrador entre varias personas.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Por qué hacer la web con WordPress?', 'r' => 'Porque permite a tu equipo publicar y editar contenidos con facilidad y porque muchos profesionales lo conocen, así que no dependes de un solo proveedor.'],
                ['p' => '¿WordPress es seguro?', 'r' => 'Sí, si se mantiene actualizado, se usan pocas extensiones fiables y se protegen los accesos. La mayoría de los problemas vienen de descuidar esas tareas.'],
                ['p' => '¿Hacéis tiendas online con WooCommerce?', 'r' => 'No. Para vender online trabajamos con Shopify o con desarrollo a medida, y podemos conectar la tienda con tu web en WordPress.'],
                ['p' => '¿Ofrecéis mantenimiento de WordPress?', 'r' => 'Sí. Podemos encargarnos de las actualizaciones, las copias de seguridad y la vigilancia de la web, con el alcance acordado por escrito.'],
                ['p' => '¿Podéis migrar mi web actual a WordPress?', 'r' => 'Sí. Trasladamos el contenido, conservamos o redirigimos las direcciones y comprobamos que el buscador no pierda las páginas que ya posicionan.'],
            ],
            'cierre' => [
                'titulo' => '¿Tu WordPress necesita empezar de nuevo?',
                'texto' => 'Mándanos la dirección de tu web actual o cuéntanos qué necesitas publicar. Te diremos si WordPress es la herramienta adecuada para tu caso.',
            ],
        ];
    }
}
