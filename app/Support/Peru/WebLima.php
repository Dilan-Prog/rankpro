<?php

namespace App\Support\Peru;

/**
 * Página /es-pe/diseno-de-paginas-web-lima (español de Perú). La registra App\Support\PaisPeru::paginas().
 * Misma forma y mismas reglas que el resto de páginas de App\Support\Peru.
 *
 * Por qué este enfoque (PE-02, plan de contenido del 29/11/2026): «diseño de
 * paginas web lima» suma 480 búsquedas al mes. No tiene equivalente en
 * México, así que no emite hreflang y cuelga de diseno-de-paginas-web, que la
 * enlaza sola. Para no repetir a su página padre, el texto habla de Lima en
 * concreto: competencia por distrito, clientes que buscan desde el celular en
 * el tráfico, negocios que venden también a provincias y la búsqueda local en
 * Google. Se dice claro que no hay oficina en Lima: el equipo está en México.
 */
class WebLima
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'diseno-de-paginas-web-lima',
            'equivale' => null,
            'padre' => 'diseno-de-paginas-web',
            'nombre' => 'Diseño de páginas web en Lima',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'web',
            'servicio' => 'Diseño web para Lima',
            'meta_title' => 'Diseño de Páginas Web en Lima para Empresas | RankPro',
            'meta_description' => 'Diseño de páginas web para empresas de Lima: webs rápidas, claras y listas para Google. Trabajo remoto desde México. Solicita tu cotización.',
            'h1' => '*Diseño de páginas web* en Lima',
            'intro' => 'En Lima casi todo negocio compite con decenas de empresas parecidas a pocas cuadras, y el cliente elige muchas veces por lo que ve en la pantalla antes de llamar. Hacemos diseño de páginas web en Lima para empresas que necesitan explicar rápido qué ofrecen, en qué distritos atienden y cómo se les contacta. No tenemos local en la ciudad: el equipo está en México y trabaja contigo en remoto.',
            'cta' => 'Solicitar cotización',
            'mensaje' => 'Hola RankPro, les escribo desde Lima. Quiero solicitar una cotización para el diseño de la página web de mi empresa.',
            'guias' => [
                'como-crear-una-pagina-web' => 'Las etapas para hacer la web de tu empresa',
                'ejemplos-de-paginas-web' => 'Ejemplos de webs que generan contactos',
            ],
            'secciones' => [
                [
                    'id' => 'que-web',
                    'titulo' => 'Qué web necesita tu *empresa* en Lima',
                    'texto' => [
                        'Una ciudad de este tamaño tiene públicos muy distintos. El estudio contable de San Isidro le habla a gerentes que revisan la web desde la oficina; la clínica dental de Los Olivos, a familias que comparan horarios desde el celular; la ferretería de Ate, a maestros de obra que solo quieren saber si hay stock y si hacen delivery. Por eso no partimos de una plantilla, sino de quién te busca y qué decide en esos primeros segundos.',
                        'Lo que sí comparten casi todas es la urgencia: en Lima el cliente compara varias opciones a la vez y se queda con la primera que le responde con claridad. Una web lenta, con el teléfono escondido o sin decir en qué distritos atiende pierde ese contacto frente al competidor del distrito de al lado.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Web de servicios', 'd' => 'Para consultorios, estudios, academias o talleres: una página por servicio, zonas de atención claras y un formulario que llega directo a quien responde.'],
                        ['t' => 'Web de empresa industrial o B2B', 'd' => 'Para proveedores que venden a otras compañías: fichas técnicas descargables, certificaciones visibles y un camino corto hacia la solicitud de cotización.'],
                        ['t' => 'Web con tienda', 'd' => 'Cuando además quieres cobrar en línea y despachar a otros distritos o a provincias, la web se arma con catálogo y carrito desde el inicio.'],
                    ],
                ],
                [
                    'id' => 'google-local',
                    'titulo' => 'Que te encuentren en tu *distrito*',
                    'texto' => [
                        'Mucha gente en Lima no busca «dentista», sino «dentista en Surco» o «imprenta cerca de mí». Diseñamos la estructura del sitio para responder a esas búsquedas: páginas que nombran los distritos donde realmente atiendes, datos de contacto idénticos a los de tu perfil de Google Business y mapas solo donde ayudan al cliente a llegar.',
                        'No inventamos sedes ni direcciones que no tienes, porque Google lo detecta y los clientes también. Si atiendes en todo Lima Metropolitana o haces envíos al Callao, lo explicamos así, con naturalidad, en el texto de cada página.',
                    ],
                ],
                [
                    'id' => 'celular',
                    'titulo' => 'Pensada para el celular, en la calle y en el tráfico',
                    'texto' => [
                        'Buena parte de tus visitas va a llegar desde un celular con datos, quizá en una combi o esperando en un paradero. Por eso cuidamos que la web cargue rápido aunque la señal sea débil, que el botón de WhatsApp y el de llamada estén a la mano del pulgar, y que los textos se lean sin hacer zoom.',
                        'Revisamos cada pantalla en equipos de gama media, que son los que usa la mayoría, y no solo en el monitor grande del diseñador.',
                    ],
                ],
                [
                    'id' => 'como-trabajamos',
                    'titulo' => 'Cómo trabajamos',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Videollamada de arranque', 'd' => 'Nos cuentas qué ofreces, en qué distritos trabajas y qué competidores te quitan clientes en Google.'],
                        ['t' => 'Estructura y textos', 'd' => 'Proponemos las páginas del sitio y redactamos cada una con las palabras que usa tu cliente limeño.'],
                        ['t' => 'Diseño y revisión', 'd' => 'Ves la web en tu navegador mientras avanza, dejas comentarios sobre la propia pantalla y la ajustamos.'],
                        ['t' => 'Publicación', 'd' => 'Probamos formularios y enlaces, conectamos la analítica, publicamos y te enseñamos a editar el contenido.'],
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Sin oficina en Lima, con equipo en *México*',
                    'texto' => [
                        'Preferimos decirlo de entrada: no vamos a visitarte ni tenemos sede en ningún distrito de la capital. Todo el proyecto se coordina por videollamada y por escrito, con un tablero donde ves en qué etapa está tu web. Entre la capital peruana y el centro de México hay solo una hora de diferencia, de modo que las reuniones caben cómodas dentro de la jornada de las dos partes.',
                        'Si necesitas fotos de tu local o de tu equipo, te orientamos para encargarlas a un fotógrafo de tu zona y las integramos al diseño.',
                    ],
                    'lista' => [
                        'El dominio y el hosting se registran a nombre de tu empresa.',
                        'Recibes los accesos de administrador desde el primer día.',
                        'El alcance del proyecto queda por escrito antes de empezar.',
                    ],
                ],
                [
                    'id' => 'evita',
                    'titulo' => 'Errores comunes en el *diseño de páginas web* en Lima',
                    'errores' => [
                        'Un único número de teléfono que nadie contesta en horario de oficina.',
                        'Fotos de banco de imágenes que no se parecen en nada al negocio real.',
                        'Una sola página genérica para todos los servicios y todos los distritos.',
                        'El formulario de contacto conectado a un correo que ya nadie revisa.',
                    ],
                ],
                [
                    'id' => 'servicio-completo',
                    'titulo' => 'El servicio completo de *diseño web*',
                    'texto' => [
                        'Esta página resume cómo trabajamos para negocios de la capital. Si quieres ver todo lo que incluye el servicio, los tipos de proyecto y qué define el costo, revisa la página general.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Diseño de páginas web en el Perú', 'd' => 'Webs corporativas y desarrollos a medida para empresas de cualquier región del país, con el mismo equipo y el mismo método.', 'ir' => 'diseno-de-paginas-web', 'enlace' => 'Ver el servicio completo'],
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Tienen oficina en Lima?', 'r' => 'No. Somos un equipo en México que trabaja con empresas limeñas en remoto, por videollamada y con todo el avance documentado por escrito.'],
                ['p' => '¿Pueden hacer que aparezca en Google en mi distrito?', 'r' => 'Preparamos la web para la búsqueda local y la alineamos con tu perfil de Google Business. El puesto final depende de la competencia, y nadie serio puede garantizarlo.'],
                ['p' => '¿Me sirve si vendo también a provincias?', 'r' => 'Sí. Se explica en la web hasta dónde llegas y cómo envías, y si hace falta se suma una tienda con tarifas por departamento.'],
                ['p' => '¿Qué información debo tener lista para empezar?', 'r' => 'Tu logo, la lista de servicios, los distritos donde atiendes y, si los tienes, fotos reales del negocio. Los textos podemos redactarlos nosotros.'],
                ['p' => '¿Cómo se prepara la cotización?', 'r' => 'Tras una primera videollamada definimos cuántas páginas necesitas, quién aporta textos y fotos y qué integraciones hacen falta. Con eso te enviamos la propuesta por escrito.'],
            ],
            'cierre' => [
                'titulo' => '¿Tu empresa en Lima necesita una web nueva?',
                'texto' => 'Escríbenos el nombre de tu negocio, tu distrito y qué te gustaría que hiciera la web. Te responderemos con una propuesta concreta para tu caso.',
            ],
        ];
    }
}
