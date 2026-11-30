<?php

namespace App\Support\Espana;

/**
 * Página /es-es/auditoria-seo (español de España). La registra App\Support\PaisEspana::paginas().
 * Misma forma y mismas reglas que las páginas de PaisEspana.
 *
 * Plan de contenido 2026-11-29 (ES-04). No tiene equivalente en México: cuelga
 * de /es-es/agencia-seo (`padre`), que la enlaza desde «Más sobre…».
 */
class AuditoriaSeo
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'auditoria-seo',
            'equivale' => null,
            'padre' => 'agencia-seo',
            'nombre' => 'Auditoría SEO',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'velocidad',
            'servicio' => 'Auditoría SEO',
            'meta_title' => 'Auditoría SEO para Webs de Empresa en España | RankPro',
            'meta_description' => 'Auditoría SEO técnica, de contenidos y de enlaces con un plan de acción priorizado. Para pymes y tiendas online de España. Pide la tuya.',
            'h1' => '*Auditoría SEO* para webs de empresa',
            'intro' => 'Una auditoría SEO te dice por qué tu web no aparece donde debería y qué conviene arreglar antes. Revisamos la parte técnica, los contenidos y los enlaces de webs corporativas y tiendas online de España, y lo traducimos en un plan que tu equipo pueda aplicar. Lo hacemos en remoto desde México.',
            'cta' => 'Pedir auditoría SEO',
            'mensaje' => 'Hola RankPro, escribo desde España y quiero una auditoría SEO de mi web.',
            'guias' => [
                'como-hacer-posicionamiento-seo' => 'Cómo hacer posicionamiento SEO paso a paso',
                'herramientas-seo' => 'Herramientas SEO',
            ],
            'secciones' => [
                [
                    'id' => 'revisa',
                    'titulo' => 'Qué revisa la *auditoría*',
                    'texto' => [
                        'Un análisis SEO serio no se limita a pasar una herramienta automática y exportar cientos de avisos. Esas herramientas ayudan, pero mezclan problemas graves con detalles sin importancia y no saben qué páginas te dan dinero. Nosotros cruzamos sus datos con Search Console, con la analítica y con una lectura humana de la web.',
                        'La auditoría SEO web se divide en cuatro bloques. Cada uno responde a una pregunta distinta: si Google puede leer tu sitio, si entiende de qué trata cada página, si esas páginas responden bien a quien busca y si el resto de internet te considera una fuente fiable.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Rastreo e indexación', 'd' => 'Robots, mapas del sitio, etiquetas canónicas, páginas bloqueadas por error y direcciones que el buscador ignora.'],
                        ['t' => 'Arquitectura', 'd' => 'Cómo se reparten los enlaces internos, qué páginas quedan huérfanas y si cada búsqueda tiene una sola página que la atienda.'],
                        ['t' => 'Rendimiento', 'd' => 'Velocidad de carga y estabilidad visual con datos reales de usuarios, priorizando las plantillas que más visitas reciben.'],
                        ['t' => 'Contenidos', 'd' => 'Textos finos, duplicados o desactualizados, títulos repetidos y páginas que compiten entre sí por la misma consulta.'],
                        ['t' => 'Autoridad', 'd' => 'Perfil de enlaces entrantes, menciones de la marca y posibles enlaces artificiales que convenga revisar.'],
                        ['t' => 'Medición', 'd' => 'Si Search Console y la analítica están bien conectadas y si los contactos desde el buscador se registran.'],
                    ],
                ],
                [
                    'id' => 'recibes',
                    'titulo' => 'Qué recibes al final',
                    'texto' => [
                        'El resultado no es un PDF interminable. Te entregamos un documento que se puede leer en una sentada, con un resumen para dirección al principio y el detalle técnico después, para quien tenga que aplicarlo.',
                        'Cada incidencia lleva tres datos: qué ocurre, por qué importa y cómo se corrige. Además indicamos quién debería encargarse, sea tu programador, tu equipo de contenidos o nosotros, y el orden en que conviene abordarlas.',
                    ],
                    'lista' => [
                        'Resumen ejecutivo con los problemas que más frenan el crecimiento.',
                        'Listado de incidencias con ejemplos de direcciones afectadas.',
                        'Plan de acción priorizado por impacto y esfuerzo.',
                        'Instrucciones técnicas listas para pasar a tu desarrollador.',
                        'Una videollamada para explicar el informe y resolver dudas.',
                    ],
                ],
                [
                    'id' => 'como',
                    'titulo' => 'Cómo la hacemos',
                    'texto' => ['El trabajo es remoto de principio a fin: el equipo está en México y solo necesitamos accesos de lectura a tus herramientas.'],
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Accesos y contexto', 'd' => 'Nos das acceso de lectura a Search Console y a la analítica, y nos cuentas qué servicios o productos te interesan más.'],
                        ['t' => 'Rastreo completo', 'd' => 'Recorremos la web como lo haría un buscador y guardamos una foto de su estado para compararla después.'],
                        ['t' => 'Análisis manual', 'd' => 'Revisamos a mano las páginas clave y las de la competencia que te supera en las búsquedas importantes.'],
                        ['t' => 'Informe y explicación', 'd' => 'Redactamos el documento y lo repasamos contigo por videollamada, sin tecnicismos innecesarios.'],
                    ],
                ],
                [
                    'id' => 'despues',
                    'titulo' => 'Después de la auditoría',
                    'texto' => [
                        'Con el informe en la mano tienes tres opciones, y todas son válidas. Puedes aplicarlo con tu propio equipo o con el proveedor que mantiene tu web; las instrucciones están pensadas para que no dependas de nosotros.',
                        'También puedes pedirnos que acompañemos a tu equipo mientras ejecuta los cambios, en formato de consultoría con sesiones periódicas. O puedes encargarnos el trabajo completo como agencia, y en ese caso la auditoría se convierte en el punto de partida del proyecto.',
                        'Si tu web ha sufrido una migración reciente, un cambio de dominio o una caída brusca de tráfico, la auditoría se centra primero en ese episodio, porque suele haber pocas causas y conviene encontrarlas pronto.',
                    ],
                    'tarjetas' => [
                        ['t' => 'Acompañamiento', 'd' => 'Sesiones de revisión para que tu equipo aplique el plan con criterio.', 'ir' => 'consultor-seo', 'enlace' => 'Ver consultoría SEO'],
                        ['t' => 'Servicio completo', 'd' => 'Nos ocupamos de ejecutar el plan y de medir sus efectos mes a mes.', 'ir' => 'agencia-seo', 'enlace' => 'Ver agencia SEO'],
                    ],
                ],
                [
                    'id' => 'malas',
                    'titulo' => 'Cómo reconocer una auditoría *poco útil*',
                    'errores' => [
                        'Se limita a copiar los avisos de una herramienta automática.',
                        'Pone al mismo nivel un error de indexación y una imagen sin texto alternativo.',
                        'No dice qué páginas concretas están afectadas.',
                        'No tiene en cuenta qué partes de la web generan negocio.',
                        'Termina sin un orden claro para empezar a corregir.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Qué es una auditoría SEO?', 'r' => 'Es una revisión de la web que detecta qué impide posicionarla mejor en los buscadores y propone cómo corregirlo, ordenado por prioridad.'],
                ['p' => '¿Sirve también para tiendas online?', 'r' => 'Sí. En una tienda se presta especial atención a las categorías, los filtros que generan direcciones duplicadas y las fichas de producto.'],
                ['p' => '¿Qué accesos necesitáis?', 'r' => 'Acceso de lectura a Search Console y a la analítica. No necesitamos tocar tu gestor de contenidos para hacer la auditoría.'],
                ['p' => '¿Aplicáis vosotros los cambios?', 'r' => 'Si lo prefieres, sí. Pero el informe está redactado para que tu equipo o tu proveedor web puedan aplicarlo sin nosotros.'],
                ['p' => '¿De qué depende el presupuesto de la auditoría?', 'r' => 'Del tamaño de la web, del número de plantillas distintas y de si es una tienda online. Te lo preparamos después de ver tu sitio.'],
            ],
            'cierre' => [
                'titulo' => '¿Quieres saber qué está frenando tu web?',
                'texto' => 'Envíanos la dirección de tu sitio y cuéntanos si ha habido algún cambio reciente. Con eso te decimos qué alcance tendría la auditoría.',
            ],
        ];
    }
}
