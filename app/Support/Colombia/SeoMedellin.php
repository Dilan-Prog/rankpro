<?php

namespace App\Support\Colombia;

/**
 * Página /es-co/agencia-seo-medellin (español de Colombia). La registra App\Support\PaisColombia::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisEspana.
 *
 * Por qué este enfoque (plan de contenido 29/11/2026): «agencia seo medellin»
 * tiene 320 búsquedas/mes con KD 12, fácil de ganar. Sin equivalente en México:
 * cuelga de agencia-seo (`padre`) y no emite hreflang. Se escribe distinto a la
 * de Bogotá: aquí pesa el Valle de Aburrá (municipios vecinos que la gente
 * nombra al buscar) y la secundaria «paginas web medellin», que se atiende
 * enlazando a diseño de páginas web en vez de crear otra landing.
 */
class SeoMedellin
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'agencia-seo-medellin',
            'equivale' => null,
            'padre' => 'agencia-seo',
            'nombre' => 'Agencia SEO en Medellín',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'seo',
            'servicio' => 'Posicionamiento SEO en Medellín',
            'meta_title' => 'Agencia SEO en Medellín para Empresas | RankPro',
            'meta_description' => 'Posicionamiento SEO para empresas de Medellín: auditoría, contenidos y autoridad, en remoto y con informes mensuales. Solicita tu cotización.',
            'h1' => 'Agencia SEO en *Medellín*',
            'intro' => 'Somos una agencia SEO que trabaja con empresas de Medellín y del Valle de Aburrá para que Google las muestre cuando alguien busca lo que venden. El equipo opera desde México y en remoto: revisamos tu sitio, ajustamos lo técnico, creamos el contenido que falta y te mostramos cada mes qué está dando resultado.',
            'cta' => 'Solicitar cotización SEO',
            'mensaje' => 'Hola RankPro, les escribo desde Medellín y quiero una cotización de SEO para mi empresa.',
            'guias' => [
                'como-hacer-posicionamiento-seo' => 'Guía de posicionamiento SEO, paso por paso',
                'herramientas-seo' => 'Herramientas para revisar el SEO de tu web',
            ],
            'secciones' => [
                [
                    'id' => 'que-buscan',
                    'titulo' => 'Qué buscan los clientes en *Medellín*',
                    'texto' => [
                        'Quien busca en Medellín rara vez piensa solo en el municipio. Envigado, Itagüí, Sabaneta, Bello o La Estrella están a pocos minutos, y la gente escribe el nombre del sitio donde vive o trabaja: «odontólogo en Envigado», «contador en El Poblado», «taller en Itagüí». Si tu negocio atiende a todo el Valle de Aburrá, tus páginas tienen que dejarlo claro.',
                        'La ciudad también tiene sectores con una competencia digital muy activa: moda y confección, salud y estética, turismo, educación y empresas de tecnología. En esos mercados no basta con tener un sitio; hay que demostrar en cada página por qué tu oferta es la indicada para quien está comparando.',
                        'Otra búsqueda frecuente es «páginas web Medellín», de empresas que todavía no tienen un sitio en condiciones. Si ese es tu caso, conviene resolver primero la web y después el posicionamiento, o hacerlo en paralelo con el mismo equipo.',
                    ],
                ],
                [
                    'id' => 'como-trabajamos',
                    'titulo' => 'Cómo *trabajamos*',
                    'texto' => [
                        'No tenemos sede en Medellín: trabajamos desde México y todo el proceso es en línea de punta a punta, por videollamada y con documentos compartidos. Lo que sí hacemos es estudiar las búsquedas con datos de Antioquia y pedirle a alguien de tu empresa que revise los textos, para que suenen a como habla tu cliente paisa y no a una agencia de otro país.',
                    ],
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Diagnóstico del sitio', 'd' => 'Miramos qué páginas ya reciben visitas, cuáles se pisan entre sí y qué errores técnicos frenan al resto.'],
                        ['t' => 'Prioridades', 'd' => 'Elegimos pocas búsquedas con buena relación entre esfuerzo y negocio, y dejamos por escrito por qué empezamos por ahí.'],
                        ['t' => 'Ejecución', 'd' => 'Corregimos, redactamos y publicamos. Si tu web la administra otro proveedor, le pasamos instrucciones detalladas.'],
                        ['t' => 'Revisión mensual', 'd' => 'Te enviamos un informe con los datos de Search Console y lo comentamos en una llamada corta antes de decidir el siguiente paso.'],
                    ],
                ],
                [
                    'id' => 'incluye',
                    'titulo' => 'Qué *incluye*',
                    'lista' => [
                        'Revisión técnica: indexación, velocidad en celular, enlaces rotos, redirecciones y contenido duplicado.',
                        'Investigación de palabras clave para Medellín y los municipios vecinos donde atiendes.',
                        'Optimización del Perfil de Empresa en Google, con categorías, servicios y fotos actualizadas.',
                        'Redacción o mejora de páginas de servicio y artículos que respondan dudas reales.',
                        'Gestión de menciones en directorios serios, gremios antioqueños y medios de tu sector.',
                        'Informe mensual con impresiones, clics, posiciones de las búsquedas que importan y contactos generados.',
                    ],
                ],
                [
                    'id' => 'mapa',
                    'titulo' => 'El mapa de Google en el *Valle de Aburrá*',
                    'texto' => [
                        'Para clínicas, restaurantes, talleres, gimnasios o almacenes con punto de venta, buena parte de los clientes llega desde el mapa y no desde los resultados clásicos. Ahí manda la ficha del Perfil de Empresa: que la categoría principal sea la correcta, que los servicios estén descritos con las palabras que usa la gente y que las reseñas sean recientes y respondidas.',
                        'Cuando un negocio tiene sedes en Medellín y en un municipio vecino, cada sede necesita su propia ficha verificada y una página en el sitio con datos que no se repitan: horarios, cómo llegar, parqueadero, quién atiende. Esa coherencia entre ficha y sitio es una de las señales que más ayuda a aparecer cerca de quien busca.',
                    ],
                ],
                [
                    'id' => 'sin-atajos',
                    'titulo' => 'Lo que *no* vas a recibir de nosotros',
                    'texto' => [
                        'Hay ofertas de SEO que suenan bien y salen caras. Preferimos decir desde ya qué no hacemos, para que compares con información completa.',
                    ],
                    'errores' => [
                        'Paquetes de enlaces comprados en sitios que no tienen nada que ver con tu negocio.',
                        'Una página clonada por cada municipio del área metropolitana con el mismo texto.',
                        'Informes llenos de palabras con posición alta que nadie busca.',
                        'Contratos que te impiden llevarte el contenido si decides cambiar de agencia.',
                    ],
                ],
                [
                    'id' => 'relacionadas',
                    'titulo' => 'Otras páginas que te pueden *servir*',
                    'tarjetas' => [
                        ['t' => 'SEO para todo el país', 'd' => 'El servicio completo, con consultoría y gestión mensual, para empresas en cualquier ciudad colombiana.', 'ir' => 'agencia-seo', 'enlace' => 'Ir al servicio de SEO'],
                        ['t' => 'Posicionamiento en la capital', 'd' => 'Si también vendes en Bogotá, allí las búsquedas cambian por localidad y la competencia es otra.', 'ir' => 'agencia-seo-bogota', 'enlace' => 'Leer sobre SEO en Bogotá'],
                        ['t' => 'Páginas web para empresas', 'd' => 'Para quien llega buscando una página web nueva antes de pensar en posicionarla.', 'ir' => 'diseno-de-paginas-web', 'enlace' => 'Conocer el diseño de páginas web'],
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Trabajan con negocios de Envigado, Itagüí o Sabaneta?', 'r' => 'Sí. Atendemos empresas de todo el Valle de Aburrá. En el estudio incluimos los municipios donde realmente prestas el servicio, no todos por defecto.'],
                ['p' => '¿Es un problema que el equipo esté en México?', 'r' => 'Para el SEO no lo es, porque el trabajo se hace sobre tu sitio y tus herramientas. Las reuniones son por videollamada y la diferencia horaria con Medellín es de una hora.'],
                ['p' => '¿También pueden hacerme la página web?', 'r' => 'Sí. Si tu sitio actual no sirve como base, podemos rediseñarlo con la estructura pensada para posicionar desde el comienzo.'],
                ['p' => '¿Cada cuánto me muestran resultados?', 'r' => 'Cada mes recibes un informe con los datos de Search Console y los contactos que llegaron por búsqueda orgánica, además de lo que haremos a continuación.'],
                ['p' => '¿Cómo se define el valor del servicio?', 'r' => 'Según el tamaño de tu sitio, qué tan disputado está tu sector en Medellín y cuánto contenido nuevo se necesita. Lo revisamos y te enviamos una propuesta por escrito.'],
            ],
            'cierre' => [
                'titulo' => '¿Quieres que más gente de Medellín te encuentre?',
                'texto' => 'Mándanos el enlace de tu sitio y el servicio que más te interesa vender. Te contamos qué vemos y cómo lo trabajaríamos.',
            ],
        ];
    }
}
