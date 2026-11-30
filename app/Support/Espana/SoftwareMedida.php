<?php

namespace App\Support\Espana;

/**
 * Página /es-es/software-a-medida (español de España). La registra App\Support\PaisEspana::paginas().
 * Misma forma y mismas reglas que las páginas de PaisEspana.
 *
 * Plan de contenido 2026-11-29 (ES-02): «software a medida» con KD bajo y
 * secundarias «desarrollo de software a medida», «erp a medida», «crm a
 * medida» y «software personalizado». Sin precios, plazos ni clientes.
 */
class SoftwareMedida
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'software-a-medida',
            'equivale' => '/servicios/desarrollo-de-software-a-medida',
            'nombre' => 'Software a medida',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'flujo',
            'servicio' => 'Desarrollo de software a medida',
            'meta_title' => 'Software a Medida para Empresas en España | RankPro',
            'meta_description' => 'Desarrollo de software a medida para empresas españolas: ERP y CRM a medida, herramientas internas e integraciones. Equipo en remoto desde México.',
            'h1' => '*Software a medida* para empresas en España',
            'intro' => 'Programamos software a medida para empresas españolas que han llegado al límite de las hojas de cálculo o de las aplicaciones genéricas: ERP y CRM a medida, paneles internos e integraciones entre las herramientas que ya usas. Somos una empresa de desarrollo de software con el equipo en México y trabajamos contigo en remoto.',
            'cta' => 'Cuéntanos tu proyecto',
            'mensaje' => 'Hola RankPro, escribo desde España y quiero contaros un proyecto de software a medida.',
            'guias' => [
                // Slugs de la página mexicana de software; el controlador descarta
                // los que no existan.
                'desarrollo-de-aplicaciones-web' => 'Desarrollo de aplicaciones web',
                'que-es-desarrollo-web' => 'Qué es el desarrollo web',
            ],
            'secciones' => [
                [
                    'id' => 'decidir',
                    'titulo' => '¿*Software a medida* o una herramienta del mercado?',
                    'texto' => [
                        'La primera pregunta que te haremos no es qué lenguaje prefieres, sino si de verdad necesitas programar algo. Hay programas de gestión, facturación o reservas que cubren muy bien a la mayoría de las empresas, y pagar una suscripción suele salir más a cuenta que mantener un sistema propio. Si eso es lo que te conviene, te lo diremos.',
                        'El desarrollo de software a medida empieza a compensar en otras situaciones: cuando tu equipo copia datos de un programa a otro cada día, cuando el proceso que te diferencia de la competencia no encaja en ninguna aplicación estándar o cuando pagas licencias por funciones que no usas mientras te faltan las que sí necesitas.',
                        'Entre los dos extremos hay un término medio que a menudo es la mejor respuesta. Se mantiene la herramienta comercial para lo que hace bien y se construye alrededor una pieza pequeña de software personalizado que cubre el hueco, por ejemplo un portal para tus clientes o un conector con tu almacén.',
                    ],
                    'lista' => [
                        'Herramienta del mercado si tu proceso es el habitual del sector.',
                        'Desarrollo propio si el proceso es tu ventaja o cambia con frecuencia.',
                        'Solución mixta si solo falla una parte concreta del flujo de trabajo.',
                    ],
                ],
                [
                    'id' => 'erp-crm',
                    'titulo' => 'ERP y CRM a medida',
                    'texto' => [
                        'Un ERP a medida reúne en un solo sitio pedidos, inventario, compras, producción o servicios técnicos, con las pantallas y los permisos que pide tu organización y no los que trae de serie un producto pensado para miles de empresas. Se diseña a partir de cómo trabajáis hoy y se mejora por fases, sin obligar a todo el mundo a cambiar de golpe.',
                        'Un CRM a medida tiene sentido cuando el ciclo comercial es particular: presupuestos con muchas variantes, oportunidades que pasan por varios departamentos o seguimiento de contratos y renovaciones. El objetivo es que el equipo de ventas apunte menos y sepa más, con avisos en el momento en que hay que actuar.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Gestión de pedidos', 'd' => 'Estados claros desde que entra la solicitud hasta que se factura, con historial de cada cambio y su autor.'],
                        ['t' => 'Inventario y compras', 'd' => 'Existencias por almacén, alertas de reposición y propuestas de compra basadas en el consumo real.'],
                        ['t' => 'Seguimiento comercial', 'd' => 'Oportunidades, presupuestos y tareas del equipo de ventas en una vista que entiende también dirección.'],
                    ],
                ],
                [
                    'id' => 'internas',
                    'titulo' => 'Herramientas internas e integraciones',
                    'texto' => [
                        'No todo proyecto es un sistema completo. Muchas veces el mayor ahorro de tiempo viene de algo modesto: un panel que reúne los datos de varias fuentes, un formulario que sustituye a una cadena de correos o una pantalla para que el personal de almacén registre salidas desde una tableta.',
                        'Las integraciones merecen un apartado propio. Unimos tu tienda online, tu programa de facturación, tu CRM o tus hojas de cálculo mediante sus API, para que la información viaje sola y no dependa de que alguien la pase a mano. Cuando el flujo es sencillo y no hace falta programar, lo resolvemos con automatizaciones en lugar de código.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Automatización de procesos', 'd' => 'Para tareas repetitivas que se resuelven con flujos en n8n o con un chatbot, sin desarrollar una aplicación.', 'ir' => 'automatizacion-de-procesos', 'enlace' => 'Ver automatización'],
                        ['t' => 'Desarrollo de apps', 'd' => 'Si tu equipo o tus clientes necesitan usar el sistema desde el teléfono, añadimos una app conectada al mismo servidor.', 'ir' => 'desarrollo-de-apps', 'enlace' => 'Ver desarrollo de apps'],
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Cómo trabajamos: descubrimiento, prototipo y entregas',
                    'texto' => ['El equipo está en México y no tenemos oficina en España, así que todo el proceso se apoya en videollamadas y en documentación compartida.'],
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Descubrimiento', 'd' => 'Entrevistamos a quienes usarán el sistema y dibujamos el proceso tal como ocurre, con sus excepciones.'],
                        ['t' => 'Prototipo', 'd' => 'Pantallas navegables que tu equipo prueba antes de escribir código, para corregir ideas cuando aún es barato.'],
                        ['t' => 'Entregas por fases', 'd' => 'Cada entrega añade funciones utilizables y se revisa contigo; el orden lo marca lo que más tiempo os ahorra.'],
                        ['t' => 'Puesta en marcha', 'd' => 'Migramos los datos que hagan falta, formamos al personal y acompañamos las primeras jornadas de uso real.'],
                    ],
                ],
                [
                    'id' => 'propiedad',
                    'titulo' => 'Código, propiedad y mantenimiento',
                    'texto' => [
                        'Trabajamos principalmente con Laravel, un entorno muy extendido que encuentra programadores en cualquier país. El código se guarda en un repositorio a nombre de tu empresa desde el primer día, con documentación técnica y un manual de uso para que otro equipo pueda continuar si algún día lo prefieres.',
                        'Después del lanzamiento, el software necesita cuidados: actualizaciones de seguridad, copias de respaldo, pequeños cambios que surgen con el uso y vigilancia del servidor. Acordamos por escrito qué cubre el mantenimiento y cómo se piden las mejoras nuevas, para que no haya sorpresas.',
                    ],
                    'lista' => [
                        'Repositorio, servidor y dominio a nombre de tu empresa.',
                        'Documentación técnica y manual para las personas usuarias.',
                        'Pruebas automáticas en las partes críticas del sistema.',
                        'Datos alojados según los requisitos de protección de datos que fije tu asesoría.',
                    ],
                ],
                [
                    'id' => 'alertas',
                    'titulo' => 'Señales de que un proyecto va *mal* encaminado',
                    'errores' => [
                        'Empezar a programar sin haber hablado con quien usará el sistema.',
                        'Querer replicar de golpe todas las funciones de un ERP comercial.',
                        'Aceptar un desarrollo cuyo código no podrás llevarte.',
                        'No prever quién mantendrá el sistema cuando esté en uso.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué es el software a medida?', 'r' => 'Es un programa diseñado y desarrollado para los procesos concretos de una empresa, en lugar de adaptarse a una aplicación genérica pensada para muchas.'],
                ['p' => '¿Cuándo conviene un ERP a medida?', 'r' => 'Cuando tu forma de gestionar pedidos, producción o inventario no encaja en los programas comerciales o te obliga a llevar hojas de cálculo paralelas.'],
                ['p' => '¿El código es de mi empresa?', 'r' => 'Sí. El repositorio está a tu nombre desde el inicio y se entrega con documentación para que cualquier equipo técnico pueda trabajar sobre él.'],
                ['p' => '¿Podéis conectar el software con lo que ya usamos?', 'r' => 'Normalmente sí, si esas herramientas ofrecen una API o una forma de exportar datos. Lo comprobamos en la fase de descubrimiento antes de comprometer nada.'],
                ['p' => '¿Cómo se calcula el presupuesto?', 'r' => 'A partir del alcance definido tras el descubrimiento. Preferimos dividir el proyecto en fases con un presupuesto para cada una.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué tarea te gustaría dejar de hacer a mano?',
                'texto' => 'Cuéntanos qué proceso os da más trabajo y qué herramientas usáis hoy. Te diremos si lo resolveríamos con software a medida o con algo más sencillo.',
            ],
        ];
    }
}
