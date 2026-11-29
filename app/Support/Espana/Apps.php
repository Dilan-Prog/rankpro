<?php

namespace App\Support\Espana;

/**
 * Página /es-es/desarrollo-de-apps (español de España). La registra App\Support\PaisEspana::paginas().
 * Misma forma y mismas reglas que las páginas de PaisEspana.
 *
 * En España se busca «desarrollo de apps» y «empresa de desarrollo de apps»;
 * «desarrollo de aplicaciones móviles» es la forma mexicana y apenas tiene
 * búsquedas allí, por eso no manda en el título. «Cuánto cuesta crear una app»
 * se responde explicando de qué depende, sin cifras: no hay precios confirmados.
 */
class Apps
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'desarrollo-de-apps',
            'equivale' => '/servicios/desarrollo-de-aplicaciones-moviles',
            'nombre' => 'Desarrollo de apps',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'app',
            'servicio' => 'Desarrollo de apps',
            'meta_title' => 'Desarrollo de Apps para Empresas en España | RankPro',
            'meta_description' => 'Empresa de desarrollo de apps que trabaja en remoto con negocios de España: diseño, programación para iOS y Android, publicación en tiendas y mejora continua.',
            'h1' => '*Desarrollo de apps* para empresas en España',
            'intro' => 'Diseñamos y programamos apps para tus clientes o para tu propio equipo, y seguimos con ellas después de publicarlas. Somos una empresa de desarrollo de apps con el equipo en México que trabaja contigo en remoto.',
            'cta' => 'Pedir presupuesto',
            'mensaje' => 'Hola RankPro, escribo desde España y quiero un presupuesto para una app.',
            'guias' => [
                // Slugs publicados en producción (los de la página mexicana de
                // apps); el controlador descarta los que no existan.
                'como-crear-una-app-para-mi-negocio' => 'Cómo crear una app para tu negocio',
                'cuanto-cuesta-crear-una-app' => 'Qué hace variar el precio de una app',
                'ciclo-de-desarrollo-de-una-app' => 'Fases del desarrollo de una app',
                'desarrollo-de-aplicaciones-web' => 'Desarrollo de aplicaciones web',
            ],
            'secciones' => [
                [
                    'id' => 'antes',
                    'titulo' => 'Primero, comprobar que hace falta una app',
                    'texto' => [
                        'Muchas ideas de app nacen de una buena intuición y de una mala comparación: «la competencia tiene una». Nadie instala algo en el móvil si no piensa volver a abrirlo, y para consultas ocasionales una web rápida sirve igual. Si no necesitas una app, te lo diremos.',
                        'Una app empieza a compensar cuando hay uso repetido, cuando la persona necesita una cuenta propia o cuando se aprovechan funciones del teléfono: la cámara, la ubicación, los avisos o el trabajo sin conexión. La primera conversación trata de quién la usará, cada cuánto y para qué.',
                    ],
                ],
                [
                    'id' => 'tipos',
                    'titulo' => 'Apps para tus clientes o para tu equipo',
                    'tarjetas' => [
                        ['t' => 'Reservas y pedidos', 'd' => 'Citas, encargos o compras repetidas, con el historial del cliente guardado y notificaciones cuando algo cambia.'],
                        ['t' => 'Área de cliente', 'd' => 'Documentos, consumos, incidencias o puntos de fidelidad que el usuario consulta sin llamar ni escribir.'],
                        ['t' => 'Trabajo de campo', 'd' => 'Partes, fotografías, firmas y rutas para técnicos o comerciales que pasan el día fuera de la oficina.'],
                        ['t' => 'Gestión interna', 'd' => 'Inventario, turnos o aprobaciones que hoy viven en hojas de cálculo y mensajes sueltos.'],
                    ],
                ],
                [
                    'id' => 'incluye',
                    'titulo' => 'Qué hacemos como agencia de desarrollo de apps',
                    'tarjetas' => [
                        ['t' => 'Descubrimiento', 'd' => 'Hablamos con quien usará la app y decidimos qué entra en la primera versión.'],
                        ['t' => 'Diseño de pantallas', 'd' => 'Prototipo navegable para probar el recorrido con usuarios reales antes de programar una sola línea.'],
                        ['t' => 'Programación', 'd' => 'Desarrollo para iOS, Android o ambos, con la tecnología que mejor se mantenga en tu caso.'],
                        ['t' => 'Integraciones', 'd' => 'Conexión con tu ERP, tu CRM, una pasarela de pago o el sistema que ya utiliza tu empresa.'],
                        ['t' => 'Publicación', 'd' => 'Fichas, capturas y revisión en App Store y Google Play.'],
                        ['t' => 'Mejora continua', 'd' => 'Medición del uso, corrección de errores y nuevas funciones decididas a partir de lo que hace la gente.'],
                    ],
                ],
                [
                    'id' => 'coste',
                    'titulo' => 'Cuánto cuesta crear una app: de qué *depende*',
                    'texto' => [
                        'Es la pregunta más repetida y la más difícil de contestar sin ver el proyecto. Lo honesto es explicar qué mueve el presupuesto y preparar una propuesta cuando conocemos tu caso.',
                    ],
                    'lista' => [
                        'El número de funciones y lo complejas que son, sobre todo pagos, chat o mapas.',
                        'Si se publica en una plataforma o en las dos.',
                        'Las integraciones con programas que ya funcionan en tu empresa.',
                        'El panel de administración para gestionar contenidos y usuarios.',
                        'El soporte y las actualizaciones que quieras contratar tras el lanzamiento.',
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'De la idea a la tienda de aplicaciones',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Alcance', 'd' => 'Se acuerda por escrito qué hará la primera versión y qué queda para después.'],
                        ['t' => 'Prototipo', 'd' => 'Revisas las pantallas en tu propio móvil y propones cambios cuando todavía son baratos de hacer.'],
                        ['t' => 'Desarrollo y pruebas', 'd' => 'Recibes versiones de prueba mientras avanza el trabajo y los fallos se corrigen antes del público.'],
                        ['t' => 'Lanzamiento y revisión', 'd' => 'Se publica, se observa cómo se usa y se ordena la lista de mejoras siguiente.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Un equipo en México para un proyecto español',
                    'texto' => [
                        'No tenemos oficina en España y no vamos a fingir lo contrario. El desarrollo de apps encaja bien con el trabajo en remoto: nos reunimos por videollamada en una franja acordada y todo lo demás queda por escrito, así la diferencia horaria no frena el proyecto.',
                        'Los textos de la app y de las fichas de las tiendas se escriben en español de España. Un botón o un aviso con palabras de otro país basta para que el usuario sienta que la app no se hizo pensando en él.',
                    ],
                    'lista' => [
                        'El código fuente y la documentación se entregan según lo pactado en la propuesta.',
                        'Las cuentas de App Store y Google Play pertenecen a tu empresa.',
                        'Sabes en todo momento qué se está construyendo y quién se encarga.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Fallos *habituales* al encargar una app',
                    'errores' => [
                        'Querer todas las funciones en la primera versión y no lanzar nunca.',
                        'Diseñar sin enseñar el prototipo a quien usará la app de verdad.',
                        'Publicar con la cuenta de desarrollador del proveedor.',
                        'Olvidar que iOS y Android cambian y la app necesita mantenimiento.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué hace una empresa de desarrollo de apps?', 'r' => 'Convierte una necesidad de negocio en una aplicación que funciona: define el alcance, diseña las pantallas, programa, conecta con otros sistemas, publica en las tiendas y mantiene la app después.'],
                ['p' => '¿Cuánto cuesta crear una app?', 'r' => 'Depende de las funciones, de si se publica en iOS, en Android o en ambas, del diseño, de las integraciones y del soporte posterior. Preparamos el presupuesto cuando entendemos qué debe hacer la app.'],
                ['p' => '¿Hacéis apps para iPhone y para Android?', 'r' => 'Sí. Según el proyecto proponemos una app para cada sistema o una base común para los dos, explicando qué ganas con cada opción.'],
                ['p' => '¿Me conviene una app o una web?', 'r' => 'Si la gente te consulta de forma puntual, una web suele bastar. La app tiene sentido cuando hay uso frecuente, cuentas de usuario o funciones del teléfono como avisos, cámara o ubicación.'],
                ['p' => '¿Podéis continuar una app que empezó otro proveedor?', 'r' => 'Podemos revisarla. Necesitamos acceso al código y a las cuentas de las tiendas; con eso valoramos si compensa seguir sobre lo que hay o rehacer partes.'],
                ['p' => '¿Quién es el dueño de la app al terminar?', 'r' => 'Las cuentas de las tiendas están a nombre de tu empresa desde el principio, y la entrega del código se deja acordada por escrito antes de empezar.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué problema debería resolver tu app?',
                'texto' => 'Cuéntanos quién la usaría y qué haría con ella. Con eso te diremos si conviene una app, una web o una solución más sencilla.',
            ],
        ];
    }
}
