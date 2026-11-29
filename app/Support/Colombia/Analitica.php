<?php

namespace App\Support\Colombia;

/**
 * Página /es-co/analitica-web (español de Colombia). La registra App\Support\PaisColombia::paginas().
 * Misma forma y mismas reglas que las páginas de App\Support\PaisEspana.
 *
 * Por qué este enfoque: en Colombia casi nadie busca «analítica web»; lo que
 * se busca es «google tag manager» y «google analytics 4», y casi siempre para
 * aprender a usarlos. Quien llega suele haberlo configurado ya por su cuenta y
 * no se fía de lo que ve, así que la página vende una auditoría e
 * implementación de la medición. El ángulo propio del país es WhatsApp: es el
 * canal de contacto principal y, si sus clics no se miden, la mayoría de los
 * contactos no aparece en los informes. La Ley 1581 de 2012 se menciona con
 * prudencia, sin asesorar legalmente: esa decisión es del cliente.
 */
class Analitica
{
    /** @return array<string, mixed> */
    public static function pagina(): array
    {
        return [
            'slug' => 'analitica-web',
            'equivale' => '/servicios/analytics-data',
            'nombre' => 'Analítica web',
            'actualizado' => '2026-11-29',
            'ilustracion' => 'panel',
            'servicio' => 'Analítica web',
            'meta_title' => 'Analítica web en Colombia: GA4 y Tag Manager | RankPro',
            'meta_description' => 'Auditamos e implementamos GA4 y Google Tag Manager para empresas de Colombia: conversiones de formularios, llamadas y WhatsApp, con informes en Looker Studio.',
            'h1' => 'Analítica web para empresas de Colombia: mide lo que de verdad *vende*',
            'intro' => 'Revisamos y configuramos Google Analytics 4 y Google Tag Manager para que tu empresa sepa cuántos formularios, llamadas y clics en WhatsApp llegan desde la web, y de qué canal vienen. Nuestro equipo está en México y trabaja en remoto, siempre dentro de tus propias cuentas.',
            'cta' => 'Pedir una revisión de mi analítica',
            'mensaje' => 'Hola RankPro, les escribo desde Colombia. Quiero que revisen cómo está medida mi página web en GA4 y Tag Manager.',
            'guias' => [
                'google-analytics-4' => 'Primeros pasos con Google Analytics 4',
                'que-es-google-analytics' => 'Para qué sirve Google Analytics en un negocio',
                'google-tag-manager' => 'Cómo funciona Google Tag Manager',
                'como-configurar-google-analytics' => 'Configuración básica de Analytics, paso a paso',
                'dashboards-de-google-analytics' => 'Ejemplos de tableros de datos',
                'conectar-google-ads-con-google-analytics' => 'Vincular Google Ads y Analytics sin errores',
            ],
            'secciones' => [
                [
                    'id' => 'punto-de-partida',
                    'titulo' => 'Ya instalaste GA4, pero los números no *cuadran*',
                    'texto' => [
                        'Pasa mucho. Alguien de tu equipo siguió un video, pegó el código de Google Analytics 4 en la página y creó un contenedor de Google Tag Manager. Funciona a medias: hay visitas en el informe, pero cuando preguntas cuántos clientes llegaron este mes desde la web, nadie puede responder con seguridad.',
                        'Casi nunca la culpa es de la herramienta. Lo normal es que se acumulen pequeños descuidos: un evento que se registra dos veces porque el código quedó instalado en la plantilla y también en Tag Manager, conversiones marcadas solo con abrir una página de gracias, o visitas del propio equipo contadas como si fueran de prospectos.',
                        'Por eso no empezamos agregando etiquetas. Primero revisamos qué registra hoy tu cuenta, qué registra mal y qué se está quedando por fuera.',
                    ],
                ],
                [
                    'id' => 'whatsapp',
                    'titulo' => 'Medir los clics en *WhatsApp*',
                    'texto' => [
                        'En Colombia buena parte de los clientes prefiere escribir por WhatsApp antes que llenar un formulario. Si ese botón no está medido, tus informes muestran pocas conversiones aunque el celular del área comercial no pare de sonar, y las campañas se optimizan con información incompleta.',
                        'Configuramos en Tag Manager un evento para cada botón o enlace de WhatsApp, con datos de la página y de la ubicación del botón, y lo marcamos como evento clave en GA4. Así puedes comparar qué páginas, qué anuncios y qué fuentes de tráfico generan más conversaciones.',
                        'Un clic no es una venta, y lo explicamos así en el informe. Lo que sí permite es ver tendencias reales y decidir con más criterio dónde invertir.',
                    ],
                ],
                [
                    'id' => 'que-incluye',
                    'titulo' => 'Qué hacemos en tu medición',
                    'tarjetas' => [
                        ['t' => 'Diagnóstico de la cuenta', 'd' => 'Revisamos la propiedad de GA4, el contenedor de Tag Manager y el código de tu página para encontrar duplicados, vacíos y ajustes por defecto que alteran las cifras.'],
                        ['t' => 'Mapa de conversiones', 'd' => 'Definimos contigo qué acciones cuentan para el negocio y les damos un nombre único, para que todos hablen de lo mismo.'],
                        ['t' => 'Contenedor ordenado', 'd' => 'Etiquetas, activadores y variables con nombres claros, de modo que cualquier persona entienda qué hace cada una.'],
                        ['t' => 'Formularios y llamadas', 'd' => 'Registramos el envío real del formulario, no el simple clic en el botón, y los toques en el número de teléfono desde el celular.'],
                        ['t' => 'Integraciones', 'd' => 'Conectamos GA4 con Google Ads y Search Console, y excluimos el tráfico interno de tu equipo.'],
                        ['t' => 'Informes en Looker Studio', 'd' => 'Un tablero sencillo con las métricas que importan para tu reunión de resultados, sin decenas de gráficos que nadie mira.'],
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Nuestro método de trabajo',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Acceso de lectura', 'd' => 'Nos compartes permisos en GA4 y Tag Manager y te entregamos un inventario de lo que sirve, lo que falla y lo que sobra.'],
                        ['t' => 'Prioridades', 'd' => 'Acordamos qué conversiones medir primero y qué preguntas tiene que contestar el tablero.'],
                        ['t' => 'Implementación y pruebas', 'd' => 'Corregimos o rehacemos la configuración y probamos cada evento en el modo de vista previa antes de publicarlo.'],
                        ['t' => 'Entrega', 'd' => 'Te dejamos la documentación de lo configurado y mostramos a tu equipo cómo leer los informes.'],
                    ],
                ],
                [
                    'id' => 'senales',
                    'titulo' => 'Señales de que tus datos no son *confiables*',
                    'errores' => [
                        'Google Ads reporta más conversiones de las que tu equipo comercial recibe en realidad.',
                        'Los contactos por WhatsApp no aparecen en ningún informe.',
                        'Las visitas suben o bajan de un día para otro sin ningún cambio en la página.',
                        'Nadie recuerda quién creó las etiquetas del contenedor ni para qué sirven.',
                        'Cada mes alguien copia cifras a mano en una hoja de cálculo para armar el reporte.',
                    ],
                ],
                [
                    'id' => 'datos-personales',
                    'titulo' => 'Datos personales y consentimiento',
                    'texto' => [
                        'En Colombia el tratamiento de datos personales se rige por la Ley 1581 de 2012. Nosotros no prestamos asesoría legal: configuramos la medición para que no envíe a Google datos que identifiquen a una persona, como correos o números de teléfono escritos en un formulario, y para que las etiquetas respeten el aviso de cookies si tu página tiene uno. Qué autorizaciones pedir y cómo redactar tu política lo define quien asesore a tu empresa en este tema.',
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Trabajo en remoto desde México',
                    'texto' => [
                        'No tenemos oficina en Colombia y lo decimos desde el primer mensaje. La analítica se adapta muy bien al trabajo a distancia, porque todo pasa dentro de plataformas con permisos y cada cambio en Tag Manager queda guardado en su historial de versiones.',
                    ],
                    'lista' => [
                        'Las cuentas de GA4, Tag Manager y Looker Studio siguen siendo de tu empresa.',
                        'Cada versión que publicamos lleva una nota que explica qué cambió y por qué.',
                        'Si algún día cambias de proveedor, la configuración queda documentada.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Se puede medir cuántas personas escriben por WhatsApp desde la página?', 'r' => 'Se mide el clic en el botón o enlace que abre WhatsApp, no la conversación en sí. Ese dato, cruzado con la página y la fuente de la visita, basta para comparar canales y saber qué contenido genera más contactos.'],
                ['p' => '¿Por qué GA4 y Google Ads muestran cifras distintas de conversiones?', 'r' => 'Cada plataforma atribuye con sus propias reglas y fechas, así que una diferencia moderada y estable es normal. Si la distancia crece de repente o no tiene explicación, casi siempre hay un error de configuración que vale la pena revisar.'],
                ['p' => '¿Hace falta Google Tag Manager si ya tengo GA4 instalado?', 'r' => 'No es obligatorio, pero lo recomendamos. Con Tag Manager se agregan o corrigen eventos sin tocar el código de la página y queda un registro de cada cambio, lo que facilita mantener la medición en orden.'],
                ['p' => '¿Ustedes trabajan sobre la configuración que ya tenemos?', 'r' => 'Sí, y suele ser lo más sensato, porque así se conserva el histórico de datos. Solo proponemos empezar de cero cuando la configuración actual no tiene un arreglo razonable.'],
                ['p' => '¿Qué necesitan para preparar una cotización?', 'r' => 'La dirección de tu página, qué herramientas tienes instaladas y qué te gustaría saber de tus clientes. Con eso estimamos el alcance del diagnóstico y de la implementación.'],
            ],
            'cierre' => [
                'titulo' => '¿Sabes cuántos clientes te trae tu página?',
                'texto' => 'Escríbenos con la dirección de tu sitio y la pregunta que tus datos no logran responder. Te contamos qué revisaríamos primero y cómo lo haríamos.',
            ],
        ];
    }
}
