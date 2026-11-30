{{--
    Política de privacidad para Perú (Ley 29733 de Protección de Datos
    Personales y su Reglamento, aprobado por Decreto Supremo 016-2024-JUS, que
    sustituyó al Decreto Supremo 003-2013-JUS).

    El orden sigue el deber de información del art. 18 de la Ley 29733: quién es
    el titular del banco de datos, finalidades, destinatarios, transferencias,
    plazo de conservación, derechos y cómo ejercerlos. Así la persona encuentra
    lo que la ley le dice que debe encontrar.

    Puntos delicados (resueltos con el texto del Reglamento; los de
    interpretación se tomaron con el criterio más protector para el titular y
    están en la lista para el abogado):
     - Alcance: el art. VI.3.1 del Reglamento lo aplica a quien, sin estar
       establecido en Perú, ofrece servicios a personas en Perú. Por eso se
       aplica la ley y se designa representante «para el territorio peruano»
       en esta misma política (art. VII.2.1).
     - Plazos ARCO del art. 69 del Reglamento de 2024 (días = días hábiles,
       art. III.8), con la ampliación del art. 71.
     - Flujo transfronterizo a México y Estados Unidos: sin resolución de nivel
       adecuado conocida, se apoya en las excepciones del art. 15 de la ley y
       en garantías contractuales, y se comunica a la Autoridad (art. 21.2).
     - Inscripción del banco de datos (art. 42 del Reglamento): se asume la
       obligación aunque el titular sea extranjero.

    Se tutea, como en las páginas comerciales de Perú. Encargados: los mismos
    que en España y Colombia (Hostinger, panel propio como CRM, n8n
    autoalojado, Meet/Teams/Zoom, Google; Meta solo si se acepta su cookie).
--}}
@extends('pages.paises.legal._marco')

@php
    $urlCookies = \App\Support\PaisesLegal::url('es-pe', 'politica-de-cookies');
    $urlTerminos = \App\Support\PaisesLegal::url('es-pe', 'terminos-y-condiciones');
    $urlReclamaciones = \App\Support\PaisesLegal::url('es-pe', 'libro-de-reclamaciones');
@endphp

@section('indice')
    <li><a href="#titular">Titular del banco de datos</a></li>
    <li><a href="#marco">Marco legal y definiciones</a></li>
    <li><a href="#datos">Qué datos tratamos</a></li>
    <li><a href="#finalidades">Finalidades</a></li>
    <li><a href="#consentimiento">Tu consentimiento</a></li>
    <li><a href="#sensibles">Datos sensibles y de menores</a></li>
    <li><a href="#encargados">Encargados y destinatarios</a></li>
    <li><a href="#flujo">Flujo transfronterizo de datos</a></li>
    <li><a href="#conservacion">Plazos de conservación</a></li>
    <li><a href="#derechos">Tus derechos (ARCO)</a></li>
    <li><a href="#ejercicio">Cómo ejercer tus derechos</a></li>
    <li><a href="#seguridad">Seguridad</a></li>
    <li><a href="#registro">Registro Nacional de Protección de Datos Personales</a></li>
    <li><a href="#cambios">Cambios en esta política</a></li>
@endsection

@section('texto')
    <h2 id="titular">1. Titular del banco de datos</h2>
    <ul>
        <li><strong>Titular:</strong> Dilan Yovani García González, persona física con actividad empresarial en México, que opera con el nombre comercial «RankPro».</li>
        <li><strong>Identificación fiscal:</strong> RFC GAGD0501272L4 (México). No tiene RUC en Perú.</li>
        <li><strong>Domicilio:</strong> calle Pascual Ortiz Rubio 7, colonia Los Presidentes, C.P. 62980, Tlaquiltenango, Morelos, México.</li>
        <li><strong>Correo electrónico:</strong> <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a></li>
        <li><strong>Teléfono:</strong> <a href="tel:+525562230266">+52 55 6223 0266</a></li>
        <li><strong>Quién atiende tus solicitudes:</strong> la Administración de RankPro.</li>
        <li><strong>Representante para el territorio peruano</strong> (art. VII del Reglamento de la Ley 29733): la Administración de RankPro, que es nuestro punto de contacto con la Autoridad Nacional de Protección de Datos Personales, en el correo y el teléfono de este apartado.</li>
    </ul>
    {{-- Fuente: https://www.smv.gob.pe/Uploads/DS016_2024_JUS.pdf (Reglamento, DS 016-2024-JUS, arts. VI.3.1, VII y 37) (consultada 2026-11-30) --}}
    <p>
        RankPro es una agencia de marketing digital con su equipo en México que presta servicios en
        remoto a empresas y personas de Perú. Cuando recogemos datos personales de personas que están
        en Perú, los tratamos conforme a esta política. Aunque no tenemos establecimiento en Perú,
        aplicamos la Ley 29733 y su Reglamento, que se aplica también a quien, sin estar establecido en
        el país, ofrece servicios a personas que están en él (art. VI.3.1 del Reglamento).
    </p>
    <p>
        <strong>Oficial de datos personales.</strong> El Reglamento obliga a designarlo a quien trata
        grandes volúmenes de datos, datos que pueden afectar a un gran número de personas o datos
        sensibles, o tiene como actividad principal el tratamiento de datos sensibles (art. 37.1). No
        estamos en esos supuestos, porque solo tratamos datos de contacto, de clientes y de facturación,
        y no pedimos datos sensibles. La Administración de RankPro atiende tus solicitudes y las
        consultas de la Autoridad.
    </p>

    <h2 id="marco">2. Marco legal y definiciones</h2>
    <p>
        Esta política aplica la Ley 29733, Ley de Protección de Datos Personales, y su Reglamento,
        aprobado por Decreto Supremo 016-2024-JUS, publicado en el diario oficial El Peruano el 30 de
        noviembre de 2024 y vigente desde el 31 de marzo de 2025, que derogó el reglamento anterior
        (Decreto Supremo 003-2013-JUS). Los términos que usamos tienen el sentido que les da la ley:
    </p>
    {{-- Fuente: https://www.smv.gob.pe/Uploads/DS016_2024_JUS.pdf (Primera Disposición Complementaria Final: 120 días calendario tras la publicación; Disposición Complementaria Derogatoria) y https://www.elperuano.pe/noticia/266995-minjusdh-el-lunes-31-regira-nuevo-reglamento-de-ley (consultada 2026-11-30) --}}
    <ul>
        <li><strong>Datos personales:</strong> toda información sobre una persona natural que la identifica o la hace identificable.</li>
        <li><strong>Tratamiento:</strong> cualquier operación sobre datos personales, como recogerlos, registrarlos, conservarlos, usarlos, comunicarlos o suprimirlos.</li>
        <li><strong>Banco de datos personales:</strong> el conjunto organizado de datos personales, como nuestra base de contactos y clientes.</li>
        <li><strong>Titular del banco de datos:</strong> quien decide sobre el banco de datos y su tratamiento; en esta política, RankPro.</li>
        <li><strong>Encargado del tratamiento:</strong> quien trata datos por cuenta del titular, como un proveedor de alojamiento.</li>
        <li><strong>Flujo transfronterizo:</strong> el envío de datos personales a un destinatario situado fuera de Perú.</li>
    </ul>
    <p>
        Aplicamos los principios de la ley: legalidad, consentimiento, finalidad, proporcionalidad,
        calidad, seguridad, disposición de recurso y nivel de protección adecuado.
    </p>

    <h2 id="datos">3. Qué datos tratamos</h2>
    <ul>
        <li><strong>Datos de contacto</strong> que nos das al escribirnos por correo electrónico, WhatsApp, teléfono o el formulario de reservas: nombre, correo, número de celular, empresa y lo que nos cuentes en el mensaje. Si nos escribes por WhatsApp, tratamos también tu número y tu nombre de perfil.</li>
        <li><strong>Datos de clientes</strong>, si llegas a contratar: los de las personas de contacto, la propuesta y el contrato, las comunicaciones del proyecto y los accesos que nos des a tus cuentas (Google Ads, Analytics, Search Console, redes sociales, sitio web).</li>
        <li><strong>Datos de facturación:</strong> nombre o razón social, RUC o documento de identidad, dirección, importes y pagos.</li>
        <li><strong>Datos de navegación</strong>, solo si aceptas las cookies analíticas o publicitarias: páginas visitadas, cómo llegaste al sitio, dispositivo, navegador e identificadores de cookies. El detalle está en la <a href="{{ $urlCookies }}">política de cookies</a>. Además, nuestro servidor registra de forma técnica la dirección IP y la petición para mantener la seguridad del sitio.</li>
    </ul>

    <h2 id="finalidades">4. Finalidades</h2>
    <p>Usamos tus datos solo para estas finalidades:</p>
    <ul>
        <li>Responder tus consultas y prepararte una propuesta o cotización.</li>
        <li>Prestar los servicios que contrates y gestionar la relación contigo.</li>
        <li>Facturar, llevar la contabilidad y cumplir las obligaciones tributarias que nos correspondan.</li>
        <li>Atender tus reclamos y quejas, incluidos los que presentes por el <a href="{{ $urlReclamaciones }}">libro de reclamaciones</a>.</li>
        <li>Enviarte información sobre nuestros servicios, solo si nos das tu consentimiento para ello. Puedes pedirnos que dejemos de enviarla en cualquier momento.</li>
        <li>Medir el uso del sitio y de nuestras campañas con cookies analíticas y publicitarias, solo si las aceptas en el banner.</li>
        <li>Mantener la seguridad del sitio y atender requerimientos de autoridades.</li>
    </ul>
    <p>
        No vendemos tus datos ni los usamos para finalidades distintas de las que te informamos. Si
        quisiéramos usarlos para otra finalidad, te pediríamos un nuevo consentimiento.
    </p>

    <h2 id="consentimiento">5. Tu consentimiento</h2>
    <p>
        Tratamos tus datos con tu consentimiento <strong>previo, informado, expreso e
        inequívoco</strong> (art. 13.5 de la Ley 29733), o cuando la ley nos permite hacerlo sin él,
        por ejemplo cuando los datos son necesarios para preparar o ejecutar un contrato en el que
        eres parte o para cumplir una obligación legal (art. 14 de la Ley 29733).
    </p>
    <p>
        Antes de recoger tus datos te informamos de esta política. El consentimiento para finalidades
        que no son necesarias para el servicio, como el envío de información comercial o las cookies
        analíticas y publicitarias, es aparte y voluntario: puedes negarte sin que eso afecte a tu
        consulta o al servicio.
    </p>
    <p>
        Puedes darnos tu consentimiento por escrito (en un correo o un mensaje de WhatsApp),
        verbalmente (en una llamada o videollamada) o con un clic en un canal digital (art. 5.1 del
        Reglamento), y guardamos constancia de él, porque nos corresponde probarlo (art. 9). Para
        enviarte información comercial te lo pedimos aparte, de forma directa y para esa finalidad
        concreta: si no nos lo das, no volvemos a contactarte con ese fin (art. 26 del Reglamento).
    </p>
    {{-- Fuente: https://www.smv.gob.pe/Uploads/DS016_2024_JUS.pdf (arts. 5, 9, 10, 26 y III.8 «Días: días hábiles») (consultada 2026-11-30) --}}
    <p>
        Puedes revocar tu consentimiento u oponerte al envío de información comercial en cualquier
        momento, sin dar razones, gratis y sin efecto retroactivo, escribiéndonos al correo del
        apartado 1. Lo atenderemos en un máximo de diez (10) días hábiles (arts. 10 y 26.5 del
        Reglamento).
    </p>

    <h2 id="sensibles">6. Datos sensibles y de menores</h2>
    <p>
        <strong>Datos sensibles.</strong> No pedimos datos sensibles, como los de salud, origen racial
        o étnico, opiniones políticas, convicciones religiosas, afiliación sindical, vida sexual o
        datos biométricos. Te pedimos que no los incluyas en tus mensajes. Si alguna vez fuera
        necesario tratarlos, te pediríamos un consentimiento por escrito (art. 13.6 de la Ley 29733).
    </p>
    <p>
        <strong>Menores de edad.</strong> Nuestros servicios se dirigen a empresas, profesionales y
        personas mayores de edad. No tratamos a sabiendas datos de menores. Según el Reglamento, los
        mayores de catorce y menores de dieciocho años pueden consentir el tratamiento de sus datos si
        la información se les da en un lenguaje comprensible para ellos; por debajo de los catorce
        años hace falta el consentimiento de quien ejerce la patria potestad o la tutela (arts. 22 y 25
        del Reglamento). Aun así, como nuestros servicios no se dirigen a menores, si detectamos que
        recibimos datos de un menor de edad sin el consentimiento de sus padres o tutores, los
        suprimiremos.
    </p>
    {{-- Fuente: https://www.smv.gob.pe/Uploads/DS016_2024_JUS.pdf (arts. 22.2, 25.2 y 25.3) (consultada 2026-11-30) --}}

    <h2 id="encargados">7. Encargados y destinatarios</h2>
    <p>
        Solo comunicamos tus datos a las autoridades cuando una ley nos obliga y a los proveedores que
        nos prestan servicios, que actúan como encargados del tratamiento y solo pueden usarlos por
        cuenta nuestra y protegerlos:
    </p>
    <ul>
        <li><strong>Alojamiento web y servidor:</strong> Hostinger, cuyos servidores están en Estados Unidos. En ese mismo alojamiento funciona el panel propio de RankPro, el software con el que gestionamos los contactos y los clientes: no usamos un CRM de terceros.</li>
        <li><strong>Correo electrónico:</strong> Hostinger, que nos presta también el correo de rankprosolutions.com.mx.</li>
        <li><strong>Google</strong> (Google Tag Manager y Google Analytics 4), solo si aceptas las cookies. Hoy no usamos Google Ads para medir: si activamos su medición, también se cargará solo si aceptas las cookies. Google LLC tiene su sede en Estados Unidos.</li>
        <li><strong>Microsoft Clarity</strong> (Microsoft Corporation, Estados Unidos): mapas de calor y grabaciones anónimas de las visitas para entender cómo se usa el sitio. Oculta lo que se escribe en los formularios y solo se carga si aceptas las cookies analíticas.</li>
        <li><strong>WhatsApp</strong>, si eliges escribirnos por ahí. El servicio lo presta una empresa del grupo Meta, que además trata tus datos por su cuenta según su propia política de privacidad.</li>
        <li><strong>Meta Platforms</strong> (píxel de Meta), solo si aceptas su cookie en el banner. Todavía no está instalado: lo activaremos próximamente y, cuando lo hagamos, solo se cargará si lo aceptas. El detalle está en la <a href="{{ $urlCookies }}">política de cookies</a>.</li>
        <li><strong>n8n</strong>, la herramienta con la que automatizamos procesos internos y de clientes. Está instalada en nuestro propio servidor, el mismo de Hostinger en Estados Unidos (no usamos el servicio n8n Cloud).</li>
        <li><strong>Videollamadas:</strong> Google Meet, Microsoft Teams o Zoom, según lo que prefiera el cliente.</li>
    </ul>

    <h2 id="flujo">8. Flujo transfronterizo de datos</h2>
    <p>
        RankPro está en México, así que tus datos se tratan fuera de Perú. La Ley 29733 (art. 15)
        permite el flujo transfronterizo cuando el país de destino ofrece niveles de protección
        adecuados o, si no, cuando quien envía los datos garantiza que se tratarán conforme a la ley.
        No hace falta esa garantía, entre otros casos, cuando tú das tu consentimiento o cuando el
        envío es necesario para ejecutar un contrato en el que eres parte.
    </p>
    <ul>
        <li><strong>México:</strong> es donde está nuestro equipo y donde tratamos tus datos para responderte y prestarte el servicio.</li>
        <li><strong>Estados Unidos y otros países:</strong> donde están los servidores de algunos de nuestros proveedores, como Hostinger (alojamiento, correo y n8n), Google, Microsoft y Zoom (videollamadas) y Meta (cuando activemos su píxel y solo si lo aceptas). Exigimos a estos proveedores que protejan los datos mediante sus condiciones contractuales.</li>
    </ul>
    <p>
        El nivel adecuado de un país lo declara la Autoridad mediante resolución (art. 19 del
        Reglamento). No nos consta una resolución que lo reconozca a México ni a Estados Unidos, así que
        tratamos estos envíos como si esos países no tuvieran un nivel adecuado: se apoyan en que son
        necesarios para ejecutar el contrato en el que eres parte y, en los demás casos, como cuando nos
        consultas antes de contratar o aceptas las cookies, en tu consentimiento (art. 15, numerales 4 y
        7, de la Ley 29733). Además, exigimos a nuestros proveedores, por contrato, obligaciones al menos
        iguales a las que nos impone la ley peruana (art. 20 del Reglamento).
    </p>
    <p>
        El Reglamento exige poner el flujo transfronterizo en conocimiento de la Autoridad, que lo
        inscribe en el Registro Nacional de Protección de Datos Personales (art. 21.2). Lo comunicaremos
        junto con la inscripción de nuestro banco de datos (apartado 13).
    </p>
    {{-- Fuente: https://diariooficial.elperuano.pe/Normas/obtenerDocumento?idNorma=23 (Ley 29733, art. 15) y https://www.smv.gob.pe/Uploads/DS016_2024_JUS.pdf (arts. 18 a 21) (consultada 2026-11-30) --}}

    <h2 id="conservacion">9. Plazos de conservación</h2>
    <ul>
        <li><strong>Consultas que no terminan en contrato:</strong> cinco (5) años desde el último contacto, por si retomas la conversación.</li>
        <li><strong>Clientes:</strong> mientras dure la relación y, después, durante cinco (5) años desde que termine.</li>
        <li><strong>Facturación y contabilidad:</strong> los mismos cinco (5) años desde el fin de la relación o, si es más largo, el plazo que exijan las obligaciones tributarias y contables aplicables.</li>
        <li><strong>Reclamos y quejas:</strong> al menos dos (2) años desde que los presentas, el mínimo que exige el Reglamento del Libro de Reclamaciones (art. 12), incluida la constancia de nuestra respuesta. Si además eres cliente, se aplica el plazo de clientes cuando sea más largo.</li>
        {{-- Fuente: https://busquedas.elperuano.pe/api/visor_html/1041477-1 (DS 006-2014-PCM, art. 12 del Reglamento del Libro de Reclamaciones) (consultada 2026-11-30) --}}
        <li><strong>Cookies:</strong> la duración indicada en la <a href="{{ $urlCookies }}">política de cookies</a>. Los datos de Google Analytics se conservan 14 meses.</li>
    </ul>
    <p>Pasados esos plazos, suprimimos los datos o los anonimizamos.</p>

    <h2 id="derechos">10. Tus derechos (ARCO)</h2>
    <p>Sobre tus datos personales tienes derecho a (arts. 18 a 25 de la Ley 29733):</p>
    <ul>
        <li><strong>Información:</strong> saber quién trata tus datos, para qué, a quién se comunican y cuánto tiempo se conservan.</li>
        <li><strong>Acceso:</strong> saber qué datos tuyos tenemos, cómo los obtuvimos y a quién los hemos comunicado.</li>
        <li><strong>Rectificación</strong> (actualización e inclusión): corregir tus datos si son inexactos, incompletos o están desactualizados.</li>
        <li><strong>Cancelación</strong> (supresión): pedir que los borremos cuando ya no sean necesarios para la finalidad, cuando revoques tu consentimiento o cuando no se traten conforme a la ley, salvo que debamos conservarlos por ley o por contrato.</li>
        <li><strong>Oposición:</strong> oponerte a que tratemos tus datos por un motivo legítimo relacionado con tu situación, o en cualquier caso al envío de información comercial.</li>
        <li><strong>Tratamiento objetivo:</strong> no verte sometido a decisiones basadas solo en un tratamiento automatizado que te afecten de forma significativa. No tomamos decisiones de ese tipo.</li>
    </ul>
    <p>
        Ejercer estos derechos es gratuito. Si no te respondemos o no estás conforme con la respuesta,
        puedes presentar una reclamación ante la <strong>Autoridad Nacional de Protección de Datos
        Personales</strong> del Ministerio de Justicia y Derechos Humanos mediante el procedimiento de
        tutela (art. 24 de la Ley 29733).
    </p>

    <h2 id="ejercicio">11. Cómo ejercer tus derechos</h2>
    <p>
        Escríbenos a <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>
        con el asunto «Protección de datos». Tus solicitudes las atiende la Administración de RankPro.
        Indica en tu solicitud:
    </p>
    <ul>
        <li>tu nombre y una copia de tu documento de identidad (DNI, carné de extranjería o pasaporte) o, si actúas en nombre de otra persona, el documento que acredite tu representación;</li>
        <li>qué derecho quieres ejercer y sobre qué datos;</li>
        <li>un correo o domicilio para responderte;</li>
        <li>si quieres rectificar datos, los datos correctos y, si hace falta, el documento que lo acredite.</li>
    </ul>
    <p>
        Te responderemos en un plazo máximo de ocho (8) días hábiles para el derecho de información,
        veinte (20) días hábiles para el de acceso y diez (10) días hábiles para los de rectificación,
        cancelación y oposición, contados desde el día siguiente a recibir tu solicitud (art. 69 del
        Reglamento). Salvo el de información, estos plazos pueden ampliarse una sola vez y por otro
        igual cuando las circunstancias lo justifiquen; si lo hacemos, te lo comunicaremos con su
        justificación antes de que venza el plazo (art. 71). Si a tu solicitud le falta información, te
        la pediremos dentro de los siete (7) días hábiles siguientes a recibirla, y el plazo de
        respuesta queda en suspenso hasta que nos la envíes (art. 70).
    </p>
    {{-- Fuente: https://www.smv.gob.pe/Uploads/DS016_2024_JUS.pdf (arts. 69, 70, 71 y III.8) (consultada 2026-11-30) --}}

    <h2 id="seguridad">12. Seguridad</h2>
    <p>
        Aplicamos medidas técnicas, organizativas y legales para evitar la pérdida, la alteración y el
        acceso o uso no autorizado de tus datos, como conexión cifrada (HTTPS), accesos con contraseña
        y permisos limitados al personal que los necesita, y exigimos lo mismo a nuestros encargados.
        Documentamos cualquier incidente de seguridad, sus efectos y las medidas que tomamos (art. 35
        del Reglamento).
    </p>
    <p>
        Si un incidente expone grandes volúmenes de datos, puede afectar a un gran número de personas,
        afecta a datos sensibles o causa un perjuicio evidente a otros derechos o libertades, lo
        notificaremos a la Autoridad Nacional de Protección de Datos Personales como máximo dentro de
        las 48 horas siguientes a conocerlo y, si ocurre en el entorno digital, también al Centro
        Nacional de Seguridad Digital (art. 34 del Reglamento). Si el incidente puede afectarte, te lo
        comunicaremos también a ti dentro de las 48 horas, en un lenguaje sencillo, con las medidas que
        hayamos tomado para mitigar sus efectos.
    </p>
    {{-- Fuente: https://www.smv.gob.pe/Uploads/DS016_2024_JUS.pdf (arts. 34 y 35) (consultada 2026-11-30) --}}

    <h2 id="registro">13. Registro Nacional de Protección de Datos Personales</h2>
    <p>
        La Ley 29733 (art. 34) obliga a inscribir los bancos de datos personales en el Registro
        Nacional de Protección de Datos Personales que lleva la Autoridad, y el Reglamento obliga a
        tramitar su creación, modificación o cancelación (art. 42). Aunque RankPro no está establecido
        en Perú, asume esta obligación para su banco de datos de contactos y clientes, junto con la
        comunicación del flujo transfronterizo del apartado 8. Publicaremos aquí el código de
        inscripción cuando la Autoridad lo asigne.
    </p>
    {{-- Fuente: https://diariooficial.elperuano.pe/Normas/obtenerDocumento?idNorma=23 (Ley 29733, art. 34) y https://www.smv.gob.pe/Uploads/DS016_2024_JUS.pdf (arts. 42 a 45) (consultada 2026-11-30) --}}

    <h2 id="cambios">14. Cambios en esta política</h2>
    <p>
        Esta política rige desde el 30 de noviembre de 2026. Si la cambiamos de forma
        sustancial, te lo informaremos antes de aplicar los cambios y, si afectan a la finalidad del
        tratamiento, te pediremos un nuevo consentimiento. Consulta también los
        <a href="{{ $urlTerminos }}">términos y condiciones</a> y la
        <a href="{{ $urlCookies }}">política de cookies</a>.
    </p>
@endsection
