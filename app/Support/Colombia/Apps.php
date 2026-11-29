<?php

namespace App\Support\Colombia;

/**
 * Página /es-co/desarrollo-de-aplicaciones (español de Colombia). La registra App\Support\PaisColombia::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisEspana.
 *
 * En Colombia lo que más se busca es «crear una app» y «hacer una app», por
 * encima de «desarrollo de aplicaciones móviles»; por eso el texto habla de
 * crear la app de tu empresa y el título junta las dos ideas. La palabra
 * «móvil» no sale en el texto visible: allá se dice «celular», y la regla
 * `prohibido` de es-co no distingue el adjetivo del sustantivo. «Cuánto cuesta
 * crear una app» se responde con lo que mueve el valor, sin cifras: no hay
 * precios confirmados para Colombia.
 */
class Apps
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'desarrollo-de-aplicaciones',
            'equivale' => '/servicios/desarrollo-de-aplicaciones-moviles',
            'nombre' => 'Desarrollo de aplicaciones',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'app',
            'servicio' => 'Desarrollo de aplicaciones',
            'meta_title' => 'Desarrollo de Apps: Crear una App en Colombia | RankPro',
            'meta_description' => 'Te ayudamos a crear una app para tu empresa en Colombia: diseño, desarrollo para iOS y Android, publicación en las tiendas y mantenimiento, con equipo remoto.',
            'h1' => 'Crea la *app* de tu empresa con un equipo de *desarrollo* en remoto',
            'intro' => 'Si estás pensando en crear una app para tus clientes o para la gente de tu empresa, la diseñamos, la programamos y la acompañamos cuando ya está en las tiendas. Nuestro equipo está en México y trabaja contigo en remoto, por videollamada y por escrito.',
            'cta' => 'Pedir una cotización',
            'mensaje' => 'Hola RankPro, les escribo desde Colombia. Quiero hacer una app y me gustaría una cotización.',
            'guias' => [
                // Slugs publicados en producción (los de la página mexicana de
                // apps); el controlador descarta los que no existan.
                'como-crear-una-app' => 'Guía para crear una app paso a paso',
                'como-crear-una-app-para-mi-negocio' => 'Cómo hacer una app para tu negocio',
                'cuanto-cuesta-crear-una-app' => 'De qué depende el valor de una app',
                'diseno-de-aplicaciones-moviles' => 'Diseño de pantallas para apps',
                'como-crear-una-app-para-android' => 'Crear una app para Android',
                'ciclo-de-desarrollo-de-una-app' => 'Las etapas del desarrollo de una app',
                'plataformas-para-crear-aplicaciones-moviles' => 'Herramientas y plataformas para hacer apps',
            ],
            'secciones' => [
                [
                    'id' => 'idea',
                    'titulo' => 'Antes de hacer una app, la pregunta *correcta*',
                    'texto' => [
                        'La pregunta no es si tu empresa merece una app, sino si alguien la va a abrir más de una vez. La gente guarda en el celular las aplicaciones que le ahorran tiempo de forma repetida; el resto termina borrada en pocos días. Por eso, antes de cotizar, queremos entender quién la usaría, en qué momento del día y qué tarea le resolvería.',
                        'Hay casos donde una página web bien hecha cumple el mismo papel con menos esfuerzo, y en esos casos te lo decimos sin rodeos. Una app vale la pena cuando el usuario necesita iniciar sesión, cuando vuelve con frecuencia, cuando le sirven las notificaciones o cuando hay que usar la cámara, el GPS o trabajar sin señal.',
                    ],
                ],
                [
                    'id' => 'para-quien',
                    'titulo' => 'Aplicaciones para tus clientes y para tu equipo interno',
                    'tarjetas' => [
                        ['t' => 'Domicilios y pedidos', 'd' => 'Tus clientes piden, pagan y siguen su pedido desde el celular, y repiten la compra con un par de toques.'],
                        ['t' => 'Agenda y citas', 'd' => 'Reservas con recordatorios automáticos para consultorios, talleres, salones o cualquier servicio con horario.'],
                        ['t' => 'Portal para tus clientes', 'd' => 'Estados de cuenta, facturas, garantías o puntos acumulados que la persona revisa sola, sin tener que llamar.'],
                        ['t' => 'Equipos en la calle', 'd' => 'Visitas, fotos de evidencia, firmas y recorridos para vendedores, domiciliarios o técnicos que no están frente a un computador.'],
                        ['t' => 'Procesos internos', 'd' => 'Inventarios, turnos, solicitudes y aprobaciones que hoy se pierden entre chats y archivos de Excel.'],
                    ],
                ],
                [
                    'id' => 'servicio',
                    'titulo' => 'Qué cubre nuestro servicio de desarrollo de apps',
                    'tarjetas' => [
                        ['t' => 'Definición del alcance', 'd' => 'Conversamos con quienes van a usar la aplicación y dejamos claro qué va en la primera versión y qué puede esperar.'],
                        ['t' => 'Diseño de experiencia', 'd' => 'Armamos un prototipo que puedes tocar y revisar en tu celular antes de que se escriba el código.'],
                        ['t' => 'Desarrollo iOS y Android', 'd' => 'Programamos para iPhone, para Android o para ambos, eligiendo la tecnología que sea más fácil de mantener en tu caso.'],
                        ['t' => 'Conexión con tus sistemas', 'd' => 'Integramos la app con tu software contable, tu CRM, tu tienda en línea o la pasarela de pagos que ya manejas.'],
                        ['t' => 'Publicación en tiendas', 'd' => 'Preparamos la ficha, las imágenes y la descripción, y acompañamos la revisión en App Store y Google Play.'],
                        ['t' => 'Soporte y mejoras', 'd' => 'Corregimos fallos, actualizamos la app cuando cambian los sistemas operativos y sumamos funciones según el uso real.'],
                    ],
                ],
                [
                    'id' => 'valor',
                    'titulo' => '¿Cuánto cuesta crear una app? Lo que mueve el *valor*',
                    'texto' => [
                        'No publicamos una tarifa fija porque dos apps con el mismo nombre pueden tener muy poco en común. Lo que sí podemos explicarte es qué hace subir o bajar la cotización, para que llegues a la conversación con las ideas más claras.',
                    ],
                    'lista' => [
                        'Cuántas funciones necesita la primera versión y qué tan complejas son: pagos, mapas, chat o videollamadas pesan más.',
                        'Si la app sale solo para Android, solo para iPhone o para las dos plataformas.',
                        'Las conexiones con el software que tu empresa ya tiene funcionando.',
                        'Si necesitas un panel web para administrar usuarios, contenidos o pedidos.',
                        'El nivel de diseño que buscas y el acompañamiento que quieras después del lanzamiento.',
                    ],
                ],
                [
                    'id' => 'pasos',
                    'titulo' => 'Así trabajamos el desarrollo de tu aplicación',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Entender el negocio', 'd' => 'Escuchamos tu idea, revisamos a quién va dirigida y acordamos por escrito el alcance de la primera entrega.'],
                        ['t' => 'Prototipo navegable', 'd' => 'Ves las pantallas funcionando en tu celular y pides ajustes cuando cambiarlas todavía es sencillo.'],
                        ['t' => 'Programación con versiones de prueba', 'd' => 'Te compartimos avances instalables para que pruebes tú y tu equipo; los errores se corrigen antes de salir al público.'],
                        ['t' => 'Lanzamiento y seguimiento', 'd' => 'Publicamos en las tiendas, medimos cómo se usa y priorizamos contigo la siguiente tanda de mejoras.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Desde México, trabajando contigo en remoto',
                    'texto' => [
                        'Somos una agencia con el equipo en México y no tenemos sede en Colombia. Para un proyecto de software eso no es un obstáculo: las reuniones se hacen por videollamada en horarios que cuadremos juntos, y las decisiones, los avances y los pendientes quedan escritos para que puedas revisarlos cuando quieras.',
                        'Los textos de la app, los botones y las fichas en las tiendas se redactan en español de Colombia. Un mensaje con palabras de otro país hace que el usuario sienta la aplicación ajena, y eso se nota en las calificaciones.',
                    ],
                    'lista' => [
                        'Las cuentas de desarrollador en App Store y Google Play quedan a nombre de tu empresa.',
                        'La entrega del código fuente y de la documentación se pacta en la propuesta.',
                        'Siempre sabes qué se está haciendo, quién lo hace y qué falta.',
                    ],
                ],
                [
                    'id' => 'evitar',
                    'titulo' => 'Errores que encarecen una app',
                    'errores' => [
                        'Meter todas las ideas en la primera versión y retrasar el lanzamiento indefinidamente.',
                        'Aprobar el diseño sin que lo pruebe nadie del público al que va dirigida.',
                        'Dejar que la app quede publicada en la cuenta del proveedor y no en la tuya.',
                        'Pensar que el trabajo termina al publicar: Android y iOS cambian, y la app tiene que seguirles el paso.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué necesito para crear una app con ustedes?', 'r' => 'Basta con tener claro el problema que quieres resolver y para quién. No hace falta llegar con diseños ni documentos técnicos: en las primeras conversaciones definimos juntos el alcance y lo dejamos por escrito.'],
                ['p' => '¿Cuánto cuesta hacer una app?', 'r' => 'Depende de las funciones, de si va para Android, iPhone o ambos, del diseño, de las integraciones con tus sistemas y del soporte que quieras después. Te enviamos una cotización cuando entendemos bien qué debe hacer la aplicación.'],
                ['p' => '¿Desarrollan para iPhone y Android al mismo tiempo?', 'r' => 'Sí. Según el proyecto proponemos una base de código compartida para los dos sistemas o una app nativa para cada uno, y te explicamos las ventajas y límites de cada camino.'],
                ['p' => '¿Me sirve más una app o una página web?', 'r' => 'Si tus clientes te buscan de vez en cuando, una web suele ser suficiente. La app tiene sentido cuando hay uso frecuente, cuentas de usuario o funciones del celular como notificaciones, cámara o ubicación.'],
                ['p' => '¿Pueden retomar una app que dejó otro proveedor?', 'r' => 'Podemos revisarla primero. Necesitamos acceso al código y a las cuentas de las tiendas para decidir contigo si conviene continuar sobre lo existente o rehacer algunas partes.'],
                ['p' => '¿De quién es la app cuando se termina?', 'r' => 'Las cuentas de las tiendas se crean a nombre de tu empresa desde el inicio, y las condiciones de entrega del código quedan acordadas por escrito antes de empezar.'],
            ],
            'cierre' => [
                'titulo' => '¿Qué te gustaría que hiciera tu app?',
                'texto' => 'Escríbenos quién la usaría y qué tarea le resolvería. Con eso te decimos si lo tuyo es una app, una web o algo más simple, y cómo arrancaríamos.',
            ],
        ];
    }
}
