{{--
    Política de tratamiento de datos personales para Colombia (Ley Estatutaria
    1581 de 2012 y Decreto 1377 de 2013, compilado en el Decreto Único 1074 de
    2015, arts. 2.2.2.25.1.1 y ss.).

    El orden sigue el contenido mínimo del art. 13 del Decreto 1377
    (art. 2.2.2.25.3.1 del DUR): responsable, tratamiento y finalidades,
    derechos, área que atiende, procedimiento y vigencia. Lo demás (autorización,
    sensibles, menores, encargados, transferencias, RNBD) se añade porque la ley
    lo exige en otros artículos y un cliente colombiano lo buscará aquí.

    Puntos delicados, todos con [COMPLETAR: verificar con abogado]:
     - Si la Ley 1581 se aplica a un responsable sin establecimiento en Colombia
       (art. 2): la SIC la ha aplicado a empresas extranjeras que recogen datos en
       Colombia, así que el texto asume que sí, con prudencia.
     - México figura entre los países con nivel adecuado de protección de la SIC
       (Circular Externa 005 de 2017), pero que el dato salga del titular directo
       a un responsable extranjero puede no ser una «transferencia» en sentido
       estricto. Lo decide el abogado.
     - El RNBD solo obliga a sociedades con activos de más de 100.000 UVT
       (Decreto 090 de 2018) y es dudoso para un responsable extranjero.

    Se habla de «usted»: es el registro normal de un documento legal en Colombia.
    Encargados: los mismos que en la política de España (los del código y los que
    confirmó el dueño: Hostinger, n8n autoalojado, Meet/Teams/Zoom, panel propio
    como CRM; Meta solo si se acepta su cookie).
--}}
@extends('pages.paises.legal._marco')

@php
    $urlAviso = \App\Support\PaisesLegal::url('es-co', 'aviso-de-privacidad');
    $urlCookies = \App\Support\PaisesLegal::url('es-co', 'politica-de-cookies');
    $urlTerminos = \App\Support\PaisesLegal::url('es-co', 'terminos-y-condiciones');
@endphp

@section('indice')
    <li><a href="#responsable">Responsable del tratamiento</a></li>
    <li><a href="#marco">Marco legal y definiciones</a></li>
    <li><a href="#datos">Qué datos tratamos</a></li>
    <li><a href="#finalidades">Tratamiento y finalidades</a></li>
    <li><a href="#autorizacion">Autorización del titular</a></li>
    <li><a href="#sensibles">Datos sensibles y de menores</a></li>
    <li><a href="#encargados">Encargados y destinatarios</a></li>
    <li><a href="#transferencias">Transferencias y transmisiones internacionales</a></li>
    <li><a href="#derechos">Derechos del titular</a></li>
    <li><a href="#area">Área responsable de atender peticiones</a></li>
    <li><a href="#procedimiento">Procedimiento de consultas y reclamos</a></li>
    <li><a href="#seguridad">Seguridad y conservación</a></li>
    <li><a href="#rnbd">Registro Nacional de Bases de Datos</a></li>
    <li><a href="#vigencia">Vigencia y cambios</a></li>
@endsection

@section('texto')
    <h2 id="responsable">1. Responsable del tratamiento</h2>
    <ul>
        <li><strong>Nombre o razón social:</strong> Dilan Yovani García González («RankPro»).</li>
        <li><strong>Identificación:</strong> RFC GAGD0501272L4 (México).</li>
        <li><strong>Domicilio y dirección:</strong> calle Pascual Ortiz Rubio 7, colonia Los Presidentes, C.P. 62980, Tlaquiltenango, Morelos, México.</li>
        <li><strong>Correo electrónico:</strong> <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a></li>
        <li><strong>Teléfono:</strong> <a href="tel:+525562230266">+52 55 6223 0266</a></li>
    </ul>
    <p>
        RankPro es una agencia de marketing digital con su equipo en México que presta servicios en
        remoto a empresas y personas de Colombia. Cuando recogemos datos personales de personas que
        están en Colombia, los tratamos conforme a esta política. Aunque no tenemos establecimiento en
        Colombia, aplicamos a esos datos la Ley 1581 de 2012 y sus decretos reglamentarios, y usted
        puede ejercer ante nosotros todos los derechos que le reconocen y acudir a la
        Superintendencia de Industria y Comercio.
    </p>
    {{-- Criterio prudente (para el abogado): el art. 2 de la Ley 1581 la extiende al responsable «no
         establecido en territorio nacional» cuando le sea aplicable por normas y tratados; se asume
         que se aplica. Fuente: https://cancilleria.gov.co/sites/default/files/Normograma/docs/ley_1581_2012.htm (consultada 2026-11-30) --}}

    <h2 id="marco">2. Marco legal y definiciones</h2>
    <p>
        Esta política desarrolla la Ley Estatutaria 1581 de 2012 de protección de datos personales y
        el Decreto 1377 de 2013, hoy compilado en el Decreto Único Reglamentario 1074 de 2015. Los
        términos que usamos tienen el sentido que les da la ley:
    </p>
    <ul>
        <li><strong>Titular:</strong> la persona natural cuyos datos personales se tratan.</li>
        <li><strong>Dato personal:</strong> cualquier información vinculada o que pueda asociarse a una persona natural determinada o determinable.</li>
        <li><strong>Tratamiento:</strong> cualquier operación sobre datos personales, como la recolección, el almacenamiento, el uso, la circulación o la supresión.</li>
        <li><strong>Responsable:</strong> quien decide sobre la base de datos y el tratamiento; en esta política, RankPro.</li>
        <li><strong>Encargado:</strong> quien trata datos por cuenta del responsable, como un proveedor de alojamiento.</li>
        <li><strong>Autorización:</strong> el consentimiento previo, expreso e informado del titular para el tratamiento.</li>
    </ul>
    <p>
        Aplicamos los principios de la ley: legalidad, finalidad, libertad, veracidad o calidad,
        transparencia, acceso y circulación restringida, seguridad y confidencialidad (art. 4 de la
        Ley 1581 de 2012).
    </p>

    <h2 id="datos">3. Qué datos tratamos</h2>
    <ul>
        <li><strong>Datos de contacto</strong> que usted nos da al escribirnos por correo electrónico, WhatsApp, teléfono o el formulario de reservas: nombre, correo, número de celular, empresa y lo que nos cuente en el mensaje. Si nos escribe por WhatsApp, tratamos también su número y su nombre de perfil.</li>
        <li><strong>Datos de clientes</strong>, si llega a contratar: los de las personas de contacto, la propuesta y el contrato, las comunicaciones del proyecto y los accesos que nos dé a sus cuentas (Google Ads, Analytics, Search Console, redes sociales, sitio web).</li>
        <li><strong>Datos de facturación:</strong> nombre o razón social, número de identificación tributaria (NIT o cédula), dirección, valores y pagos.</li>
        <li><strong>Datos de navegación</strong>, solo si usted acepta las cookies analíticas o publicitarias: páginas visitadas, cómo llegó al sitio, dispositivo, navegador e identificadores de cookies. El detalle está en la <a href="{{ $urlCookies }}">política de cookies</a>. Además, nuestro servidor registra de forma técnica la dirección IP y la petición para mantener la seguridad del sitio.</li>
    </ul>

    <h2 id="finalidades">4. Tratamiento y finalidades</h2>
    <p>
        Recogemos, almacenamos, usamos y, cuando hace falta, compartimos con nuestros encargados los
        datos anteriores para estas finalidades:
    </p>
    <ul>
        <li>Responder sus consultas y prepararle una propuesta o cotización.</li>
        <li>Prestar los servicios contratados y gestionar la relación con el cliente.</li>
        <li>Facturar, llevar la contabilidad y cumplir las obligaciones tributarias que nos correspondan.</li>
        <li>Enviarle información sobre nuestros servicios, solo si nos autoriza a hacerlo. Puede pedirnos que dejemos de enviarla en cualquier momento.</li>
        <li>Medir el uso del sitio y de nuestras campañas con cookies analíticas y publicitarias, solo si las acepta en el banner.</li>
        <li>Mantener la seguridad del sitio y atender reclamaciones o requerimientos de autoridades.</li>
    </ul>
    <p>
        No vendemos sus datos ni los usamos para finalidades distintas de las que le informamos al
        pedir su autorización. Si quisiéramos usarlos para otra finalidad, le pediríamos una nueva
        autorización.
    </p>

    <h2 id="autorizacion">5. Autorización del titular</h2>
    <p>
        Solo tratamos sus datos con su <strong>autorización previa, expresa e informada</strong>
        (art. 9 de la Ley 1581 de 2012). Antes de recogerlos le informamos para qué los usaremos y
        cuáles son sus derechos, normalmente mediante el <a href="{{ $urlAviso }}">aviso de
        privacidad</a>. La autorización puede darse por escrito, de forma oral o mediante conductas
        inequívocas que permitan concluir que la otorgó, como escribirnos tras leer el aviso
        (Decreto 1377 de 2013, art. 7), y conservamos prueba de ella.
    </p>
    <p>
        No necesitamos autorización en los casos del art. 10 de la Ley 1581 de 2012, por ejemplo
        cuando una entidad pública nos pide la información en ejercicio de sus funciones o cuando se
        trata de datos de naturaleza pública.
    </p>
    <p>
        Cuando nos escribe por el formulario, por WhatsApp o por correo, o nos llama, la autorización
        que se deduce de esa conducta solo cubre responder su consulta y prepararle una propuesta.
        Para cualquier otra finalidad, como enviarle información sobre nuestros servicios, le
        pediremos una autorización expresa aparte. Nunca entendemos su silencio como autorización
        (Decreto 1377 de 2013, art. 7).
    </p>
    {{-- Fuente: https://cancilleria.gov.co/sites/default/files/Normograma/docs/decreto_1377_2013.htm (consultada 2026-11-30)
         Criterio prudente (para el abogado): la conducta inequívoca se limita a la finalidad que el
         titular busca al escribir; el resto requiere autorización expresa. --}}
    <p>
        Usted puede revocar la autorización en cualquier momento, salvo que exista un deber legal o
        contractual de conservar los datos, escribiéndonos al correo indicado en el apartado 10.
    </p>

    <h2 id="sensibles">6. Datos sensibles y de menores</h2>
    <p>
        <strong>Datos sensibles.</strong> No pedimos datos sensibles, es decir, los que afectan a la
        intimidad o cuyo uso indebido puede generar discriminación (origen racial o étnico,
        orientación política, convicciones religiosas, salud, vida sexual, datos biométricos, entre
        otros). Le pedimos que no los incluya en sus mensajes. Si alguna vez fuera necesario
        tratarlos, le pediríamos una autorización explícita y le informaríamos que no está obligado a
        darla (art. 6 de la Ley 1581 de 2012).
    </p>
    <p>
        <strong>Niños, niñas y adolescentes.</strong> Nuestros servicios se dirigen a empresas,
        profesionales y personas mayores de edad. No tratamos a sabiendas datos de menores de 18
        años. Si detectamos que los recibimos sin la autorización de su representante legal, los
        suprimiremos. Cuando un cliente nos encargue tratar datos de menores, se hará solo si
        responde a su interés superior y respeta sus derechos fundamentales (art. 7 de la Ley 1581 de
        2012 y art. 12 del Decreto 1377 de 2013).
    </p>

    <h2 id="encargados">7. Encargados y destinatarios</h2>
    <p>
        Solo comunicamos sus datos a las autoridades cuando una ley nos obliga y a los proveedores que
        nos prestan servicios, que actúan como encargados del tratamiento bajo un contrato que les
        obliga a usarlos únicamente por cuenta nuestra y a protegerlos:
    </p>
    <ul>
        <li><strong>Alojamiento web y servidor:</strong> Hostinger, cuyos servidores están en Estados Unidos. En ese mismo alojamiento funciona el panel propio de RankPro, el software con el que gestionamos los contactos y los clientes: no usamos un CRM de terceros.</li>
        <li><strong>Correo electrónico:</strong> Hostinger, que nos presta también el correo de rankprosolutions.com.mx.</li>
        <li><strong>Google</strong> (Google Tag Manager y Google Analytics 4), solo si acepta las cookies. Hoy no usamos Google Ads para medir: si activamos su medición, también se cargará solo si acepta las cookies. Google LLC tiene su sede en Estados Unidos.</li>
        <li><strong>Microsoft Clarity</strong> (Microsoft Corporation, Estados Unidos): mapas de calor y grabaciones anónimas de las visitas para entender cómo se usa el sitio. Oculta lo que se escribe en los formularios y solo se carga si acepta las cookies analíticas.</li>
        <li><strong>WhatsApp</strong>, si elige escribirnos por ahí. El servicio lo presta una empresa del grupo Meta, que además trata sus datos como responsable según su propia política de privacidad.</li>
        <li><strong>Meta Platforms</strong> (píxel de Meta), solo si acepta su cookie en el banner. Todavía no está instalado: lo activaremos próximamente y, cuando lo hagamos, solo se cargará si usted lo acepta. El detalle está en la <a href="{{ $urlCookies }}">política de cookies</a>.</li>
        <li><strong>n8n</strong>, la herramienta con la que automatizamos procesos internos y de clientes. Está instalada en nuestro propio servidor, el mismo de Hostinger en Estados Unidos (no usamos el servicio n8n Cloud).</li>
        <li><strong>Videollamadas:</strong> Google Meet, Microsoft Teams o Zoom, según lo que prefiera el cliente.</li>
    </ul>

    <h2 id="transferencias">8. Transferencias y transmisiones internacionales</h2>
    <p>
        RankPro está en México, así que sus datos se tratan fuera de Colombia. La Ley 1581 de 2012
        (art. 26) solo permite enviar datos a países que ofrezcan un nivel adecuado de protección,
        según los estándares que fija la Superintendencia de Industria y Comercio (SIC), salvo
        excepciones como la autorización expresa e inequívoca del titular o que el envío sea
        necesario para ejecutar un contrato entre el titular y el responsable.
    </p>
    <ul>
        {{-- Fuente: https://cancilleria.gov.co/sites/default/files/Normograma/docs/circular_superindustria_0005_2017.htm y
             https://normas.cra.gov.co/gestor/docs/circular_superindustria_0008_2017.htm (consultadas 2026-11-30):
             la lista del numeral 3.2 (Título V de la Circular Única) incluye México y Estados Unidos de América;
             la 008/2017 solo añadió Japón. No se encontró norma posterior que los excluya.
             Criterio prudente (para el abogado): aunque el dato lo entregue el titular directamente al
             responsable en México, se trata con las garantías de una transferencia internacional. --}}
        <li><strong>México</strong> figura en la lista de países con nivel adecuado de protección que publicó la SIC (Circular Externa 005 de 2017, modificada por la Circular Externa 008 de 2017). Aunque usted nos entregue sus datos directamente, tratamos su envío a México con las mismas garantías que una transferencia internacional.</li>
        {{-- Fuente: https://cancilleria.gov.co/sites/default/files/Normograma/docs/decreto_1377_2013.htm (arts. 24 y 25; consultada 2026-11-30) --}}
        <li><strong>Proveedores en Estados Unidos</strong>, como Hostinger (alojamiento, correo y n8n), Google, Microsoft y Zoom (videollamadas) o Meta (cuando activemos su píxel y solo si usted lo acepta): Estados Unidos también figura en esa lista de la SIC. El envío a nuestros encargados es una transmisión y se ampara en un contrato de transmisión de datos (arts. 24 y 25 del Decreto 1377 de 2013) o en las condiciones contractuales del proveedor, que les obligan a tratar los datos solo por nuestra cuenta, a protegerlos y a guardar confidencialidad.</li>
        <li><strong>Cuando una empresa colombiana nos encarga tratar datos</strong> de sus propios clientes, firmamos con ella un contrato de transmisión que fija nuestras obligaciones como encargados.</li>
    </ul>
    <p>
        Al darnos su autorización según el <a href="{{ $urlAviso }}">aviso de privacidad</a>, usted
        acepta también que sus datos se traten en México. Puede pedirnos información sobre las
        garantías aplicadas escribiendo al correo de contacto.
    </p>

    <h2 id="derechos">9. Derechos del titular</h2>
    <p>Como titular, usted tiene derecho a (art. 8 de la Ley 1581 de 2012):</p>
    <ul>
        <li><strong>Conocer, actualizar y rectificar</strong> sus datos, en especial si son parciales, inexactos, incompletos o inducen a error.</li>
        <li><strong>Solicitar prueba de la autorización</strong> que nos otorgó, salvo en los casos en que la ley no la exige.</li>
        <li><strong>Ser informado</strong>, previa solicitud, del uso que le hemos dado a sus datos.</li>
        <li><strong>Presentar quejas ante la Superintendencia de Industria y Comercio</strong> por infracciones a la ley, después de haber hecho la consulta o el reclamo ante nosotros (art. 16 de la Ley 1581 de 2012).</li>
        <li><strong>Revocar la autorización y pedir la supresión</strong> de sus datos cuando no se respeten los principios, derechos y garantías de la ley, siempre que no exista un deber legal o contractual de conservarlos.</li>
        <li><strong>Acceder gratuitamente</strong> a los datos que sean objeto de tratamiento.</li>
    </ul>
    <p>
        Pueden ejercer estos derechos el titular, sus causahabientes, su representante o apoderado, o
        quien actúe por estipulación a favor de otro, acreditando su identidad o su calidad (art. 20
        del Decreto 1377 de 2013).
    </p>

    <h2 id="area">10. Área responsable de atender peticiones</h2>
    <p>
        Las consultas, reclamos y peticiones sobre sus datos las atiende la Administración de
        RankPro, en:
    </p>
    <ul>
        <li><strong>Correo electrónico:</strong> <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>, con el asunto «Protección de datos».</li>
        <li><strong>Teléfono:</strong> <a href="tel:+525562230266">+52 55 6223 0266</a></li>
        <li><strong>Dirección postal:</strong> calle Pascual Ortiz Rubio 7, colonia Los Presidentes, C.P. 62980, Tlaquiltenango, Morelos, México.</li>
    </ul>

    <h2 id="procedimiento">11. Procedimiento de consultas y reclamos</h2>
    <p>
        <strong>Consultas</strong> (art. 14 de la Ley 1581 de 2012). Si quiere conocer qué datos suyos
        tenemos, escríbanos indicando su nombre y un medio de respuesta. Responderemos en un máximo de
        <strong>diez (10) días hábiles</strong> desde que recibamos la consulta. Si no fuera posible,
        le informaremos antes de que venza ese plazo el motivo de la demora y la fecha de respuesta,
        que no superará <strong>cinco (5) días hábiles</strong> más.
    </p>
    <p>
        <strong>Reclamos</strong> (art. 15 de la Ley 1581 de 2012). Si considera que sus datos deben
        corregirse, actualizarse o suprimirse, o que no hemos cumplido la ley, envíenos un reclamo con
        su identificación, la descripción de los hechos, la dirección donde quiere recibir la
        respuesta y los documentos que quiera hacer valer. El trámite es este:
    </p>
    <ul>
        <li>Si el reclamo está incompleto, le pediremos que lo complete dentro de los cinco (5) días siguientes a recibirlo. Si pasan dos (2) meses desde ese requerimiento sin que nos envíe la información, entenderemos que desistió del reclamo.</li>
        <li>Si el reclamo no nos corresponde, lo enviaremos a quien corresponda en un máximo de dos (2) días hábiles y se lo informaremos.</li>
        <li>Con el reclamo completo, marcaremos el dato con la leyenda «reclamo en trámite» y su motivo en un máximo de dos (2) días hábiles, y la mantendremos hasta que se decida.</li>
        <li>Lo resolveremos en un máximo de <strong>quince (15) días hábiles</strong> contados desde el día siguiente a su recibo. Si no fuera posible, le informaremos el motivo y la fecha de respuesta, que no superará <strong>ocho (8) días hábiles</strong> más.</li>
    </ul>
    <p>
        Solo podrá acudir a la Superintendencia de Industria y Comercio (<a href="https://www.sic.gov.co" target="_blank" rel="noopener">www.sic.gov.co</a>)
        una vez haya agotado este trámite ante nosotros (art. 16 de la Ley 1581 de 2012).
    </p>

    <h2 id="seguridad">12. Seguridad y conservación</h2>
    <p>
        Aplicamos medidas técnicas, humanas y administrativas para evitar la adulteración, pérdida,
        consulta, uso o acceso no autorizado a sus datos, como conexión cifrada (HTTPS), accesos con
        contraseña y permisos limitados al personal que los necesita, y exigimos lo mismo a nuestros
        encargados.
    </p>
    <ul>
        <li><strong>Consultas que no terminan en contrato:</strong> cinco (5) años desde el último contacto, por si retoma la conversación.</li>
        <li><strong>Clientes:</strong> mientras dure la relación y, después, durante cinco (5) años desde que termine, para atender posibles reclamaciones. Pasado ese plazo, suprimimos sus datos, salvo los de facturación del punto siguiente.</li>
        {{-- Criterio prudente (para el abogado): plazo corto y cerrado, con supresión al vencer. --}}
        <li><strong>Facturación y contabilidad:</strong> los mismos cinco (5) años desde el fin de la relación o, si es más largo, el plazo que exijan las obligaciones tributarias y contables aplicables.</li>
        <li><strong>Cookies:</strong> la duración indicada en la <a href="{{ $urlCookies }}">política de cookies</a>. Los datos de Google Analytics se conservan 14 meses.</li>
    </ul>

    <h2 id="rnbd">13. Registro Nacional de Bases de Datos</h2>
    <p>
        El Registro Nacional de Bases de Datos (RNBD) que administra la SIC es obligatorio para las
        sociedades y entidades sin ánimo de lucro con activos totales superiores a 100.000 UVT y para
        las personas jurídicas de naturaleza pública (Decreto 090 de 2018). RankPro es una persona
        natural, por lo que no está obligada a inscribir sus bases de datos en el RNBD. Esto no la
        exime de cumplir los demás deberes de la Ley 1581 de 2012 que se describen en esta política.
    </p>
    {{-- Fuente: https://cancilleria.gov.co/sites/default/files/Normograma/docs/decreto_0090_2018.htm (consultada 2026-11-30):
         art. 2.2.2.26.1.2 solo obliga a sociedades y ESAL con activos > 100.000 UVT y a personas
         jurídicas de naturaleza pública; los considerandos dicen que «serán excluidas las personas naturales». --}}

    <h2 id="vigencia">14. Vigencia y cambios</h2>
    <p>
        Esta política rige desde el 30 de noviembre de 2026. Las bases de datos se mantendrán vigentes mientras RankPro desarrolle su
        actividad y durante los plazos de conservación del apartado 12.
    </p>
    <p>
        Si cambiamos de forma sustancial esta política, se lo comunicaremos antes de aplicar los
        cambios y, si afectan a la finalidad del tratamiento, le pediremos una nueva autorización
        (art. 13 del Decreto 1377 de 2013). Consulte también el <a href="{{ $urlAviso }}">aviso de
        privacidad</a> y los <a href="{{ $urlTerminos }}">términos y condiciones</a>.
    </p>
@endsection
