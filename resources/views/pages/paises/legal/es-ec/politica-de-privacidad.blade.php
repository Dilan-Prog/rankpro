{{--
    Política de protección de datos personales para Ecuador (Ley Orgánica de
    Protección de Datos Personales, LOPDP, Registro Oficial Suplemento 459 de
    26 de mayo de 2021, y su Reglamento General).

    La LOPDP sigue de cerca el RGPD (bases de legitimación, derechos, encargados,
    transferencias con garantías), así que la estructura copia la de España más
    que la de Colombia, con tuteo como las páginas comerciales de Ecuador.

    Puntos delicados (revisados con fuentes el 2026-11-30; los de criterio
    quedan anotados para el abogado, ver los comentarios de cada apartado):
     - Ámbito territorial: art. 3.3 LOPDP. Consecuencia abierta: el art. 3 del
       Reglamento y la Res. SPDP-SPDP-2024-0002-R exigen apoderado especial en
       Ecuador a los responsables extranjeros; no se menciona en el texto
       porque RankPro no lo tiene.
     - Plazos: término de 10 días del art. 62 y plazo de 15 días de los
       arts. 13 a 16; se promete el que venza antes.
     - Transferencias: el encargo no es transferencia (art. 34 LOPDP y art. 23
       de la Res. SPDP-SPD-2026-0004-R); a México, art. 60.4. La SPDP no ha
       declarado adecuado a ningún país a esta fecha.
     - Delegado y Registro Nacional: no se afirma ni registro ni delegado.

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
        autoridad de control es la Superintendencia de Protección de Datos Personales
        (<a href="https://www.spdp.gob.ec" target="_blank" rel="noopener">www.spdp.gob.ec</a>).
        Aunque no tenemos establecimiento en Ecuador, la LOPDP se aplica a los datos que tratamos de
        personas que residen allí, porque lo hacemos para ofrecerles nuestros servicios (art. 3,
        numeral 3, de la LOPDP).
    </p>
    {{-- Fuente: LOPDP, art. 3 (Registro Oficial Suplemento 459, 26-may-2021), https://procuraduria.utpl.edu.ec/sitios/documentos/NormativasPublicas/Ley%20de%20Org%C3%A1nica%20de%20Protecci%C3%B3n%20de%20Datos.pdf (consultada 2026-11-30)
         Fuente: Reglamento General LOPDP, arts. 2 y 3 (Decreto 904, RO 3.er Supl. 435, 13-nov-2023), https://www.dspace.espol.edu.ec/bitstream/123456789/58917/3/REGLAMENTO%20DE%20LA%20LEY%20ORG%C3%81NICA%20DE%20PROTECCI%C3%93N%20DE%20DATOS%20PERSONALES.pdf (consultada 2026-11-30)
         Criterio para el abogado: se asume que la LOPDP aplica (lo más protector). Queda abierto el apoderado especial. --}}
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
                    <td>Consentimiento, que solo pedimos de forma expresa, también si ya eres cliente. Puedes revocarlo cuando quieras, en cada envío o escribiéndonos.</td>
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
        LOPDP). Cuando la base es nuestro interés legítimo, tratamos solo los datos estrictamente
        necesarios para esa finalidad (art. 9 de la LOPDP) y puedes oponerte por motivos relacionados
        con tu situación personal (art. 16).
    </p>
    {{-- Fuente: LOPDP, arts. 7, 8, 9 y 16, https://procuraduria.utpl.edu.ec/sitios/documentos/NormativasPublicas/Ley%20de%20Org%C3%A1nica%20de%20Protecci%C3%B3n%20de%20Datos.pdf (consultada 2026-11-30)
         Fuente: Res. SPDP-SPD-2025-0041-R, interés legítimo (mercadotecnia directa solo con relación previa y ponderación documentada), resumen en https://www.ey.com/content/dam/ey-unified-site/ey-com/es-ec/technical/tax/documents/ey-legal-alert-12nov-normativa-de-interes-legitimo-como-base-de-legitimacion-para-el-tratamiento-de-datos.pdf (consultada 2026-11-30)
         Criterio para el abogado: las comunicaciones comerciales pasan a consentimiento también para clientes, porque no consta la evaluación de ponderación que exige esa resolución. --}}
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
        <li><strong>Cookies:</strong> la duración indicada en la <a href="{{ $urlCookies }}">política de cookies</a>. Los datos de Google Analytics se conservan 14 meses.</li>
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
        <li><strong>Alojamiento web y servidor:</strong> Hostinger, cuyos servidores están en Estados Unidos. En ese mismo alojamiento funciona el panel propio de RankPro, el software con el que gestionamos los contactos y los clientes: no usamos un CRM de terceros.</li>
        <li><strong>Correo electrónico:</strong> Hostinger, que nos presta también el correo de rankprosolutions.com.mx.</li>
        <li><strong>Google</strong> (Google Tag Manager y Google Analytics 4), solo si aceptas las cookies. Hoy no usamos Google Ads para medir: si activamos su medición, también se cargará solo si aceptas las cookies. Google LLC tiene su sede en Estados Unidos.</li>
        <li><strong>Microsoft Clarity</strong> (Microsoft Corporation, Estados Unidos): mapas de calor y grabaciones anónimas de las visitas para entender cómo se usa el sitio. Oculta lo que se escribe en los formularios y solo se carga si aceptas las cookies analíticas.</li>
        <li><strong>WhatsApp</strong>, si eliges escribirnos por ahí. El servicio lo presta una empresa del grupo Meta, que además trata tus datos como responsable según su propia política de privacidad.</li>
        <li><strong>Meta Platforms</strong> (píxel de Meta), solo si aceptas su cookie en el banner. Todavía no está instalado: lo activaremos próximamente y, cuando lo hagamos, solo se cargará si lo aceptas. El detalle está en la <a href="{{ $urlCookies }}">política de cookies</a>.</li>
        <li><strong>n8n</strong>, la herramienta con la que automatizamos procesos internos y de clientes. Está instalada en nuestro propio servidor, el mismo de Hostinger en Estados Unidos (no usamos el servicio n8n Cloud).</li>
        <li><strong>Videollamadas:</strong> Google Meet, Microsoft Teams o Zoom, según lo que prefiera el cliente.</li>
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
        <li><strong>México:</strong> recibimos y tratamos en México los datos que nos das directamente (por correo, WhatsApp o el formulario). Ese envío es necesario para atender tu solicitud, preparar la propuesta y ejecutar el contrato que nos pides (art. 60, numeral 4, de la LOPDP), y a esos datos les aplicamos la LOPDP y las garantías que describe esta política. A la fecha de esta política, la Superintendencia no ha declarado que México tenga un nivel adecuado de protección.</li>
        <li><strong>Proveedores de Estados Unidos que actúan como encargados</strong>, como Hostinger (alojamiento, correo y n8n), Google (Analytics, solo si lo aceptas) y Microsoft, Google o Zoom (videollamadas): tratan los datos por cuenta nuestra y según nuestras instrucciones, bajo los contratos de encargo de cada proveedor, y la ley no considera ese acceso una transferencia (art. 34 de la LOPDP). Estados Unidos tampoco ha sido declarado con nivel adecuado de protección por la Superintendencia, por lo que su legislación puede no ofrecerte las mismas garantías que la ecuatoriana.</li>
        <li><strong>Meta</strong> (WhatsApp y, cuando lo activemos, su píxel): trata tus datos también por cuenta propia. Si nos escribes por WhatsApp o aceptas su cookie en el banner, los datos llegan a Meta en Estados Unidos, que no cuenta con una declaración de nivel adecuado. Si prefieres evitarlo, escríbenos por correo y rechaza las cookies publicitarias.</li>
        <li><strong>Cuando una empresa ecuatoriana nos encarga tratar datos</strong> de sus propios clientes, firmamos con ella un contrato de encargo que fija nuestras obligaciones y las garantías de la transferencia.</li>
    </ul>
    {{-- Fuente: LOPDP, arts. 34, 56, 57, 59 y 60, https://procuraduria.utpl.edu.ec/sitios/documentos/NormativasPublicas/Ley%20de%20Org%C3%A1nica%20de%20Protecci%C3%B3n%20de%20Datos.pdf (consultada 2026-11-30)
         Fuente: Res. SPDP-SPD-2026-0004-R, Norma general de transferencias (RO 225, 13-feb-2026), art. 23 (el encargo no es transferencia), art. 22 (CCM de la RIPD) y art. 64 (inscripción en el Registro Nacional), https://www.spdp.gob.ec/wp-content/uploads/2026/08/04.01.01-SPSP-SPD-2026-0004-R-Norma-general-de-transferencias-signed.pdf (consultada 2026-11-30)
         Fuente: listado de resoluciones de la SPDP, sin declaraciones de nivel adecuado a la fecha, https://www.spdp.gob.ec/resoluciones/ (consultada 2026-11-30)
         Criterio para el abogado: México por art. 60.4; EE. UU. como encargo; Meta como responsable propio, avisando del riesgo. --}}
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
        Te responderemos y haremos lo que corresponda en un término máximo de diez (10) días hábiles
        desde que recibamos tu solicitud (art. 62 de la LOPDP). En los derechos de acceso,
        rectificación y actualización, eliminación y oposición, además, nunca pasarán más de quince
        (15) días (arts. 13 a 16 de la LOPDP): se aplica el plazo que venza antes. Si necesitamos que
        aclares o completes tu solicitud, te lo pediremos una sola vez, dentro de los cinco (5) días
        hábiles siguientes a recibirla (art. 14 del Reglamento General).
    </p>
    {{-- Fuente: LOPDP, arts. 13, 14, 15, 16 y 62, https://procuraduria.utpl.edu.ec/sitios/documentos/NormativasPublicas/Ley%20de%20Org%C3%A1nica%20de%20Protecci%C3%B3n%20de%20Datos.pdf (consultada 2026-11-30)
         Fuente: Reglamento General LOPDP, art. 14, https://www.dspace.espol.edu.ec/bitstream/123456789/58917/3/REGLAMENTO%20DE%20LA%20LEY%20ORG%C3%81NICA%20DE%20PROTECCI%C3%93N%20DE%20DATOS%20PERSONALES.pdf (consultada 2026-11-30) --}}

    <h2 id="reclamacion">10. Reclamación ante la Superintendencia</h2>
    <p>
        Si no te respondemos en el término indicado o rechazamos tu solicitud, puedes presentar un
        reclamo administrativo ante la Superintendencia de Protección de Datos Personales de Ecuador
        (art. 64 de la LOPDP y art. 16 de su Reglamento General), por escrito en sus oficinas o con
        los formularios electrónicos de su portal,
        <a href="https://www.spdp.gob.ec" target="_blank" rel="noopener">www.spdp.gob.ec</a>. Para ese
        reclamo conviene que conserves copia de la solicitud que nos enviaste. Además, cualquier
        persona puede denunciar ante la Superintendencia una posible infracción, y conservas siempre
        las acciones civiles, penales o constitucionales que te correspondan.
    </p>
    {{-- Fuente: LOPDP, arts. 62 a 64, https://procuraduria.utpl.edu.ec/sitios/documentos/NormativasPublicas/Ley%20de%20Org%C3%A1nica%20de%20Protecci%C3%B3n%20de%20Datos.pdf (consultada 2026-11-30)
         Fuente: Res. SPDP-SPDP-2024-0013-R, Reglamento de denuncias y solicitudes, arts. 4, 5, 15 a 17, https://www.spdp.gob.ec/wp-content/uploads/2026/11/13-SPDP-SPDP-2024-0013-R-Reglamento-de-Denuncias-y-Solicitudes.pdf (consultada 2026-11-30; reformado por SPDP-SPD-2026-0038-R, no revisado) --}}

    <h2 id="delegado">11. Delegado de protección de datos</h2>
    <p>
        Hoy no tenemos un delegado de protección de datos designado. La LOPDP lo exige en los casos de
        su artículo 48, como el tratamiento a gran escala de datos sensibles o el control permanente y
        sistematizado de datos, y la Superintendencia ha añadido sectores concretos, entre ellos las
        personas jurídicas que se dedican a la publicidad o a las tecnologías de la información. RankPro
        es una persona natural y no trata datos sensibles. Si la Superintendencia nos indica que
        debemos designarlo, o nuestra actividad cambia, lo designaremos y publicaremos aquí sus datos
        de contacto. Mientras tanto, la Administración de RankPro atiende cualquier consulta sobre tus
        datos en el correo de contacto.
    </p>
    {{-- Fuente: LOPDP, art. 48, https://procuraduria.utpl.edu.ec/sitios/documentos/NormativasPublicas/Ley%20de%20Org%C3%A1nica%20de%20Protecci%C3%B3n%20de%20Datos.pdf (consultada 2026-11-30)
         Fuente: Res. SPDP-SPD-2025-0028-R, Reglamento del delegado, art. 10 (sectores obligados), resumen en https://www.ey.com/content/dam/ey-unified-site/ey-com/es-ec/technical/tax/documents/ey-legal-alert-13agos-proteccion-de-datos-reglamento-dpo.pdf (consultada 2026-11-30)
         Fuente: Oficio SPDP-IRD-2026-0283-O sobre servicios de TI, resumen en https://nmslaw.com.ec/blog/2026/07/05/spdp-prestadores-servicios-ti-designar-dpd-ecuador/ (consultada 2026-11-30)
         Criterio para el abogado: no se afirma que no sea obligatorio; solo se describe la situación. Registro Nacional (art. 51 LOPDP, art. 86 del Reglamento) sin mencionar. --}}

    <h2 id="otros">12. Decisiones automatizadas, menores y seguridad</h2>
    <p>
        <strong>Decisiones automatizadas:</strong> no tomamos decisiones basadas únicamente en el
        tratamiento automatizado de tus datos que te produzcan efectos jurídicos o te afecten de forma
        significativa. Las automatizaciones que usamos sirven para ordenar el trabajo, no para decidir
        sobre personas.
    </p>
    <p>
        <strong>Niñas, niños y adolescentes:</strong> nuestros servicios se dirigen a empresas,
        profesionales y personas mayores de edad. La LOPDP permite que los adolescentes den por sí
        mismos su consentimiento desde los 15 años (art. 21 de la LOPDP y art. 19 de su Reglamento
        General), pero, como no nos dirigimos a ellos, no tratamos a sabiendas datos de menores de 18
        años. Si detectamos que los recibimos sin la autorización de su representante legal, los
        eliminaremos.
    </p>
    {{-- Fuente: LOPDP, art. 21, https://procuraduria.utpl.edu.ec/sitios/documentos/NormativasPublicas/Ley%20de%20Org%C3%A1nica%20de%20Protecci%C3%B3n%20de%20Datos.pdf (consultada 2026-11-30)
         Fuente: Reglamento General LOPDP, art. 19, https://www.dspace.espol.edu.ec/bitstream/123456789/58917/3/REGLAMENTO%20DE%20LA%20LEY%20ORG%C3%81NICA%20DE%20PROTECCI%C3%93N%20DE%20DATOS%20PERSONALES.pdf (consultada 2026-11-30) --}}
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
