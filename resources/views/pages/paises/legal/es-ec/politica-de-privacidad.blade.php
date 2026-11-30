{{--
    Política de protección de datos personales para Ecuador (Ley Orgánica de
    Protección de Datos Personales, LOPDP, Registro Oficial Suplemento 459 de
    26 de mayo de 2021, y su Reglamento General).

    La LOPDP sigue de cerca el RGPD (bases de legitimación, derechos, encargados,
    transferencias con garantías), así que la estructura copia la de España más
    que la de Colombia, con tuteo como las páginas comerciales de Ecuador.

    Puntos delicados, todos con [COMPLETAR: verificar con abogado]:
     - Ámbito territorial (art. 3) para un responsable sin establecimiento en
       Ecuador que ofrece servicios a personas que están allí.
     - Plazos de respuesta a los derechos: la ley fija quince días para varios
       de ellos, pero hay que confirmarlo derecho por derecho.
     - Mecanismo de las transferencias a México y Estados Unidos: no consta que
       la Superintendencia haya declarado adecuado a ninguno de los dos.
     - Delegado de protección de datos y registro ante la Superintendencia.

    Encargados: los mismos que en España y Colombia (Hostinger, panel propio
    como CRM, n8n autoalojado, Meet/Teams/Zoom, Google; Meta solo si se acepta
    su cookie, y aún no está instalado).
--}}
@extends('pages.paises.legal._marco')

@php
    $urlCookies = \App\Support\PaisesLegal::url('es-ec', 'politica-de-cookies');
    $urlTerminos = \App\Support\PaisesLegal::url('es-ec', 'terminos-y-condiciones');
@endphp

@section('indice')
    <li><a href="#responsable">Responsable del tratamiento</a></li>
    <li><a href="#marco">Marco legal y ámbito</a></li>
    <li><a href="#datos">Qué datos tratamos</a></li>
    <li><a href="#finalidades">Finalidades y base de legitimación</a></li>
    <li><a href="#plazos">Plazos de conservación</a></li>
    <li><a href="#destinatarios">Destinatarios y encargados</a></li>
    <li><a href="#transferencias">Transferencias internacionales</a></li>
    <li><a href="#derechos">Tus derechos</a></li>
    <li><a href="#ejercicio">Cómo ejercer tus derechos</a></li>
    <li><a href="#reclamacion">Reclamación ante la Superintendencia</a></li>
    <li><a href="#delegado">Delegado de protección de datos</a></li>
    <li><a href="#otros">Decisiones automatizadas, menores y seguridad</a></li>
    <li><a href="#cambios">Cambios en esta política</a></li>
@endsection

@section('texto')
    <h2 id="responsable">1. Responsable del tratamiento</h2>
    <ul>
        <li><strong>Responsable:</strong> Dilan Yovani García González, persona física, con el nombre comercial «RankPro».</li>
        <li><strong>Identificación fiscal:</strong> RFC GAGD0501272L4 (México).</li>
        <li><strong>Domicilio:</strong> calle Pascual Ortiz Rubio 7, colonia Los Presidentes, C.P. 62980, Tlaquiltenango, Morelos, México.</li>
        <li><strong>Correo de contacto para privacidad:</strong> <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a></li>
        <li><strong>Teléfono:</strong> <a href="tel:+525562230266">+52 55 6223 0266</a></li>
        <li><strong>Quién atiende tus solicitudes:</strong> la Administración de RankPro.</li>
    </ul>

    <h2 id="marco">2. Marco legal y ámbito</h2>
    <p>
        RankPro es una agencia de marketing digital con su equipo en México que trabaja en remoto con
        empresas y personas de Ecuador. Cuando tratamos datos de personas que están en Ecuador lo
        hacemos conforme a la Ley Orgánica de Protección de Datos Personales (LOPDP), publicada en el
        Registro Oficial, Suplemento 459, de 26 de mayo de 2021, y a su Reglamento General. La
        autoridad de control es la Superintendencia de Protección de Datos Personales.
        [COMPLETAR: verificar con abogado el alcance territorial de la LOPDP (art. 3) para un responsable sin
        establecimiento en Ecuador.]
    </p>
    <p>
        Aplicamos los principios de la ley, entre ellos juridicidad, lealtad, transparencia,
        finalidad, pertinencia y minimización, proporcionalidad, confidencialidad, calidad y
        exactitud, conservación limitada, seguridad y responsabilidad proactiva (art. 10 de la LOPDP).
    </p>

    <h2 id="datos">3. Qué datos tratamos</h2>
    <ul>
        <li><strong>Datos de contacto</strong> que nos das al escribirnos por correo electrónico, WhatsApp, teléfono o el formulario de reservas: nombre, correo, número de celular, empresa y lo que nos cuentes en el mensaje. Si nos escribes por WhatsApp, tratamos también tu número y tu nombre de perfil.</li>
        <li><strong>Datos de clientes</strong>, si llegas a contratar: los de las personas de contacto, la propuesta y el contrato, las comunicaciones del proyecto y los accesos que nos des a tus cuentas (Google Ads, Analytics, Search Console, redes sociales, sitio web).</li>
        <li><strong>Datos de facturación:</strong> nombre o razón social, RUC o cédula, dirección, valores y pagos.</li>
        <li><strong>Datos de navegación</strong>, solo si aceptas las cookies analíticas o publicitarias: páginas visitadas, cómo llegaste al sitio, dispositivo, navegador e identificadores de cookies. El detalle está en la <a href="{{ $urlCookies }}">política de cookies</a>. Además, nuestro servidor registra de forma técnica la dirección IP y la petición para mantener la seguridad del sitio.</li>
    </ul>
    <p>
        No pedimos datos sensibles (salud, origen étnico, creencias religiosas, afiliación política o
        sindical, orientación sexual, datos biométricos o genéticos, entre otros). Te pedimos que no
        los incluyas en tus mensajes. Si nos das datos de otras personas, por ejemplo de un compañero
        de tu empresa, debes haberles informado antes.
    </p>

    <h2 id="finalidades">4. Finalidades y base de legitimación</h2>
    <p>
        Solo tratamos tus datos cuando tenemos una de las bases de legitimación que enumera el
        artículo 7 de la LOPDP:
    </p>
    <div class="legal-tabla">
        <table>
            <thead>
                <tr>
                    <th scope="col">Finalidad</th>
                    <th scope="col">Base de legitimación (art. 7 de la LOPDP)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Responder a tus consultas y prepararte una propuesta o cotización.</td>
                    <td>Ejecución de medidas precontractuales a petición tuya. Si escribes en nombre de una empresa, nuestro interés legítimo en atender su solicitud.</td>
                </tr>
                <tr>
                    <td>Prestar los servicios contratados y gestionar la relación con el cliente.</td>
                    <td>Cumplimiento de obligaciones contractuales. Para las personas de contacto de un cliente empresa, interés legítimo.</td>
                </tr>
                <tr>
                    <td>Facturar, llevar la contabilidad y cumplir las obligaciones tributarias que nos correspondan.</td>
                    <td>Cumplimiento de una obligación legal.</td>
                </tr>
                <tr>
                    <td>Enviarte información sobre nuestros servicios.</td>
                    <td>Consentimiento, que solo pedimos de forma expresa y puedes revocar cuando quieras. Si ya eres cliente, interés legítimo para servicios parecidos a los que contrataste; puedes oponerte en cada envío o escribiéndonos.</td>
                </tr>
                <tr>
                    <td>Medir el uso del sitio y de nuestras campañas con cookies analíticas y publicitarias.</td>
                    <td>Consentimiento, que das o niegas en el banner de cookies.</td>
                </tr>
                <tr>
                    <td>Mantener la seguridad del sitio y defendernos ante reclamaciones.</td>
                    <td>Interés legítimo.</td>
                </tr>
            </tbody>
        </table>
    </div>
    <p>
        Cuando la base es tu consentimiento, debe ser libre, específico, informado e inequívoco, y
        puedes revocarlo en cualquier momento sin que afecte al tratamiento hecho antes (art. 8 de la
        LOPDP). [COMPLETAR: verificar con abogado las bases de legitimación de cada finalidad,
        en particular el interés legítimo para las comunicaciones comerciales a clientes.]
    </p>
    <p>
        Darnos tus datos de contacto es voluntario, pero sin ellos no podemos responderte ni preparar
        una propuesta. Los datos de facturación son necesarios para contratar. No vendemos tus datos
        ni los usamos para finalidades distintas de las que aquí te contamos.
    </p>

    <h2 id="plazos">5. Plazos de conservación</h2>
    <ul>
        <li><strong>Consultas que no terminan en contrato:</strong> cinco (5) años desde el último contacto, por si retomas la conversación.</li>
        <li><strong>Clientes:</strong> mientras dure la relación y, después, durante cinco (5) años desde que termine.</li>
        <li><strong>Facturación y contabilidad:</strong> los mismos cinco (5) años desde el fin de la relación o, si es más largo, el plazo que exijan las obligaciones tributarias y contables aplicables.</li>
        <li><strong>Comunicaciones comerciales:</strong> hasta que te opongas o revoques el consentimiento.</li>
        <li><strong>Cookies:</strong> la duración indicada en la <a href="{{ $urlCookies }}">política de cookies</a>. Los datos de Google Analytics se conservan [COMPLETAR: plazo de retención configurado en GA4, 2 o 14 meses].</li>
    </ul>
    <p>
        Pasados esos plazos, eliminamos los datos o los anonimizamos.
    </p>

    <h2 id="destinatarios">6. Destinatarios y encargados del tratamiento</h2>
    <p>
        Solo comunicamos tus datos a las autoridades cuando una ley nos obliga y a los proveedores que
        nos prestan servicios, que actúan como encargados del tratamiento bajo un contrato que les
        obliga a usarlos únicamente por cuenta nuestra y a protegerlos:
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
        RankPro está en México, así que tus datos se tratan fuera de Ecuador. La LOPDP permite las
        transferencias internacionales a países que la Superintendencia declare con un nivel adecuado
        de protección, a destinos que ofrezcan garantías adecuadas (por ejemplo, cláusulas
        contractuales) y, en casos concretos, cuando se den las excepciones que prevé la ley, como que
        la transferencia sea necesaria para ejecutar un contrato contigo.
    </p>
    <ul>
        <li><strong>México:</strong> recibimos y tratamos en México los datos que nos das directamente (por correo, WhatsApp o el formulario), con las garantías que describe esta política. [COMPLETAR: verificar con abogado el mecanismo de la transferencia a México (nivel adecuado, garantías o excepción por ejecución del contrato) y si el envío que haces tú directamente es una transferencia en el sentido de la ley.]</li>
        <li><strong>Alojamiento y correo (Hostinger):</strong> [COMPLETAR: confirmar si los servidores de Hostinger están en Estados Unidos o en la Unión Europea].</li>
        <li><strong>Proveedores de Estados Unidos</strong>, como Google, Microsoft y Zoom (videollamadas) o Meta (cuando activemos su píxel y solo si lo aceptas): el envío se ampara en las condiciones contractuales de cada proveedor. [COMPLETAR: verificar con abogado el mecanismo de transferencia a Estados Unidos que exige la LOPDP.]</li>
        <li><strong>Cuando una empresa ecuatoriana nos encarga tratar datos</strong> de sus propios clientes, firmamos con ella un contrato de encargo que fija nuestras obligaciones y las garantías de la transferencia.</li>
    </ul>
    <p>
        Puedes pedirnos información sobre las garantías aplicadas escribiendo al correo de contacto.
    </p>

    <h2 id="derechos">8. Tus derechos</h2>
    <p>La LOPDP te reconoce estos derechos sobre tus datos, que puedes ejercer gratuitamente:</p>
    <ul>
        <li><strong>Acceso:</strong> saber si tratamos tus datos, cuáles, para qué y con quién los compartimos, y obtener una copia.</li>
        <li><strong>Rectificación y actualización:</strong> corregir los que sean inexactos o estén incompletos o desactualizados.</li>
        <li><strong>Eliminación:</strong> pedir que los borremos, por ejemplo cuando ya no sean necesarios para la finalidad con la que se recogieron o revoques tu consentimiento.</li>
        <li><strong>Oposición:</strong> oponerte a que tratemos tus datos en los casos que prevé la ley y, siempre, a las comunicaciones comerciales.</li>
        <li><strong>Portabilidad:</strong> recibir en un formato estructurado y de uso común los datos que nos diste, o que los enviemos a otro responsable.</li>
        <li><strong>Suspensión del tratamiento:</strong> pedir que dejemos de usarlos mientras se resuelve una reclamación tuya, entre otros casos.</li>
        <li><strong>No ser objeto de decisiones automatizadas:</strong> que no se tomen decisiones sobre ti basadas únicamente en el tratamiento automatizado de tus datos, incluida la elaboración de perfiles, que te produzcan efectos jurídicos o te afecten de forma significativa.</li>
        <li><strong>Revocar el consentimiento</strong> que nos hayas dado. Para las cookies, basta con el botón «Configurar cookies» del pie de página.</li>
    </ul>

    <h2 id="ejercicio">9. Cómo ejercer tus derechos</h2>
    <p>
        Escribe a
        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>
        con el asunto «Protección de datos», indicando qué derecho ejerces, o llama al
        <a href="tel:+525562230266">+52 55 6223 0266</a>. Tu solicitud la atiende la Administración de
        RankPro. Solo te pediremos que acredites tu identidad, o la representación si actúas por otra
        persona, cuando sea necesario para no entregar tus datos a quien no corresponde.
    </p>
    <p>
        Te responderemos en un plazo máximo de [COMPLETAR: verificar con abogado el plazo de respuesta
        de la LOPDP y su Reglamento para cada derecho (la ley fija quince (15) días para varios de
        ellos)].
    </p>

    <h2 id="reclamacion">10. Reclamación ante la Superintendencia</h2>
    <p>
        Si crees que no hemos tratado bien tus datos o no hemos atendido tu solicitud, puedes
        presentar un reclamo ante la Superintendencia de Protección de Datos Personales de Ecuador.
        Te agradeceremos que antes nos lo cuentes a nosotros, por si podemos resolverlo.
        [COMPLETAR: verificar con abogado el procedimiento y los plazos del reclamo ante la
        Superintendencia y si hace falta dirigirse antes al responsable.]
    </p>

    <h2 id="delegado">11. Delegado de protección de datos</h2>
    <p>
        No hemos designado un delegado de protección de datos porque, a nuestro entender, nuestra
        actividad no está entre los supuestos en que la LOPDP lo exige (art. 48), como el tratamiento a
        gran escala de datos sensibles o el seguimiento sistemático de personas.
        [COMPLETAR: verificar con abogado si RankPro debe designar un delegado de protección de datos
        y si debe inscribirse en el registro que lleve la Superintendencia.]
    </p>

    <h2 id="otros">12. Decisiones automatizadas, menores y seguridad</h2>
    <p>
        <strong>Decisiones automatizadas:</strong> no tomamos decisiones basadas únicamente en el
        tratamiento automatizado de tus datos que te produzcan efectos jurídicos o te afecten de forma
        significativa. Las automatizaciones que usamos sirven para ordenar el trabajo, no para decidir
        sobre personas.
    </p>
    <p>
        <strong>Niñas, niños y adolescentes:</strong> nuestros servicios se dirigen a empresas,
        profesionales y personas mayores de edad. No tratamos a sabiendas datos de menores de 18 años.
        Si detectamos que los recibimos sin la autorización de su representante legal, los
        eliminaremos. [COMPLETAR: verificar con abogado la edad desde la que un adolescente puede
        consentir según la LOPDP.]
    </p>
    <p>
        <strong>Seguridad:</strong> aplicamos medidas técnicas y organizativas adecuadas al riesgo,
        como conexión cifrada (HTTPS), accesos con contraseña y permisos limitados al personal que
        los necesita, y exigimos lo mismo a nuestros encargados. Si sufriéramos una vulneración de
        seguridad que afecte a tus datos, la notificaríamos a la Superintendencia y, cuando
        corresponda, a ti, en los plazos que fija la ley.
    </p>

    <h2 id="cambios">13. Cambios en esta política</h2>
    <p>
        Podemos actualizar esta política cuando cambien nuestros servicios, proveedores o la
        normativa. Publicaremos la nueva versión en esta página con su fecha y, si el cambio es
        relevante, te lo comunicaremos si eres cliente. Consulta también los
        <a href="{{ $urlTerminos }}">términos y condiciones</a> y la
        <a href="{{ $urlCookies }}">política de cookies</a>.
    </p>
@endsection
