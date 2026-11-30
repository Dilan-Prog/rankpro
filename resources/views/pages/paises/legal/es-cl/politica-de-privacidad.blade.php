{{--
    Política de privacidad para Chile: Ley 19.628 sobre protección de la vida
    privada, tal como queda reformada por la Ley 21.719 (Diario Oficial del 13 de
    diciembre de 2024), que crea la Agencia de Protección de Datos Personales.

    Se redacta para el régimen nuevo (bases de licitud, derechos de acceso,
    rectificación, supresión, oposición, portabilidad y bloqueo, Agencia) porque
    es el que rige o va a regir, y cumplirlo desde ya no tiene costo. La ley fijaba
    su vigencia el 1 de diciembre de 2026; la Ley 21.855 (Diario Oficial del 23 de
    noviembre de 2026) la trasladó al 15 de octubre de 2027. Hasta esa fecha rige el
    texto anterior de la Ley 19.628, y por eso la reclamación ante la Agencia
    convive con la vía judicial actual (art. 16 de la Ley 19.628) y el plazo de
    respuesta se da para los dos regímenes.

    Los puntos de interpretación (aplicación territorial antes de la vigencia,
    medio de contacto del art. 10 para una persona natural extranjera, garantía
    de las transferencias a México y Estados Unidos sin adecuación ni cláusulas
    modelo de la Agencia) llevan el criterio más protector para el titular y
    están en la lista de preguntas para el abogado.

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
        {{-- Art. 10 inc. 2 de la Ley 19.628 reformada: lo exige a las «personas jurídicas no constituidas en Chile»; se aplica igual a la persona natural por prudencia. Fuente: https://www.bcn.cl/leychile/navegar?idNorma=1209272 (consultada 2026-11-30) --}}
        <li><strong>Representante y medio de contacto en Chile:</strong> no tenemos establecimiento ni representante en Chile. Para que ejerzas tus derechos y para recibir las comunicaciones y notificaciones de la Agencia de Protección de Datos Personales, el medio de contacto es el correo <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>, que informaremos a la Agencia cuando entre en funciones y mantendremos actualizado (art. 10 de la Ley 19.628 reformada).</li>
        {{-- Fuente: art. 49 de la Ley 19.628 reformada (modelo de prevención voluntario, con delegado): https://www.bcn.cl/leychile/navegar?idNorma=141599 (versión diferida, consultada 2026-11-30) --}}
        <li><strong>Delegado de protección de datos:</strong> no lo hemos designado. La ley lo contempla dentro de un modelo de prevención de infracciones que el responsable adopta de forma voluntaria (art. 49 de la Ley 19.628 reformada).</li>
    </ul>

    <h2 id="marco">2. Marco legal y ámbito</h2>
    <p>
        RankPro es una agencia de marketing digital con su equipo en México que presta servicios en
        remoto a empresas y personas de Chile. Tratamos los datos de las personas que están en Chile
        conforme a la Ley 19.628 sobre protección de la vida privada y a su reforma, la
        <strong>Ley 21.719</strong>, que actualiza los derechos de los titulares y crea la Agencia de
        Protección de Datos Personales.
    </p>
    {{-- Fuente: Ley 21.855, art. único n.º 2 (sustituye la fecha del art. primero transitorio de la Ley 21.719 por el 15 de octubre de 2027), Diario Oficial n.º 44.606 del 23-11-2026: https://www.bcn.cl/leychile/navegar?idLey=21855 y https://www.diariooficial.interior.gob.cl/publicaciones/2026/11/23/44606/01/2907953.pdf (consultadas 2026-11-30) --}}
    <p>
        Las modificaciones de la Ley 21.719 entran en vigencia el <strong>15 de octubre de 2027</strong>,
        fecha que fijó la Ley 21.855, publicada en el Diario Oficial el 23 de noviembre de 2026 (antes
        estaba previsto el 1 de diciembre de 2026). Hasta esa fecha rige la Ley 19.628 en su texto
        anterior. Para no tener que cambiar de reglas dos veces, aplicamos desde ya los estándares del
        régimen nuevo.
    </p>
    {{-- Fuente: art. 1 bis, letra c, de la Ley 19.628 reformada: https://www.bcn.cl/leychile/navegar?idNorma=1209272 (consultada 2026-11-30). Aplicarla antes de la vigencia es criterio prudente (ver pendientes para el abogado). --}}
    <p>
        La ley nos alcanza aunque no tengamos establecimiento en Chile, porque ofrecemos nuestros
        servicios a personas que están allí (art. 1 bis, letra c, de la Ley 19.628 reformada). Antes
        de su vigencia aplicamos igualmente la Ley 19.628 a los datos de las personas que están en
        Chile.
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
    </p>
    {{-- Fuente de las bases: arts. 12 y 13 de la Ley 19.628 reformada: https://www.bcn.cl/leychile/navegar?idNorma=1209272 (consultada 2026-11-30). El mecanismo por canal es criterio prudente (ver pendientes para el abogado). --}}
    <p>
        Escribirnos por el formulario, WhatsApp, correo o teléfono no supone aceptar comunicaciones
        comerciales: solo te enviaremos información sobre nuestros servicios si nos lo pides o lo
        aceptas expresamente en ese canal, y en cada envío te diremos cómo dejar de recibirla.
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
        RankPro está en México, así que tus datos se tratan fuera de Chile. La ley permite transferir
        datos al extranjero cuando el país de destino tiene un nivel adecuado de protección declarado
        por la Agencia, cuando la transferencia está amparada por cláusulas contractuales u otras
        garantías adecuadas, o en casos concretos como tu consentimiento expreso o que sea necesaria
        para ejecutar un contrato contigo (arts. 27 y 28 de la Ley 19.628 reformada).
    </p>
    <ul>
        <li><strong>México</strong> (RankPro): los datos que nos das directamente los recogemos y tratamos en México, como responsables, para responderte y prestarte el servicio que pides. Les damos las mismas garantías que describe esta política y que exige la ley chilena, que nos obliga igual que si estuviéramos establecidos en Chile.</li>
        <li><strong>Estados Unidos</strong> (Hostinger, para el alojamiento, el correo y n8n; Google, Microsoft, Zoom y, cuando lo activemos y solo si lo aceptas, Meta): se amparan en las cláusulas contractuales de protección de datos de cada proveedor, que establecen garantías adecuadas (arts. 27, letra b, y 28 de la Ley 19.628 reformada). Cuando la Agencia apruebe cláusulas modelo, comprobaremos que las de nuestros proveedores ofrecen al menos esas garantías o las adoptaremos.</li>
    </ul>
    {{-- Fuente: arts. 27 y 28 de la Ley 19.628 reformada: https://www.bcn.cl/leychile/navegar?idNorma=141599 (versión diferida, consultada 2026-11-30). La calificación de México y de las cláusulas de los proveedores es criterio prudente (ver pendientes para el abogado). --}}
    <p>Puedes pedirnos información sobre las garantías aplicadas escribiendo al correo de contacto.</p>

    <h2 id="conservacion">8. Plazos de conservación</h2>
    <ul>
        <li><strong>Consultas que no terminan en contrato:</strong> cinco (5) años desde el último contacto, por si retomas la conversación.</li>
        {{-- Cinco años = prescripción de las acciones ordinarias, art. 2515 del Código Civil: https://www.bcn.cl/leychile/navegar?idNorma=172986 (consultada 2026-11-30) --}}
        <li><strong>Clientes:</strong> mientras dure la relación y, después, durante cinco (5) años desde que termine, que es el plazo en que prescriben en general las acciones derivadas del contrato (art. 2515 del Código Civil).</li>
        <li><strong>Facturación y contabilidad:</strong> los mismos cinco (5) años desde el fin de la relación o, si es más largo, el plazo que exijan las obligaciones tributarias y contables aplicables.</li>
        <li><strong>Cookies:</strong> la duración indicada en la <a href="{{ $urlCookies }}">política de cookies</a>. Los datos de Google Analytics se conservan 14 meses.</li>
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
    {{-- Fuentes: art. 11 de la Ley 19.628 reformada (30 días corridos, prórroga única hasta 30): https://www.bcn.cl/leychile/navegar?idNorma=1209272; art. 16 de la Ley 19.628 vigente (dos días hábiles): https://www.bcn.cl/leychile/navegar?idNorma=141599 (consultadas 2026-11-30). Comprometer los dos días hábiles es criterio prudente (ver pendientes para el abogado). --}}
    <p>
        Te confirmaremos que recibimos tu solicitud y te responderemos por escrito. Mientras rija el
        texto actual de la Ley 19.628, es decir, hasta el 14 de octubre de 2027, nos pronunciaremos
        dentro de <strong>dos (2) días hábiles</strong>, que es el plazo después del cual esa ley te
        permite acudir al juez (art. 16).
    </p>
    <p>
        Desde el 15 de octubre de 2027 te responderemos en un máximo de <strong>treinta (30) días
        corridos</strong> desde que recibamos la solicitud, plazo que podremos prorrogar una sola vez
        hasta por otros treinta (30) días corridos si la complejidad del caso lo justifica, avisándote
        antes de que venza el primero (art. 11 de la Ley 19.628 reformada). Si nos pides que
        bloqueemos tus datos mientras resolvemos, responderemos a esa petición en dos (2) días
        hábiles (art. 11).
    </p>

    <h2 id="reclamacion">11. Reclamación ante la autoridad</h2>
    {{-- Fuentes: arts. 11 y 41 de la Ley 19.628 reformada (30 días hábiles para reclamar): https://www.bcn.cl/leychile/navegar?idNorma=141599 (versión diferida); vigencia de la Agencia con la Ley 21.855: https://www.bcn.cl/leychile/navegar?idLey=21855; art. 16 vigente: https://www.bcn.cl/leychile/navegar?idNorma=141599 (consultadas 2026-11-30) --}}
    <p>
        Desde el 15 de octubre de 2027, fecha en que entra en vigencia la Ley 21.719 y la
        <strong>Agencia de Protección de Datos Personales</strong> asume sus funciones, si te negamos
        total o parcialmente tu solicitud o no te respondemos en plazo, puedes presentar un reclamo
        ante la Agencia dentro de los <strong>treinta (30) días hábiles</strong> siguientes a nuestra
        respuesta o al vencimiento del plazo para responder (arts. 11 y 41 de la Ley 19.628
        reformada). Cuando la Agencia habilite su sitio web, lo indicaremos aquí.
    </p>
    <p>
        Hasta esa fecha, si no nos pronunciamos dentro de dos (2) días hábiles o denegamos tu
        solicitud, puedes recurrir al juez de letras en lo civil competente para pedir amparo de tus
        derechos, por el procedimiento que prevé la Ley 19.628 vigente (art. 16).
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
