<?php

namespace App\Support\Argentina;

/**
 * Página /es-ar/desarrollo-de-software-a-medida (español de Argentina). La registra App\Support\PaisArgentina::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: «desarrollo de software a medida» tiene poca
 * competencia en Argentina (KD 5, Semrush 29/11/2026) y la duda real de quien
 * busca es si le conviene un sistema propio o adaptar uno enlatado, así que la
 * página arranca por ahí antes de contar qué hacemos. Se usan «sistema de
 * gestión», «planilla» y «relevamiento», que es como se dice allí, y se cubren
 * «software a medida», «empresa de desarrollo de software» y «desarrollo de
 * sistemas». Enlaza a la automatización con n8n para los casos en que alcanza
 * con conectar lo que ya existe. Voseo en todo («contanos», «querés»).
 */
class Software
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'desarrollo-de-software-a-medida',
            'equivale' => '/servicios/desarrollo-de-software-a-medida',
            'nombre' => 'Software a medida',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'app',
            'servicio' => 'Desarrollo de software a medida',
            'meta_title' => 'Desarrollo de Software a Medida en Argentina | RankPro',
            'meta_description' => 'Desarrollo de software a medida para empresas argentinas: sistemas de gestión, integraciones y portales. Trabajo remoto por etapas. Contanos tu idea.',
            'h1' => 'Desarrollo de *software a medida* en Argentina',
            'intro' => 'Hacemos desarrollo de software a medida para empresas argentinas que ya no entran en una planilla ni en un sistema enlatado: sistemas de gestión, portales para clientes, calculadoras de presupuesto internas e integraciones entre herramientas. Somos una empresa de desarrollo de software con el equipo en México y trabajamos en remoto, por etapas que aprobás una por una.',
            'cta' => 'Contanos tu proyecto',
            'mensaje' => 'Hola RankPro, les escribo desde Argentina. Tengo un proyecto de software a medida y me gustaría contarles la idea.',
            'guias' => [
                'desarrollo-de-aplicaciones-web' => 'Aplicaciones web: cuándo convienen',
                'cuanto-cuesta-un-software-a-medida' => 'Qué define el costo de un software a medida',
                'que-es-la-automatizacion-de-procesos' => 'Automatizar procesos: conceptos básicos',
            ],
            'secciones' => [
                [
                    'id' => 'cuando-conviene',
                    'titulo' => '¿Cuándo conviene un *desarrollo a medida*?',
                    'texto' => [
                        'Un software a medida no siempre es la respuesta. Si tu forma de trabajar se parece a la de cualquier otra empresa del rubro, un sistema de mercado bien configurado suele andar bien y te ahorra el desarrollo. El problema aparece cuando el negocio tiene reglas propias y el equipo termina acomodándose a la herramienta en lugar de al revés.',
                        'Estas son las situaciones en las que, por lo general, sí vale la pena encarar un desarrollo de sistemas propio:',
                    ],
                    'lista' => [
                        'El trabajo diario depende de tres o cuatro planillas que se cruzan a mano y que solo una persona entiende.',
                        'Pagás licencias de un sistema enlatado del que usás una parte mínima, y lo que te falta no se puede agregar.',
                        'Tus clientes o tus vendedores te piden ver el estado de un pedido sin tener que llamar por teléfono.',
                        'Tenés listas de precios, comisiones o circuitos de aprobación que ningún programa resuelve tal como funcionan en tu empresa.',
                        'Los datos están repartidos entre la facturación, el depósito, el CRM y el correo, y armar un informe lleva una tarde entera.',
                    ],
                ],
                [
                    'id' => 'medida-o-enlatado',
                    'titulo' => 'Software a medida o sistema enlatado: *qué resignás* con cada uno',
                    'tarjetas' => [
                        ['t' => 'Sistema enlatado', 'd' => 'Arranca rápido y lo mantiene el fabricante. A cambio, te adaptás a su lógica, dependés de sus actualizaciones y cada usuario extra suele sumar costo.'],
                        ['t' => 'Software a medida', 'd' => 'Hace exactamente lo que tu proceso pide y el código es de tu empresa. Exige más tiempo de definición al principio y un plan para mantenerlo.'],
                        ['t' => 'Esquema combinado', 'd' => 'Seguís usando tu sistema de facturación o tu CRM y desarrollamos solo la pieza que falta, conectada por API. Muchas veces es el camino más sensato.'],
                    ],
                ],
                [
                    'id' => 'que-desarrollamos',
                    'titulo' => 'Qué *desarrollamos*',
                    'texto' => [
                        'Cada proyecto es distinto, pero la mayoría de los pedidos que recibimos de empresas argentinas cae en alguna de estas familias:',
                    ],
                    'tarjetas' => [
                        ['t' => 'Sistemas de gestión internos', 'd' => 'Pedidos, stock, órdenes de trabajo, turnos o seguimiento de obras, con permisos por rol y un historial de quién cambió qué.'],
                        ['t' => 'Portales para clientes', 'd' => 'Un área privada donde tus clientes consultan pedidos, descargan comprobantes o cargan documentación sin escribirte cada vez.'],
                        ['t' => 'Integraciones entre sistemas', 'd' => 'Conectamos tu sistema de facturación, la tienda, el CRM y las planillas para que la información se cargue una sola vez.'],
                        ['t' => 'Presupuestadores y configuradores', 'd' => 'Herramientas que arman una propuesta según medidas, materiales o variantes, para que el equipo comercial no calcule a mano.'],
                        ['t' => 'Tableros de control', 'd' => 'Indicadores de ventas, producción o cobranzas que se actualizan solos y se leen desde la computadora o el celular.'],
                        ['t' => 'Aplicaciones web progresivas', 'd' => 'Herramientas para el personal de calle o de depósito que funcionan desde el navegador del teléfono, sin pasar por las tiendas de aplicaciones.'],
                    ],
                ],
                [
                    'id' => 'como-trabajamos',
                    'titulo' => 'Cómo *trabajamos*',
                    'texto' => [
                        'Un desarrollo de software a medida sale bien cuando se define con cuidado y se entrega en partes chicas que se pueden probar. Por eso dividimos el proyecto en etapas, y cada una termina con algo que tu equipo usa de verdad.',
                    ],
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Relevamiento', 'd' => 'Entrevistamos a quienes van a usar el sistema, revisamos las planillas actuales y escribimos el circuito tal como sucede hoy.'],
                        ['t' => 'Alcance y prototipo', 'd' => 'Proponemos qué entra en la primera versión y mostramos pantallas navegables para que las valides antes de programar.'],
                        ['t' => 'Desarrollo por entregas', 'd' => 'Programamos en ciclos cortos y en cada cierre te dejamos una versión de prueba para revisar con datos reales.'],
                        ['t' => 'Puesta en producción y soporte', 'd' => 'Migramos la información, capacitamos al equipo y seguimos cerca para corregir y sumar mejoras.'],
                    ],
                ],
                [
                    'id' => 'tecnologia',
                    'titulo' => 'Tecnología pensada para *durar*',
                    'texto' => [
                        'Elegimos herramientas conocidas y con comunidad grande, como Laravel, PHP, MySQL o PostgreSQL y JavaScript moderno, para que cualquier programador pueda seguir el proyecto en el futuro. Nada de lenguajes exóticos que te aten a un solo proveedor.',
                        'El código vive en un repositorio a nombre de tu empresa, con documentación de cómo se instala y cómo se despliega. Los servidores también quedan a tu nombre: si un día querés cambiar de equipo de desarrollo, te llevás todo sin pedir permiso.',
                    ],
                ],
                [
                    'id' => 'antes-de-programar',
                    'titulo' => '¿Alcanza con *automatizar*?',
                    'texto' => [
                        'A veces el sistema que tenés funciona y lo que molesta es copiar datos de un lado a otro. En ese caso no hace falta escribir un software nuevo: con flujos automáticos que conectan tus herramientas se resuelve antes y con menos inversión. Te lo decimos en el primer intercambio si vemos que es tu caso.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Automatización de procesos', 'd' => 'Flujos con n8n y chatbots de WhatsApp que mueven los datos entre los sistemas que ya usás.', 'ir' => 'automatizacion-de-procesos', 'enlace' => 'Ver automatización de procesos'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Desarrollo de software a medida con un equipo en *México*',
                    'texto' => [
                        'No tenemos oficina en Argentina. El relevamiento lo hacemos por videollamada, con acceso compartido a las planillas y a los sistemas que hoy usás, y cada decisión queda anotada en un documento que consultan las dos partes.',
                        'Buenos Aires está tres horas adelante del centro de México, así que las demostraciones de cada entrega las agendamos en nuestra mañana, que para vos es el mediodía. Los avances se pueden seguir en un tablero de tareas sin esperar a la próxima reunión.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Errores que encarecen un *software a medida*',
                    'errores' => [
                        'Querer resolver todo en la primera versión y no llegar nunca a usarla.',
                        'Definir el sistema sin consultar a quienes lo van a usar todos los días.',
                        'Aceptar un desarrollo cuyo código queda en manos del proveedor.',
                        'No prever quién lo mantiene una vez que está funcionando.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué es el desarrollo de software a medida?', 'r' => 'Es construir un sistema pensado para los procesos de una empresa en particular, en lugar de adaptar el negocio a un programa genérico. El código y los datos quedan a nombre de la empresa.'],
                ['p' => '¿Cuánto cuesta un software a medida?', 'r' => 'Depende de cuántos módulos, usuarios e integraciones lleve. Después del relevamiento te pasamos un presupuesto por etapas, para que sepas qué incluye cada una antes de aprobarla.'],
                ['p' => '¿El código queda a nombre de mi empresa?', 'r' => 'Sí. El repositorio, los servidores y la documentación son de tu empresa desde el primer día. Podés seguir con nosotros o pasarle el proyecto a otro equipo.'],
                ['p' => '¿Se puede conectar con el sistema de facturación que ya uso?', 'r' => 'En la mayoría de los casos sí, siempre que el sistema tenga una API o permita exportar datos. Lo revisamos durante el relevamiento y te avisamos si hay algún límite.'],
                ['p' => '¿Cómo se trabaja un desarrollo desde México?', 'r' => 'Con videollamadas para relevar y mostrar avances, un tablero compartido con las tareas y versiones de prueba que revisás desde tu computadora cuando te queda cómodo.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué parte de tu empresa sigue funcionando a fuerza de planillas?',
                'texto' => 'Contanos cómo se hace hoy ese trabajo y qué te gustaría que resolviera un sistema propio. Te respondemos con una primera idea de alcance y por qué etapa empezaríamos.',
            ],
        ];
    }
}
