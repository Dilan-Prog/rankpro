{{--
    Términos y condiciones para Perú: empresas y consumidores.

    Dos públicos con reglas distintas, y por eso se separan en el texto:
     - Empresas: contrato entre proveedores; rige lo pactado.
     - Consumidores (Ley 29571, Código de Protección y Defensa del Consumidor):
       deber de información (arts. 1.1.b y 2), idoneidad del servicio
       (arts. 18 y 19), cláusulas abusivas sin efecto (arts. 49 y 50) y Libro de
       Reclamaciones (art. 150). El Código se aplica a las relaciones de consumo
       que se celebran en Perú o cuyos efectos se producen en él (art. III.2 del
       Título Preliminar): por eso la ley mexicana y los tribunales de Morelos se
       eligen «sin perjuicio» de él.
    A diferencia de España o Colombia, el Código no da un derecho general de
    desistimiento en la contratación a distancia: solo la restitución del
    art. 59 si hay métodos comerciales agresivos o engañosos (art. 58). Se
    explica tal cual en el apartado 12.

    El proveedor no tiene RUC en Perú: se identifica con su nombre, RFC mexicano
    y domicilio. IGV de servicios prestados por no domiciliados (incluidos los
    servicios digitales): lo decide el contador; el texto solo dice que los
    impuestos van en la propuesta y la factura.
--}}
@extends('pages.paises.legal._marco')

@php
    $urlPrivacidad = \App\Support\PaisesLegal::url('es-pe', 'politica-de-privacidad');
    $urlReclamaciones = \App\Support\PaisesLegal::url('es-pe', 'libro-de-reclamaciones');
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
    <li><a href="#duracion">Duración y terminación</a></li>
    <li><a href="#responsabilidad">Responsabilidad</a></li>
    <li><a href="#consumidores">Derechos de los consumidores</a></li>
    <li><a href="#reclamos">Reclamos y quejas</a></li>
    <li><a href="#ley">Ley aplicable y tribunales</a></li>
@endsection

@section('texto')
    <h2 id="proveedor">1. Identificación del proveedor</h2>
    <p>
        Para que sepas con quién contratas (arts. 1.1.b y 2 de la Ley 29571, Código de Protección y
        Defensa del Consumidor), estos son nuestros datos:
    </p>
    <ul>
        <li><strong>Proveedor:</strong> Dilan Yovani García González, persona física con actividad empresarial en México, que opera con el nombre comercial «RankPro».</li>
        <li><strong>Identificación tributaria:</strong> RFC GAGD0501272L4 (México). No tiene RUC en Perú porque no está domiciliado ni tiene establecimiento allí; por eso se identifica con su nombre completo, su RFC mexicano y su domicilio en México.</li>
        <li><strong>Domicilio:</strong> calle Pascual Ortiz Rubio 7, colonia Los Presidentes, C.P. 62980, Tlaquiltenango, Morelos, México.</li>
        <li><strong>Correo electrónico:</strong> <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a></li>
        <li><strong>Teléfono:</strong> <a href="tel:+525562230266">+52 55 6223 0266</a></li>
    </ul>

    <h2 id="ambito">2. Ámbito y tipos de cliente</h2>
    <p>
        Estos términos regulan los servicios que RankPro presta en remoto, desde México, a clientes
        de Perú. Distinguimos dos tipos de cliente, porque la ley les da derechos distintos:
    </p>
    <ul>
        <li><strong>Empresas</strong> y profesionales que contratan para su actividad económica.</li>
        <li><strong>Consumidores</strong>, es decir, personas que contratan como destinatarios finales, en beneficio propio o de su familia, y no para su actividad empresarial o profesional (art. IV.1.1 del Título Preliminar de la Ley 29571). También son consumidores los <strong>microempresarios</strong> que contratan con nosotros un servicio que no forma parte del giro propio de su negocio y están en una situación de asimetría informativa frente a nosotros (art. IV.1.2), y, si hay duda sobre el destino final del servicio, te consideramos consumidor (art. IV.1.3). Los apartados marcados para consumidores solo se aplican a ellos.</li>
    </ul>
    {{-- Fuente: https://diariooficial.elperuano.pe/Normas/obtenerDocumento?idNorma=17 (Código, art. IV.1, texto actualizado al 12/02/2026) (consultada 2026-11-30) --}}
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
        posición en Google, un número de ventas o un costo por contacto. Te lo decimos antes de
        contratar para que tu decisión sea informada.
    </p>

    <h2 id="propuesta">4. Propuesta y aceptación</h2>
    <p>
        Antes de empezar te enviamos por escrito una propuesta con el servicio, el precio total, la
        forma de pago y la duración. La propuesta es válida durante treinta (30) días calendario
        desde que te la enviamos.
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
        (USD). La propuesta indicará el precio total que pagarás, incluidos los impuestos que
        correspondan.
    </p>
    <p>
        <strong>Impuestos:</strong> los impuestos aplicables se indican en la propuesta y en la
        factura, según la normativa vigente.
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
        <li>Asegurar que lo que anuncia (productos, precios, promociones) es veraz y cumple la normativa de publicidad y de protección al consumidor.</li>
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
        Una vez pagados, los entregables hechos para ti (textos, diseños, sitios web, aplicaciones,
        automatizaciones) son tuyos, en los términos del párrafo siguiente. Seguimos siendo titulares de
        nuestras metodologías, plantillas, herramientas internas y del código que ya teníamos antes,
        sobre los que te damos una licencia de uso en la medida necesaria para usar el entregable. El
        software de terceros (por ejemplo, n8n o plugins) se rige por sus propias licencias.
    </p>
    <p>
        La Ley sobre el Derecho de Autor (Decreto Legislativo 822) exige que la cesión de derechos
        patrimoniales conste en forma expresa y escrita para cada forma de uso, y que la cesión en
        exclusiva se otorgue expresamente con ese carácter (arts. 89 y 90). Por eso, con el pago, estos
        términos y la propuesta valen como cesión escrita y <strong>en exclusiva</strong> a tu favor de
        los derechos patrimoniales sobre los entregables hechos para ti (reproducción, distribución,
        comunicación pública y transformación, incluidas sus adaptaciones), en todo el mundo y por todo
        el plazo de protección. No incluye lo que seguimos teniendo según el párrafo anterior. Los
        derechos morales de los autores, como el de ser reconocidos como tales, no se pueden ceder ni
        renunciar (art. 21).
    </p>
    {{-- Fuente: https://www.wipo.int/wipolex/es/text/129301 (DL 822, arts. 16, 21, 89, 90 y 71) (consultada 2026-11-30) --}}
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
        Cuando, para prestar el servicio, tratemos datos personales de los que el cliente es titular
        del banco de datos (por ejemplo, los contactos que recibe su sitio web, sus listas de clientes
        o los datos que pasan por una automatización), actuaremos como <strong>encargados del
        tratamiento</strong> conforme a la Ley 29733. Antes de acceder a ellos acordaremos por escrito
        qué datos tratamos, para qué, durante cuánto tiempo, con qué medidas de seguridad y con qué
        proveedores. El cliente garantiza que cuenta con el consentimiento de los titulares de los
        datos o con otra base legal para ese tratamiento.
    </p>
    <p>
        Los datos de los clientes y de sus personas de contacto los tratamos según nuestra
        <a href="{{ $urlPrivacidad }}">política de privacidad</a>.
    </p>

    <h2 id="duracion">10. Duración y terminación</h2>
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
        <strong>Reembolsos:</strong> no devolvemos los importes ya pagados ni el anticipo. Esto se
        entiende siempre sin perjuicio de los derechos irrenunciables que la ley te reconoce si eres
        consumidor (apartado 12), por ejemplo cuando el servicio no se presta o no corresponde a lo
        ofrecido.
    </p>

    <h2 id="responsabilidad">11. Responsabilidad</h2>
    <p>
        No respondemos por las decisiones de plataformas de terceros (suspensión de cuentas o
        anuncios, cambios de algoritmo) cuando se deban a los productos del cliente o a contenidos que
        él haya aprobado, ni por caídas o pérdidas de datos atribuibles a proveedores que no hayamos
        elegido nosotros.
    </p>
    <p>
        Frente a empresas, nuestra responsabilidad total por el contrato se limita al importe total
        que el cliente nos haya pagado en los doce (12) meses anteriores al hecho que origina la
        reclamación, y no cubre el lucro cesante ni los daños indirectos. Esta limitación no se aplica
        en caso de dolo o culpa inexcusable y <strong>no se aplica a los consumidores</strong>: frente
        a ellos, las cláusulas que excluyen o limitan la responsabilidad del proveedor por dolo o culpa
        son cláusulas abusivas de ineficacia absoluta (art. 50, literal a, de la Ley 29571), así que
        respondemos según la ley, sin ese límite.
    </p>
    {{-- Fuente: https://diariooficial.elperuano.pe/Normas/obtenerDocumento?idNorma=17 (Código, arts. 49 y 50) (consultada 2026-11-30) --}}

    <h2 id="consumidores">12. Derechos de los consumidores</h2>
    <p>Si eres consumidor, además de lo anterior, el Código de Protección y Defensa del Consumidor te reconoce, entre otros, estos derechos:</p>
    <ul>
        <li><strong>Información:</strong> recibir antes de contratar información veraz, suficiente, de fácil comprensión, apropiada y oportuna sobre el servicio, su precio total y sus condiciones (arts. 1.1.b y 2).</li>
        <li><strong>Idoneidad:</strong> que el servicio corresponda a lo que te ofrecimos y a lo que razonablemente esperas según lo acordado (arts. 18 y 19).</li>
        <li><strong>Reparación:</strong> si el servicio no es idóneo, pedir que se preste de nuevo, que se te devuelva lo pagado o que se reduzca el precio, según el caso.</li>
        <li><strong>Protección frente a cláusulas abusivas:</strong> las que te pongan en desventaja injustificada no producen efecto (arts. 49 y 50).</li>
        <li><strong>Reclamar:</strong> presentar un reclamo o una queja en nuestro <a href="{{ $urlReclamaciones }}">libro de reclamaciones</a> y acudir al Indecopi.</li>
    </ul>
    <p>
        <strong>Restitución.</strong> El Código no da un derecho general a desistir de un contrato por
        haberlo celebrado a distancia, pero sí te da derecho a la restitución inmediata de lo pagado si
        incurrimos en un método comercial agresivo o engañoso de los que prohíbe el art. 58, por ejemplo
        si cambiamos sin tu consentimiento expreso la información o las condiciones que te dimos al
        contratar. Tienes siete (7) días calendario desde la contratación o desde el inicio del
        servicio, lo que ocurra después, y basta con comunicárnoslo por escrito y pedirnos que
        interrumpamos el servicio. En ese caso te devolvemos lo pagado, incluido el anticipo, sin
        descontar el uso normal del servicio (art. 59). Esto no te impide reclamar ante el Indecopi.
        Además, puedes cancelar los servicios recurrentes cuando quieras, como explica el apartado 10.
    </p>
    {{-- Fuente: https://diariooficial.elperuano.pe/Normas/obtenerDocumento?idNorma=17 (Código, arts. 58 y 59, texto actualizado al 12/02/2026) (consultada 2026-11-30) --}}

    <h2 id="reclamos">13. Reclamos y quejas</h2>
    <p>
        Si no estás conforme con nuestro servicio o con la atención recibida, puedes presentar un
        reclamo o una queja por el <a href="{{ $urlReclamaciones }}">libro de reclamaciones</a>, donde
        te explicamos qué datos incluir y en qué plazo respondemos. Las atiende la Administración de
        RankPro en <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>
        y en el <a href="tel:+525562230266">+52 55 6223 0266</a>.
    </p>
    <p>
        Presentar un reclamo ante nosotros no te impide acudir al Instituto Nacional de Defensa de la
        Competencia y de la Protección de la Propiedad Intelectual (Indecopi,
        <a href="https://www.indecopi.gob.pe" target="_blank" rel="noopener">www.indecopi.gob.pe</a>).
    </p>

    <h2 id="ley">14. Ley aplicable y tribunales</h2>
    <p>
        Estos términos se rigen por la legislación de los Estados Unidos Mexicanos. Para resolver
        cualquier controversia, las partes se someten a los tribunales competentes del estado de
        Morelos, México.
    </p>
    <p>
        <strong>Si eres consumidor y resides en Perú</strong>, esta elección no te priva de la
        protección del Código de Protección y Defensa del Consumidor y de las demás normas peruanas
        que no pueden excluirse por contrato, ni de acudir al Indecopi o a los órganos peruanos
        competentes, porque el Código se aplica a las relaciones de consumo que se celebran en Perú o
        cuyos efectos se producen allí (art. III.2 del Título Preliminar). La elección de los tribunales
        de Morelos no te obliga: puedes reclamar ante el Indecopi y ante los tribunales peruanos que
        correspondan.
    </p>
    {{-- Fuente: https://diariooficial.elperuano.pe/Normas/obtenerDocumento?idNorma=17 (Código, art. III del Título Preliminar) (consultada 2026-11-30) --}}
    <p>
        Podemos actualizar estos términos. Se aplicará la versión vigente cuando aceptaste la
        propuesta, salvo que ambas partes acuerden otra cosa.
    </p>
@endsection
