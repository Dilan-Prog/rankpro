<?php

namespace App\Support\Ecuador;

/**
 * Página /es-ec/tienda-virtual (español de Ecuador). La registra App\Support\PaisEcuador::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: según Semrush (29/11/2026) «tienda online» es la
 * búsqueda de e-commerce con más volumen en Ecuador, seguida de «tienda
 * virtual» y «tienda en linea», así que la página usa las tres formas. Solo
 * ofrecemos Shopify y desarrollo a medida: WooCommerce aparece únicamente para
 * aclarar que no lo implementamos. Los pagos y envíos se explican sin nombrar
 * pasarelas ni transportadoras ecuatorianas, porque no hemos integrado ninguna,
 * y sin precios ni plazos.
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
            'servicio' => 'Desarrollo de tiendas virtuales',
            'meta_title' => 'Tienda Online y Virtual para Empresas en Ecuador | RankPro',
            'meta_description' => 'Creamos la tienda virtual de tu empresa en Ecuador: catálogo, pagos, envíos y medición, en Shopify o a medida. Solicita tu cotización.',
            'h1' => '*Tienda virtual* y tienda online para empresas en Ecuador',
            'intro' => 'Armamos la tienda online de tu empresa para que el cliente ecuatoriano compre sin escribir diez mensajes antes: catálogo ordenado, carrito, cobro y aviso de despacho en un mismo sitio. Trabajamos sobre Shopify o con un desarrollo propio cuando tu operación lo pide. El equipo está en México y llevamos todo el proyecto en remoto, contigo al tanto de cada decisión.',
            'cta' => 'Cotizar mi tienda virtual',
            'mensaje' => 'Hola RankPro, les escribo desde Ecuador. Quiero abrir una tienda virtual para mi empresa, ¿me pueden enviar una cotización?',
            // Slugs publicados en producción (los de /servicios/tiendas-en-linea);
            // el controlador descarta los que no existan.
            'guias' => [
                'como-hacer-una-tienda-en-linea' => 'Pasos para montar una tienda en línea',
                'shopify-vs-woocommerce' => 'Shopify frente a WooCommerce: diferencias reales',
                'cuanto-cuesta-una-pagina-web' => 'Qué mueve la inversión de un proyecto web',
            ],
            'secciones' => [
                [
                    'id' => 'senales',
                    'titulo' => 'Cuándo vender por WhatsApp ya *no alcanza*',
                    'texto' => [
                        'Casi todos los negocios en Ecuador empiezan vendiendo por Instagram, Facebook o WhatsApp, y está bien que así sea. El problema llega cuando el volumen crece: alguien del equipo pasa el día mandando fotos y precios, los pedidos se anotan en un cuaderno o en una hoja suelta, y al final de la semana nadie sabe con certeza cuánto se vendió ni qué producto se agotó.',
                        'Una tienda virtual no reemplaza esas conversaciones, las ordena. El cliente revisa el catálogo por su cuenta, elige talla o color, paga y recibe la confirmación; tu equipo solo interviene cuando de verdad hace falta asesorar. Si todavía vendes pocos productos que requieren explicación caso por caso, te lo diremos con franqueza: quizá te convenga primero una página de catálogo con botón de contacto.',
                    ],
                ],
                [
                    'id' => 'tipos',
                    'titulo' => 'Qué *tienda virtual* necesitas',
                    'texto' => [
                        'No existe una sola forma de vender por internet. Antes de proponerte nada revisamos cuántos productos manejas, cómo cambian tus precios, quién compra (consumidor final o empresas) y desde dónde despachas. Con esa foto clara solemos llegar a uno de estos tres escenarios.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Tienda para consumidor final', 'd' => 'Ropa, cosméticos, accesorios, alimentos empacados o artículos para el hogar. Lo importante aquí son las fotos, las variantes bien organizadas y un pago rápido desde el celular.'],
                        ['t' => 'Tienda para clientes empresa', 'd' => 'Distribuidoras, ferreterías o proveedores industriales que venden por volumen. Suele necesitar listas de precios por tipo de cliente, pedidos mínimos y facturación con datos de la empresa.'],
                        ['t' => 'Catálogo con compra mixta', 'd' => 'Negocios donde una parte del inventario se compra directo y otra se cotiza: muebles a pedido, repuestos o equipos que requieren asesoría antes del cierre.'],
                    ],
                ],
                [
                    'id' => 'plataforma',
                    'titulo' => 'Plataforma: *Shopify* o desarrollo a medida',
                    'texto' => [
                        'Trabajamos con dos caminos y no con más, porque son los que conocemos a fondo y podemos sostener después de la entrega. Shopify es la opción para la mayoría: es estable, se administra desde un panel claro, se actualiza solo y tiene aplicaciones para casi cualquier necesidad comercial. Tu equipo puede subir productos, crear descuentos o revisar pedidos sin depender de un programador.',
                        'El desarrollo a medida entra cuando la tienda debe conversar con un sistema que ya tienes, por ejemplo un ERP, un inventario propio o un cotizador con reglas especiales que ninguna aplicación resuelve bien. Es un proyecto más grande y lo planteamos solo si de verdad lo justifica tu operación.',
                        'Si ya tienes una tienda en WooCommerce, Tiendanube u otra plataforma, podemos revisarla contigo y decirte qué conservar, pero no implementamos tiendas nuevas sobre esas herramientas. Preferimos decirlo de entrada para que compares con información completa.',
                    ],
                    'lista' => [
                        'Shopify: lanzamiento más ágil, mantenimiento sencillo y pago mensual de la plataforma a tu nombre.',
                        'A medida: control total del código y de las integraciones, pensado para procesos que no caben en una plantilla.',
                        'En ambos casos el dominio, la cuenta y los datos de clientes quedan registrados a nombre de tu empresa.',
                    ],
                ],
                [
                    'id' => 'pagos-envios',
                    'titulo' => 'Pagos y envíos en *Ecuador*',
                    'texto' => [
                        'El comprador ecuatoriano compara formas de pago antes de decidirse. Hay quien paga con tarjeta de crédito, quien prefiere transferencia bancaria y quien solo confía en el pago contra entrega. Configuramos los métodos que tu negocio puede manejar y dejamos claro en cada paso qué ocurre después de pagar, para que la confianza no se pierda en el último clic.',
                        'Para el cobro con tarjeta conectamos la pasarela que tu banco o tu procesador de pagos te habilite y que sea compatible con la plataforma elegida; revisamos contigo sus requisitos antes de comprometer nada. Los envíos se arman según cómo despachas hoy: entrega propia dentro de tu ciudad, retiro en local o courier hacia otras provincias.',
                    ],
                    'lista' => [
                        'Zonas de envío separadas para tu ciudad, el resto del país y destinos con reglas especiales como Galápagos.',
                        'Precios mostrados con IVA y datos de facturación pedidos en el checkout cuando tu cliente los necesita.',
                        'Correo de confirmación y aviso de despacho para que el cliente no tenga que preguntar por su pedido.',
                        'Opción de pago contra entrega o transferencia con instrucciones claras, si así lo decides.',
                    ],
                ],
                [
                    'id' => 'incluye',
                    'titulo' => 'Lo que dejamos listo al publicar tu *tienda online*',
                    'texto' => [
                        'Una tienda que se ve bien pero no aparece en Google ni se puede medir termina dependiendo de la publicidad pagada. Por eso cada proyecto incluye una base técnica pensada para atraer visitas propias y entender qué canal trae las compras.',
                    ],
                    'lista' => [
                        'Diseño adaptado a pantallas pequeñas, porque la mayor parte de tus compradores llegará desde el celular.',
                        'Fichas de producto con textos propios, fotos optimizadas y datos estructurados para buscadores.',
                        'Categorías y URLs ordenadas para que Google entienda qué vendes y en qué sección.',
                        'Google Analytics con eventos de compra, más la conexión con el catálogo de Meta si vendes en Instagram.',
                        'Capacitación grabada para que tu equipo cargue productos y gestione pedidos sin ayuda externa.',
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Cómo avanza el *proyecto*',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Diagnóstico comercial', 'd' => 'Revisamos tus productos, márgenes, formas de despacho y cómo te compran hoy para decidir plataforma y alcance.'],
                        ['t' => 'Catálogo y estructura', 'd' => 'Definimos categorías, variantes y la información que necesita cada ficha antes de diseñar una sola pantalla.'],
                        ['t' => 'Montaje y pruebas', 'd' => 'Armamos la tienda en un entorno de prueba y hacemos compras reales de principio a fin con cada método de pago.'],
                        ['t' => 'Lanzamiento y ajustes', 'd' => 'Publicamos en tu dominio, acompañamos los primeros pedidos y corregimos lo que el uso real muestre.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Tu tienda desde un equipo en *México*',
                    'texto' => [
                        'No tenemos oficina en Ecuador ni bodegas ni personal en el terreno: nuestro aporte está en la tienda, la medición y el posicionamiento. La logística, el inventario y la atención del cliente final siguen en manos de tu empresa, y diseñamos el sitio para que esa operación sea más simple, no más pesada.',
                        'Las reuniones se hacen por videollamada y cada avance queda por escrito en un tablero compartido. Entre Ecuador continental y el centro de México hay solo una hora de diferencia, así que coordinar durante la jornada laboral resulta natural.',
                    ],
                ],
                [
                    'id' => 'evitar',
                    'titulo' => 'Errores al *crear una tienda virtual*',
                    'errores' => [
                        'Abrir la tienda con productos sin foto propia ni descripción, copiados del proveedor.',
                        'Esconder el costo de envío hasta el último paso y perder la venta en el checkout.',
                        'Publicar sin hacer una compra de prueba con cada forma de pago activa.',
                        'Dejar la cuenta de la plataforma a nombre de quien la armó y no de la empresa.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué diferencia hay entre una tienda virtual y una tienda online?', 'r' => 'Ninguna en la práctica: en Ecuador se usan las dos expresiones, igual que tienda en línea, para hablar de un sitio donde el cliente elige productos, paga y recibe su pedido.'],
                ['p' => '¿Por qué trabajan solo con Shopify o desarrollo a medida?', 'r' => 'Porque son las dos opciones que dominamos y podemos mantener con buen nivel después del lanzamiento. Preferimos hacer bien pocas cosas antes que ofrecer cualquier plataforma.'],
                ['p' => '¿Puedo cobrar con tarjeta a clientes de todo el país?', 'r' => 'Sí, siempre que tengas habilitada una pasarela compatible con la plataforma. Te ayudamos a revisar los requisitos y la conectamos durante el montaje de la tienda.'],
                ['p' => '¿Quién se encarga de los envíos?', 'r' => 'Tu empresa o el courier con el que trabajes. Nosotros configuramos las zonas, las tarifas que nos indiques y los avisos al cliente para que el proceso sea ordenado.'],
                ['p' => '¿La tienda puede aparecer en Google?', 'r' => 'Sí. La dejamos con una estructura pensada para el posicionamiento orgánico y, si quieres ir más allá, podemos acompañarte después con un plan de SEO para la tienda.'],
            ],
            'cierre' => [
                'titulo' => '¿Listo para vender en línea a todo *Ecuador*?',
                'texto' => 'Cuéntanos qué productos vendes, cómo los despachas hoy y por dónde te llegan los pedidos. Con eso te proponemos la tienda que mejor encaja con tu negocio.',
            ],
        ];
    }
}
