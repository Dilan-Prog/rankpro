<?php

namespace App\Support\Peru;

/**
 * Página /es-pe/community-manager (español de Perú). La registra App\Support\PaisPeru::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisColombia.
 *
 * Por qué este enfoque: en Perú «community manager» es la búsqueda grande del
 * servicio, pero mezcla empresas que quieren contratar el servicio con
 * personas que buscan empleo. La primera sección lo aclara y compara el
 * community manager externo con uno en planilla, que es la decisión real de
 * quien contrata. «Manejo de redes sociales» se recoge en un bloque propio.
 * WhatsApp aparece como el sitio donde terminan las conversaciones de venta.
 * Sin precios, plazos, seguidores ni clientes: no hay datos confirmados para
 * Perú.
 */
class Redes
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'community-manager',
            'equivale' => '/servicios/social-media',
            'nombre' => 'Community manager',
            'actualizado' => '2026-11-30',
            'ilustracion' => 'social',
            'servicio' => 'Manejo de redes sociales',
            'meta_title' => 'Community Manager para Empresas en Perú | RankPro',
            'meta_description' => 'Community manager externo para empresas del Perú: estrategia, contenido, respuesta a mensajes y pauta en Instagram, Facebook y TikTok. Equipo en México.',
            'h1' => '*Community manager* externo para empresas del Perú',
            'intro' => 'Nos encargamos del manejo de redes sociales de tu empresa: qué publicar, cuándo, cómo responder a comentarios y mensajes, y cómo convertir esas conversaciones en ventas. Somos un equipo de México que trabaja en remoto con negocios peruanos, sin que tengas que sumar a alguien a tu planilla.',
            'cta' => 'Cotizar el manejo de mis redes',
            'mensaje' => 'Hola RankPro, les escribo desde Perú. Necesito un community manager para las redes de mi empresa, ¿me cuentan cómo trabajan?',
            // Slugs publicados en producción (los de /servicios/social-media);
            // el controlador descarta los que no existan.
            'guias' => [
                'que-es-social-media-marketing' => 'Marketing en redes sociales, en simple',
                'community-manager' => 'Qué hace un community manager en el día a día',
                'herramientas-para-community-manager' => 'Las herramientas de trabajo de un community manager',
                'cuanto-cuesta-manejo-de-redes-sociales' => 'Qué influye en el costo del manejo de redes',
                'social-media-ads' => 'Anuncios en redes: cuándo conviene invertir',
            ],
            'secciones' => [
                [
                    'id' => 'externo-o-planilla',
                    'titulo' => 'Community manager externo o en *planilla*',
                    'texto' => [
                        'Si llegaste aquí buscando trabajo como community manager, esta página no es una oferta de empleo: es un servicio para empresas. Si lo que necesitas es que alguien se haga cargo de las redes de tu negocio, sigue leyendo, porque la primera decisión es si contratas a una persona o a un equipo externo.',
                        'Una persona en planilla conoce el negocio a fondo y está disponible en la oficina, pero rara vez domina a la vez estrategia, diseño, video, redacción y anuncios. Cuando se va de vacaciones o renuncia, las redes se detienen. Un equipo externo reparte esas tareas entre varios perfiles y mantiene el ritmo aunque alguien falte; a cambio, necesita que le compartas información con frecuencia, porque no está dentro de tu local.',
                        'También existe un punto intermedio: tu equipo graba el día a día del negocio y nosotros planificamos, editamos, publicamos y medimos.',
                    ],
                ],
                [
                    'id' => 'funciones',
                    'titulo' => 'Lo que hace tu *community manager*',
                    'tarjetas' => [
                        ['t' => 'Estrategia y calendario', 'd' => 'Definimos objetivos, temas y formatos para cada red, y armamos un calendario que apruebas antes de publicar.'],
                        ['t' => 'Contenido propio', 'd' => 'Diseños, carruseles, reels y textos con la voz de tu marca y el vocabulario de tus clientes peruanos.'],
                        ['t' => 'Atención a la comunidad', 'd' => 'Respondemos comentarios y mensajes directos, y derivamos a tu WhatsApp o a tu equipo de ventas a quien quiere comprar.'],
                        ['t' => 'Pauta en Meta y TikTok', 'd' => 'Campañas pagadas con segmentación por ciudad e intereses, cuando el objetivo necesita llegar más allá de tus seguidores.'],
                    ],
                ],
                [
                    'id' => 'manejo-de-redes',
                    'titulo' => 'Manejo de redes sociales con un *objetivo* comercial',
                    'texto' => [
                        'Publicar todos los días no sirve de mucho si nadie pregunta por tus productos. Por eso partimos de lo que quieres conseguir: más consultas por WhatsApp, visitas a tu local, ventas en tu tienda online o que tu marca sea conocida en una ciudad concreta. Cada pieza de contenido tiene que acercar a alguien a ese objetivo.',
                        'Elegimos las redes según dónde está tu público. Instagram y Facebook siguen siendo la base para la mayoría de negocios en el Perú, TikTok funciona bien para mostrar productos y procesos, y LinkedIn tiene sentido si vendes a otras empresas. No hace falta estar en todas.',
                    ],
                ],
                [
                    'id' => 'metodo',
                    'titulo' => 'Cómo empezamos a manejar *tus redes*',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Revisión de cuentas', 'd' => 'Miramos tus perfiles, lo que ha funcionado antes y lo que hace tu competencia en redes.'],
                        ['t' => 'Plan y línea gráfica', 'd' => 'Acordamos objetivos, tono, estilo visual y el primer calendario de publicaciones.'],
                        ['t' => 'Publicación y respuesta', 'd' => 'Publicamos según lo aprobado y atendemos comentarios y mensajes en los horarios pactados.'],
                        ['t' => 'Informe y ajustes', 'd' => 'Cada mes revisamos alcance, interacciones y consultas generadas, y cambiamos lo que no rinde.'],
                    ],
                ],
                [
                    'id' => 'que-necesitamos',
                    'titulo' => 'Lo que necesitamos de tu parte',
                    'lista' => [
                        'Acceso a tus cuentas mediante Meta Business Suite, sin compartir contraseñas personales.',
                        'Fotos y videos del día a día del negocio, aunque sean grabados con el celular.',
                        'Una persona de contacto que apruebe el calendario y resuelva dudas sobre precios o stock.',
                        'Aviso con anticipación de promociones, lanzamientos o fechas importantes.',
                    ],
                ],
                [
                    'id' => 'errores',
                    'titulo' => 'Errores comunes en las *redes* de una empresa',
                    'errores' => [
                        'Comprar seguidores, que no compran ni interactúan y bajan el alcance real.',
                        'Dejar mensajes sin responder o contestar «precio por interno» sin dar seguimiento.',
                        'Copiar tendencias que no tienen nada que ver con la marca.',
                        'Dejar las cuentas a nombre del community manager y no de la empresa.',
                        'Medir solo «me gusta» en lugar de consultas y ventas.',
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Un equipo en México, al tanto de lo que pasa en el Perú',
                    'texto' => [
                        'No tenemos oficina en el Perú, así que el trabajo se coordina por videollamada y por un tablero donde ves cada publicación antes de que salga. Lima va una hora adelantada respecto al centro de México, por lo que respondemos a los mensajes de tus clientes dentro de su horario. Para el contenido seguimos el calendario local: Fiestas Patrias, campañas escolares, el Día de la Madre y las fechas fuertes de tu rubro.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Están buscando community managers para trabajar?', 'r' => 'Esta página no es una oferta laboral: describe el servicio que damos a empresas. Si quieres trabajar con nosotros, puedes escribirnos desde la página de contacto.'],
                ['p' => '¿Qué conviene más, un community manager externo o uno en planilla?', 'r' => 'Si tienes volumen para un equipo interno con diseño, video y anuncios, puede convenirte. Si no, un equipo externo te da varios perfiles sin cargar tu planilla y sin que las redes se detengan cuando alguien falta.'],
                ['p' => '¿Ustedes responden los mensajes de mis clientes?', 'r' => 'Sí, dentro del horario que acordemos. Las consultas de venta las derivamos a tu WhatsApp o a la persona de tu equipo que cierra, con el contexto de la conversación.'],
                ['p' => '¿Tengo que grabar yo los videos?', 'r' => 'No necesariamente, pero ayuda mucho. Como no estamos en tu local, el material grabado por tu equipo con el celular suele ser lo más auténtico; nosotros lo editamos y lo convertimos en publicaciones.'],
                ['p' => '¿La pauta está incluida?', 'r' => 'La gestión de campañas puede incluirse en el servicio, pero el presupuesto de anuncios lo pagas directamente a Meta o TikTok desde una cuenta a nombre de tu empresa.'],
            ],
            'cierre' => [
                'titulo' => '¿Tus redes necesitan a alguien que se haga cargo?',
                'texto' => 'Envíanos el enlace de tus perfiles y cuéntanos qué esperas de ellos. Te diremos qué cambiaríamos y cómo encajaría un equipo externo en tu negocio.',
            ],
        ];
    }
}
