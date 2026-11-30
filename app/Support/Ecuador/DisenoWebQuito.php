<?php

namespace App\Support\Ecuador;

/**
 * Página /es-ec/diseno-de-paginas-web-quito (español de Ecuador). La registra App\Support\PaisEcuador::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Landing de ciudad sin equivalente en México: cuelga de
 * /es-ec/diseno-de-paginas-web (`padre`), que la enlaza en «Más sobre…». Por
 * qué este enfoque: «diseño de paginas web quito» tiene poco volumen (140 al
 * mes, Semrush 29/11/2026), así que la página debe ganarse la visita hablando
 * de cómo compra y busca el cliente quiteño, no repitiendo la página padre. No
 * tenemos oficina en Quito y se dice; tampoco se nombran clientes ni casos.
 */
class DisenoWebQuito
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'diseno-de-paginas-web-quito',
            'equivale' => null,
            'padre' => 'diseno-de-paginas-web',
            'nombre' => 'Diseño de páginas web en Quito',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'web',
            'servicio' => 'Diseño de páginas web en Quito',
            'meta_title' => 'Diseño de Páginas Web en Quito para Empresas | RankPro',
            'meta_description' => 'Diseño de páginas web para empresas de Quito: webs claras, rápidas y listas para Google. Trabajo en remoto desde México. Solicita tu cotización.',
            'h1' => 'Diseño de *páginas web* en Quito',
            'intro' => 'Hacemos diseño de páginas web para empresas de Quito que quieren dejar de perder consultas por un sitio lento, confuso o desactualizado. Escribimos cada página pensando en cómo busca un quiteño y en lo que necesita ver para animarse a escribirte. El equipo trabaja desde México, sin oficina en la capital, y todo el proyecto se coordina en remoto.',
            'cta' => 'Solicitar cotización',
            'mensaje' => 'Hola RankPro, les escribo desde Quito. Quisiera renovar o crear la página web de mi empresa, ¿me envían una cotización?',
            'guias' => [
                'como-crear-una-pagina-web' => 'Etapas para crear un sitio web',
                'ejemplos-de-paginas-web' => 'Ejemplos de sitios que generan contactos',
            ],
            'secciones' => [
                [
                    'id' => 'capital',
                    'titulo' => 'Competir en la *capital* también pasa por Google',
                    'texto' => [
                        'Quito concentra ministerios, sedes de empresas nacionales, universidades, clínicas y una oferta turística que vive del Centro Histórico y de las rutas hacia Mindo, Otavalo o el Cotopaxi. En casi todos esos sectores el primer contacto con un proveedor nuevo ya no es una recomendación de pasillo: es una búsqueda en el celular, muchas veces hecha en un bus o entre reuniones.',
                        'Cuando la persona escribe el servicio que necesita junto al nombre de su barrio o de la ciudad, Google le muestra un puñado de opciones. Si tu sitio no aparece, o aparece pero no explica con claridad qué haces y en qué zona atiendes, esa visita termina en otra pestaña. El diseño de páginas web en Quito tiene que resolver ese momento concreto.',
                    ],
                ],
                [
                    'id' => 'necesidad',
                    'titulo' => 'Qué *web* necesita tu empresa',
                    'texto' => [
                        'No todas las empresas quiteñas necesitan lo mismo. Antes de proponerte un sitio revisamos a quién le vendes y cómo te contactan hoy. Estos son los perfiles con los que más nos escriben desde la ciudad.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Servicios profesionales', 'd' => 'Consultorios, estudios jurídicos, contadores o arquitectos del norte de la ciudad que necesitan transmitir seriedad y facilitar el agendamiento de una cita.'],
                        ['t' => 'Turismo y gastronomía', 'd' => 'Hostales, agencias de excursiones y restaurantes que reciben visitantes extranjeros y requieren información clara en español y en inglés.'],
                        ['t' => 'Empresas que venden a otras', 'd' => 'Proveedores industriales, importadoras o firmas de tecnología que participan en licitaciones y deben mostrar experiencia, certificaciones y fichas técnicas.'],
                        ['t' => 'Comercios de barrio que crecen', 'd' => 'Negocios de Cumbayá, el Valle de los Chillos o Carcelén que quieren atraer clientes más allá de su cuadra sin depender solo de Facebook.'],
                    ],
                ],
                [
                    'id' => 'local',
                    'titulo' => 'Pensada para el *cliente quiteño*',
                    'texto' => [
                        'Una web que funcione en la capital habla de las zonas donde atiendes, del horario real, de si hay parqueadero o de cómo llegar en Ecovía o en metro. Son detalles pequeños, pero le ahorran preguntas al cliente y le dan a Google señales claras de que tu negocio está en Quito.',
                        'También cuidamos la coherencia con tu Perfil de Empresa en Google: mismo nombre, misma dirección, mismo teléfono y mismas categorías. Cuando la ficha del mapa y la página dicen lo mismo, el buscador confía más en ambas y el cliente no duda al momento de llamarte.',
                    ],
                    'lista' => [
                        'Páginas por servicio con la ciudad o el sector donde atiendes, sin inventar sucursales.',
                        'Botón de WhatsApp y llamada visibles desde el primer pantallazo en el celular.',
                        'Mapa, horario y referencias de acceso escritos como los entendería un vecino.',
                        'Versión en inglés cuando una parte importante de tu público viene de fuera.',
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Cómo *trabajamos*',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Primera videollamada', 'd' => 'Nos cuentas qué ofreces, quién es tu cliente ideal en la ciudad y qué te molesta de tu sitio actual, si ya tienes uno.'],
                        ['t' => 'Mapa del sitio y textos', 'd' => 'Proponemos qué páginas necesitas y redactamos los textos con las búsquedas reales que hacen en Quito.'],
                        ['t' => 'Diseño en borrador', 'd' => 'Te compartimos un enlace privado para recorrer la web desde tu teléfono y marcar los cambios que quieras.'],
                        ['t' => 'Publicación y medición', 'd' => 'La subimos a tu dominio, conectamos Analytics y Search Console y te explicamos cómo leer los primeros datos.'],
                    ],
                ],
                [
                    'id' => 'agencia',
                    'titulo' => 'Más que una *agencia de marketing digital* en Quito',
                    'texto' => [
                        'Muchas empresas buscan una agencia de marketing digital en Quito cuando en realidad su primer problema es la página: invierten en anuncios o en redes, y los clientes llegan a un sitio que no convence. Preferimos empezar por la base y, cuando la web ya responde, sumar SEO o publicidad si tiene sentido para tu caso.',
                        'Somos un equipo en México que atiende en remoto. No vamos a tocar tu puerta ni a hacer sesiones de fotos en tu local, y lo decimos desde el inicio. A cambio, hablas directamente con quien diseña y escribe tu sitio, y la hora de diferencia con la capital es tan corta que casi no se nota.',
                    ],
                ],
                [
                    'id' => 'evitar',
                    'titulo' => 'Lo que frena a una web en *Quito*',
                    'errores' => [
                        'Usar una plantilla genérica que podría ser de cualquier ciudad del mundo.',
                        'Poner solo un formulario largo cuando tu cliente prefiere escribir por WhatsApp.',
                        'Tener la dirección del sitio distinta a la que aparece en Google Maps.',
                        'Olvidar el inglés cuando gran parte de tus visitantes son turistas.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Tienen oficina en Quito?', 'r' => 'No. Nuestro equipo está en México y trabajamos con empresas quiteñas por videollamada, correo y un tablero compartido donde ves cada avance del proyecto.'],
                ['p' => '¿Mi página puede aparecer cuando buscan mi servicio en Quito?', 'r' => 'La preparamos para eso: textos con la ciudad y los sectores donde atiendes, datos coherentes con tu Perfil de Empresa y una estructura técnica limpia. El puesto final depende de la competencia y nadie puede garantizarlo.'],
                ['p' => '¿Pueden hacer la web en español y en inglés?', 'r' => 'Sí. Es habitual en turismo, gastronomía y empresas que exportan. Definimos juntos qué páginas necesitan versión en inglés para no duplicar trabajo sin motivo.'],
                ['p' => '¿Qué necesito tener listo antes de empezar?', 'r' => 'Una idea clara de tus servicios, tu logo y, si puedes, fotos propias del negocio. Si no tienes textos, los redactamos nosotros a partir de la primera conversación.'],
                ['p' => '¿También hacen tiendas virtuales para negocios de Quito?', 'r' => 'Sí, en Shopify o con desarrollo a medida. Si lo que buscas es vender en línea, te recomendamos revisar nuestro servicio de tienda virtual para Ecuador.'],
            ],
            'cierre' => [
                'titulo' => '¿Tu empresa en Quito merece una *mejor web*?',
                'texto' => 'Escríbenos con el enlace de tu página actual, o con lo que vendes si aún no tienes una, y te respondemos con una propuesta pensada para tu negocio en la capital.',
            ],
        ];
    }
}
