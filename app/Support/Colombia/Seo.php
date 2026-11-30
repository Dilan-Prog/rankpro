<?php

namespace App\Support\Colombia;

/**
 * Página /es-co/agencia-seo (español de Colombia). La registra App\Support\PaisColombia::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisEspana.
 *
 * Por qué este enfoque: en Colombia «agencia seo» es la búsqueda principal, pero
 * «consultor seo» tiene casi el mismo volumen, poca dificultad y un CPC alto (hay
 * quien paga por ese clic), así que tiene sección propia y una FAQ. «Posicionamiento
 * web / en buscadores» se usan como sinónimos de SEO y «seo local» se cubre para
 * negocios que dependen del Perfil de Empresa en Google en su ciudad.
 *
 * Plan de contenido 29/11/2026: «agencia de posicionamiento web» tiene 4,400
 * búsquedas/mes (KD 32) frente a 590 de «agencia seo», así que entra en el
 * title, el h1, la intro y una sección propia. Las landings de Bogotá y Medellín
 * cuelgan de esta página (`padre`) y se enlazan solas desde el bloque «Más sobre…».
 */
class Seo
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'agencia-seo',
            'equivale' => '/servicios/seo-organico',
            'nombre' => 'Agencia SEO',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'seo',
            'servicio' => 'Posicionamiento SEO',
            'meta_title' => 'Agencia SEO y Posicionamiento Web en Colombia | RankPro',
            'meta_description' => 'Agencia SEO y de posicionamiento web para empresas en Colombia: auditoría, contenidos y autoridad, con informes en Search Console.',
            'h1' => 'Agencia SEO y de *posicionamiento web* en Colombia',
            'intro' => 'Como agencia de posicionamiento web, trabajamos el SEO de tu empresa para que aparezca cuando un cliente en Colombia busca lo que vendes. Somos un equipo en México que trabaja en remoto, con estudios de búsqueda hechos sobre datos colombianos.',
            'cta' => 'Pedir propuesta SEO',
            'mensaje' => 'Hola RankPro, les escribo desde Colombia y quiero una propuesta de SEO para mi empresa.',
            'guias' => [
                'que-es-seo' => 'Qué es el SEO y para qué le sirve a una empresa',
                'como-hacer-posicionamiento-seo' => 'Guía de posicionamiento SEO, paso por paso',
                'consultor-seo' => 'Qué hace un consultor SEO y cuándo vale la pena',
                'seo-local' => 'SEO local para negocios que atienden en su ciudad',
                'herramientas-seo' => 'Herramientas para revisar el SEO de tu web',
                'cuanto-cuesta-el-posicionamiento-seo' => 'De qué depende el costo del posicionamiento SEO',
            ],
            'secciones' => [
                [
                    'id' => 'situacion',
                    'titulo' => 'Por qué tu web no sale cuando te buscan',
                    'texto' => [
                        'Es común que una empresa invierta en un sitio bonito y luego descubra que nadie llega a él desde Google. El problema rara vez es el diseño. Casi siempre es que la web habla en el idioma de la empresa y no en el de sus clientes, o que mete todos los servicios en una sola página que no responde bien a ninguna búsqueda.',
                        'El posicionamiento en buscadores consiste en cerrar esa brecha. Revisamos qué consultas ya muestran tu sitio, en qué puesto aparece y qué página elige Google para cada una. Con eso sabemos qué arreglar, qué contenido hace falta crear y qué páginas conviene unir o retirar.',
                        'También miramos contra quién compites. Ganar primero las búsquedas concretas de tu oferta suele traer más contactos que perseguir la palabra más genérica del sector.',
                    ],
                ],
                [
                    'id' => 'posicionamiento-web',
                    'titulo' => '*Posicionamiento web*: qué significa en la práctica',
                    'texto' => [
                        'Cuando una empresa nos pide posicionamiento web, casi nunca quiere «salir en Google» en abstracto. Quiere que la encuentren las personas que están a punto de contratar o comprar, y que esas visitas terminen en una llamada, un formulario o un pedido. Esa es la vara con la que medimos el trabajo.',
                        'En el día a día, una agencia de posicionamiento web hace tres cosas a la vez. Primero, que Google pueda rastrear e indexar sin tropiezos cada página que importa. Segundo, que cada servicio tenga una página que responda mejor que la competencia a lo que la gente escribe. Tercero, que otros sitios confiables hablen de tu empresa y la enlacen, porque eso le da al buscador razones para preferirte.',
                        'Nada de eso se resuelve con un ajuste único. Google cambia, la competencia publica y tus clientes empiezan a buscar con otras palabras, así que el posicionamiento SEO se revisa de forma continua con los datos de Search Console: qué consultas ganan impresiones, cuáles pierden clics y qué página conviene reforzar después.',
                    ],
                ],
                [
                    'id' => 'trabajos',
                    'titulo' => 'Qué incluye nuestro *posicionamiento SEO*',
                    'tarjetas' => [
                        ['t' => 'Diagnóstico técnico', 'd' => 'Rastreo, indexación, contenido duplicado, velocidad en celular y enlazado interno, con cada hallazgo clasificado por impacto y dificultad.'],
                        ['t' => 'Investigación de búsquedas', 'd' => 'Términos agrupados según lo que quiere la persona: aprender, comparar opciones o contratar. A cada grupo le corresponde una sola URL.'],
                        ['t' => 'Páginas que venden', 'd' => 'Textos de servicio que explican qué ofreces, a quién le sirve, cómo trabajas y qué preguntas resuelves antes de que te pidan una cotización.'],
                        ['t' => 'Contenido útil', 'd' => 'Artículos que contestan dudas reales de tus clientes y enlazan con el servicio que resuelve cada una.'],
                        ['t' => 'Reputación del sitio', 'd' => 'Menciones en gremios, medios del sector y aliados con los que tienes una relación real. No compramos paquetes de enlaces.'],
                        ['t' => 'Medición', 'd' => 'Impresiones, clics y consultas en Search Console, cruzados con los contactos que entran por búsqueda orgánica.'],
                    ],
                ],
                [
                    'id' => 'consultor',
                    'titulo' => '¿Agencia SEO o *consultor SEO*?',
                    'texto' => [
                        'Muchas empresas en Colombia empiezan buscando un consultor SEO: alguien que revise el sitio, diga qué está mal y deje un plan claro. Tiene sentido cuando ya cuentas con un equipo interno o un proveedor web que puede ejecutar los cambios y solo te falta criterio para priorizarlos.',
                        'Una agencia conviene cuando además necesitas manos: redactar páginas, corregir la parte técnica, conseguir menciones y medir todo de forma continua. Con nosotros puedes empezar por la consultoría y pasar a la gestión completa si lo ves útil. En ambos casos hablas con las mismas personas que hacen el trabajo.',
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Así avanza el trabajo contigo',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Conocer tu negocio', 'd' => 'Nos das acceso de lectura a tus herramientas y nos cuentas qué servicios te dejan más margen. Revisamos la web y a tus competidores.'],
                        ['t' => 'Plan de prioridades', 'd' => 'Te entregamos una lista corta de lo que haremos primero, lo que puede esperar y la razón de cada decisión.'],
                        ['t' => 'Cambios en la web', 'd' => 'Corregimos lo técnico y publicamos las páginas acordadas. Si tu sitio lo maneja otro proveedor, le pasamos indicaciones precisas.'],
                        ['t' => 'Medir y ajustar', 'd' => 'Comparamos cada cambio con sus datos. Lo que no da resultado se replantea antes de producir más contenido.'],
                    ],
                ],
                [
                    'id' => 'local',
                    'titulo' => 'SEO local para negocios que atienden en su *ciudad*',
                    'texto' => [
                        'Si tienes una clínica en Medellín, un taller en Cali o un estudio jurídico en Bogotá, buena parte de tus clientes te encuentra en el mapa. Ahí el trabajo pasa por el Perfil de Empresa en Google: categorías correctas, servicios bien descritos, fotos reales, reseñas de clientes verdaderos y datos que coincidan con los de tu sitio.',
                        'Cuando atiendes varias ciudades, creamos una página por sede solo si tiene algo propio que contar, como dirección, equipo o servicios distintos. Repetir el mismo texto cambiando el nombre de la ciudad no ayuda y puede restarle confianza al sitio entero.',
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Un equipo en México con datos de Colombia',
                    'texto' => [
                        'Compartimos idioma, pero no las mismas búsquedas. En Colombia se escribe «posicionamiento web», «cotización» o «tienda virtual» con expresiones que en México se dicen distinto, y una página adaptada a la ligera perdería justo esos términos.',
                        'Por eso cada estudio parte de datos de búsqueda de Colombia, y alguien de tu equipo valida que los textos suenen como hablan tus clientes.',
                    ],
                ],
                [
                    'id' => 'necesitamos',
                    'titulo' => 'Lo que necesitamos de tu parte',
                    'lista' => [
                        'Acceso a Search Console, Analytics y al Perfil de Empresa, si ya los tienes.',
                        'Una persona de contacto que conozca el negocio y apruebe los textos.',
                        'Permiso para editar la web, o el contacto de quien la administra.',
                        'Claridad sobre qué tipo de cliente te interesa atraer y cuál no.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Promesas que deberían *preocuparte*',
                    'errores' => [
                        'Garantizar el primer lugar en Google sin conocer tu sitio.',
                        'Reportar posiciones de palabras que nadie busca en Colombia.',
                        'Conseguir enlaces sin decirte de qué páginas vienen.',
                        'Llenar la web de páginas casi idénticas para cada ciudad.',
                        'Quedarse con las cuentas o el contenido cuando termina el contrato.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué hace exactamente una agencia SEO?', 'r' => 'Ajusta tu sitio para que Google lo entienda y lo muestre a las personas que buscan lo que ofreces. Eso abarca la parte técnica, los contenidos y la reputación del dominio frente a otros sitios.'],
                ['p' => '¿Posicionamiento web y SEO son lo mismo?', 'r' => 'En la práctica, sí. Posicionamiento web, posicionamiento en buscadores y SEO se usan para hablar del mismo trabajo: mejorar la visibilidad de tu sitio en los resultados orgánicos.'],
                ['p' => '¿Ustedes ofrecen consultoría SEO sin gestión mensual?', 'r' => 'Sí. Podemos hacer el diagnóstico y entregarte un plan priorizado para que lo ejecute tu equipo o tu proveedor web. Si después quieres que nos encarguemos, lo acordamos aparte.'],
                ['p' => '¿Pueden asegurarme el primer puesto en Google?', 'r' => 'No. Nadie controla los resultados del buscador y la competencia también se mueve. Lo que sí te aseguramos es un trabajo definido y acceso a los datos para que veas cómo evoluciona.'],
                ['p' => '¿Cómo trabaja con Colombia una agencia que está en México?', 'r' => 'Todo se hace en remoto, con estudios basados en búsquedas colombianas. Te pedimos que alguien de tu empresa revise los textos para cuidar el tono y el contexto local.'],
                ['p' => '¿De qué depende el valor de un proyecto SEO?', 'r' => 'Del tamaño del sitio, de qué tan competido está tu sector y de cuánto contenido nuevo haga falta. Por eso preparamos la propuesta después de revisar tu caso.'],
            ],
            'cierre' => [
                'titulo' => 'Veamos qué le impide a tu web crecer en Google',
                'texto' => 'Cuéntanos cuál es tu sitio y qué servicio quieres vender más. Con eso armamos una propuesta pensada para tu empresa.',
            ],
        ];
    }
}
