{{--
    Política de privacidad para Argentina (Ley 25.326 de Protección de los Datos
    Personales y su Decreto reglamentario 1558/2001). Autoridad de control: la
    Agencia de Acceso a la Información Pública (AAIP), que absorbió a la antigua
    Dirección Nacional de Protección de Datos Personales.

    El orden sigue lo que el art. 6 de la ley obliga a informar al recoger los
    datos (finalidad, destinatarios, base de datos y responsable, carácter de la
    respuesta, derechos) y añade lo que la ley exige en otros artículos:
    consentimiento (art. 5), sensibles (art. 7), cesión y transferencias
    (arts. 11 y 12), derechos (arts. 14 a 16), seguridad (art. 9) y registro
    (art. 21). La leyenda obligatoria va literal en su propio apartado: hoy es
    la del art. 3 de la Resolución AAIP 14/2018, que derogó la Disposición
    10/2008 y exige exhibir la información del art. 6 antes de recoger datos.

    Criterios (fuentes y dudas en pendientes-es-ar, sección del abogado):
     - La AAIP dice que quien trata datos de personas en Argentina sin estar
       establecido allí debe inscribirse para cumplir la Ley 25.326: se aplica
       la ley entera y se inscriben las bases (acción del dueño).
     - México y Estados Unidos NO figuran entre los países adecuados
       (Disposición 60/2016 y Resolución AAIP 34/2019): la transferencia se
       apoya en el consentimiento expreso y en garantías contractuales.

    Se usa el voseo («vos», «podés») como el resto de /es-ar. Encargados: los
    mismos que en España y Colombia (Hostinger, panel propio como CRM, n8n
    autoalojado, Meet/Teams/Zoom, Google; Meta solo con consentimiento).
--}}
@extends('pages.paises.legal._marco')

@php
    $urlCookies = \App\Support\PaisesLegal::url('es-ar', 'politica-de-cookies');
    $urlTerminos = \App\Support\PaisesLegal::url('es-ar', 'terminos-y-condiciones');
@endphp

@section('indice')
    <li><a href="#responsable">Responsable de la base de datos</a></li>
    <li><a href="#marco">Marco legal y definiciones</a></li>
    <li><a href="#datos">Qué datos tratamos</a></li>
    <li><a href="#finalidades">Para qué los usamos</a></li>
    <li><a href="#consentimiento">Tu consentimiento</a></li>
    <li><a href="#sensibles">Datos sensibles y de menores</a></li>
    <li><a href="#destinatarios">Con quién compartimos tus datos</a></li>
    <li><a href="#transferencias">Transferencias internacionales</a></li>
    <li><a href="#derechos">Tus derechos</a></li>
    <li><a href="#ejercicio">Cómo ejercer tus derechos</a></li>
    <li><a href="#leyenda">Información obligatoria (Resolución AAIP 14/2018)</a></li>
    <li><a href="#seguridad">Seguridad y conservación</a></li>
    <li><a href="#registro">Registro de bases de datos</a></li>
    <li><a href="#cambios">Cambios en esta política</a></li>
@endsection

@section('texto')
    <h2 id="responsable">1. Responsable de la base de datos</h2>
    <ul>
        <li><strong>Titular:</strong> Dilan Yovani García González, persona física, con el nombre comercial «RankPro».</li>
        <li><strong>Identificación:</strong> RFC GAGD0501272L4 (México).</li>
        <li><strong>Domicilio:</strong> calle Pascual Ortiz Rubio 7, colonia Los Presidentes, C.P. 62980, Tlaquiltenango, Morelos, México.</li>
        <li><strong>Correo electrónico:</strong> <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a></li>
        <li><strong>Teléfono:</strong> <a href="tel:+525562230266">+52 55 6223 0266</a></li>
    </ul>
    <p>
        RankPro es una agencia de marketing digital con su equipo en México que presta servicios en
        remoto a empresas y personas de Argentina. Cuando recogemos datos personales de personas que
        están en Argentina, los tratamos conforme a esta política y a la Ley 25.326, aunque no
        tengamos establecimiento en Argentina: la AAIP considera que quien trata datos de personas de
        Argentina sin estar establecido en el país también debe cumplir esa ley.
    </p>
    {{-- Fuente: https://www.argentina.gob.ar/aaip/datospersonales/tramites («no se encuentran establecidas en el territorio, deben inscribirse con el fin de dar cumplimiento a la Ley 25326») (consultada 2026-11-30) --}}

    <h2 id="marco">2. Marco legal y definiciones</h2>
    <p>
        Esta política se basa en la Ley 25.326 de Protección de los Datos Personales y en su Decreto
        reglamentario 1558/2001. Los términos que usamos tienen el sentido que les da la ley (art. 2):
    </p>
    <ul>
        <li><strong>Titular de los datos:</strong> la persona cuyos datos se tratan; en esta política, vos.</li>
        <li><strong>Dato personal:</strong> información de cualquier tipo referida a personas determinadas o determinables.</li>
        <li><strong>Tratamiento:</strong> cualquier operación sobre datos personales, como recogerlos, guardarlos, usarlos, comunicarlos o borrarlos.</li>
        <li><strong>Responsable de la base de datos:</strong> quien decide sobre la base de datos y su finalidad; en esta política, RankPro.</li>
        <li><strong>Usuario de datos o encargado:</strong> quien trata datos por cuenta del responsable, como un proveedor de alojamiento.</li>
    </ul>
    <p>
        La autoridad de control de la ley es la Agencia de Acceso a la Información Pública (AAIP).
    </p>
    {{-- Fuente: Res. AAIP 14/2018 (la AAIP es el Órgano de Control de la Ley 25.326) https://www.argentina.gob.ar/normativa/nacional/norma-307621/texto (consultada 2026-11-30) --}}

    <h2 id="datos">3. Qué datos tratamos</h2>
    <ul>
        <li><strong>Datos de contacto</strong> que nos das al escribirnos por correo electrónico, WhatsApp, teléfono o el formulario de reservas: nombre, correo, número de celular, empresa y lo que nos cuentes en el mensaje. Si nos escribís por WhatsApp, tratamos también tu número y tu nombre de perfil.</li>
        <li><strong>Datos de clientes</strong>, si llegás a contratar: los de las personas de contacto, la propuesta y el contrato, las comunicaciones del proyecto y los accesos que nos des a tus cuentas (Google Ads, Analytics, Search Console, redes sociales, sitio web).</li>
        <li><strong>Datos de facturación:</strong> nombre o razón social, CUIT o DNI, domicilio, importes y pagos.</li>
        <li><strong>Datos de navegación</strong>, solo si aceptás las cookies analíticas o publicitarias: páginas visitadas, cómo llegaste al sitio, dispositivo, navegador e identificadores de cookies. El detalle está en la <a href="{{ $urlCookies }}">política de cookies</a>. Además, nuestro servidor registra de forma técnica la dirección IP y la petición para mantener la seguridad del sitio.</li>
    </ul>
    <p>
        Los datos que te pedimos en un formulario son los necesarios para responderte: si no nos los
        das, no vamos a poder atender tu consulta. Los demás son opcionales y te lo indicamos.
    </p>

    <h2 id="finalidades">4. Para qué los usamos</h2>
    <ul>
        <li>Responder tus consultas y prepararte una propuesta o un presupuesto.</li>
        <li>Prestar los servicios contratados y gestionar la relación con el cliente.</li>
        <li>Facturar, llevar la contabilidad y cumplir las obligaciones fiscales que nos correspondan.</li>
        <li>Mandarte información sobre nuestros servicios, solo si nos autorizás a hacerlo. Podés pedirnos que dejemos de enviarla en cualquier momento y retiraremos tus datos de esos envíos (art. 27 de la Ley 25.326).</li>
        <li>Medir el uso del sitio y de nuestras campañas con cookies analíticas y publicitarias, solo si las aceptás en el banner.</li>
        <li>Mantener la seguridad del sitio y atender reclamos o requerimientos de autoridades.</li>
    </ul>
    <p>
        No vendemos tus datos ni los usamos para finalidades distintas o incompatibles con las que te
        informamos al recogerlos (art. 4 de la Ley 25.326).
    </p>

    <h2 id="consentimiento">5. Tu consentimiento</h2>
    <p>
        Solo tratamos tus datos con tu <strong>consentimiento libre, expreso e informado</strong>
        (art. 5 de la Ley 25.326). Antes de que nos los des te informamos para qué los vamos a usar,
        quién los recibe y cuáles son tus derechos, con esta política y con el aviso que acompaña a
        cada formulario. El consentimiento tiene que ser expreso: no lo deducimos de que nos escribas.
        En el formulario de agenda te pedimos solo los datos necesarios para la cita y los usamos
        únicamente para gestionarla. Si nos escribís por correo o WhatsApp, o nos llamás, usamos tus datos solo para responderte y, si
        lo pedís, prepararte una propuesta; en nuestra primera respuesta te enlazamos esta política y
        te pedimos que confirmes tu consentimiento antes de usarlos para cualquier otra finalidad o de
        guardarlos en nuestro panel de clientes.
    </p>
    <p>
        No necesitamos tu consentimiento cuando los datos son necesarios para cumplir un contrato que
        firmaste con nosotros o para prepararlo, ni en los demás casos del art. 5.2 de la ley. Podés
        retirar tu consentimiento en cualquier momento escribiéndonos al correo del apartado 10, sin
        efecto retroactivo y salvo que exista una obligación legal o contractual de conservar los datos.
    </p>

    <h2 id="sensibles">6. Datos sensibles y de menores</h2>
    <p>
        <strong>Datos sensibles.</strong> No pedimos datos sensibles, es decir, los que revelan origen
        racial o étnico, opiniones políticas, convicciones religiosas, filosóficas o morales,
        afiliación sindical, salud o vida sexual. Nadie está obligado a darlos (art. 7 de la Ley
        25.326): te pedimos que no los incluyas en tus mensajes.
    </p>
    <p>
        <strong>Menores de edad.</strong> Nuestros servicios se dirigen a empresas, profesionales y
        personas mayores de 18 años. No tratamos a sabiendas datos de menores. Si detectamos que los
        recibimos sin la autorización de sus representantes, los vamos a borrar.
    </p>

    <h2 id="destinatarios">7. Con quién compartimos tus datos</h2>
    <p>
        Solo comunicamos tus datos a las autoridades cuando una ley nos obliga y a los proveedores que
        nos prestan servicios, que los tratan por cuenta nuestra, bajo un contrato que les impide
        usarlos para otra cosa y les obliga a protegerlos (art. 25 de la Ley 25.326):
    </p>
    <ul>
        <li><strong>Alojamiento web y servidor:</strong> Hostinger, cuyos servidores están en Estados Unidos. En ese mismo alojamiento funciona el panel propio de RankPro, el software con el que gestionamos los contactos y los clientes: no usamos un CRM de terceros.</li>
        <li><strong>Correo electrónico:</strong> Hostinger, que nos presta también el correo de rankprosolutions.com.mx.</li>
        <li><strong>Google</strong> (Google Tag Manager y Google Analytics 4), solo si aceptás las cookies. Hoy no usamos Google Ads para medir: si activamos su medición, también se cargará solo si aceptás las cookies. Google LLC tiene su sede en Estados Unidos.</li>
        <li><strong>Microsoft Clarity</strong> (Microsoft Corporation, Estados Unidos): mapas de calor y grabaciones anónimas de las visitas para entender cómo se usa el sitio. Oculta lo que se escribe en los formularios y solo se carga si aceptás las cookies analíticas.</li>
        <li><strong>WhatsApp</strong>, si elegís escribirnos por ahí. El servicio lo presta una empresa del grupo Meta, que además trata tus datos como responsable según su propia política de privacidad.</li>
        <li><strong>Meta Platforms</strong> (píxel de Meta), solo si aceptás su cookie en el banner. Todavía no está instalado: lo vamos a activar próximamente y, cuando lo hagamos, solo se cargará si lo aceptás. El detalle está en la <a href="{{ $urlCookies }}">política de cookies</a>.</li>
        <li><strong>n8n</strong>, la herramienta con la que automatizamos procesos internos y de clientes. Está instalada en nuestro propio servidor, el mismo de Hostinger en Estados Unidos (no usamos el servicio n8n Cloud).</li>
        <li><strong>Videollamadas:</strong> Google Meet, Microsoft Teams o Zoom, según lo que prefiera el cliente.</li>
    </ul>

    <h2 id="transferencias">8. Transferencias internacionales</h2>
    <p>
        RankPro está en México, así que tus datos se tratan fuera de Argentina. La Ley 25.326 (art. 12)
        prohíbe transferir datos a países que no ofrezcan un nivel de protección adecuado, salvo
        excepciones. Según su Decreto reglamentario 1558/2001, esa prohibición no rige cuando el
        titular consiente expresamente la transferencia, y la protección adecuada puede darse también
        mediante cláusulas contractuales entre quien envía y quien recibe los datos.
    </p>
    <ul>
        <li><strong>México y Estados Unidos</strong> no figuran entre los países que la AAIP considera con protección adecuada (Disposición 60/2016 y Resolución AAIP 34/2019). Por eso la transferencia se basa, ante todo, en tu <strong>consentimiento expreso</strong>.</li>
        <li><strong>Proveedores en Estados Unidos</strong>, como Hostinger (alojamiento, correo y n8n), Google, Microsoft y Zoom (videollamadas) o Meta (cuando activemos su píxel y solo si lo aceptás): además de tu consentimiento, el envío se ampara en las condiciones contractuales de protección de datos de cada proveedor, que les obligan a tratar los datos solo por nuestra cuenta y a protegerlos.</li>
    </ul>
    {{-- Fuente: https://www.argentina.gob.ar/aaip/datospersonales/transferencias-internacionales (países adecuados según Disp. 60/2016 y Res. AAIP 34/2019; mecanismos: consentimiento expreso, cláusulas modelo de la Disp. 60/2016 y de la Res. AAIP 198/2023, normas corporativas vinculantes) y https://www.argentina.gob.ar/normativa/nacional/disposición-60-2016-267922/texto (consultadas 2026-11-30) --}}
    <p>
        Te pedimos ese consentimiento de forma expresa y separada, con la confirmación que te pedimos
        en nuestra primera respuesta (apartado 5). Si no lo das, solo usamos tus datos para responder a tu consulta.
        Podés pedirnos información sobre las garantías aplicadas escribiendo al correo de contacto.
    </p>

    <h2 id="derechos">9. Tus derechos</h2>
    <p>Como titular de los datos tenés derecho a:</p>
    <ul>
        <li><strong>Acceso</strong> (art. 14 de la Ley 25.326): saber qué datos tuyos tenemos, de dónde salieron, para qué los usamos y a quién se los comunicamos. Es <strong>gratuito a intervalos no inferiores a seis meses</strong>, salvo que acredites un interés legítimo para pedirlo antes. Te respondemos dentro de los <strong>diez (10) días corridos</strong> desde que recibamos tu pedido, de forma clara y sin códigos.</li>
        <li><strong>Rectificación y actualización</strong> (art. 16): que corrijamos o completemos tus datos si son inexactos o están incompletos.</li>
        <li><strong>Supresión</strong> (art. 16): que borremos tus datos cuando ya no sean necesarios o no corresponda tratarlos, salvo que la ley o un contrato nos obliguen a conservarlos o que borrarlos perjudique derechos de terceros.</li>
        <li><strong>Confidencialidad o bloqueo</strong> de tus datos mientras resolvemos un pedido de rectificación o supresión.</li>
        <li><strong>Retirar tu consentimiento</strong> y pedir que dejemos de mandarte información comercial (art. 27).</li>
    </ul>
    <p>
        La rectificación, actualización o supresión la hacemos dentro de los <strong>cinco (5) días
        hábiles</strong> desde que recibamos tu pedido (art. 16). Si no te respondemos en los plazos
        legales, o la respuesta no te conforma, podés presentar un reclamo ante la AAIP (apartado 11).
    </p>

    <h2 id="ejercicio">10. Cómo ejercer tus derechos</h2>
    <p>
        Los pedidos sobre tus datos los atiende la Administración de RankPro. Escribinos a
        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>
        con el asunto «Protección de datos», o llamanos al <a href="tel:+525562230266">+52 55 6223 0266</a>.
        En el pedido indicá:
    </p>
    <ul>
        <li>Tu nombre y apellido y una copia de tu DNI u otro documento que acredite tu identidad (o, si actuás por otra persona, el poder o la representación).</li>
        <li>Qué derecho querés ejercer y sobre qué datos.</li>
        <li>Para rectificar o actualizar, el dato correcto y, si hace falta, el documento que lo respalde.</li>
        <li>Un correo electrónico o domicilio donde quieras recibir la respuesta.</li>
    </ul>
    <p>
        El ejercicio de tus derechos es gratuito. Solo usamos el documento para comprobar tu identidad
        y lo borramos al cerrar el pedido.
    </p>

    <h2 id="leyenda">11. Información obligatoria (Resolución AAIP 14/2018)</h2>
    <p>
        <strong>LA AGENCIA DE ACCESO A LA INFORMACIÓN PÚBLICA, en su carácter de Órgano de Control de
        la Ley N° 25.326, tiene la atribución de atender las denuncias y reclamos que interpongan
        quienes resulten afectados en sus derechos por incumplimiento de las normas vigentes en
        materia de protección de datos personales.</strong>
    </p>
    {{-- Fuente: Res. AAIP 14/2018, art. 1 (deroga la Disp. 10/2008), art. 2 (exhibir la información del art. 6 de la Ley 25.326 antes de recoger los datos) y art. 3 (texto literal de la leyenda) https://www.argentina.gob.ar/normativa/nacional/norma-307621/texto (consultada 2026-11-30) --}}
    <p>
        Recordá además que podés ejercer tu derecho de acceso en forma gratuita a intervalos no
        inferiores a seis meses, salvo que acredites un interés legítimo para hacerlo antes (art. 14,
        inciso 3, de la Ley 25.326). Esta información y la leyenda anterior están siempre disponibles
        en esta página, enlazada desde el pie de todo el sitio. Podés contactar a la AAIP en
        <a href="https://www.argentina.gob.ar/aaip" target="_blank" rel="noopener">www.argentina.gob.ar/aaip</a>.
    </p>

    <h2 id="seguridad">12. Seguridad y conservación</h2>
    <p>
        Aplicamos medidas técnicas y organizativas para garantizar la seguridad y la confidencialidad
        de tus datos y evitar que se alteren, pierdan o consulten sin autorización (arts. 9 y 10 de la
        Ley 25.326), como conexión cifrada (HTTPS), accesos con contraseña y permisos limitados al
        personal que los necesita, y exigimos lo mismo a nuestros proveedores.
    </p>
    <ul>
        <li><strong>Consultas que no terminan en contrato:</strong> cinco (5) años desde el último contacto, por si retomás la conversación.</li>
        <li><strong>Clientes:</strong> mientras dure la relación y, después, durante cinco (5) años desde que termine, que es el plazo genérico de prescripción de las acciones en Argentina (art. 2560 del Código Civil y Comercial).</li>
        <li><strong>Facturación y contabilidad:</strong> los mismos cinco (5) años desde el fin de la relación o, si es más largo, el plazo que exijan las obligaciones fiscales y contables aplicables.</li>
        <li><strong>Cookies:</strong> la duración indicada en la <a href="{{ $urlCookies }}">política de cookies</a>. Los datos de Google Analytics se conservan 14 meses.</li>
    </ul>

    <h2 id="registro">13. Registro de bases de datos</h2>
    <p>
        La Ley 25.326 (art. 21) obliga a inscribir en el Registro Nacional de Bases de Datos que lleva
        la AAIP las bases de datos públicas y las privadas destinadas a proporcionar informes, y la
        AAIP pide inscribir los archivos y bases que permitan obtener información sobre las personas,
        también a quienes tratan datos de personas de Argentina sin estar establecidos en el país.
        Por eso RankPro va a inscribir sus bases de datos en el Registro Nacional de Bases de Datos
        Personales y publicará aquí el número de inscripción en cuanto la AAIP lo asigne.
    </p>
    {{-- Fuente: https://www.argentina.gob.ar/aaip/datospersonales/tramites (consultada 2026-11-30); trámite: https://www.argentina.gob.ar/aaip/datospersonales/registra-base-datos-privada . Consultas de responsables no establecidos: registrobasesdedatos@aaip.gob.ar --}}

    <h2 id="cambios">14. Cambios en esta política</h2>
    <p>
        Esta política rige desde el 30 de noviembre de 2026. Si la cambiamos de forma
        sustancial, te lo vamos a avisar antes de aplicar los cambios y, si afectan a la finalidad
        del tratamiento, te pediremos de nuevo tu consentimiento. Consultá también la
        <a href="{{ $urlCookies }}">política de cookies</a> y los
        <a href="{{ $urlTerminos }}">términos y condiciones</a>.
    </p>
@endsection
