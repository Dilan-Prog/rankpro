<?php

namespace App\Support\Chile;

/**
 * Página /es-cl/desarrollo-de-software-a-medida (español de Chile). La registra App\Support\PaisChile::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: «desarrollo de software a medida» tiene en Chile
 * buen volumen y dificultad baja (Semrush, 29/11/2026), así que va en el h1,
 * la intro y un h2. «Empresa de desarrollo de software», «software a medida» y
 * «desarrollo de sistemas» se reparten entre secciones. Se explica cuándo NO
 * conviene y se enlaza automatización para el caso en que basta con conectar
 * herramientas. La facturación electrónica se nombra siempre a través del
 * proveedor del cliente y con la condición de que tenga API.
 */
class SoftwareMedida
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'desarrollo-de-software-a-medida',
            'equivale' => '/servicios/desarrollo-de-software-a-medida',
            'nombre' => 'Software a medida',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'panel',
            'servicio' => 'Desarrollo de software a medida',
            'meta_title' => 'Desarrollo de Software a Medida en Chile | RankPro',
            'meta_description' => 'Desarrollo de software a medida para empresas en Chile: sistemas internos, integraciones y portales de clientes. Trabajo remoto por etapas.',
            'h1' => 'Desarrollo de *software a medida* en Chile',
            'intro' => 'Hacemos desarrollo de software a medida para empresas chilenas que ya no logran ordenar su operación con planillas, correos y sistemas genéricos. Construimos sistemas internos, integraciones y portales para clientes desde México, en remoto y por etapas, con el código a nombre de tu empresa.',
            'cta' => 'Cuéntanos tu proyecto',
            'mensaje' => 'Hola RankPro, les escribo desde Chile y quiero conversar sobre un desarrollo de software a medida para mi empresa.',
            'guias' => [
                'desarrollo-de-aplicaciones-web' => 'Aplicaciones web: en qué casos convienen',
                'cuanto-cuesta-un-software-a-medida' => 'De qué depende el valor de un software a medida',
                'que-es-la-automatizacion-de-procesos' => 'Automatizar antes de programar: cuándo basta',
            ],
            'secciones' => [
                [
                    'id' => 'cuando',
                    'titulo' => '¿Cuándo conviene *software a medida*?',
                    'texto' => [
                        'El software a medida tiene sentido cuando tu forma de trabajar es parte de lo que te diferencia y ningún producto del mercado la refleja sin parches. Suele notarse en detalles cotidianos: el equipo mantiene una planilla paralela porque el sistema no calza con el proceso real, la información de un cliente está repartida en varios lugares o cada fin de mes alguien pasa una tarde completa cuadrando datos.',
                        'También hay casos en que no conviene. Si una herramienta conocida ya resuelve la mayor parte de lo que necesitas, adaptarla o conectarla suele ser más sensato que construir desde cero. En la primera conversación te decimos con franqueza cuál de los dos caminos vemos más razonable y por qué.',
                    ],
                    'lista' => [
                        'Procesos con reglas propias que los sistemas estándar no aceptan.',
                        'Datos duplicados entre ventas, bodega, finanzas y atención al cliente.',
                        'Clientes o proveedores que piden información que hoy se envía a mano.',
                        'Licencias que se pagan por funciones que nadie usa mientras falta lo esencial.',
                    ],
                ],
                [
                    'id' => 'desarrollos',
                    'titulo' => 'Qué *desarrollamos*',
                    'tarjetas' => [
                        ['t' => 'Sistemas internos', 'd' => 'Herramientas para administrar pedidos, bodega, órdenes de trabajo o despachos, con perfiles distintos para cada área y un historial de cada cambio.'],
                        ['t' => 'Portales de clientes', 'd' => 'Un espacio privado donde tus clientes revisan el estado de sus solicitudes, descargan documentos y hacen nuevos pedidos sin escribirle al ejecutivo.'],
                        ['t' => 'Integraciones', 'd' => 'Conexiones entre tu ERP, el CRM, la tienda, el proveedor de facturación electrónica o los bancos, para que cada dato se ingrese una sola vez.'],
                        ['t' => 'Paneles de gestión', 'd' => 'Indicadores de ventas, operación y cobranza reunidos en una vista que la gerencia puede consultar desde el computador o el celular.'],
                        ['t' => 'Cotizadores a la medida', 'd' => 'Herramientas que calculan una propuesta según las reglas de tu negocio y la dejan lista para revisar, en vez de partir cada vez desde una plantilla.'],
                        ['t' => 'Modernización de sistemas antiguos', 'd' => 'Reemplazo gradual de programas heredados que ya nadie se atreve a tocar, migrando los datos sin detener la operación.'],
                    ],
                ],
                [
                    'id' => 'integraciones',
                    'titulo' => 'Desarrollo de sistemas que *conversan* con lo que ya usas',
                    'texto' => [
                        'Pocas empresas parten de cero. Lo habitual es que ya existan un software contable, un proveedor de boletas y facturas electrónicas, una tienda o un CRM, y que el problema sea que no se hablan entre sí. Por eso cada proyecto parte con un inventario de las herramientas actuales y de lo que cada una permite conectar.',
                        'Cuando una plataforma ofrece API, la usamos. Cuando no la tiene, buscamos alternativas como exportaciones programadas o archivos compartidos, y te explicamos sus límites antes de comprometer nada.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Si basta con conectar herramientas', 'd' => 'Cuando tus sistemas funcionan bien y solo falta que compartan datos, un flujo en n8n suele ser suficiente y más simple de mantener.', 'ir' => 'automatizacion-de-procesos', 'enlace' => 'Ver automatización de procesos'],
                        ['t' => 'Si el proceso pide un sistema propio', 'd' => 'Cuando las reglas, los permisos o el volumen superan lo que aguanta una automatización, conviene una aplicación con su propia base de datos.'],
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Cómo *trabajamos*',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Descubrimiento', 'd' => 'Conversamos con las personas que operan el proceso todos los días, revisamos documentos y planillas actuales y dejamos por escrito el problema que se va a resolver.'],
                        ['t' => 'Primera versión útil', 'd' => 'Elegimos la parte que entrega más valor y la construimos primero, para que tu equipo la use pronto y sus comentarios orienten lo que sigue.'],
                        ['t' => 'Entregas por etapas', 'd' => 'Cada etapa termina con algo que puedes probar en un ambiente de pruebas. Ajustamos prioridades contigo antes de pasar a la siguiente.'],
                        ['t' => 'Puesta en marcha y soporte', 'd' => 'Migramos los datos, capacitamos a los usuarios y acordamos cómo se atenderán las mejoras y los incidentes una vez que el sistema está en uso.'],
                    ],
                ],
                [
                    'id' => 'entrega',
                    'titulo' => 'Lo que queda en tus manos con el *desarrollo de software a medida*',
                    'texto' => [
                        'Un sistema propio solo vale si tu empresa lo controla. Por eso el código vive en un repositorio a nombre de tu empresa, los servidores o servicios en la nube se contratan con tus cuentas y cada decisión técnica importante queda explicada en la documentación.',
                    ],
                    'lista' => [
                        'Código fuente en tu repositorio desde el primer día de trabajo.',
                        'Manual de uso para los equipos y guía técnica para futuros desarrolladores.',
                        'Copias de respaldo y control de accesos por perfil.',
                        'Pruebas automáticas en las partes críticas del sistema.',
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Una empresa de desarrollo de software en *México* para clientes de Chile',
                    'texto' => [
                        'No tenemos oficina en Chile y no lo escondemos. Nuestro equipo coordina cada proyecto a distancia: reuniones por videollamada en el horario que compartimos con Santiago, un tablero donde ves en qué está cada tarea y versiones de prueba que puedes abrir cuando quieras.',
                        'Trabajar en remoto obliga a escribir bien los acuerdos, y eso juega a tu favor. Las decisiones, los cambios de alcance y las dudas pendientes quedan registrados, de modo que cualquier persona de tu empresa puede ponerse al día sin depender de una conversación que nadie anotó.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Errores que encarecen un *software a medida*',
                    'errores' => [
                        'Pedir todas las funciones de una vez en lugar de partir por lo más urgente.',
                        'Diseñar el sistema sin escuchar a quienes lo van a usar.',
                        'Aceptar un desarrollo sin documentación ni acceso al código.',
                        'Dejar la migración de datos para el final del proyecto.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué diferencia hay entre software a medida y un sistema comercial?', 'r' => 'Un sistema comercial está pensado para muchas empresas a la vez y te pide adaptarte a su forma de trabajar. El software a medida se construye alrededor de tus procesos y crece según lo que tu negocio necesite.'],
                ['p' => '¿El código queda a nombre de mi empresa?', 'r' => 'Sí. El repositorio, los servidores y las cuentas de servicios se crean a nombre de tu empresa, y te entregamos la documentación para que otro equipo pueda continuar si algún día lo necesitas.'],
                ['p' => '¿Pueden integrar el sistema con mi facturación electrónica?', 'r' => 'En general sí, a través del proveedor de facturación que ya usas, siempre que ofrezca una API o algún método de intercambio de datos. Lo verificamos antes de cotizar.'],
                ['p' => '¿Cómo cotizan un desarrollo de software a medida?', 'r' => 'Según el alcance de la primera etapa, la cantidad de integraciones y los tipos de usuario. Después de una conversación de descubrimiento te enviamos una cotización por etapas, sin paquetes cerrados.'],
                ['p' => '¿Qué pasa después de la puesta en marcha?', 'r' => 'Acordamos un esquema de soporte para corregir incidentes y sumar mejoras. También puedes hacerte cargo con tu propio equipo, porque todo queda documentado.'],
                ['p' => '¿Trabajar a distancia con un equipo de México complica el proyecto?', 'r' => 'No debería. Compartimos buena parte de la jornada con Chile, las reuniones se agendan en esa franja y cada avance se puede revisar en un ambiente de pruebas.'],
            ],
            'cierre' => [
                'titulo' => 'Cuéntanos qué proceso quieres ordenar',
                'texto' => 'Describe cómo trabaja hoy tu equipo y dónde se traba. Con eso te proponemos una primera etapa concreta y te decimos si el software a medida es el camino correcto.',
            ],
        ];
    }
}
