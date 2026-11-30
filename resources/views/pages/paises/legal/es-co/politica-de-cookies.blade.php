{{--
    Política de cookies para Colombia.

    Colombia no tiene una ley específica de cookies: cuando una cookie permite
    identificar a una persona, lo que recoge es un dato personal y se rige por
    la Ley 1581 de 2012 (autorización previa, expresa e informada). Por eso se
    pide igual que en España, con el banner y Consent Mode en «denied».

    El inventario es el MISMO que el de la política de España (ver su docblock:
    lo que carga el código de verdad, components/analytics/* y
    App\Support\Medicion), más el píxel de Meta, que aún no está instalado y se
    lista como «se activará próximamente». Si cambia una cookie, hay que
    cambiarla en las dos.
    Nombre y duración de la sesión y días del consentimiento salen de la
    configuración para que la tabla no se desfase.
--}}
@extends('pages.paises.legal._marco')

@php
    $urlPolitica = \App\Support\PaisesLegal::url('es-co', 'politica-de-privacidad');
    $minutosSesion = (int) config('session.lifetime');
    $duracionSesion = $minutosSesion % 60 === 0
        ? ($minutosSesion / 60).' '.($minutosSesion === 60 ? 'hora' : 'horas')
        : $minutosSesion.' minutos';
    $diasConsentimiento = (int) config('analytics.consent_dias');
@endphp

@section('indice')
    <li><a href="#que-son">Qué son las cookies</a></li>
    <li><a href="#marco">Marco legal en Colombia</a></li>
    <li><a href="#cookies">Cookies que usamos</a></li>
    <li><a href="#consentimiento">Cómo pedimos su autorización</a></li>
    <li><a href="#cambiar">Cómo cambiar o revocar su decisión</a></li>
    <li><a href="#navegador">Cómo borrar las cookies en su navegador</a></li>
    <li><a href="#cambios">Cambios en esta política</a></li>
@endsection

@section('texto')
    <h2 id="que-son">1. Qué son las cookies</h2>
    <p>
        Una cookie es un pequeño archivo que un sitio web guarda en su navegador para recordar
        información entre páginas o entre visitas. Esta política se aplica también a tecnologías
        parecidas, como el almacenamiento local del navegador (localStorage).
    </p>
    <p>
        Según quién las gestiona, son <strong>propias</strong> (las gestiona RankPro) o
        <strong>de terceros</strong> (las gestiona otra empresa, como Google). Según su finalidad,
        pueden ser <strong>técnicas</strong>, necesarias para que el sitio funcione, o
        <strong>analíticas</strong> y <strong>publicitarias</strong>, que solo usamos si usted las
        acepta.
    </p>

    <h2 id="marco">2. Marco legal en Colombia</h2>
    <p>
        En Colombia no hay una ley específica sobre cookies. Cuando la información que recogen
        permite identificar a una persona, es un dato personal y su tratamiento se rige por la Ley
        1581 de 2012, que exige una autorización previa, expresa e informada. Por eso no activamos
        las cookies analíticas ni publicitarias hasta que usted las acepta, y el tratamiento de esos
        datos se explica en nuestra <a href="{{ $urlPolitica }}">política de tratamiento de datos
        personales</a>.
    </p>
    {{-- Criterio prudente (para el abogado): no se encontró en sic.gov.co una guía o circular
         específica sobre cookies (búsqueda 2026-11-30); se aplica la regla general de autorización
         previa, expresa e informada de la Ley 1581 (art. 9) a toda cookie no técnica. --}}

    <h2 id="cookies">3. Cookies que usamos</h2>
    <p><strong>Técnicas (necesarias para el funcionamiento)</strong></p>
    <div class="legal-tabla">
        <table>
            <thead>
                <tr>
                    <th scope="col">Nombre</th>
                    <th scope="col">Proveedor</th>
                    <th scope="col">Finalidad</th>
                    <th scope="col">Duración</th>
                    <th scope="col">Tipo</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>{{ config('session.cookie') }}</code></td>
                    <td>RankPro</td>
                    <td>Mantener la sesión de navegación y proteger los formularios.</td>
                    <td>{{ $duracionSesion }}</td>
                    <td>Propia, técnica</td>
                </tr>
                <tr>
                    <td><code>XSRF-TOKEN</code></td>
                    <td>RankPro</td>
                    <td>Seguridad: evitar que otro sitio envíe formularios a su nombre.</td>
                    <td>{{ $duracionSesion }}</td>
                    <td>Propia, técnica</td>
                </tr>
                <tr>
                    <td><code>rankpro_consent</code> (localStorage)</td>
                    <td>RankPro</td>
                    <td>Recordar si aceptó o rechazó las cookies, para no volver a preguntarle.</td>
                    <td>{{ $diasConsentimiento }} días</td>
                    <td>Propia, técnica</td>
                </tr>
            </tbody>
        </table>
    </div>

    <p><strong>Analíticas (solo si las acepta)</strong></p>
    <div class="legal-tabla">
        <table>
            <thead>
                <tr>
                    <th scope="col">Nombre</th>
                    <th scope="col">Proveedor</th>
                    <th scope="col">Finalidad</th>
                    <th scope="col">Duración</th>
                    <th scope="col">Tipo</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>_ga</code></td>
                    <td>Google (Google Analytics 4)</td>
                    <td>Distinguir visitantes para elaborar estadísticas de uso del sitio.</td>
                    <td>2 años</td>
                    <td>De terceros, en nuestro dominio</td>
                </tr>
                <tr>
                    <td><code>_ga_30QMSCD8G5</code></td>
                    <td>Google (Google Analytics 4)</td>
                    <td>Mantener el estado de la sesión de medición.</td>
                    <td>2 años</td>
                    <td>De terceros, en nuestro dominio</td>
                </tr>
                <tr>
                    <td><code>_clck</code></td>
                    <td>Microsoft (Microsoft Clarity)</td>
                    <td>Reconocer visitas repetidas con un identificador anónimo de Clarity.</td>
                    <td>1 año</td>
                    <td>De terceros, en nuestro dominio</td>
                </tr>
                <tr>
                    <td><code>_clsk</code></td>
                    <td>Microsoft (Microsoft Clarity)</td>
                    <td>Unir las páginas de una misma visita en una sola grabación de sesión.</td>
                    <td>1 día</td>
                    <td>De terceros, en nuestro dominio</td>
                </tr>
                <tr>
                    <td><code>CLID</code>, <code>MUID</code>, <code>ANONCHK</code>, <code>MR</code>, <code>SM</code></td>
                    <td>Microsoft (dominios como <code>clarity.ms</code> y <code>bing.com</code>)</td>
                    <td>Identificar el navegador en los servicios de Microsoft y sincronizar ese identificador entre sus dominios.</td>
                    <td>De la sesión hasta 1 año</td>
                    <td>De terceros, en dominios de Microsoft</td>
                </tr>
            </tbody>
        </table>
    </div>

    <p><strong>Publicitarias (solo si las acepta)</strong></p>
    <div class="legal-tabla">
        <table>
            <thead>
                <tr>
                    <th scope="col">Nombre</th>
                    <th scope="col">Proveedor</th>
                    <th scope="col">Finalidad</th>
                    <th scope="col">Duración</th>
                    <th scope="col">Tipo</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><code>_gcl_au</code></td>
                    <td>Google (Google Ads)</td>
                    <td>Medir qué visitas de nuestros anuncios terminan en un contacto (conversiones). <strong>Solo si activamos la medición de Google Ads; hoy no se usan.</strong></td>
                    <td>90 días</td>
                    <td>De terceros, en nuestro dominio</td>
                </tr>
                <tr>
                    <td><code>_gcl_aw</code></td>
                    <td>Google (Google Ads)</td>
                    <td>Guardar el identificador del clic en un anuncio para atribuirle la conversión. <strong>Solo si activamos la medición de Google Ads; hoy no se usan.</strong></td>
                    <td>90 días</td>
                    <td>De terceros, en nuestro dominio</td>
                </tr>
                <tr>
                    <td><code>IDE</code>, <code>test_cookie</code></td>
                    <td>Google (doubleclick.net)</td>
                    <td>Remarketing: mostrar anuncios a quien ya visitó el sitio y medir su eficacia. <strong>Solo si activamos la medición de Google Ads; hoy no se usan.</strong></td>
                    <td>13 meses (<code>IDE</code>) y 15 minutos (<code>test_cookie</code>)</td>
                    <td>De terceros, en dominio de Google</td>
                </tr>
                <tr>
                    <td><code>_fbp</code></td>
                    <td>Meta Platforms (píxel de Meta)</td>
                    <td>Medir qué visitas de nuestros anuncios en Facebook e Instagram terminan en un contacto y mostrar anuncios a quien ya visitó el sitio. <strong>Se activará próximamente; solo se carga si usted la acepta.</strong></td>
                    <td>90 días</td>
                    <td>De terceros, en nuestro dominio</td>
                </tr>
                <tr>
                    <td><code>fr</code></td>
                    <td>Meta Platforms (píxel de Meta)</td>
                    <td>Mostrar anuncios en Facebook e Instagram y medir su eficacia. <strong>Se activará próximamente; solo se carga si usted la acepta.</strong></td>
                    <td>90 días</td>
                    <td>De terceros, en dominio de Meta</td>
                </tr>
            </tbody>
        </table>
    </div>
    <p>
        Revisamos el contenedor de Google Tag Manager el 29 de noviembre de 2026: la versión
        publicada carga Google Analytics 4 y Microsoft Clarity, este último para ver mapas de calor y
        grabaciones anónimas de las visitas (oculta lo que se escribe en los formularios). Si añadimos otra herramienta, actualizaremos esta
        lista con sus cookies.
    </p>
    <p>
        Las duraciones de Google, Microsoft y Meta son las habituales que indican los propios proveedores y
        pueden cambiar. Puede consultar cómo usa Google las cookies en su política de privacidad
        (policies.google.com), y Meta en su política de cookies, e impedir la medición de Google
        Analytics en todos los sitios con su complemento de inhabilitación para navegadores.
    </p>
    <p>
        Aparte del píxel de Meta, no usamos botones ni complementos de redes sociales ni videos incrustados, y las tipografías se sirven desde
        nuestro propio servidor, sin peticiones a Google Fonts. Los enlaces a WhatsApp solo abren la
        aplicación: no instalan cookies en este sitio.
    </p>

    <h2 id="consentimiento">4. Cómo pedimos su autorización</h2>
    <p>
        La primera vez que entra, un banner le pregunta si acepta las cookies analíticas y
        publicitarias. Tiene dos botones del mismo tamaño y estilo, «Rechazar» y «Aceptar»: rechazar
        es tan fácil como aceptar y no le impide usar ninguna parte del sitio. Si cierra la página
        sin elegir, no instalamos ninguna cookie que necesite su autorización.
    </p>
    <p>
        Usamos el modo de consentimiento de Google (Consent Mode v2) con todo denegado por defecto:
        hasta que pulse «Aceptar», las etiquetas de Google no escriben ni leen cookies. Aun sin
        aceptar, pueden enviar a Google avisos sin cookies ni identificadores (por ejemplo, que se
        vio una página), que Google usa de forma agregada para estimar resultados. Su decisión se
        guarda {{ $diasConsentimiento }} días; después volvemos a preguntarle.
    </p>

    <h2 id="cambiar">5. Cómo cambiar o revocar su decisión</h2>
    <p>
        Puede cambiar de opinión cuando quiera con el botón <strong>«Configurar cookies»</strong>
        que está al pie de todas las páginas: vuelve a abrir el banner y puede elegir de nuevo.
        Si antes aceptó y ahora rechaza, dejamos de usar las cookies analíticas y publicitarias y
        borramos las que Google y Microsoft Clarity hayan guardado en nuestro dominio (<code>_ga</code>, <code>_clck</code>, <code>_clsk</code>,
        <code>_ga_30QMSCD8G5</code> y, si llegamos a activar Google Ads, <code>_gcl_*</code>). Las que Google, Microsoft y Meta guardan en sus
        propios dominios, como <code>IDE</code>, <code>MUID</code> o <code>fr</code>, solo puede borrarlas desde su
        navegador. Cuando activemos el píxel de Meta, al rechazar borraremos también la cookie
        <code>_fbp</code> que guarda en nuestro dominio.
    </p>
    {{-- Pendiente técnico: hoy COOKIES_DE_MEDICION en resources/js/modules/consent.js no incluye
         _fbp. Hay que añadirla antes de instalar el píxel para que esta frase sea cierta. --}}

    <h2 id="navegador">6. Cómo borrar las cookies en su navegador</h2>
    <p>
        También puede bloquear o borrar las cookies desde la configuración de su navegador. La ruta
        cambia según la versión, pero suele estar en el apartado de privacidad:
    </p>
    <ul>
        <li><strong>Google Chrome:</strong> Configuración › Privacidad y seguridad › Cookies de terceros, o Eliminar datos de navegación.</li>
        <li><strong>Mozilla Firefox:</strong> Ajustes › Privacidad y seguridad › Cookies y datos del sitio.</li>
        <li><strong>Safari (Mac):</strong> Ajustes › Privacidad › Gestionar datos de sitios web.</li>
        <li><strong>Safari (iPhone y iPad):</strong> Ajustes › Apps › Safari › Avanzado › Datos de sitios web.</li>
        <li><strong>Microsoft Edge:</strong> Configuración › Cookies y permisos del sitio.</li>
    </ul>
    <p>
        Si bloquea todas las cookies, algunas funciones que dependen de las técnicas, como enviar un
        formulario, pueden dejar de funcionar.
    </p>

    <h2 id="cambios">7. Cambios en esta política</h2>
    <p>
        Actualizaremos esta política cuando cambien las herramientas que usamos y lo indicaremos con
        la fecha de arriba. Para cualquier duda, escríbanos a
        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>.
    </p>
@endsection
