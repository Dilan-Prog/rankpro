{{--
    Política de privacidad para Chile: Ley 19.628 sobre protección de la vida
    privada, tal como queda reformada por la Ley 21.719 (Diario Oficial del 13 de
    diciembre de 2024), que crea la Agencia de Protección de Datos Personales.

    Se redacta para el régimen nuevo (bases de licitud, derechos de acceso,
    rectificación, supresión, oposición, portabilidad y bloqueo, Agencia) porque
    es el que rige o va a regir, y cumplirlo desde ya no tiene costo. Pero su
    entrada en vigencia NO es segura: la ley fijaba el 1 de diciembre de 2026 y en
    noviembre de 2026 el Congreso despachó un proyecto que la posterga (al 15 de
    octubre de 2027, según la Cámara) y que aún no estaba publicado. Por eso el
    texto no afirma una fecha y la deja en [COMPLETAR], y la reclamación ante la
    Agencia convive con la vía judicial actual (art. 16 de la Ley 19.628).

    Puntos delicados, todos con [COMPLETAR: verificar con abogado]: aplicación
    territorial a un responsable extranjero (art. 1 bis), representante en Chile
    (art. 10, que un proyecto posterior propone eliminar), plazos de respuesta y
    de reclamación, y la garantía de las transferencias a México y Estados Unidos,
    que no tienen declaración de adecuación de la Agencia (art. 27 y 28).

    Encargados y plazos de conservación: los mismos que en Colombia y España.
    Se tutea, como en las páginas comerciales de Chile.
--}}
@extends('pages.paises.legal._marco')

@php
    $urlCookies = \App\Support\PaisesLegal::url('es-cl', 'politica-de-cookies');
    $urlTerminos = \App\Support\PaisesLegal::url('es-cl', 'terminos-y-condiciones');
@endphp

@section('indice')
    <li><a href="#responsable">Responsable del tratamiento</a></li>
    <li><a href="#marco">Marco legal y ámbito</a></li>
    <li><a href="#datos">Qué datos tratamos</a></li>
    <li><a href="#finalidades">Finalidades y bases de licitud</a></li>
    <li><a href="#sensibles">Datos sensibles y de menores</a></li>
    <li><a href="#destinatarios">Destinatarios y encargados</a></li>
    <li><a href="#transferencias">Transferencias internacionales</a></li>
    <li><a href="#conservacion">Plazos de conservación</a></li>
    <li><a href="#derechos">Tus derechos</a></li>
    <li><a href="#ejercicio">Cómo ejercerlos y plazos de respuesta</a></li>
    <li><a href="#reclamacion">Reclamación ante la autoridad</a></li>
    <li><a href="#seguridad">Seguridad y decisiones automatizadas</a></li>
    <li><a href="#cambios">Cambios en esta política</a></li>
@endsection

@section('texto')
    <h2 id="responsable">1. Responsable del tratamiento</h2>
    <ul>
        <li><strong>Responsable:</strong> Dilan Yovani García González, persona física con nombre comercial «RankPro».</li>
        <li><strong>Identificación tributaria:</strong> RFC GAGD0501272L4 (México).</li>
        <li><strong>Domicilio:</strong> calle Pascual Ortiz Rubio 7, colonia Los Presidentes, C.P. 62980, Tlaquiltenango, Morelos, México.</li>
        <li><strong>Correo electrónico:</strong> <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a></li>
        <li><strong>Teléfono:</strong> <a href="tel:+525562230266">+52 55 6223 0266</a></li>
        <li><strong>Quién atiende tus solicitudes:</strong> la Administración de RankPro.</li>
        <li><strong>Representante en Chile:</strong> [COMPLETAR: verificar con abogado si un responsable sin establecimiento en Chile debe designar un representante o un medio de contacto en Chile (art. 10 de la Ley 19.628 reformada) y, si es así, sus datos.]</li>
        <li><strong>Delegado de protección de datos:</strong> no lo hemos designado; la ley lo prevé como voluntario. [COMPLETAR: verificar con abogado.]</li>
    </ul>

    <h2 id="marco">2. Marco legal y ámbito</h2>
    <p>
        RankPro es una agencia de marketing digital con su equipo en México que presta servicios en
        remoto a empresas y personas de Chile. Tratamos los datos de las personas que están en Chile
        conforme a la Ley 19.628 sobre protección de la vida privada y a su reforma, la
        <strong>Ley 21.719</strong>, que actualiza los derechos de los titulares y crea la Agencia de
        Protección de Datos Personales.
    </p>
    <p>
        La Ley 21.719 entra en vigencia en la fecha que fija la ley: [COMPLETAR: confirmar la fecha de
        entrada en vigencia de la Ley 21.719. Era el 1 de diciembre de 2026, pero en noviembre de 2026
        el Congreso despachó un proyecto que la posterga y que estaba pendiente de publicación en el
        Diario Oficial]. Hasta esa fecha rige la Ley 19.628 en su texto anterior. Para no tener que
        cambiar de reglas dos veces, aplicamos desde ya los estándares del régimen nuevo.
    </p>
    <p>
        Entendemos que la ley nos alcanza aunque no tengamos establecimiento en Chile, porque
        ofrecemos nuestros servicios a personas que están allí (art. 1 bis de la Ley 19.628
        reformada). [COMPLETAR: verificar con abogado la aplicación territorial a un responsable
        extranjero.]
    </p>

    <h2 id="datos">3. Qué datos tratamos</h2>
    <ul>
        <li><strong>Datos de contacto</strong> que nos das al escribirnos por correo electrónico, WhatsApp, teléfono o el formulario de reservas: nombre, correo, número de celular, empresa y lo que nos cuentes en el mensaje. Si nos escribes por WhatsApp, tratamos también tu número y tu nombre de perfil.</li>
        <li><strong>Datos de clientes</strong>, si llegas a contratar: los de las personas de contacto, la propuesta y el contrato, las comunicaciones del proyecto y los accesos que nos des a tus cuentas (Google Ads, Analytics, Search Console, redes sociales, sitio web).</li>
        <li><strong>Datos de facturación:</strong> nombre o razón social, RUT, dirección, montos y pagos.</li>
        <li><strong>Datos de navegación</strong>, solo si aceptas las cookies analíticas o publicitarias: páginas visitadas, cómo llegaste al sitio, dispositivo, navegador e identificadores de cookies. El detalle está en la <a href="{{ $urlCookies }}">política de cookies</a>. Además, nuestro servidor registra de forma técnica la dirección IP y la petición para mantener la seguridad del sitio.</li>
    </ul>

    <h2 id="finalidades">4. Finalidades y bases de licitud</h2>
    <p>Solo tratamos tus datos cuando tenemos una base de licitud que lo permite (arts. 12 y 13 de la Ley 19.628 reformada):</p>
    <div class="legal-tabla">
        <table>
            <thead>
                <tr>
                    <th scope="col">Finalidad</th>
                    <th scope="col">Base de licitud</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Responder tus consultas y prepararte una propuesta o cotización.</td>
                    <td>Medidas precontractuales adoptadas a tu solicitud.</td>
                </tr>
                <tr>
                    <td>Prestar los servicios contratados y gestionar la relación con el cliente.</td>
                    <td>Celebración y ejecución del contrato.</td>
                </tr>
                <tr>
                    <td>Facturar, llevar la contabilidad y cumplir las obligaciones tributarias.</td>
                    <td>Cumplimiento de una obligación legal.</td>
                </tr>
                <tr>
                    <td>Enviarte información sobre nuestros servicios.</td>
                    <td>Tu consentimiento, que puedes retirar en cualquier momento.</td>
                </tr>
                <tr>
                    <td>Medir el uso del sitio y de nuestras campañas con cookies analíticas y publicitarias.</td>
                    <td>Tu consentimiento, que das en el banner de cookies.</td>
                </tr>
                <tr>
                    <td>Mantener la seguridad del sitio y defendernos ante reclamaciones.</td>
                    <td>Nuestro interés legítimo y el ejercicio o defensa de derechos.</td>
                </tr>
            </tbody>
        </table>
    </div>
    <p>
        Cuando la base es tu consentimiento, debe ser libre, informado, específico e inequívoco, y
        retirarlo es tan fácil como darlo; retirarlo no afecta a lo tratado antes. No vendemos tus
        datos ni los usamos para finalidades distintas de las que te informamos.
        [COMPLETAR: verificar con abogado las bases de licitud de cada finalidad y el mecanismo de
        consentimiento de cada canal: formulario, WhatsApp, correo y llamadas.]
    </p>

    <h2 id="sensibles">5. Datos sensibles y de menores</h2>
    <p>
        <strong>Datos sensibles.</strong> No pedimos datos sensibles (por ejemplo, de salud, origen
        étnico, opiniones políticas, creencias religiosas, vida sexual o datos biométricos). Te
        pedimos que no los incluyas en tus mensajes.
    </p>
    <p>
        <strong>Niños, niñas y adolescentes.</strong> Nuestros servicios se dirigen a empresas,
        profesionales y personas mayores de edad. No tratamos a sabiendas datos de menores de 18 años
        y, si detectamos que los recibimos, los suprimiremos.
    </p>

    <h2 id="destinatarios">6. Destinatarios y encargados</h2>
    <p>
        Solo comunicamos tus datos a las autoridades cuando una ley nos obliga y a los proveedores que
        nos prestan servicios, que actúan como encargados (mandatarios) del tratamiento bajo un
        contrato que les obliga a usarlos únicamente por cuenta nuestra y a protegerlos:
    </p>
    <ul>
        <li><strong>Alojamiento web y servidor:</strong> Hostinger, cuyos servidores están en [COMPLETAR: confirmar si los servidores de Hostinger están en Estados Unidos o en la Unión Europea]. En ese mismo alojamiento funciona el panel propio de RankPro, el software con el que gestionamos los contactos y los clientes: no usamos un CRM de terceros.</li>
        <li><strong>Correo electrónico:</strong> Hostinger, que nos presta también el correo de rankprosolutions.com.mx.</li>
        <li><strong>Google</strong> (Google Tag Manager, Google Analytics 4 y Google Ads), solo si aceptas las cookies. Google LLC tiene su sede en Estados Unidos.</li>
        <li><strong>WhatsApp</strong>, si eliges escribirnos por ahí. El servicio lo presta una empresa del grupo Meta, que además trata tus datos como responsable según su propia política de privacidad.</li>
        <li><strong>Meta Platforms</strong> (píxel de Meta), solo si aceptas su cookie en el banner. Todavía no está instalado: lo activaremos próximamente y, cuando lo hagamos, solo se cargará si lo aceptas. El detalle está en la <a href="{{ $urlCookies }}">política de cookies</a>.</li>
        <li><strong>n8n</strong>, la herramienta con la que automatizamos procesos internos y de clientes. Está instalada en nuestro propio servidor (no usamos el servicio n8n Cloud). [COMPLETAR: confirmar si ese servidor es el de Hostinger o de otro proveedor, y en qué país está.]</li>
        <li><strong>Videollamadas:</strong> Google Meet, Microsoft Teams o Zoom, según lo que prefiera el cliente.</li>
        <li><strong>Contabilidad y asesoría:</strong> [COMPLETAR: despacho contable o asesoría, si tiene acceso a datos de clientes].</li>
    </ul>

    <h2 id="transferencias">7. Transferencias internacionales</h2>
    <p>
        RankPro está en México, así que tus datos se tratan fuera de Chile. La ley permite transferir
        datos al extranjero cuando el país de destino tiene un nivel adecuado de protección declarado
        por la Agencia, cuando la transferencia está amparada por cláusulas contractuales u otras
        garantías adecuadas, o en casos concretos como tu consentimiento expreso o que sea necesaria
        para ejecutar un contrato contigo (arts. 27 y 28 de la Ley 19.628 reformada).
    </p>
    <ul>
        <li><strong>México</strong> (RankPro): los datos que nos das directamente los tratamos en México para responderte y prestarte el servicio que pides. [COMPLETAR: verificar con abogado si es una transferencia en el sentido de la ley y con qué garantía se ampara: necesidad contractual, consentimiento o cláusulas contractuales.]</li>
        <li><strong>Estados Unidos</strong> (Google, Microsoft, Zoom y, cuando lo activemos y solo si lo aceptas, Meta), y el país de los servidores de Hostinger: se amparan en las cláusulas contractuales de protección de datos de cada proveedor. [COMPLETAR: verificar con abogado si esas cláusulas cumplen el art. 27 o si hay que usar las cláusulas modelo que apruebe la Agencia.]</li>
    </ul>
    <p>Puedes pedirnos información sobre las garantías aplicadas escribiendo al correo de contacto.</p>

    <h2 id="conservacion">8. Plazos de conservación</h2>
    <ul>
        <li><strong>Consultas que no terminan en contrato:</strong> cinco (5) años desde el último contacto, por si retomas la conversación.</li>
        <li><strong>Clientes:</strong> mientras dure la relación y, después, durante cinco (5) años desde que termine. [COMPLETAR: verificar con abogado.]</li>
        <li><strong>Facturación y contabilidad:</strong> los mismos cinco (5) años desde el fin de la relación o, si es más largo, el plazo que exijan las obligaciones tributarias y contables aplicables.</li>
        <li><strong>Cookies:</strong> la duración indicada en la <a href="{{ $urlCookies }}">política de cookies</a>. Los datos de Google Analytics se conservan [COMPLETAR: plazo de retención configurado en GA4, 2 o 14 meses].</li>
    </ul>
    <p>Pasados esos plazos, suprimimos los datos o los anonimizamos.</p>

    <h2 id="derechos">9. Tus derechos</h2>
    <p>Puedes ejercer gratuitamente estos derechos sobre tus datos (arts. 4 a 11 de la Ley 19.628 reformada):</p>
    <ul>
        <li><strong>Acceso:</strong> saber si tratamos tus datos, cuáles, para qué, de dónde vienen, a quién se los comunicamos y durante cuánto tiempo los guardaremos.</li>
        <li><strong>Rectificación:</strong> corregir los datos inexactos, desactualizados o incompletos.</li>
        <li><strong>Supresión:</strong> pedir que los borremos, por ejemplo cuando ya no sean necesarios, retires tu consentimiento o se hayan tratado de forma ilícita, salvo que la ley nos obligue a conservarlos.</li>
        <li><strong>Oposición:</strong> oponerte a que tratemos tus datos con una finalidad concreta, en particular para comunicaciones comerciales o cuando la base sea nuestro interés legítimo.</li>
        <li><strong>Portabilidad:</strong> recibir los datos que nos diste en un formato estructurado, de uso común y lectura mecánica, y pedir que se los enviemos a otro responsable cuando sea técnicamente posible.</li>
        <li><strong>Bloqueo:</strong> pedir que suspendamos temporalmente el tratamiento mientras resolvemos tu solicitud de rectificación, supresión u oposición.</li>
    </ul>
    <p>Además, puedes retirar en cualquier momento el consentimiento que nos hayas dado.</p>

    <h2 id="ejercicio">10. Cómo ejercerlos y plazos de respuesta</h2>
    <p>
        Escríbenos a <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>
        con el asunto «Protección de datos», o llámanos al <a href="tel:+525562230266">+52 55 6223 0266</a>.
        Indica tu nombre, el derecho que quieres ejercer, los datos a los que se refiere y un medio
        para responderte. Te pediremos que acredites tu identidad solo si tenemos dudas razonables
        sobre ella. También puede hacerlo tu representante, acreditando su representación.
    </p>
    <p>
        Te responderemos en un máximo de <strong>treinta (30) días corridos</strong> desde que
        recibamos la solicitud, plazo que podremos prorrogar una sola vez por otros treinta días si
        la complejidad del caso lo justifica, avisándote antes de que venza el primero.
        [COMPLETAR: verificar con abogado el plazo de respuesta y su prórroga en la Ley 19.628
        reformada (art. 11).]
    </p>

    <h2 id="reclamacion">11. Reclamación ante la autoridad</h2>
    <p>
        Si no te respondemos en plazo o no estás de acuerdo con nuestra respuesta, puedes presentar
        un reclamo ante la <strong>Agencia de Protección de Datos Personales</strong> de Chile.
        [COMPLETAR: plazo para reclamar ante la Agencia, su sitio web y desde cuándo está en
        funciones.] Mientras la Agencia no esté operativa, puedes acudir a los tribunales por la vía
        que prevé la Ley 19.628 vigente (art. 16). [COMPLETAR: verificar con abogado.]
    </p>

    <h2 id="seguridad">12. Seguridad y decisiones automatizadas</h2>
    <p>
        Aplicamos medidas técnicas y organizativas para proteger tus datos, como conexión cifrada
        (HTTPS), accesos con contraseña y permisos limitados al personal que los necesita, y exigimos
        lo mismo a nuestros encargados. Si sufriéramos una vulneración de seguridad que pueda afectar
        a tus datos, la comunicaremos en los casos y plazos que exige la ley.
    </p>
    <p>
        No tomamos decisiones basadas únicamente en tratamientos automatizados, incluida la elaboración
        de perfiles, que produzcan efectos jurídicos sobre ti o te afecten de forma significativa.
    </p>

    <h2 id="cambios">13. Cambios en esta política</h2>
    <p>
        Actualizaremos esta política cuando cambie la ley o nuestra forma de tratar los datos, y lo
        indicaremos con la fecha de arriba. Si el cambio es sustancial, te lo comunicaremos antes de
        aplicarlo. Consulta también los <a href="{{ $urlTerminos }}">términos y condiciones</a>.
    </p>
@endsection
