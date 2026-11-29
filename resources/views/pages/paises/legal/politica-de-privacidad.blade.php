{{--
    Política de privacidad para España (arts. 13 y 14 del RGPD y LOPDGDD).

    El RGPD se aplica aunque RankPro esté en México porque ofrece servicios a
    personas que están en la UE (art. 3.2.a). Consecuencias que explican el texto:
     - Hace falta un representante en la UE (art. 27) salvo la excepción del 27.2,
       que debe valorar un abogado: de momento, «designación pendiente».
     - México no tiene decisión de adecuación de la Comisión Europea.

    Encargados: los que se ven en el código (Google por GTM/GA4/Ads, WhatsApp por
    los enlaces wa.me) y los que ha confirmado el dueño: Hostinger (hosting y
    correo), n8n autoalojado, Google Meet/Teams/Zoom y el panel propio como CRM.
    Meta solo entra como destinatario si se acepta su cookie: el píxel aún no
    está instalado. El país de los servidores de Hostinger sigue sin confirmar
    («en EU» puede ser Estados Unidos o la Unión Europea), y de eso depende la
    garantía de la transferencia: por eso queda en [COMPLETAR].
--}}
@extends('pages.paises.legal._marco')

@php
    $urlCookies = \App\Support\PaisesLegal::url('es-es', 'politica-de-cookies');
    $urlCondiciones = \App\Support\PaisesLegal::url('es-es', 'condiciones-de-contratacion');
    $urlAviso = \App\Support\PaisesLegal::url('es-es', 'aviso-legal');
@endphp

@section('indice')
    <li><a href="#responsable">Responsable del tratamiento</a></li>
    <li><a href="#representante">Representante en la Unión Europea</a></li>
    <li><a href="#datos">Qué datos tratamos</a></li>
    <li><a href="#finalidades">Finalidades y base legal</a></li>
    <li><a href="#plazos">Plazos de conservación</a></li>
    <li><a href="#destinatarios">Destinatarios y encargados</a></li>
    <li><a href="#transferencias">Transferencias internacionales</a></li>
    <li><a href="#derechos">Tus derechos</a></li>
    <li><a href="#otros">Decisiones automatizadas, menores y seguridad</a></li>
    <li><a href="#cambios">Cambios en esta política</a></li>
@endsection

@section('texto')
    <h2 id="responsable">1. Responsable del tratamiento</h2>
    <ul>
        <li><strong>Responsable:</strong> Dilan Yovani García González («RankPro»).</li>
        <li><strong>Identificación fiscal:</strong> RFC GAGD0501272L4.</li>
        <li><strong>Domicilio:</strong> calle Pascual Ortiz Rubio 7, colonia Los Presidentes, C.P. 62980, Tlaquiltenango, Morelos, México.</li>
        <li><strong>Correo de contacto para privacidad:</strong> <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a></li>
        <li><strong>Teléfono:</strong> <a href="tel:+525562230266">+52 55 6223 0266</a></li>
        <li><strong>Quién atiende tus solicitudes:</strong> Administración de RankPro.</li>
        <li><strong>Delegado de protección de datos:</strong> no lo hemos designado porque nuestra actividad no está entre los supuestos en que es obligatorio (art. 37 del RGPD y art. 34 de la LOPDGDD). [COMPLETAR: verificar con abogado que no es obligatorio designarlo.]</li>
    </ul>
    <p>
        RankPro está establecida en México. Como ofrecemos nuestros servicios a personas y empresas
        que están en España, tratamos sus datos conforme al Reglamento (UE) 2016/679 (RGPD) y a la
        Ley Orgánica 3/2018 de Protección de Datos Personales y garantía de los derechos digitales
        (LOPDGDD).
    </p>

    <h2 id="representante">2. Representante en la Unión Europea</h2>
    <p>
        El artículo 27 del RGPD exige a los responsables establecidos fuera de la Unión que designen
        un representante en ella, al que también puedes dirigirte para cualquier cuestión sobre tus
        datos.
    </p>
    <p><strong>[COMPLETAR: representante en la UE (art. 27 del RGPD) pendiente de designar: nombre, dirección postal en la UE y correo del representante, o verificar con abogado si aplica la excepción del art. 27.2.]</strong></p>
    <p>
        Mientras tanto, puedes escribirnos directamente al correo indicado arriba.
    </p>

    <h2 id="datos">3. Qué datos tratamos</h2>
    <ul>
        <li><strong>Datos de contacto</strong> que nos das al escribirnos por correo electrónico, WhatsApp, teléfono o el formulario de reservas: nombre, correo, teléfono, empresa y lo que nos cuentes en el mensaje. Si nos escribes por WhatsApp, tratamos también tu número y tu nombre de perfil.</li>
        <li><strong>Datos de clientes</strong>, si llegas a contratar: los de las personas de contacto, el presupuesto y el contrato, las comunicaciones del proyecto y los accesos que nos des a tus cuentas (Google Ads, Analytics, Search Console, redes sociales, web).</li>
        <li><strong>Datos de facturación:</strong> nombre o razón social, NIF o identificador fiscal, dirección fiscal, importes y pagos.</li>
        <li><strong>Datos de navegación</strong>, solo si aceptas las cookies analíticas o publicitarias: páginas visitadas, cómo llegaste al sitio, dispositivo, navegador e identificadores de cookies. El detalle está en la <a href="{{ $urlCookies }}">política de cookies</a>. Además, nuestro servidor registra de forma técnica la dirección IP y la petición para mantener la seguridad del sitio.</li>
    </ul>
    <p>
        No pedimos categorías especiales de datos (salud, ideología, origen étnico, etc.). Te pedimos
        que no las incluyas en tus mensajes. Si nos das datos de otras personas, por ejemplo de un
        compañero de tu empresa, debes haberles informado antes.
    </p>

    <h2 id="finalidades">4. Finalidades y base legal</h2>
    <div class="legal-tabla">
        <table>
            <thead>
                <tr>
                    <th scope="col">Finalidad</th>
                    <th scope="col">Base legal (art. 6.1 del RGPD)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Responder a tus consultas y prepararte un presupuesto.</td>
                    <td>Aplicación de medidas precontractuales a petición tuya (art. 6.1.b). Si escribes en nombre de una empresa, nuestro interés legítimo en atender su solicitud (art. 6.1.f).</td>
                </tr>
                <tr>
                    <td>Prestar los servicios contratados y gestionar la relación con el cliente.</td>
                    <td>Ejecución del contrato (art. 6.1.b). Para las personas de contacto de un cliente empresa, interés legítimo (art. 6.1.f; art. 19 de la LOPDGDD).</td>
                </tr>
                <tr>
                    <td>Facturar, llevar la contabilidad y cumplir obligaciones fiscales.</td>
                    <td>Cumplimiento de una obligación legal (art. 6.1.c).</td>
                </tr>
                <tr>
                    <td>Enviarte información sobre servicios nuestros parecidos a los que ya contrataste.</td>
                    <td>Interés legítimo (art. 6.1.f) y art. 21.2 de la LSSI. Puedes oponerte en cada envío o escribiéndonos.</td>
                </tr>
                <tr>
                    <td>Enviar comunicaciones comerciales a quien no es cliente.</td>
                    <td>Consentimiento (art. 6.1.a), que solo pedimos de forma expresa y puedes retirar cuando quieras.</td>
                </tr>
                <tr>
                    <td>Medir el uso del sitio y de nuestras campañas con cookies analíticas y publicitarias.</td>
                    <td>Consentimiento (art. 6.1.a y art. 22.2 de la LSSI), que das o niegas en el banner de cookies.</td>
                </tr>
                <tr>
                    <td>Mantener la seguridad del sitio y defendernos ante reclamaciones.</td>
                    <td>Interés legítimo (art. 6.1.f).</td>
                </tr>
            </tbody>
        </table>
    </div>
    <p>
        Darnos tus datos de contacto es voluntario, pero sin ellos no podemos responderte ni preparar
        un presupuesto. Los datos de facturación son necesarios para contratar.
    </p>

    <h2 id="plazos">5. Plazos de conservación</h2>
    <ul>
        <li><strong>Consultas que no terminan en contrato:</strong> cinco años desde el último contacto, por si retomas la conversación.</li>
        <li><strong>Clientes:</strong> mientras dure la relación y, después, bloqueados durante cinco años desde que termine.</li>
        <li><strong>Facturación y contabilidad:</strong> los mismos cinco años desde el fin de la relación o, si es más largo, el plazo que exijan las obligaciones fiscales y contables aplicables.</li>
        <li><strong>Comunicaciones comerciales:</strong> hasta que te opongas o retires el consentimiento.</li>
        <li><strong>Cookies:</strong> la duración indicada en la <a href="{{ $urlCookies }}">política de cookies</a>. Los datos de Google Analytics se conservan [COMPLETAR: plazo de retención configurado en GA4, 2 o 14 meses].</li>
    </ul>
    <p>
        Pasados esos plazos, suprimimos los datos o los anonimizamos. «Bloquear» significa que solo
        se conservan a disposición de jueces, tribunales y administraciones públicas, como exige el
        artículo 32 de la LOPDGDD.
    </p>

    <h2 id="destinatarios">6. Destinatarios y encargados del tratamiento</h2>
    <p>
        No vendemos ni cedemos tus datos. Solo los comunicamos a administraciones públicas cuando una
        ley nos obliga (por ejemplo, la autoridad fiscal) y a los proveedores que nos prestan
        servicios, que actúan como encargados del tratamiento con contrato conforme al artículo 28
        del RGPD:
    </p>
    <ul>
        <li><strong>Alojamiento web y servidor:</strong> Hostinger, cuyos servidores están en [COMPLETAR: confirmar si los servidores de Hostinger están en Estados Unidos o en la Unión Europea]. En ese mismo alojamiento funciona el panel propio de RankPro, el software con el que gestionamos los contactos y los clientes: no usamos un CRM de terceros.</li>
        <li><strong>Correo electrónico:</strong> Hostinger, que nos presta también el correo de rankprosolutions.com.mx.</li>
        <li><strong>Google</strong> (Google Tag Manager, Google Analytics 4 y Google Ads), solo con tu consentimiento para las cookies. Para usuarios del Espacio Económico Europeo el proveedor es Google Ireland Limited, que puede transferir datos a Google LLC (EE. UU.).</li>
        <li><strong>WhatsApp</strong>, si eliges escribirnos por ahí. Para usuarios europeos el servicio lo presta WhatsApp Ireland Limited, del grupo Meta, que trata además tus datos como responsable según su propia política de privacidad.</li>
        <li><strong>Meta Platforms</strong> (píxel de Meta), solo si aceptas su cookie en el banner. Todavía no está instalado: lo activaremos próximamente y, cuando lo hagamos, solo se cargará si lo aceptas. El detalle está en la <a href="{{ $urlCookies }}">política de cookies</a>.</li>
        <li><strong>n8n</strong>, la herramienta con la que automatizamos procesos internos y de clientes. Está instalada en nuestro propio servidor (no usamos el servicio n8n Cloud). [COMPLETAR: confirmar si ese servidor es el de Hostinger o de otro proveedor, y en qué país está.]</li>
        <li><strong>Videollamadas:</strong> Google Meet, Microsoft Teams o Zoom, según lo que prefiera el cliente.</li>
        <li><strong>Contabilidad y asesoría:</strong> [COMPLETAR: despacho contable o asesoría, si tiene acceso a datos de clientes].</li>
    </ul>

    <h2 id="transferencias">7. Transferencias internacionales</h2>
    <p>
        RankPro está en México, un país que no cuenta con una decisión de adecuación de la Comisión
        Europea. Esto significa que tus datos se tratan fuera del Espacio Económico Europeo:
    </p>
    <ul>
        <li><strong>Cuando nos los das tú directamente</strong> (por correo, WhatsApp o el formulario), los recibimos y tratamos en México, con las mismas garantías del RGPD que describe esta política.</li>
        <li><strong>Cuando un exportador establecido en la Unión nos envía datos</strong>, por ejemplo tu empresa cuando nos encarga tratar datos de sus clientes, la transferencia se ampara en las cláusulas contractuales tipo aprobadas por la Comisión Europea (Decisión de Ejecución (UE) 2021/914), que firmamos con el exportador.</li>
        <li><strong>De forma excepcional</strong>, y solo cuando no sea posible lo anterior, nos apoyamos en el artículo 49 del RGPD, por ejemplo cuando la transferencia sea necesaria para ejecutar el contrato que has celebrado con nosotros o las medidas precontractuales que nos has pedido (art. 49.1.b).</li>
        <li><strong>Alojamiento y correo (Hostinger):</strong> [COMPLETAR: confirmar si los servidores de Hostinger están en Estados Unidos o en la Unión Europea]. [COMPLETAR: si están en Estados Unidos, verificar con abogado la garantía de la transferencia (Marco de Privacidad de Datos o cláusulas contractuales tipo).]</li>
        <li><strong>Proveedores de Estados Unidos</strong>, como Google LLC, Microsoft y Zoom (videollamadas) o Meta Platforms, Inc. (cuando activemos su píxel y solo si lo aceptas): están adheridos al Marco de Privacidad de Datos UE-EE. UU. (EU-US Data Privacy Framework), que cuenta con decisión de adecuación de la Comisión desde el 10 de julio de 2023. [COMPLETAR: comprobar la adhesión vigente de cada proveedor en dataprivacyframework.gov.]</li>
    </ul>
    <p>
        Puedes pedirnos una copia de las garantías aplicadas escribiendo al correo de contacto.
    </p>

    <h2 id="derechos">8. Tus derechos</h2>
    <p>En cualquier momento puedes ejercer gratuitamente estos derechos sobre tus datos:</p>
    <ul>
        <li><strong>Acceso:</strong> saber si tratamos tus datos y obtener una copia.</li>
        <li><strong>Rectificación:</strong> corregir los que sean inexactos o estén incompletos.</li>
        <li><strong>Supresión:</strong> pedir que los borremos cuando ya no sean necesarios, entre otros supuestos.</li>
        <li><strong>Oposición:</strong> oponerte a los tratamientos basados en el interés legítimo y, siempre, a las comunicaciones comerciales.</li>
        <li><strong>Limitación:</strong> pedir que dejemos de usarlos mientras se resuelve una reclamación tuya, entre otros casos.</li>
        <li><strong>Portabilidad:</strong> recibir en un formato estructurado los datos que nos diste con tu consentimiento o por contrato, o que los enviemos a otro responsable.</li>
        <li><strong>Retirar el consentimiento</strong> que nos hayas dado, sin que afecte a la licitud del tratamiento anterior. Para las cookies, basta con el botón «Configurar cookies» del pie de página.</li>
    </ul>
    <p>
        <strong>Cómo ejercerlos:</strong> escribe a
        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>
        con el asunto «Protección de datos», indicando qué derecho ejerces, o llama al
        <a href="tel:+525562230266">+52 55 6223 0266</a>. Tu solicitud la atiende la Administración
        de RankPro. Solo te pediremos que
        acredites tu identidad si tenemos dudas razonables sobre ella. Te responderemos en el plazo
        de un mes, prorrogable dos meses más en casos complejos, y te avisaremos si lo necesitamos
        (art. 12 del RGPD).
    </p>
    <p>
        <strong>Reclamación ante la autoridad de control:</strong> si crees que no hemos tratado bien
        tus datos, puedes presentar una reclamación ante la Agencia Española de Protección de Datos
        (AEPD), C/ Jorge Juan, 6, 28001 Madrid, <a href="https://www.aepd.es" target="_blank" rel="noopener">www.aepd.es</a>,
        o ante la autoridad del país de la UE donde residas. Te agradeceremos que antes nos lo cuentes
        a nosotros, por si podemos resolverlo.
    </p>

    <h2 id="otros">9. Decisiones automatizadas, menores y seguridad</h2>
    <p>
        <strong>Decisiones automatizadas:</strong> no tomamos decisiones basadas únicamente en el
        tratamiento automatizado de tus datos, incluida la elaboración de perfiles, que produzcan
        efectos jurídicos sobre ti o te afecten de forma significativa (art. 22 del RGPD). Las
        automatizaciones que usamos sirven para ordenar el trabajo, no para decidir sobre personas.
    </p>
    <p>
        <strong>Menores:</strong> nuestros servicios se dirigen a empresas, profesionales y adultos.
        No tratamos a sabiendas datos de menores de 14 años, la edad mínima para consentir en España
        (art. 7 de la LOPDGDD). Si detectamos que nos los ha dado un menor de esa edad sin la
        autorización de sus padres o tutores, los borraremos.
    </p>
    <p>
        <strong>Seguridad:</strong> aplicamos medidas técnicas y organizativas adecuadas al riesgo,
        como conexión cifrada (HTTPS), accesos con contraseña y permisos limitados al personal que
        los necesita, y exigimos lo mismo a nuestros encargados.
    </p>

    <h2 id="cambios">10. Cambios en esta política</h2>
    <p>
        Podemos actualizar esta política cuando cambien nuestros servicios, proveedores o la
        normativa. Publicaremos la nueva versión en esta página con su fecha y, si el cambio es
        relevante, te lo comunicaremos si eres cliente. Consulta también el
        <a href="{{ $urlAviso }}">aviso legal</a> y las
        <a href="{{ $urlCondiciones }}">condiciones de contratación</a>.
    </p>
@endsection
