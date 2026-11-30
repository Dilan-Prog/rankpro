{{--
    Condiciones de contratación para España: empresas, autónomos y consumidores.

    Dos públicos con reglas distintas, y por eso se separan en el texto:
     - Empresas y autónomos: servicio B2B localizado en España (art. 69.Uno.1.º
       LIVA), así que la factura va sin IVA español y lo ingresa el cliente por
       inversión del sujeto pasivo (art. 84.Uno.2.º LIVA).
     - Consumidores: contrato a distancia del TRLGDCU (RDL 1/2007), con derecho
       de desistimiento de 14 días naturales (arts. 102 y ss.) y el formulario
       modelo del anexo B. El IVA de los consumidores depende de qué servicio
       sea (algunos se consideran prestados por vía electrónica): lo decide el
       contador, de ahí el [COMPLETAR].
    Ley mexicana, pero sin quitar al consumidor residente en España sus normas
    imperativas ni sus tribunales (Roma I art. 6; Bruselas I bis art. 18).

    No se enlaza la plataforma ODR de la UE: dejó de funcionar en julio de 2025.
--}}
@extends('pages.paises.legal._marco')

@php
    $urlPrivacidad = \App\Support\PaisesLegal::url('es-es', 'politica-de-privacidad');
    $urlAviso = \App\Support\PaisesLegal::url('es-es', 'aviso-legal');
@endphp

@section('indice')
    <li><a href="#ambito">Ámbito y partes</a></li>
    <li><a href="#servicios">Servicios</a></li>
    <li><a href="#presupuesto">Presupuesto y aceptación</a></li>
    <li><a href="#precios">Precios, impuestos y pagos</a></li>
    <li><a href="#obligaciones">Obligaciones de las partes</a></li>
    <li><a href="#cuentas">Cuentas y entregables</a></li>
    <li><a href="#confidencialidad">Confidencialidad</a></li>
    <li><a href="#encargo">Encargo del tratamiento</a></li>
    <li><a href="#duracion">Duración y terminación</a></li>
    <li><a href="#responsabilidad">Limitación de responsabilidad</a></li>
    <li><a href="#desistimiento">Desistimiento (consumidores)</a></li>
    <li><a href="#ley">Ley aplicable y tribunales</a></li>
@endsection

@section('texto')
    <h2 id="ambito">1. Ámbito y partes</h2>
    <p>
        Estas condiciones regulan los servicios que Dilan Yovani García González («RankPro»), con domicilio en calle Pascual Ortiz Rubio 7, colonia Los Presidentes, C.P. 62980, Tlaquiltenango, Morelos, México y RFC GAGD0501272L4, presta a clientes de España. Los datos completos del titular
        están en el <a href="{{ $urlAviso }}">aviso legal</a>.
    </p>
    <p>
        Distinguimos dos tipos de cliente, porque la ley les da derechos distintos:
    </p>
    <ul>
        <li><strong>Empresas y autónomos</strong>, que contratan para su actividad profesional.</li>
        <li><strong>Consumidores</strong>, es decir, particulares que contratan con fines ajenos a una actividad empresarial o profesional. Los apartados marcados para consumidores solo se aplican a ellos.</li>
    </ul>
    <p>
        Si el presupuesto o un contrato firmado entre las partes dice algo distinto, prevalece lo que
        se haya firmado, salvo que perjudique los derechos que la ley reconoce a los consumidores.
    </p>

    <h2 id="servicios">2. Servicios</h2>
    <p>
        Prestamos en remoto, desde México, servicios de marketing digital: posicionamiento SEO,
        campañas en Google Ads y otras plataformas, gestión de redes sociales, diseño y desarrollo web,
        desarrollo de aplicaciones, automatización de procesos (con herramientas como n8n) y analítica
        web. El alcance, los entregables y los plazos de cada encargo se describen en su presupuesto.
        Lo que no figure en él queda fuera del encargo y se presupuesta aparte.
    </p>
    <p>
        Nos comprometemos a prestar los servicios con diligencia profesional, pero el marketing
        digital depende de factores que nadie controla (algoritmos de Google y de las redes, la
        competencia, el mercado): <strong>nos obligamos a poner los medios, no a lograr un resultado
        concreto</strong>, como una posición en Google, un número de ventas o un coste por contacto.
    </p>

    <h2 id="presupuesto">3. Presupuesto y aceptación</h2>
    <p>
        Antes de empezar te enviamos por escrito un presupuesto con el servicio, el precio, la forma
        de pago, la duración y, si eres consumidor, la información sobre tu derecho de desistimiento.
        El presupuesto es válido durante 30 días naturales desde que te lo enviamos.
    </p>
    <p>
        El contrato queda celebrado cuando aceptas el presupuesto por escrito (correo electrónico,
        firma o mensaje que lo identifique claramente) y abonas el anticipo del 50 %. Te
        confirmaremos la aceptación en un soporte duradero, como un correo electrónico, con estas
        condiciones adjuntas o enlazadas. El contrato se celebra en español.
    </p>

    <h2 id="precios">4. Precios, impuestos y pagos</h2>
    <p>
        Los precios se expresan y se facturan en <strong>euros, dólares estadounidenses o pesos
        mexicanos</strong>, según se acuerde en el presupuesto.
    </p>
    <ul>
        <li>
            <strong>Empresas y autónomos establecidos en España:</strong> la factura se emite sin IVA
            español, porque el servicio se entiende prestado en España y el IVA lo declara el propio
            cliente por inversión del sujeto pasivo (arts. 69.Uno.1.º y 84.Uno.2.º de la Ley 37/1992 del
            IVA). Para aplicarlo necesitamos tu NIF y, si operas en el comercio intracomunitario, tu
            NIF-IVA.
        </li>
        <li>
            <strong>Consumidores:</strong> el presupuesto indicará el precio final completo, con todos
            los impuestos incluidos. Los impuestos aplicables se indican en el presupuesto y en la
            factura, según la normativa vigente.
            {{-- IVA de consumidores pendiente del contador (servicios electrónicos, ventanilla única). --}}
        </li>
    </ul>
    <p>
        La inversión publicitaria en plataformas como Google Ads o Meta es independiente de nuestros
        honorarios y la pagas directamente a la plataforma desde tu cuenta, salvo que se acuerde otra
        cosa por escrito.
    </p>
    <p>
        <strong>Forma y plazos de pago:</strong> puedes pagar por transferencia bancaria, PayPal o
        Stripe. En todos los servicios se abona un anticipo del 50 % al aceptar el presupuesto. Cada
        factura se paga en un plazo de 15 días hábiles desde su emisión. No cobramos intereses por
        pago tardío. Las comisiones bancarias y las de la pasarela de pago las asume RankPro.
    </p>
    <p>
        Si una factura queda impagada, podremos suspender el servicio tras avisarte por escrito con
        7 días naturales de antelación.
    </p>

    <h2 id="obligaciones">5. Obligaciones de las partes</h2>
    <p><strong>RankPro se compromete a:</strong></p>
    <ul>
        <li>Prestar los servicios del presupuesto con diligencia y en los plazos acordados.</li>
        <li>Informarte del avance y de las incidencias, y responder a tus consultas en un plazo razonable.</li>
        <li>Usar tus accesos y datos solo para el encargo y protegerlos adecuadamente.</li>
    </ul>
    <p><strong>El cliente se compromete a:</strong></p>
    <ul>
        <li>Facilitar a tiempo la información, los materiales, los accesos y las aprobaciones que necesitemos.</li>
        <li>Garantizar que los textos, imágenes y marcas que nos entrega son suyos o tiene licencia para usarlos.</li>
        <li>Asegurar que lo que anuncia (productos, precios, promociones) es veraz y cumple la normativa de publicidad y de consumo.</li>
        <li>Pagar los honorarios en los plazos acordados y mantener activos los servicios de terceros necesarios (dominio, alojamiento, cuentas publicitarias).</li>
    </ul>
    <p>
        Los retrasos causados por falta de información, materiales o aprobaciones del cliente
        amplían en la misma medida los plazos comprometidos.
    </p>

    <h2 id="cuentas">6. Cuentas y entregables</h2>
    <p>
        Las cuentas de Google Ads, Google Analytics, Tag Manager, Search Console, redes sociales,
        dominio y alojamiento se crean a nombre del cliente y son suyas, igual que sus datos
        históricos. Nosotros trabajamos con accesos delegados, que devolvemos o se revocan al terminar
        la relación.
    </p>
    <p>
        Una vez pagados, los entregables hechos para ti (textos, diseños, webs, aplicaciones,
        automatizaciones) son tuyos para usarlos en tu actividad. Seguimos siendo titulares de
        nuestras metodologías, plantillas, herramientas internas y del código que ya teníamos antes,
        sobre los que te damos una licencia de uso en la medida necesaria para usar el entregable.
        El software de terceros (por ejemplo, n8n o plugins) se rige por sus propias licencias.
    </p>
    <p>
        Solo mencionaremos tu nombre o tu logotipo como referencia comercial si nos das permiso
        expreso.
    </p>

    <h2 id="confidencialidad">7. Confidencialidad</h2>
    <p>
        Ambas partes mantendremos en secreto la información comercial, técnica y estratégica de la
        otra a la que tengamos acceso por el contrato, y no la revelaremos a terceros sin permiso por
        escrito, salvo obligación legal o requerimiento de una autoridad. Este deber sigue vigente
        3 años después de terminar la relación.
    </p>

    <h2 id="encargo">8. Encargo del tratamiento de datos</h2>
    <p>
        Cuando, para prestar el servicio, tratemos datos personales de los que eres responsable (por
        ejemplo, los contactos que recibe tu web, tus listas de clientes o los datos que pasan por
        una automatización), actuaremos como <strong>encargados del tratamiento</strong>. Antes de
        acceder a ellos firmaremos contigo un contrato de encargo conforme al artículo 28 del RGPD,
        que fijará qué datos tratamos, para qué, durante cuánto tiempo, con qué medidas de seguridad
        y con qué subencargados. Como estamos en México, ese contrato incluirá las cláusulas
        contractuales tipo de la Comisión Europea para transferencias internacionales.
    </p>
    <p>
        Los datos de los clientes y de sus personas de contacto los tratamos como responsables según
        nuestra <a href="{{ $urlPrivacidad }}">política de privacidad</a>.
    </p>

    <h2 id="duracion">9. Duración y terminación</h2>
    <p>
        Cada encargo dura lo que indique su presupuesto: un proyecto cerrado termina con su entrega.
        Los servicios recurrentes, como un servicio mensual, <strong>no tienen permanencia</strong>:
        se mantienen hasta que los cancelas avisándonos por escrito con 7 días naturales de
        antelación. Puedes avisarnos por el mismo medio con el que contrataste, y la cancelación no
        tiene penalización: solo pagas lo prestado hasta la fecha en que surte efecto.
    </p>
    <p>
        Cualquiera de las partes puede terminar el contrato si la otra incumple sus obligaciones y no
        lo corrige en el plazo indicado en la propuesta, de entre 30 y 60 días naturales según el
        servicio, desde que recibe el aviso por escrito. Al terminar, entregamos el trabajo pagado y
        los accesos, y el cliente abona lo prestado hasta esa fecha.
    </p>
    <p>
        <strong>Reembolsos:</strong> no devolvemos los importes ya pagados ni el anticipo. Esto se
        entiende siempre sin perjuicio de los derechos irrenunciables que la ley te reconoce si eres
        consumidor, en particular el <a href="#desistimiento">derecho de desistimiento de 14 días
        naturales</a> del apartado 11, con las devoluciones que allí se describen.
    </p>

    <h2 id="responsabilidad">10. Limitación de responsabilidad</h2>
    <p>
        No respondemos de las decisiones de plataformas de terceros (suspensión de cuentas o anuncios,
        cambios de algoritmo) cuando se deban a los productos del cliente o a contenidos que él haya
        aprobado, ni de caídas o pérdidas de datos atribuibles a proveedores que no hayamos elegido
        nosotros.
    </p>
    <p>
        Frente a empresas y autónomos, nuestra responsabilidad total por el contrato se limita al
        importe total que el cliente nos haya pagado en los 12 meses anteriores al hecho que origina
        la reclamación, y no
        cubre el lucro cesante ni los daños indirectos. Esta limitación no se aplica en caso de dolo o
        culpa grave, y <strong>no se aplica a los consumidores</strong> más allá de lo que permita la
        ley: sus derechos irrenunciables quedan siempre a salvo.
    </p>

    <h2 id="desistimiento">11. Derecho de desistimiento (solo consumidores)</h2>
    <p>
        Si eres consumidor, tienes derecho a desistir del contrato en un plazo de
        <strong>14 días naturales</strong> desde el día en que se celebró, sin necesidad de
        justificarlo y sin coste alguno (artículos 102 y siguientes del Texto Refundido de la Ley
        General para la Defensa de los Consumidores y Usuarios, TRLGDCU).
    </p>
    <p>
        Para ejercerlo, comunícanoslo antes de que acabe el plazo con una declaración inequívoca,
        por ejemplo un correo a
        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>.
        Puedes usar el formulario de abajo, aunque no es obligatorio. Te devolveremos todos los pagos
        recibidos en un máximo de 14 días naturales desde que nos llegue tu decisión, por el mismo
        medio de pago que usaste, salvo que acordemos otro, y sin ningún gasto para ti.
    </p>
    <p>
        <strong>Si nos pides que empecemos antes de que acabe el plazo:</strong> solo empezaremos si
        nos lo solicitas expresamente. En ese caso, si después desistes, deberás abonar la parte
        proporcional del servicio prestado hasta que nos comuniques el desistimiento (art. 108.3 del
        TRLGDCU).
    </p>
    <p>
        <strong>Excepción:</strong> pierdes el derecho de desistimiento cuando el servicio se haya
        prestado por completo, si su ejecución empezó con tu consentimiento expreso y
        reconociste que eras consciente de que, una vez ejecutado completamente, perderías ese derecho
        (art. 103.a del TRLGDCU).
    </p>
    <p><strong>Formulario modelo de desistimiento</strong> (anexo B del TRLGDCU). Solo debes cumplimentarlo y enviarlo si quieres desistir del contrato:</p>
    <div class="legal-formulario">
        <p>
            A la atención de Dilan Yovani García González, calle Pascual Ortiz Rubio 7, colonia Los Presidentes, C.P. 62980, Tlaquiltenango, Morelos, México, administracion@rankprosolutions.com.mx:
        </p>
        <p>
            Por la presente le comunico/comunicamos (*) que desisto de mi/desistimos de nuestro (*)
            contrato de prestación del siguiente servicio (*):
        </p>
        <p>Pedido el/recibido el (*):</p>
        <p>Nombre del consumidor o de los consumidores:</p>
        <p>Domicilio del consumidor o de los consumidores:</p>
        <p>Firma del consumidor o de los consumidores (solo si el presente formulario se presenta en papel):</p>
        <p>Fecha:</p>
        <p>(*) Táchese lo que no proceda.</p>
    </div>

    <h2 id="ley">12. Ley aplicable y tribunales</h2>
    <p>
        Estas condiciones se rigen por la legislación de los Estados Unidos Mexicanos. Para resolver
        cualquier controversia, las partes se someten a los tribunales competentes del estado de Morelos, México.
    </p>
    <p>
        <strong>Si eres consumidor y resides en España</strong>, esta elección de ley no te priva de la
        protección de las normas imperativas españolas (artículo 6 del Reglamento (CE) n.º 593/2008,
        Roma I), y puedes acudir a los tribunales de tu domicilio, que son también los únicos ante los
        que podemos demandarte nosotros (artículo 18 del Reglamento (UE) n.º 1215/2012). RankPro no
        está adherida a ningún sistema de arbitraje de consumo. Para
        cualquier reclamación, escríbenos primero a
        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>;
        también puedes acudir a los servicios de consumo de tu comunidad autónoma o de tu ayuntamiento.
    </p>
    <p>
        Podemos actualizar estas condiciones. Se aplicará la versión vigente cuando aceptaste el
        presupuesto, salvo que ambas partes acuerden otra cosa.
    </p>
@endsection
