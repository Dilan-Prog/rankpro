<?php

namespace App\Support\Colombia;

/**
 * Página /es-co/software-a-medida (español de Colombia). La registra App\Support\PaisColombia::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisEspana.
 *
 * Por qué este enfoque (plan de contenido 29/11/2026): «software a medida» es la
 * keyword principal (140/mes, KD 16) y «desarrollo de software a medida» la
 * acompaña con KD 7. «Desarrollo de software» tiene más volumen (2,900) pero
 * mezcla empleo y estudios, así que solo aparece como secundaria. La página
 * insiste en cuándo NO conviene programar desde cero, porque es la duda real de
 * quien compara contra un software comercial, y enlaza a automatización y apps.
 */
class Software
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'software-a-medida',
            'equivale' => '/servicios/desarrollo-de-software-a-medida',
            'nombre' => 'Software a medida',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'app',
            'servicio' => 'Desarrollo de software a medida',
            'meta_title' => 'Desarrollo de Software a Medida en Colombia | RankPro',
            'meta_description' => 'Software a medida para empresas en Colombia: sistemas internos, integraciones y portales. Trabajo en remoto por etapas. Cuéntanos tu proyecto.',
            'h1' => 'Desarrollo de *software a medida* en Colombia',
            'intro' => 'Construimos software a medida para empresas colombianas que ya no caben en hojas de cálculo ni en programas genéricos: sistemas internos, portales para clientes e integraciones entre las herramientas que usas. El equipo de desarrollo está en México y trabaja contigo en remoto, por etapas que puedes revisar y aprobar.',
            'cta' => 'Contar mi proyecto',
            'mensaje' => 'Hola RankPro, les escribo desde Colombia y quiero contarles un proyecto de software a medida.',
            'guias' => [
                // Slugs de la página mexicana de software; el controlador descarta
                // los que no existan.
                'desarrollo-de-aplicaciones-web' => 'Aplicaciones web: qué son y en qué casos sirven',
                'cuanto-cuesta-un-software-a-medida' => 'Qué mueve el valor de un software a medida',
                'que-es-la-automatizacion-de-procesos' => 'Automatización de procesos, explicada sin tecnicismos',
            ],
            'secciones' => [
                [
                    'id' => 'cuando-conviene',
                    'titulo' => '¿Cuándo conviene *software a medida*?',
                    'texto' => [
                        'Programar desde cero no siempre es la mejor decisión, y lo decimos aunque sea nuestro oficio. Si un programa comercial resuelve casi todo lo que necesitas, normalmente sale mejor adaptarlo o conectarlo que reemplazarlo. El desarrollo de software a medida se justifica en otros casos.',
                        'Cuando tu proceso es justamente lo que te diferencia y ninguna herramienta lo respeta. Cuando tu equipo pasa horas copiando información entre el ERP, el correo y varias hojas de cálculo. Cuando los clientes o distribuidores te piden consultar pedidos, saldos o documentos sin llamar. O cuando pagas licencias por usuario de un sistema del que solo usas una parte mínima.',
                    ],
                    'lista' => [
                        'Tu operación depende de un Excel que solo entiende una persona.',
                        'Tienes dos o más sistemas que no se hablan y alguien los cuadra a mano.',
                        'Necesitas reglas de negocio propias que un software comercial no deja configurar.',
                        'Quieres dar acceso a clientes o aliados sin entregarles el sistema completo.',
                    ],
                ],
                [
                    'id' => 'que-desarrollamos',
                    'titulo' => 'Qué *desarrollamos*',
                    'tarjetas' => [
                        ['t' => 'Sistemas internos', 'd' => 'Paneles para gestionar pedidos, producción, inventario, órdenes de servicio o citas, con permisos según el cargo de cada usuario.'],
                        ['t' => 'Portales para clientes', 'd' => 'Un espacio con usuario y contraseña donde tus clientes consultan el estado de su pedido, descargan facturas o radican solicitudes.'],
                        ['t' => 'Integraciones', 'd' => 'Conexiones por API entre tu software contable, el CRM, la tienda y otras plataformas, para que la información se registre una sola vez.'],
                        ['t' => 'Cotizadores y configuradores', 'd' => 'Herramientas que calculan una propuesta según las opciones que elige el cliente y la dejan lista para que tu asesor la revise.'],
                        ['t' => 'Tableros de gestión', 'd' => 'Indicadores que se alimentan solos desde tus sistemas, en lugar de un informe armado a mano cada fin de mes.'],
                        ['t' => 'Modernización de sistemas viejos', 'd' => 'Cuando una aplicación antigua sigue funcionando pero nadie se atreve a tocarla, la reescribimos por partes sin detener la operación.'],
                    ],
                ],
                [
                    'id' => 'como-trabajamos',
                    'titulo' => 'Cómo trabajamos el *desarrollo*',
                    'texto' => [
                        'Un proyecto de software falla con más frecuencia por un alcance confuso que por un problema técnico. Por eso dividimos el trabajo en etapas cortas y cada una termina con algo que puedes usar y evaluar.',
                    ],
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Descubrimiento', 'd' => 'Entrevistamos a quienes van a usar el sistema, dibujamos el proceso actual y anotamos qué duele más. De ahí sale un documento de alcance que apruebas.'],
                        ['t' => 'Primera versión útil', 'd' => 'Construimos solo lo indispensable para que una parte del proceso funcione, y tu equipo lo prueba con datos reales.'],
                        ['t' => 'Iteraciones', 'd' => 'Sumamos funciones por bloques, en el orden que acordamos según lo que más tiempo o errores te ahorra.'],
                        ['t' => 'Entrega y soporte', 'd' => 'Documentamos, capacitamos a los usuarios y definimos contigo cómo se atienden los ajustes y las mejoras posteriores.'],
                    ],
                ],
                [
                    'id' => 'tecnologia',
                    'titulo' => 'Tecnología y propiedad del *código*',
                    'texto' => [
                        'Trabajamos principalmente con Laravel y bases de datos relacionales, una combinación madura, con mucha documentación y fácil de mantener por otros programadores. Si tu empresa ya tiene un estándar técnico, lo revisamos antes de proponer otra cosa.',
                        'El repositorio se crea a nombre de tu empresa desde el primer día y ahí queda todo el historial de cambios. Si algún día decides seguir con otro proveedor o con un equipo propio, pueden retomar el proyecto sin depender de nosotros.',
                    ],
                ],
                [
                    'id' => 'relacionados',
                    'titulo' => 'Software, automatización y apps: cómo se *complementan*',
                    'texto' => [
                        'A veces lo que parece un proyecto de software se resuelve mejor con otra herramienta. Te ayudamos a elegir el camino más corto.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Automatización con n8n', 'd' => 'Si el problema es mover datos entre aplicaciones que ya funcionan, un flujo automatizado suele bastar y es más rápido de poner en marcha.', 'ir' => 'automatizacion-de-procesos', 'enlace' => 'Explorar la automatización de procesos'],
                        ['t' => 'Aplicaciones para celular', 'd' => 'Cuando tus clientes o tu equipo de campo necesitan la herramienta en el bolsillo, el sistema puede tener también su app.', 'ir' => 'desarrollo-de-aplicaciones', 'enlace' => 'Conocer el desarrollo de apps'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Un proyecto en remoto, con todo por *escrito*',
                    'texto' => [
                        'No tenemos sede en Colombia: el equipo trabaja desde México. Para el desarrollo de software esto no estorba, porque el avance se ve en un entorno de pruebas al que entras desde el navegador, y la diferencia horaria con Bogotá es pequeña.',
                        'Cada etapa tiene un responsable, una lista de tareas visible y una reunión de revisión por videollamada. Las decisiones quedan anotadas para que nadie dependa de la memoria de una llamada.',
                    ],
                ],
                [
                    'id' => 'tu-parte',
                    'titulo' => 'Lo que necesitamos de tu *equipo*',
                    'texto' => [
                        'Un sistema hecho a la medida solo queda bien si la gente que lo va a usar participa desde el comienzo. No hace falta que dediquen todo su tiempo, pero sí que estén disponibles en los momentos clave.',
                    ],
                    'lista' => [
                        'Una persona responsable del proyecto que pueda tomar decisiones sobre el alcance.',
                        'Usuarios dispuestos a contarnos cómo trabajan hoy, con sus atajos y sus problemas.',
                        'Ejemplos reales: formatos, reportes, hojas de cálculo y documentos que hoy circulan.',
                        'Accesos o contactos técnicos de los sistemas con los que habrá que integrarse.',
                        'Tiempo reservado para probar cada versión y darnos comentarios concretos.',
                    ],
                ],
                [
                    'id' => 'mantenimiento',
                    'titulo' => 'Después de la entrega',
                    'texto' => [
                        'Un software empresarial nunca está terminado del todo: cambian las normas, aparecen nuevos tipos de cliente y el equipo descubre mejoras cuando ya lo usa a diario. Por eso, antes de entregar, acordamos contigo cómo se reportan los errores, cómo se priorizan los ajustes y quién se encarga de las actualizaciones de seguridad del servidor y de las librerías.',
                        'Puedes quedarte con nosotros para ese soporte o pasarlo a tu propio equipo. En los dos casos dejamos un manual técnico y otro para usuarios, de modo que la operación no dependa de una sola persona.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Señales de un proyecto que va a *salir mal*',
                    'errores' => [
                        'Empezar a programar sin haber hablado con quienes usarán el sistema.',
                        'Pedir todas las funciones en la primera entrega.',
                        'Aceptar que el código quede en una cuenta del proveedor.',
                        'No reservar tiempo de tu equipo para probar cada versión.',
                        'Elegir la tecnología por moda y no por quién la va a mantener.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué es exactamente un software a medida?', 'r' => 'Es un programa diseñado para la forma en que trabaja tu empresa, en vez de adaptar tu operación a un producto genérico. Se construye según tus procesos, tus usuarios y los sistemas que ya tienes.'],
                ['p' => '¿Es mejor que comprar un software comercial?', 'r' => 'No siempre. Si una herramienta existente cubre casi todo, conviene usarla y desarrollar solo lo que falte. Comparamos las dos opciones contigo antes de recomendar una.'],
                ['p' => '¿De quién es el código cuando termina el proyecto?', 'r' => 'De tu empresa. El repositorio está a tu nombre desde el inicio y recibes la documentación necesaria para que otro equipo pueda continuarlo.'],
                ['p' => '¿Pueden conectar el sistema con el software contable que ya usamos?', 'r' => 'Si ese programa ofrece API, exportación de archivos o acceso a su base de datos, normalmente sí. Lo verificamos en el descubrimiento, antes de comprometer el alcance.'],
                ['p' => '¿Cómo definen el valor del proyecto?', 'r' => 'Según el alcance que acordamos en el descubrimiento: número de módulos, integraciones, tipos de usuario y soporte posterior. Por eso no damos una cifra sin conocer el caso.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué proceso de tu empresa necesita su propio sistema?',
                'texto' => 'Descríbenos cómo lo manejan hoy y dónde se atasca. Te diremos si conviene desarrollarlo, adaptar algo que ya existe o automatizar solo una parte.',
            ],
        ];
    }
}
