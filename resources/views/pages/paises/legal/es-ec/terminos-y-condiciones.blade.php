{{--
    Términos y condiciones para Ecuador: empresas y consumidores.

    Dos públicos con reglas distintas, y por eso se separan en el texto:
     - Empresas: contrato entre comerciantes; rige lo pactado.
     - Consumidores (Ley Orgánica de Defensa del Consumidor, LODC): derecho de
       devolución en las ventas a distancia (art. 45), que no encaja con un
       servicio ya prestado con su acuerdo; cláusulas prohibidas (art. 43), y la
       ley es de orden público (art. 1). Por eso la ley mexicana y los
       tribunales de Morelos se eligen «sin perjuicio» de ella, y el «sin
       reembolsos» deja a salvo los derechos irrenunciables.
    El plazo del art. 45 y la autoridad de consumo quedan en [COMPLETAR]: hay
    que confirmarlos con un abogado ecuatoriano, no suponerlos.

    RankPro no tiene RUC en Ecuador: queda como [COMPLETAR] en lugar de
    inventarlo. Ecuador usa el dólar, así que se cobra en USD. IVA y retenciones
    de servicios prestados desde el exterior los decide el contador.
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
        <li><strong>Identificación tributaria:</strong> RFC GAGD0501272L4 (México). No tiene RUC en Ecuador. [COMPLETAR: verificar con abogado cómo debe identificarse un proveedor extranjero sin RUC.]</li>
        <li><strong>Domicilio:</strong> calle Pascual Ortiz Rubio 7, colonia Los Presidentes, C.P. 62980, Tlaquiltenango, Morelos, México.</li>
        <li><strong>Correo electrónico:</strong> <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a></li>
        <li><strong>Teléfono:</strong> <a href="tel:+525562230266">+52 55 6223 0266</a></li>
    </ul>
    <p>
        Los mensajes de datos que intercambiemos (correos, mensajes y documentos electrónicos) son
        válidos para celebrar y probar el contrato, conforme a la Ley de Comercio Electrónico, Firmas
        Electrónicas y Mensajes de Datos. [COMPLETAR: verificar con abogado.]
    </p>

    <h2 id="ambito">2. Ámbito y tipos de cliente</h2>
    <p>
        Estos términos regulan los servicios que RankPro presta en remoto, desde México, a clientes de
        Ecuador. Distinguimos dos tipos de cliente, porque la ley les da derechos distintos:
    </p>
    <ul>
        <li><strong>Empresas</strong> y profesionales que contratan para su actividad económica.</li>
        <li><strong>Consumidores</strong>, es decir, personas que contratan como destinatarias finales del servicio (art. 2 de la Ley Orgánica de Defensa del Consumidor). Los apartados marcados para consumidores solo se aplican a ellos.</li>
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
        <strong>Impuestos:</strong> [COMPLETAR: tratamiento del IVA y las retenciones en Ecuador de los servicios prestados desde el exterior, según el contador].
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
        Una vez pagados, los entregables hechos para ti (textos, diseños, sitios web, aplicaciones,
        automatizaciones) son tuyos para usarlos en tu actividad. Seguimos siendo titulares de
        nuestras metodologías, plantillas, herramientas internas y del código que ya teníamos antes,
        sobre los que te damos una licencia de uso en la medida necesaria para usar el entregable. El
        software de terceros (por ejemplo, n8n o plugins) se rige por sus propias licencias.
        [COMPLETAR: verificar con abogado la cesión de derechos patrimoniales según el Código Orgánico
        de la Economía Social de los Conocimientos, Creatividad e Innovación.]
    </p>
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
        cuánto tiempo, con qué medidas de seguridad y con qué proveedores. El cliente garantiza que
        tiene una base de legitimación válida para ese tratamiento. [COMPLETAR: verificar con abogado
        el contenido mínimo del contrato de encargo que exige la LOPDP.]
    </p>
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
        en caso de dolo o culpa grave y <strong>no se aplica a los consumidores</strong> cuando la ley
        la prohíba: la Ley Orgánica de Defensa del Consumidor deja sin efecto las cláusulas que eximen,
        atenúan o limitan la responsabilidad del proveedor (art. 43). [COMPLETAR: verificar con
        abogado.]
    </p>

    <h2 id="devolucion">12. Derecho de devolución (solo consumidores)</h2>
    <p>
        Como el contrato se celebra a distancia, si eres consumidor tienes derecho a devolver el
        servicio contratado dentro del plazo que fija el artículo 45 de la Ley Orgánica de Defensa del
        Consumidor, sin necesidad de justificarlo. [COMPLETAR: verificar con abogado el plazo del
        art. 45 de la LODC (la ley habla de tres (3) días) y desde cuándo se cuenta en un servicio.]
    </p>
    <p>
        Para ejercerlo, avísanos antes de que venza el plazo por el mismo medio con el que contrataste
        o con un correo a
        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>,
        y te devolveremos el dinero pagado.
    </p>
    <p>
        <strong>Excepción:</strong> el derecho de devolución no encaja con un servicio que ya se ha
        prestado con tu consentimiento, ni con el trabajo hecho según tus especificaciones o claramente
        personalizado. Por eso solo empezaremos a trabajar dentro de ese plazo si nos lo pides
        expresamente, y te recordaremos que, en la parte ya prestada, no podrás ejercer la devolución.
        [COMPLETAR: verificar con abogado las excepciones al derecho de devolución para servicios ya
        prestados con consentimiento del consumidor, y el tratamiento de los servicios por fases o de
        los anticipos.]
    </p>

    <h2 id="reclamos">13. Quejas y reclamos</h2>
    <p>
        Puedes enviarnos cualquier queja o reclamo a
        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>
        o al <a href="tel:+525562230266">+52 55 6223 0266</a>. Los atiende la Administración de
        RankPro y te responderemos por escrito. Si eres consumidor, también puedes acudir a las
        autoridades ecuatorianas de defensa del consumidor. [COMPLETAR: verificar con abogado el plazo
        de respuesta y la autoridad competente (por ejemplo, la Defensoría del Pueblo).]
    </p>

    <h2 id="ley">14. Ley aplicable y tribunales</h2>
    <p>
        Estos términos se rigen por la legislación de los Estados Unidos Mexicanos. Para resolver
        cualquier controversia, las partes se someten a los tribunales competentes del estado de
        Morelos, México.
    </p>
    <p>
        <strong>Si eres consumidor y resides en Ecuador</strong>, esta elección no te priva de la
        protección de la Ley Orgánica de Defensa del Consumidor, cuyas normas son de orden público
        (art. 1), ni de las demás normas ecuatorianas que sean irrenunciables, ni de acudir a las
        autoridades ecuatorianas de defensa del consumidor. [COMPLETAR: verificar con abogado la ley
        aplicable y la jurisdicción frente a consumidores en Ecuador.]
    </p>
    <p>
        Podemos actualizar estos términos. Se aplicará la versión vigente cuando aceptaste la
        propuesta, salvo que ambas partes acuerden otra cosa.
    </p>
@endsection
