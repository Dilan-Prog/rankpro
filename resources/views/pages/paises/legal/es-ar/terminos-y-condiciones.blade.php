{{--
    Términos y condiciones para Argentina: empresas y consumidores.

    Dos públicos con reglas distintas, y por eso se separan en el texto:
     - Empresas: contrato entre partes profesionales; rige lo pactado.
     - Consumidores (Ley 24.240 de Defensa del Consumidor y arts. 1092 y ss. del
       Código Civil y Comercial): contratación a distancia con derecho a revocar
       la aceptación dentro de 10 días corridos (art. 34 y arts. 1110 a 1116 del
       CCyC), baja por el mismo medio por el que se contrató (art. 10 ter) y
       cláusulas abusivas sin efecto (art. 37). Las normas del consumidor son de
       orden público (art. 65): por eso la ley mexicana se elige «sin perjuicio»
       de ellas, y el CCyC (art. 2654) no admite pactar el foro frente al
       consumidor.
    La revocación se explica con detalle en su propia página
    (boton-de-arrepentimiento, Resolución 424/2020); aquí solo se resume y se
    enlaza, para no tener dos textos que se desfasen.

    El CCyC no excluye de la revocación los servicios ya empezados (a diferencia
    de España o Colombia, art. 1116): se aplica el criterio más protector, que
    es devolver todo sin descontar lo ya prestado, igual que en la página del
    botón. Lo confirma el abogado (ver pendientes-es-ar).
    Moneda: la Res. 4/2025 SIyC permite a los servicios prestados desde el
    exterior exhibir el precio en USD (art. 2 inc. h). Impuestos: frase neutra
    hasta que decida el contador.
--}}
@extends('pages.paises.legal._marco')

@php
    $urlPrivacidad = \App\Support\PaisesLegal::url('es-ar', 'politica-de-privacidad');
    $urlArrepentimiento = \App\Support\PaisesLegal::url('es-ar', 'boton-de-arrepentimiento');
@endphp

@section('indice')
    <li><a href="#proveedor">Identificación del proveedor</a></li>
    <li><a href="#ambito">Ámbito y tipos de cliente</a></li>
    <li><a href="#servicios">Servicios</a></li>
    <li><a href="#propuesta">Propuesta y aceptación</a></li>
    <li><a href="#precios">Precios, impuestos y pagos</a></li>
    <li><a href="#obligaciones">Obligaciones de las partes</a></li>
    <li><a href="#cuentas">Cuentas y entregables</a></li>
    <li><a href="#confidencialidad">Confidencialidad</a></li>
    <li><a href="#encargo">Tratamiento de datos por cuenta del cliente</a></li>
    <li><a href="#duracion">Duración, baja y terminación</a></li>
    <li><a href="#responsabilidad">Responsabilidad</a></li>
    <li><a href="#revocacion">Revocación de la aceptación (consumidores)</a></li>
    <li><a href="#reclamos">Consultas y reclamos</a></li>
    <li><a href="#ley">Ley aplicable y tribunales</a></li>
@endsection

@section('texto')
    <h2 id="proveedor">1. Identificación del proveedor</h2>
    <ul>
        <li><strong>Titular:</strong> Dilan Yovani García González, persona física, con el nombre comercial «RankPro».</li>
        <li><strong>Identificación tributaria:</strong> RFC GAGD0501272L4 (México). No está inscripto en Argentina, por lo que no tiene CUIT; se identifica con su RFC mexicano, su nombre completo y su domicilio en México.</li>
        <li><strong>Domicilio:</strong> calle Pascual Ortiz Rubio 7, colonia Los Presidentes, C.P. 62980, Tlaquiltenango, Morelos, México.</li>
        <li><strong>Correo electrónico:</strong> <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a></li>
        <li><strong>Teléfono:</strong> <a href="tel:+525562230266">+52 55 6223 0266</a></li>
    </ul>
    <p>
        Los correos, mensajes y documentos electrónicos que intercambiemos sirven para celebrar y
        probar el contrato, conforme al Código Civil y Comercial de la Nación.
    </p>

    <h2 id="ambito">2. Ámbito y tipos de cliente</h2>
    <p>
        Estos términos regulan los servicios que RankPro presta en remoto, desde México, a clientes
        de Argentina. Distinguimos dos tipos de cliente, porque la ley les da derechos distintos:
    </p>
    <ul>
        <li><strong>Empresas</strong> y profesionales que contratan para integrar el servicio en su actividad comercial o profesional.</li>
        <li><strong>Consumidores</strong>, es decir, personas humanas o jurídicas que contratan el servicio como destinatarias finales, en beneficio propio o de su grupo familiar o social (art. 1 de la Ley 24.240). Los apartados marcados para consumidores solo se aplican a ellos.</li>
    </ul>
    <p>
        Si la propuesta o un contrato firmado entre las partes dice algo distinto, prevalece lo
        firmado, salvo que perjudique los derechos que la ley reconoce a los consumidores. En caso de
        duda, estos términos se interpretan en el sentido más favorable al consumidor (art. 37 de la
        Ley 24.240).
    </p>

    <h2 id="servicios">3. Servicios</h2>
    <p>
        Prestamos servicios de marketing digital: posicionamiento SEO, campañas en Google Ads y otras
        plataformas, gestión de redes sociales, diseño y desarrollo web, desarrollo de aplicaciones,
        automatización de procesos (con herramientas como n8n) y analítica web. El alcance, los
        entregables y los plazos de cada encargo se describen en tu propuesta. Lo que no figure en
        ella queda fuera del encargo y se presupuesta aparte.
    </p>
    <p>
        Prestamos los servicios con diligencia profesional, pero el marketing digital depende de
        factores que nadie controla (algoritmos de Google y de las redes, la competencia, el mercado):
        <strong>nos obligamos a poner los medios, no a lograr un resultado concreto</strong>, como una
        posición en Google, un número de ventas o un costo por contacto.
    </p>

    <h2 id="propuesta">4. Propuesta y aceptación</h2>
    <p>
        Antes de empezar te mandamos por escrito una propuesta con el servicio, el precio total, la
        forma de pago, la duración y, si sos consumidor, la información sobre tu derecho a revocar la
        aceptación. La propuesta es válida durante treinta (30) días corridos desde que te la enviamos.
    </p>
    <p>
        El contrato se celebra cuando aceptás la propuesta por escrito (correo electrónico, firma o
        mensaje que la identifique claramente) y pagás el anticipo del 50 %. Te vamos a enviar una
        confirmación de la aceptación por correo electrónico, con estos términos adjuntos o
        enlazados, para que puedas conservarla. El contrato se celebra en español.
    </p>

    <h2 id="precios">5. Precios, impuestos y pagos</h2>
    <p>
        <strong>Moneda:</strong> los precios se expresan y se facturan en dólares estadounidenses
        (USD), como permite la normativa de exhibición de precios para los servicios que se prestan
        desde el exterior (art. 2, inciso h, de la Resolución 4/2025 de la Secretaría de Industria y
        Comercio). La propuesta indica el precio total que vas a pagar. Si sos consumidor y nos lo
        pedís, te indicamos también una referencia en pesos argentinos.
    </p>
    {{-- Fuente: Res. 4/2025 SIyC, art. 2 inc. a) (pesos) e inc. h) (servicios prestados desde, hacia y en el exterior: USD); deroga la Res. 7/2002 (art. 6) https://www.boletinoficial.gob.ar/detalleAviso/primera/319787/20250117 (consultada 2026-11-30) --}}
    <p>
        <strong>Impuestos:</strong> los impuestos y percepciones aplicables se indican en la propuesta
        y en la factura, según la normativa vigente. Las percepciones que aplique tu banco o la
        emisora de tu tarjeta al pagar al exterior no dependen de RankPro.
    </p>
    <p>
        <strong>Pagos:</strong> como facturamos desde México, el pago se hace por transferencia
        bancaria, PayPal o Stripe. En todos los servicios se paga un anticipo del 50 % al aceptar la
        propuesta. Cada factura se paga dentro de los quince (15) días hábiles siguientes a su
        emisión. No cobramos intereses por pago tardío. Las comisiones bancarias y las de la
        pasarela de pago las asume RankPro.
    </p>
    <p>
        La inversión publicitaria en plataformas como Google Ads o Meta es independiente de nuestros
        honorarios y la pagás directamente a la plataforma desde tu cuenta, salvo que se acuerde
        otra cosa por escrito. Si una factura queda sin pagar, podremos suspender el servicio después
        de avisarte por escrito con siete (7) días corridos de anticipación.
    </p>

    <h2 id="obligaciones">6. Obligaciones de las partes</h2>
    <p><strong>RankPro se compromete a:</strong></p>
    <ul>
        <li>Prestar los servicios de la propuesta con diligencia y en los plazos acordados.</li>
        <li>Informarte del avance y de las incidencias, y responder tus consultas en un plazo razonable.</li>
        <li>Usar tus accesos y datos solo para el encargo y protegerlos adecuadamente.</li>
    </ul>
    <p><strong>El cliente se compromete a:</strong></p>
    <ul>
        <li>Entregar a tiempo la información, los materiales, los accesos y las aprobaciones que necesitemos.</li>
        <li>Garantizar que los textos, imágenes y marcas que nos entrega son suyos o tiene licencia para usarlos.</li>
        <li>Asegurar que lo que anuncia (productos, precios, promociones) es veraz y cumple la normativa de publicidad y de defensa del consumidor.</li>
        <li>Pagar los honorarios en los plazos acordados y mantener activos los servicios de terceros necesarios (dominio, alojamiento, cuentas publicitarias).</li>
    </ul>
    <p>
        Los retrasos causados por falta de información, materiales o aprobaciones del cliente amplían
        en la misma medida los plazos comprometidos.
    </p>

    <h2 id="cuentas">7. Cuentas y entregables</h2>
    <p>
        Las cuentas de Google Ads, Google Analytics, Tag Manager, Search Console, redes sociales,
        dominio y alojamiento se crean a nombre del cliente y son suyas, igual que sus datos
        históricos. Nosotros trabajamos con accesos delegados, que devolvemos o se revocan al terminar
        la relación.
    </p>
    <p>
        Una vez pagados, los entregables hechos para vos (textos, diseños, sitios web, aplicaciones,
        automatizaciones) son tuyos para usarlos en tu actividad. Seguimos siendo titulares de
        nuestras metodologías, plantillas, herramientas internas y del código que ya teníamos antes,
        sobre los que te damos una licencia de uso en la medida necesaria para usar el entregable. El
        software de terceros (por ejemplo, n8n o plugins) se rige por sus propias licencias.
    </p>
    <p>
        La Ley 11.723 de Propiedad Intelectual protege también los programas de computación y exige
        que la cesión de una obra se inscriba en el Registro Nacional de Propiedad Intelectual para
        que tenga validez (arts. 1 y 53). Por eso, una vez pagado el entregable, si querés que te
        cedamos formalmente los derechos patrimoniales sobre él (por ejemplo, para inscribirlo), te
        firmamos sin costo el documento de cesión. El autor conserva siempre el derecho a que se
        respete la integridad de la obra y a figurar como tal (art. 52).
    </p>
    {{-- Fuente: Ley 11.723, arts. 1, 51, 52 y 53 http://servicios.infoleg.gob.ar/infolegInternet/anexos/40000-44999/42755/texact.htm (consultada 2026-11-30) --}}
    <p>
        Solo vamos a mencionar tu nombre o tu logotipo como referencia comercial si nos das permiso expreso.
    </p>

    <h2 id="confidencialidad">8. Confidencialidad</h2>
    <p>
        Ambas partes mantendremos en reserva la información comercial, técnica y estratégica de la
        otra a la que tengamos acceso por el contrato, y no la revelaremos a terceros sin permiso por
        escrito, salvo obligación legal u orden de una autoridad. Este deber sigue vigente
        tres (3) años después de terminar la relación.
    </p>

    <h2 id="encargo">9. Tratamiento de datos por cuenta del cliente</h2>
    <p>
        Cuando, para prestar el servicio, tratemos datos personales de los que el cliente es
        responsable (por ejemplo, los contactos que recibe su sitio web, sus listas de clientes o los
        datos que pasan por una automatización), lo haremos <strong>solo por su cuenta y según sus
        instrucciones</strong>, sin usarlos para otra finalidad ni cederlos, y los borraremos al
        terminar el servicio (art. 25 de la Ley 25.326). Antes de acceder a ellos firmaremos un
        acuerdo que fije qué datos tratamos, para qué, durante cuánto tiempo, con qué medidas de
        seguridad y con qué proveedores. El cliente garantiza que cuenta con el consentimiento de los
        titulares para ese tratamiento.
    </p>
    <p>
        Los datos de los clientes y de sus personas de contacto los tratamos como responsables según
        nuestra <a href="{{ $urlPrivacidad }}">política de privacidad</a>.
    </p>

    <h2 id="duracion">10. Duración, baja y terminación</h2>
    <p>
        Cada encargo dura lo que indique su propuesta: un proyecto cerrado termina con su entrega.
        Los servicios recurrentes, como un servicio mensual, <strong>no tienen permanencia</strong>:
        se mantienen hasta que los des de baja avisándonos por escrito con siete (7) días corridos de
        anticipación. La baja no tiene penalización: solo pagás lo prestado hasta la fecha en que
        surte efecto.
    </p>
    <p>
        <strong>Baja por el mismo medio:</strong> podés pedir la baja por el mismo medio por el que
        contrataste (por ejemplo, respondiendo al correo con el que aceptaste la propuesta) o
        escribiendo a <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>,
        y te vamos a mandar sin cargo una constancia de la baja dentro de las setenta y dos (72) horas
        de recibido el pedido (art. 10 ter de la Ley 24.240). Para pedir la baja no tenés que
        registrarte ni hacer ningún otro trámite.
    </p>
    {{-- Fuente: art. 10 ter Ley 24.240 http://servicios.infoleg.gob.ar/infolegInternet/anexos/0-4999/638/texact.htm . El «botón de baja» obligatorio (Res. 316/2018, texto de la Res. 271/2020) solo alcanza a los sectores de su Anexo (telefonía, internet, TV paga, prepagas, suscripciones a diarios y bases de datos, gimnasios, etc., más los añadidos por las Disp. 184/2020 y 745/2021); el marketing digital no figura: https://www.argentina.gob.ar/normativa/nacional/norma-341935/texto , https://www.argentina.gob.ar/normativa/nacional/norma-343956/texto , https://www.argentina.gob.ar/normativa/nacional/norma-355995/texto (consultadas 2026-11-30) --}}
    <p>
        Cualquiera de las partes puede terminar el contrato si la otra incumple sus obligaciones y no
        lo corrige en el plazo indicado en la propuesta, de entre treinta (30) y sesenta (60) días
        corridos según el servicio, desde que recibe el aviso por escrito. Al terminar, entregamos el trabajo pagado y
        los accesos, y el cliente paga lo prestado hasta esa fecha.
    </p>
    <p>
        <strong>Reembolsos:</strong> no devolvemos los importes ya pagados ni el anticipo. Esto se
        entiende siempre sin perjuicio de los derechos irrenunciables que la ley te reconoce si sos
        consumidor, en particular el <a href="#revocacion">derecho a revocar la aceptación dentro de
        los diez (10) días corridos</a> (apartado 12).
    </p>

    <h2 id="responsabilidad">11. Responsabilidad</h2>
    <p>
        No respondemos por las decisiones de plataformas de terceros (suspensión de cuentas o
        anuncios, cambios de algoritmo) cuando se deban a los productos del cliente o a contenidos que
        él haya aprobado, ni por caídas o pérdidas de datos atribuibles a proveedores que no hayamos
        elegido nosotros.
    </p>
    <p>
        Frente a empresas, nuestra responsabilidad total por el contrato se limita al importe total que
        el cliente nos haya pagado en los doce (12) meses anteriores al hecho que origina el reclamo, y
        no cubre el lucro cesante ni los daños indirectos. Esta limitación no se aplica en caso de dolo
        o culpa grave y <strong>no se aplica a los consumidores</strong>: las cláusulas que limiten la
        responsabilidad por daños frente a ellos se tienen por no convenidas (art. 37 de la Ley 24.240).
    </p>
    {{-- Fuente: art. 37 Ley 24.240 («se tendrán por no convenidas» las cláusulas que «limiten la responsabilidad por daños») http://servicios.infoleg.gob.ar/infolegInternet/anexos/0-4999/638/texact.htm (consultada 2026-11-30) --}}

    <h2 id="revocacion">12. Revocación de la aceptación (solo consumidores)</h2>
    <p>
        Como el contrato se celebra a distancia, si sos consumidor podés <strong>revocar la
        aceptación dentro de los diez (10) días corridos</strong> desde que se celebró el contrato,
        sin dar motivos y sin costo ni responsabilidad alguna (art. 34 de la Ley 24.240 y arts. 1110
        a 1116 del Código Civil y Comercial). Este derecho es irrenunciable.
    </p>
    <p>
        Para ejercerlo, usá el <a href="{{ $urlArrepentimiento }}">botón de arrepentimiento</a>,
        donde te explicamos qué datos mandarnos, cómo te confirmamos el pedido y cómo te devolvemos
        lo que pagaste.
    </p>
    <p>
        <strong>Servicios ya prestados:</strong> solo vamos a empezar a trabajar dentro de esos diez
        días si nos lo pedís expresamente. Aunque nos hayas pedido empezar antes, si revocás dentro
        del plazo te devolvemos todo lo que pagaste, sin descontar el trabajo ya hecho (arts. 1115 y
        1116 del Código Civil y Comercial).
    </p>

    <h2 id="reclamos">13. Consultas y reclamos</h2>
    <p>
        Podés mandarnos cualquier consulta o reclamo a
        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>
        o al <a href="tel:+525562230266">+52 55 6223 0266</a>. Las atiende la Administración de
        RankPro y te respondemos por escrito dentro de los diez (10) días corridos desde que lo
        recibimos. Si sos consumidor, también podés acudir a la autoridad de defensa del consumidor de
        tu jurisdicción o iniciar un reclamo en línea en la Ventanilla Federal Única de Defensa del
        Consumidor, que lo deriva al organismo que corresponda
        (<a href="https://www.argentina.gob.ar/servicio/iniciar-un-reclamo-ante-defensa-del-consumidor" target="_blank" rel="noopener">www.argentina.gob.ar/servicio/iniciar-un-reclamo-ante-defensa-del-consumidor</a>).
    </p>
    {{-- Fuente: https://www.argentina.gob.ar/servicio/iniciar-un-reclamo-ante-defensa-del-consumidor y https://www.argentina.gob.ar/produccion/defensadelconsumidor (consultadas 2026-11-30). El plazo de 10 días corridos para responder es un compromiso propio (la Ley 24.240 no fija uno general): ver pendientes-es-ar. --}}

    <h2 id="ley">14. Ley aplicable y tribunales</h2>
    <p>
        Estos términos se rigen por la legislación de los Estados Unidos Mexicanos. Para resolver
        cualquier controversia, las partes se someten a los tribunales competentes del estado de
        Morelos, México.
    </p>
    <p>
        <strong>Si sos consumidor y residís en Argentina</strong>, esta elección no te priva de la
        protección de la Ley 24.240 y de las demás normas argentinas de defensa del consumidor, que
        son de orden público (art. 65): a tu contrato se le aplica el derecho argentino de defensa del
        consumidor (art. 2655 del Código Civil y Comercial). Tampoco te priva de demandar ante los
        jueces que el art. 2654 del Código Civil y Comercial pone a tu elección, entre ellos los del
        lugar donde hiciste lo necesario para contratar, que normalmente es tu domicilio en
        Argentina. Si nosotros tuviéramos que reclamarte algo, solo podríamos hacerlo ante los jueces
        de tu domicilio, y frente al consumidor no se admite el acuerdo de elección de foro.
    </p>
    {{-- Fuente: arts. 2654 y 2655 CCyC https://codigocivilonline.com.ar/articulo-2654/ y https://codigocivilonline.com.ar/articulo-2655/ (texto oficial en http://servicios.infoleg.gob.ar/infolegInternet/anexos/235000-239999/235975/norma.htm ) (consultadas 2026-11-30). Que el 2655 lleve siempre al derecho argentino es el criterio prudente: ver pendientes-es-ar. --}}
    <p>
        Podemos actualizar estos términos. Se aplicará la versión vigente cuando aceptaste la
        propuesta, salvo que ambas partes acuerden otra cosa.
    </p>
@endsection
