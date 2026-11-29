<?php

namespace App\Support\Espana;

/**
 * Página /es-es/analitica-web (español de España). La registra App\Support\PaisEspana::paginas().
 * Misma forma y mismas reglas que las páginas de PaisEspana.
 *
 * Por qué este enfoque: en España se busca mucho «google tag manager», «looker
 * studio» y «google analytics 4», casi siempre para aprender la herramienta.
 * Quien llega aquí suele haberlo intentado ya por su cuenta, así que la página
 * vende una auditoría e implantación de la medición a alguien que no se fía de
 * sus datos. El consentimiento de cookies (RGPD/LSSI, Consent Mode v2) es el
 * ángulo propio del país; se explica sin asesorar legalmente, porque esa
 * decisión es del responsable de protección de datos del cliente.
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
            'meta_title' => 'Analítica Web: GA4, Tag Manager y Looker Studio | RankPro',
            'meta_description' => 'Auditoría e implantación de analítica web para empresas de España: Google Analytics 4, Tag Manager, Consent Mode v2 e informes claros en Looker Studio.',
            'h1' => 'Analítica web para empresas de España: datos en los que poder *confiar*',
            'intro' => 'Revisamos e implantamos tu medición con Google Analytics 4, Google Tag Manager y Looker Studio, para que cada cifra del informe responda a algo que ocurrió de verdad en tu web. Trabajamos en remoto desde México y dentro de tus propias cuentas.',
            'cta' => 'Pedir una auditoría de analítica',
            'mensaje' => 'Hola RankPro, escribo desde España y quiero revisar la analítica de mi web.',
            'guias' => [
                'google-analytics-4' => 'Guía de Google Analytics 4',
                'google-tag-manager' => 'Guía de Google Tag Manager',
                'dashboards-de-google-analytics' => 'Ideas para tus paneles de datos',
            ],
            'secciones' => [
                [
                    'id' => 'punto-de-partida',
                    'titulo' => 'Si ya lo has intentado por tu cuenta',
                    'texto' => [
                        'Es habitual: alguien del equipo vio un tutorial, instaló GA4, creó un contenedor de Tag Manager y montó un par de gráficos. Luego llega la primera pregunta seria, y cada herramienta da una respuesta distinta.',
                        'El problema rara vez es la herramienta. Suele ser una suma de decisiones pequeñas que nadie apuntó: una etiqueta que se dispara dos veces, un evento con tres nombres diferentes, el tráfico de la propia oficina mezclado con el de los clientes o un formulario que cuenta como enviado aunque falle la validación.',
                        'Nuestro trabajo empieza por ahí. Antes de añadir nada, comprobamos qué mide hoy tu cuenta, qué mide mal y qué no mide en absoluto.',
                    ],
                ],
                [
                    'id' => 'que-hacemos',
                    'titulo' => 'Qué incluye el servicio de *analítica web*',
                    'tarjetas' => [
                        ['t' => 'Auditoría de la medición', 'd' => 'Repasamos la propiedad de GA4, el contenedor y la web en busca de duplicados, huecos y configuraciones por defecto que distorsionan los datos.'],
                        ['t' => 'Plan de medición', 'd' => 'Un documento corto que fija qué acciones son objetivo del negocio, cómo se llaman y dónde se registran.'],
                        ['t' => 'Google Tag Manager', 'd' => 'Etiquetas, activadores y variables ordenados con nombres coherentes, para que otra persona pueda entender el contenedor sin preguntarte.'],
                        ['t' => 'Google Analytics 4', 'd' => 'Eventos clave, filtros de tráfico interno, retención de datos y vinculación con Google Ads y Search Console bien resueltos.'],
                        ['t' => 'Conversiones verificadas', 'd' => 'Cada formulario, clic de llamada o compra se prueba en modo de depuración antes de darlo por bueno.'],
                        ['t' => 'Informes en Looker Studio', 'd' => 'Paneles con pocas métricas y bien elegidas, pensados para la reunión en la que se decide dónde poner el presupuesto.'],
                    ],
                ],
                [
                    'id' => 'cookies',
                    'titulo' => 'Consentimiento de cookies y Consent Mode v2',
                    'texto' => [
                        'En España la analítica no funciona igual que en otros mercados. El RGPD y la LSSI obligan a pedir permiso antes de usar cookies que no sean necesarias, y una parte de tus visitantes las rechaza. Esas visitas no desaparecen, pero se registran con mucha menos información.',
                        'Google ofrece el Consent Mode v2 para que sus etiquetas respeten la elección de cada persona: si no hay permiso, GA4 y Google Ads reciben señales limitadas y sin cookies. Que esté bien conectado con tu banner influye en lo que ves en los informes y en cómo aprenden tus campañas.',
                        'Aquí conviene ser claros sobre el reparto de papeles. Nosotros configuramos las etiquetas para que obedezcan a tu herramienta de consentimiento y comprobamos que lo hacen. Qué cookies pedir, cómo redactar el aviso y qué base legal aplicar lo decide quien asesora a tu empresa en protección de datos.',
                    ],
                ],
                [
                    'id' => 'proceso',
                    'titulo' => 'Cómo trabajamos la medición',
                    'ordenada' => true,
                    'tarjetas' => [
                        ['t' => 'Accesos y diagnóstico', 'd' => 'Nos das permisos de lectura y te devolvemos un inventario de lo que funciona, lo que falla y lo que sobra.'],
                        ['t' => 'Acuerdo de objetivos', 'd' => 'Elegimos contigo qué conversiones importan y qué preguntas debe contestar el informe.'],
                        ['t' => 'Implantación', 'd' => 'Corregimos o rehacemos el contenedor y la propiedad, en un entorno de pruebas cuando la web lo permite.'],
                        ['t' => 'Validación y traspaso', 'd' => 'Comprobamos cada evento, entregamos la documentación y enseñamos a tu equipo a leer el panel.'],
                    ],
                ],
                [
                    'id' => 'senales',
                    'titulo' => 'Síntomas de una medición *poco fiable*',
                    'errores' => [
                        'La tasa de rebote o de interacción cambia de golpe sin que hayas tocado la web.',
                        'Google Ads informa de más conversiones que solicitudes reales tiene tu equipo comercial.',
                        'Nadie sabe quién creó las etiquetas ni para qué sirve la mitad de ellas.',
                        'El informe mensual se prepara copiando cifras a mano en una hoja de cálculo.',
                    ],
                ],
                [
                    'id' => 'remoto',
                    'titulo' => 'Un equipo en México para tus datos en España',
                    'texto' => [
                        'No tenemos oficina en España y lo decimos desde la primera conversación. La analítica se presta bien al trabajo en remoto: todo ocurre dentro de herramientas a las que se accede con permisos, y cada cambio queda registrado en el historial de versiones del contenedor.',
                    ],
                    'lista' => [
                        'La propiedad de GA4, el contenedor y los informes pertenecen a tu empresa.',
                        'Cada versión publicada en Tag Manager lleva una nota que explica el cambio.',
                    ],
                ],
            ],
            'faqs' => [
                ['p' => '¿Por qué GA4 y Google Ads no coinciden en las conversiones?', 'r' => 'Porque cada plataforma atribuye con sus propias reglas, ventanas y fechas, y el consentimiento de cookies añade otra diferencia. Una distancia moderada y estable es normal; una que crece o cambia sin motivo suele indicar un fallo de configuración que merece revisarse.'],
                ['p' => '¿Necesito Tag Manager si ya tengo GA4 instalado?', 'r' => 'No es obligatorio, pero lo recomendamos. Tag Manager permite añadir y corregir etiquetas sin tocar el código de la web y deja un historial de cada cambio, lo que facilita mucho mantener la medición con el tiempo.'],
                ['p' => '¿Os encargáis del banner de cookies y de la parte legal?', 'r' => 'No asesoramos en materia legal. Conectamos las etiquetas con la herramienta de consentimiento que uses y verificamos que respetan cada elección. El texto del aviso y las decisiones sobre qué cookies pedir corresponden a quien lleve vuestra protección de datos.'],
                ['p' => '¿Podéis trabajar con la analítica que ya tenemos?', 'r' => 'Sí, y suele ser lo más sensato. Conservamos el histórico de la propiedad, corregimos lo que falla y solo proponemos empezar de cero cuando la configuración actual no tiene arreglo razonable.'],
                ['p' => '¿Qué hace falta para que preparéis un presupuesto?', 'r' => 'La dirección de tu web, qué herramientas tienes instaladas y qué te gustaría saber de tus clientes. Con eso valoramos el alcance de la auditoría y de la implantación.'],
            ],
            'cierre' => [
                'titulo' => '¿Te fías de lo que dice tu informe?',
                'texto' => 'Escríbenos con tu web y la duda que no consigues resolver con tus datos actuales. Te diremos qué revisaríamos primero.',
            ],
        ];
    }
}
