{{--
    Términos y condiciones para Ecuador: empresas y consumidores.

    Dos públicos con reglas distintas, y por eso se separan en el texto:
     - Empresas: contrato entre comerciantes; rige lo pactado.
     - Consumidores (Ley Orgánica de Defensa del Consumidor, LODC): derecho de
       devolución o cambio (art. 45, sustituido en el RO Supl. 1 de
       11-feb-2022: término de 15 días, por cualquier medio de compra; en
       servicios, cesación inmediata del contrato y sin notas de crédito);
       cláusulas prohibidas (art. 43), y la ley es de orden público (art. 1).
       Ojo: la LODC llama consumidor también a la persona jurídica destinataria
       final (art. 2). Por eso la ley mexicana y los tribunales de Morelos se
       eligen «sin perjuicio» de ella, y el «sin reembolsos» deja a salvo los
       derechos irrenunciables. Autoridad de quejas: Defensoría del Pueblo
       (art. 81). Fuentes y criterios en los comentarios de cada apartado.

    RankPro no tiene RUC en Ecuador: se identifica con el RFC, sin inventar un
    RUC. Ecuador usa el dólar, así que se cobra en USD. IVA y retenciones de
    servicios prestados desde el exterior los decide el contador.
--}}
@extends('pages.paises.legal._marco')

@php
    $urlPolitica = \App\Support\PaisesLegal::url('es-ec', 'politica-de-privacidad');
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
    <li><a href="#encargo">Encargo del tratamiento de datos</a></li>
    <li><a href="#duracion">Duración, cancelación y reembolsos</a></li>
    <li><a href="#responsabilidad">Responsabilidad</a></li>
    <li><a href="#devolucion">Derecho de devolución (consumidores)</a></li>
    <li><a href="#reclamos">Quejas y reclamos</a></li>
    <li><a href="#ley">Ley aplicable y tribunales</a></li>
@endsection

@section('texto')
    <h2 id="proveedor">1. Identificación del proveedor</h2>
    <p>Los servicios los presta:</p>
    <ul>
        <li><strong>Titular:</strong> Dilan Yovani García González, persona física, con el nombre comercial «RankPro».</li>
        <li><strong>Identificación tributaria:</strong> RFC GAGD0501272L4 (México). No tiene RUC en Ecuador, porque no tiene establecimiento ni domicilio allí: se identifica con su nombre, su RFC, su domicilio en México y los datos de contacto de esta lista, que constan también en la propuesta y en cada factura.</li>
        {{-- Criterio para el abogado: identificación de proveedor extranjero sin RUC; ver pendientes-es-ec.md. --}}
        <li><strong>Domicilio:</strong> calle Pascual Ortiz Rubio 7, colonia Los Presidentes, C.P. 62980, Tlaquiltenango, Morelos, México.</li>
        <li><strong>Correo electrónico:</strong> <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a></li>
        <li><strong>Teléfono:</strong> <a href="tel:+525562230266">+52 55 6223 0266</a></li>
    </ul>
    <p>
        Los mensajes de datos que intercambiemos (correos, mensajes y documentos electrónicos) tienen
        el mismo valor jurídico que los documentos escritos y sirven para celebrar y probar el contrato
        (arts. 2 y 45 de la Ley de Comercio Electrónico, Firmas y Mensajes de Datos). Si eres
        consumidor, al aceptar la propuesta por un medio electrónico aceptas expresamente recibir por
        ese medio la información del contrato; puedes pedirnos en cualquier momento, sin costo, una
        copia en papel, o retirar ese consentimiento escribiéndonos al correo de contacto (art. 49 de
        la misma ley).
    </p>
    {{-- Fuente: Ley de Comercio Electrónico, Firmas y Mensajes de Datos (Ley 67, RO Supl. 557, 17-abr-2002), arts. 2, 45, 47 y 49, https://www.arcotel.gob.ec/wp-content/uploads/2023/11/22_ley_de_comercio_electronico_firmas_y_mensajes_de_datos.pdf (consultada 2026-11-30) --}}

    <h2 id="ambito">2. Ámbito y tipos de cliente</h2>
    <p>
        Estos términos regulan los servicios que RankPro presta en remoto, desde México, a clientes de
        Ecuador. Distinguimos dos tipos de cliente, porque la ley les da derechos distintos:
    </p>
    <ul>
        <li><strong>Empresas</strong> y profesionales que contratan para su actividad económica.</li>
        <li><strong>Consumidores</strong>, es decir, personas naturales o jurídicas que contratan como destinatarias finales del servicio (art. 2 de la Ley Orgánica de Defensa del Consumidor). Los apartados marcados para consumidores solo se aplican a ellos.</li>
    </ul>
    <p>
        Si la propuesta o un contrato firmado entre las partes dice algo distinto, prevalece lo
        firmado, salvo que perjudique los derechos que la ley reconoce a los consumidores.
    </p>

    <h2 id="servicios">3. Servicios</h2>
    <p>
        Prestamos servicios de marketing digital: posicionamiento SEO, campañas en Google Ads y otras
        plataformas, gestión de redes sociales, diseño y desarrollo web, desarrollo de aplicaciones,
        automatización de procesos (con herramientas como n8n) y analítica web. El alcance, los
        entregables y los plazos de cada encargo se describen en tu propuesta. Lo que no figure en
        ella queda fuera del encargo y se cotiza aparte.
    </p>
    <p>
        Prestamos los servicios con diligencia profesional, pero el marketing digital depende de
        factores que nadie controla (algoritmos de Google y de las redes, la competencia, el mercado):
        <strong>nos obligamos a poner los medios, no a lograr un resultado concreto</strong>, como una
        posición en Google, un número de ventas o un costo por contacto.
    </p>

    <h2 id="propuesta">4. Propuesta y aceptación</h2>
    <p>
        Antes de empezar te enviamos por escrito una propuesta con el servicio, el precio total, la
        forma de pago, la duración y, si eres consumidor, la información sobre tus derechos. La
        propuesta es válida durante treinta (30) días calendario desde que te la enviamos.
    </p>
    <p>
        El contrato se celebra cuando aceptas la propuesta por escrito (correo electrónico, firma o
        mensaje que la identifique claramente) y pagas el anticipo del 50 %. Te enviaremos una
        confirmación de la aceptación por correo electrónico, con estos términos adjuntos o
        enlazados, para que puedas conservarla. El contrato se celebra en español.
    </p>

    <h2 id="precios">5. Precios, impuestos y pagos</h2>
    <p>
        <strong>Moneda:</strong> los precios se expresan y se facturan en dólares estadounidenses
        (USD), la moneda de curso legal en Ecuador. La propuesta indicará el precio total que pagarás,
        incluidos los impuestos que correspondan.
    </p>
    <p>
        <strong>Impuestos:</strong> los impuestos aplicables se indican en la propuesta y en la factura, según la normativa vigente.
    </p>
    <p>
        <strong>Forma de pago:</strong> como facturamos desde México, el pago se hace por
        transferencia bancaria, PayPal o Stripe. En todos los servicios se paga un anticipo del 50 %
        al aceptar la propuesta. Cada factura se paga dentro de los quince (15) días hábiles
        siguientes a su emisión. No cobramos intereses por pago tardío. Las comisiones bancarias y
        las de la pasarela de pago las asume RankPro.
    </p>
    <p>
        La inversión publicitaria en plataformas como Google Ads o Meta es independiente de nuestros
        honorarios y la pagas directamente a la plataforma desde tu cuenta, salvo que se acuerde otra
        cosa por escrito. Si una factura queda sin pagar, podremos suspender el servicio después de
        avisarte por escrito con siete (7) días calendario de anticipación.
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
        En Ecuador, los derechos sobre una obra hecha por encargo son de su autor salvo que se pacte
        otra cosa, y la cesión debe constar por escrito (arts. 115 y 166 del Código Orgánico de la
        Economía Social de los Conocimientos, Creatividad e Innovación). Por eso lo pactamos aquí:
        una vez pagados, te cedemos en exclusiva, por escrito y por todo el tiempo de protección, los
        derechos patrimoniales sobre los entregables hechos para ti (textos, diseños, sitios web,
        aplicaciones, automatizaciones), para que los uses, reproduzcas, modifiques y difundas en tu
        actividad, en cualquier medio y país. La propuesta detalla los entregables incluidos.
        Seguimos siendo titulares de nuestras metodologías, plantillas, herramientas internas y del
        código que ya teníamos antes, sobre los que te damos una licencia de uso no exclusiva, sin
        costo adicional y sin límite de tiempo, en la medida necesaria para usar el entregable. El
        software de terceros (por ejemplo, n8n o plugins) se rige por sus propias licencias. Los
        derechos morales del autor, como el de ser reconocido como tal, son irrenunciables (art. 118)
        y no impiden que uses los entregables.
    </p>
    {{-- Fuente: Código Ingenios (RO Supl. 899, 9-dic-2016), arts. 115, 118, 133, 164, 166 y 168, https://rdigital.ueb.edu.ec/jspui/bitstream/123456789/2905/3/c%c3%b3digo%20ingenios.pdf (consultada 2026-11-30)
         Criterio para el abogado: cesión exclusiva expresa porque, sin estipulación, la cesión se presume no exclusiva (art. 168). --}}
    <p>
        Solo mencionaremos tu nombre o tu logotipo como referencia comercial si nos das permiso expreso.
    </p>

    <h2 id="confidencialidad">8. Confidencialidad</h2>
    <p>
        Ambas partes mantendremos en reserva la información comercial, técnica y estratégica de la
        otra a la que tengamos acceso por el contrato, y no la revelaremos a terceros sin permiso por
        escrito, salvo obligación legal u orden de una autoridad. Este deber sigue vigente
        tres (3) años después de terminar la relación.
    </p>

    <h2 id="encargo">9. Encargo del tratamiento de datos</h2>
    <p>
        Cuando, para prestar el servicio, tratemos datos personales de los que el cliente es
        responsable (por ejemplo, los contactos que recibe su sitio web, sus listas de clientes o los
        datos que pasan por una automatización), actuaremos como <strong>encargados del
        tratamiento</strong> según la Ley Orgánica de Protección de Datos Personales. Antes de acceder
        a ellos firmaremos un contrato de encargo que fijará qué datos tratamos, para qué, durante
        cuánto tiempo, con qué medidas de seguridad y con qué proveedores. Como mínimo recogerá el
        objeto, la duración, la naturaleza y la finalidad del tratamiento, las categorías de datos y de
        titulares, y nuestras obligaciones y responsabilidades; que trataremos los datos solo según tus
        instrucciones y no los usaremos para otros fines ni los comunicaremos a terceros; que solo
        recurriremos a otros proveedores si el contrato lo prevé o nos autorizas por escrito, y que al
        terminar te devolveremos o destruiremos los datos (art. 34 de la LOPDP y arts. 41, 45 y 46 de
        su Reglamento General). El cliente garantiza que tiene una base de legitimación válida para
        ese tratamiento.
    </p>
    {{-- Fuente: LOPDP, art. 34, https://procuraduria.utpl.edu.ec/sitios/documentos/NormativasPublicas/Ley%20de%20Org%C3%A1nica%20de%20Protecci%C3%B3n%20de%20Datos.pdf (consultada 2026-11-30)
         Fuente: Reglamento General LOPDP, arts. 41, 45 y 46, https://www.dspace.espol.edu.ec/bitstream/123456789/58917/3/REGLAMENTO%20DE%20LA%20LEY%20ORG%C3%81NICA%20DE%20PROTECCI%C3%93N%20DE%20DATOS%20PERSONALES.pdf (consultada 2026-11-30) --}}
    <p>
        Los datos de los clientes y de sus personas de contacto los tratamos como responsables según
        nuestra <a href="{{ $urlPolitica }}">política de protección de datos personales</a>.
    </p>

    <h2 id="duracion">10. Duración, cancelación y reembolsos</h2>
    <p>
        Cada encargo dura lo que indique su propuesta: un proyecto cerrado termina con su entrega.
        Los servicios recurrentes, como un servicio mensual, <strong>no tienen cláusula de
        permanencia</strong>: se mantienen hasta que los canceles avisándonos por escrito con
        siete (7) días calendario de anticipación. Puedes avisarnos por el mismo medio con el que
        contrataste, y la cancelación no tiene penalización: solo pagas lo prestado hasta la fecha en
        que surte efecto.
    </p>
    <p>
        Cualquiera de las partes puede terminar el contrato si la otra incumple sus obligaciones y no
        lo corrige en el plazo indicado en la propuesta, de entre treinta (30) y sesenta (60) días
        calendario según el servicio, desde que recibe el aviso por escrito. Al terminar, entregamos el trabajo pagado y
        los accesos, y el cliente paga lo prestado hasta esa fecha.
    </p>
    <p>
        <strong>Reembolsos:</strong> no devolvemos los valores ya pagados ni el anticipo. Esto se
        entiende siempre sin perjuicio de los derechos irrenunciables que la ley te reconoce si eres
        consumidor, en particular el <a href="#devolucion">derecho de devolución</a> (apartado 12).
    </p>

    <h2 id="responsabilidad">11. Responsabilidad</h2>
    <p>
        No respondemos por las decisiones de plataformas de terceros (suspensión de cuentas o
        anuncios, cambios de algoritmo) cuando se deban a los productos del cliente o a contenidos que
        él haya aprobado, ni por caídas o pérdidas de datos atribuibles a proveedores que no hayamos
        elegido nosotros.
    </p>
    <p>
        Frente a empresas, nuestra responsabilidad total por el contrato se limita al valor total que
        el cliente nos haya pagado en los doce (12) meses anteriores al hecho que origina la
        reclamación, y no cubre el lucro cesante ni los daños indirectos. Esta limitación no se aplica
        en caso de dolo o culpa grave y <strong>no se aplica a los consumidores</strong>: la Ley
        Orgánica de Defensa del Consumidor declara nulas de pleno derecho las cláusulas que eximen,
        atenúan o limitan la responsabilidad del proveedor por vicios de cualquier naturaleza de los
        servicios prestados o que implican renunciar a los derechos que esa ley reconoce (art. 43,
        numerales 1 y 2).
    </p>
    {{-- Fuente: LODC, art. 43 (texto actualizado al 11-feb-2022 publicado por el MPCEIP), https://www.produccion.gob.ec/wp-content/uploads/2025/03/LEY-ORGANICA-DE-DEFENSA-DEL-CONSUMIDOR_2022_02_11.pdf (consultada 2026-11-30) --}}

    <h2 id="devolucion">12. Derecho de devolución (solo consumidores)</h2>
    <p>
        Si eres consumidor, el artículo 45 de la Ley Orgánica de Defensa del Consumidor te da derecho a
        devolver el servicio contratado, sin necesidad de justificarlo, dentro del término de quince
        (15) días hábiles. Los contamos desde que aceptas la propuesta o, si es posterior, desde que
        empiezas a recibir el servicio.
    </p>
    {{-- Fuente: LODC, art. 45 (sustituido por la disposición reformatoria primera de la ley publicada en el RO Supl. 1 de 11-feb-2022), https://www.produccion.gob.ec/wp-content/uploads/2025/03/LEY-ORGANICA-DE-DEFENSA-DEL-CONSUMIDOR_2022_02_11.pdf (consultada 2026-11-30)
         Criterio para el abogado: «término» leído como días hábiles y cómputo desde la fecha más tardía (lo más favorable, art. 1 LODC). --}}
    <p>
        Para ejercerlo, avísanos antes de que venza el término por el mismo medio con el que
        contrataste o con un correo a
        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>.
        En un servicio, la devolución se hace terminando de inmediato el contrato: dejamos de trabajar
        y te devolvemos en dinero lo que hayas pagado, incluido el anticipo, nunca con notas de
        crédito ni con servicios compensatorios.
    </p>
    <p>
        <strong>Si nos pediste empezar antes:</strong> solo empezaremos a trabajar dentro de ese
        término si nos lo pides expresamente. Si después ejerces la devolución, de lo que hayas pagado
        solo descontaremos el valor proporcional, según los precios de la propuesta, del trabajo que
        ya te hayamos entregado, y te detallaremos ese cálculo por escrito; el resto, incluido lo que
        quede del anticipo, te lo devolvemos.
    </p>
    {{-- Criterio para el abogado: el art. 45 no prevé excepciones para servicios ya prestados salvo «siempre y cuando lo permita su naturaleza»; se descuenta solo lo ya entregado y se devuelve el resto del anticipo. --}}

    <h2 id="reclamos">13. Quejas y reclamos</h2>
    <p>
        Puedes enviarnos cualquier queja o reclamo a
        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>
        o al <a href="tel:+525562230266">+52 55 6223 0266</a>. Los atiende la Administración de
        RankPro y te responderemos por escrito en un máximo de diez (10) días hábiles desde que los
        recibamos. Si eres consumidor, también puedes presentar tu reclamo o queja ante la Defensoría
        del Pueblo de Ecuador, que es competente para conocerlos (art. 81 de la Ley Orgánica de Defensa
        del Consumidor), y acudir en cualquier momento a la instancia judicial o administrativa que
        corresponda.
    </p>
    {{-- Fuente: LODC, art. 81 (sustituido en el RO Supl. 481, 6-may-2019), https://www.produccion.gob.ec/wp-content/uploads/2025/03/LEY-ORGANICA-DE-DEFENSA-DEL-CONSUMIDOR_2022_02_11.pdf (consultada 2026-11-30)
         Criterio para el abogado: la LODC no fija plazo de respuesta al proveedor; se promete el mismo término de 10 días que el art. 62 LOPDP. --}}

    <h2 id="ley">14. Ley aplicable y tribunales</h2>
    <p>
        Estos términos se rigen por la legislación de los Estados Unidos Mexicanos. Para resolver
        cualquier controversia, las partes se someten a los tribunales competentes del estado de
        Morelos, México.
    </p>
    <p>
        <strong>Si eres consumidor y resides en Ecuador</strong>, esta elección no se aplica en lo que
        te perjudique: conservas la protección de la Ley Orgánica de Defensa del Consumidor, cuyas
        normas son de orden público (art. 1), y de las demás normas ecuatorianas irrenunciables, y
        puedes presentar tus reclamos ante la Defensoría del Pueblo y demandar ante los jueces de tu
        domicilio en Ecuador (art. 47 de la Ley de Comercio Electrónico, Firmas y Mensajes de Datos).
    </p>
    {{-- Fuente: LODC, arts. 1 y 43.8, https://www.produccion.gob.ec/wp-content/uploads/2025/03/LEY-ORGANICA-DE-DEFENSA-DEL-CONSUMIDOR_2022_02_11.pdf (consultada 2026-11-30)
         Fuente: Ley de Comercio Electrónico, Firmas y Mensajes de Datos, art. 47, https://www.arcotel.gob.ec/wp-content/uploads/2023/11/22_ley_de_comercio_electronico_firmas_y_mensajes_de_datos.pdf (consultada 2026-11-30)
         Criterio para el abogado: se reconoce al consumidor el fuero de su domicilio en Ecuador (lo más protector). --}}
    <p>
        Podemos actualizar estos términos. Se aplicará la versión vigente cuando aceptaste la
        propuesta, salvo que ambas partes acuerden otra cosa.
    </p>
@endsection
