<?php

namespace App\Support\Espana;

/**
 * Página /es-es/consultor-seo (español de España). La registra App\Support\PaisEspana::paginas().
 * Misma forma y mismas reglas que las páginas de PaisEspana.
 *
 * Plan de contenido 2026-11-29 (ES-03). No tiene equivalente en México: cuelga
 * de /es-es/agencia-seo (`padre`), que la enlaza desde «Más sobre…». Una
 * keyword por URL: aquí se habla de consultoría y acompañamiento, no de agencia.
 */
class ConsultorSeo
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'consultor-seo',
            'equivale' => null,
            'padre' => 'agencia-seo',
            'nombre' => 'Consultor SEO',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'seo',
            'servicio' => 'Consultoría SEO',
            'meta_title' => 'Consultor SEO para Pymes en España | RankPro',
            'meta_description' => 'Consultoría SEO para pymes españolas: auditoría, plan priorizado y acompañamiento a tu equipo. Sin permanencias largas. Pide una primera revisión.',
            'h1' => '*Consultor SEO* para pymes en España',
            'intro' => 'Si en tu empresa ya hay alguien que publica en la web, quizá no necesites que una agencia lo haga todo. Como consultor SEO te ayudamos a decidir qué tocar primero, revisamos lo que hace tu equipo y resolvemos las dudas técnicas. Trabajamos en remoto desde México, con criterio pensado para las búsquedas de España.',
            'cta' => 'Pedir una primera revisión',
            'mensaje' => 'Hola RankPro, escribo desde España y me interesa la consultoría SEO.',
            'guias' => [
                'que-es-seo' => 'Qué es el SEO',
                'herramientas-seo' => 'Herramientas SEO',
            ],
            'secciones' => [
                [
                    'id' => 'diferencia',
                    'titulo' => '*Consultor SEO* o agencia SEO: qué te conviene',
                    'texto' => [
                        'La diferencia está en quién ejecuta. Una agencia asume el trabajo de principio a fin: redacta, corrige la web, consigue menciones y presenta informes. En la consultoría SEO el trabajo diario lo hace tu gente, y nuestro papel es marcar el rumbo, revisar y enseñar.',
                        'Esta fórmula encaja con empresas que tienen una persona de marketing, un responsable de contenidos o un desarrollador interno con ganas de aprender. También con quien ya trabaja con una agencia y quiere una segunda opinión independiente antes de renovar.',
                        'Si nadie en tu equipo dispone de tiempo para aplicar los cambios, la consultoría se queda en un documento bonito. En ese caso te diremos con franqueza que te conviene más el servicio completo de nuestra agencia SEO.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Encaja la consultoría', 'd' => 'Tienes manos internas, quieres aprender el porqué de cada decisión y prefieres controlar el ritmo.'],
                        ['t' => 'Encaja la agencia', 'd' => 'No hay nadie disponible para ejecutar y necesitas que otro equipo se haga cargo del trabajo completo.', 'ir' => 'agencia-seo', 'enlace' => 'Ver agencia SEO'],
                    ],
                ],
                [
                    'id' => 'consultoria',
                    'titulo' => 'Qué hace la consultoría',
                    'texto' => ['El contenido de cada encargo se pacta contigo, pero estas son las tareas que más se repiten cuando acompañamos a un equipo interno:'],
                    'tarjetas' => [
                        ['t' => 'Diagnóstico inicial', 'd' => 'Una revisión del sitio que detecta lo que impide crecer, con cada problema explicado en lenguaje claro.', 'ir' => 'auditoria-seo', 'enlace' => 'Ver auditoría SEO'],
                        ['t' => 'Plan priorizado', 'd' => 'Una hoja de ruta corta que ordena las acciones por impacto esperado y por esfuerzo para tu equipo.'],
                        ['t' => 'Revisión de contenidos', 'd' => 'Leemos los borradores antes de publicarlos y señalamos qué falta para responder a la búsqueda.'],
                        ['t' => 'Apoyo técnico', 'd' => 'Indicaciones concretas para tu programador sobre indexación, redirecciones, datos estructurados o velocidad.'],
                        ['t' => 'Decisiones difíciles', 'd' => 'Un criterio externo cuando hay que fusionar páginas, cambiar de dominio o rediseñar sin perder visibilidad.'],
                        ['t' => 'Formación práctica', 'd' => 'Sesiones sobre tu propia web para que tu equipo aprenda a leer Search Console y a detectar problemas.'],
                    ],
                ],
                [
                    'id' => 'sesion',
                    'titulo' => 'Cómo es una sesión de trabajo',
                    'texto' => [
                        'Las sesiones se hacen por videollamada en una franja que nos venga bien a los dos lados del océano. Antes de cada una nos envías lo que quieres tratar: un borrador, una caída de tráfico, una duda sobre una migración o el siguiente bloque del plan.',
                        'Durante la llamada miramos pantalla compartida con tus datos reales. Nada de diapositivas genéricas: abrimos Search Console, la página en cuestión o el informe de rastreo y decidimos juntos qué hacer.',
                        'Al terminar recibes un resumen escrito con los acuerdos, quién se encarga de cada tarea y qué revisaremos la próxima vez. Entre sesiones puedes escribirnos para dudas puntuales.',
                    ],
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Orden del día', 'd' => 'Nos mandas los temas y el material con antelación para preparar la reunión.'],
                        ['t' => 'Revisión en directo', 'd' => 'Analizamos los datos y las páginas contigo, explicando cada conclusión.'],
                        ['t' => 'Acuerdos', 'd' => 'Se fijan las tareas, su responsable y el criterio para saber si han funcionado.'],
                        ['t' => 'Seguimiento', 'd' => 'En la siguiente sesión comprobamos el resultado antes de abrir temas nuevos.'],
                    ],
                ],
                [
                    'id' => 'entregables',
                    'titulo' => 'Qué entregamos',
                    'texto' => ['Lo que recibes es tuyo y sirve aunque dejes de trabajar con nosotros:'],
                    'lista' => [
                        'El informe de diagnóstico con las incidencias ordenadas por prioridad.',
                        'Un mapa de palabras clave asignadas a cada página de tu web.',
                        'Las actas de cada sesión con decisiones y tareas pendientes.',
                        'Plantillas de briefing para que tu equipo redacte nuevos contenidos.',
                        'Una lista de comprobación para revisar cualquier página antes de publicarla.',
                    ],
                ],
                [
                    'id' => 'compromiso',
                    'titulo' => 'Sin permanencias largas ni *promesas* imposibles',
                    'texto' => [
                        'La consultoría se puede contratar por sesiones sueltas o como acompañamiento continuado, y en ambos casos puedes pararla cuando quieras. Preferimos que sigas porque el trabajo te resulta útil y no porque lo diga un contrato.',
                        'Tampoco prometemos posiciones concretas. El buscador decide los resultados y la competencia también se mueve; lo que sí garantizamos es un criterio razonado y transparente para cada recomendación.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué hace un consultor SEO?', 'r' => 'Analiza la web, define las prioridades de posicionamiento y guía al equipo que aplica los cambios. Su papel es orientar y revisar más que ejecutar.'],
                ['p' => '¿Es mejor un consultor SEO freelance o una empresa?', 'r' => 'Un profesional independiente puede ser buena opción si encaja con tu sector. Con un equipo tienes perfiles técnicos y de contenidos distintos detrás de cada recomendación.'],
                ['p' => '¿Necesito conocimientos previos de SEO?', 'r' => 'No. Basta con que alguien de tu empresa tenga tiempo para aplicar los cambios; lo demás lo aprendemos juntos sobre tu propia web.'],
                ['p' => '¿Podéis revisar el trabajo de otra agencia?', 'r' => 'Sí. Analizamos lo que se ha hecho, los informes y los enlaces conseguidos, y te damos una opinión independiente sobre qué mantener.'],
                ['p' => '¿Cuánto cuesta la consultoría SEO?', 'r' => 'Depende del número de sesiones y del tamaño de la web. Te enviamos un presupuesto después de una primera revisión de tu caso.'],
            ],
            'cierre' => [
                'titulo' => '¿Tu equipo necesita un criterio SEO externo?',
                'texto' => 'Mándanos la dirección de tu web y cuéntanos quién se ocupa hoy de ella. Te propondremos cómo sería el acompañamiento.',
            ],
        ];
    }
}
