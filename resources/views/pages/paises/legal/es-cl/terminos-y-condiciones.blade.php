{{--
    Términos y condiciones para Chile: empresas y consumidores.

    Dos públicos con reglas distintas, y por eso se separan en el texto:
     - Empresas: contrato entre comerciantes; rige lo pactado.
     - Consumidores (Ley 19.496 sobre protección de los derechos de los
       consumidores): contrato a distancia con derecho a retracto de 10 días
       (art. 3 bis, letra b). La ley deja al proveedor excluirlo «expresamente»;
       el dueño decidió NO excluirlo, así que se mantiene con su excepción para
       los servicios ya prestados con el acuerdo del consumidor. Sus derechos son
       irrenunciables (art. 4): por eso la ley mexicana se elige «sin perjuicio»
       de ellos, y la limitación de responsabilidad no se les aplica (art. 16).
    La información básica comercial y la confirmación escrita del contrato
    electrónico (arts. 1 n.º 3, 12 A y 32) explican los apartados 1 y 4.

    Precio en pesos frente a consumidores: art. 32 de la Ley 19.496 (moneda de
    curso legal). El IVA de servicios digitales prestados desde el extranjero
    (Ley 21.210) lo decide el contador: el texto solo remite a la propuesta y la
    factura. Retracto: 10 días corridos (art. 50 del Código Civil), devolución
    antes de 45 días y sin incluir lo ya prestado (art. 3 bis). Se tutea, como en
    las páginas comerciales.
--}}
@extends('pages.paises.legal._marco')

@php
    $urlPolitica = \App\Support\PaisesLegal::url('es-cl', 'politica-de-privacidad');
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
    <li><a href="#duracion">Duración, terminación y reembolsos</a></li>
    <li><a href="#responsabilidad">Responsabilidad</a></li>
    <li><a href="#retracto">Derecho a retracto (consumidores)</a></li>
    <li><a href="#reclamos">Reclamos</a></li>
    <li><a href="#ley">Ley aplicable y tribunales</a></li>
@endsection

@section('texto')
    <h2 id="proveedor">1. Identificación del proveedor</h2>
    <p>Para que sepas con quién contratas, esta es nuestra información básica comercial (Ley 19.496):</p>
    <ul>
        <li><strong>Proveedor:</strong> Dilan Yovani García González, persona física con nombre comercial «RankPro».</li>
        <li><strong>Identificación tributaria:</strong> RFC GAGD0501272L4 (México). No tiene RUT en Chile.</li>
        <li><strong>Domicilio:</strong> calle Pascual Ortiz Rubio 7, colonia Los Presidentes, C.P. 62980, Tlaquiltenango, Morelos, México.</li>
        <li><strong>Correo electrónico:</strong> <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a></li>
        <li><strong>Teléfono:</strong> <a href="tel:+525562230266">+52 55 6223 0266</a></li>
        <li><strong>Atención de clientes y reclamos:</strong> la Administración de RankPro, en los mismos correo y teléfono.</li>
    </ul>

    <h2 id="ambito">2. Ámbito y tipos de cliente</h2>
    <p>
        Estos términos regulan los servicios que RankPro presta en remoto, desde México, a clientes
        de Chile. Distinguimos dos tipos de cliente, porque la ley les da derechos distintos:
    </p>
    <ul>
        <li><strong>Empresas</strong> y profesionales que contratan para su actividad económica.</li>
        <li><strong>Consumidores</strong>, es decir, personas que contratan como destinatarias finales del servicio (art. 1 de la Ley 19.496). Los apartados marcados para consumidores solo se aplican a ellos.</li>
    </ul>
    {{-- Fuente: Ley 20.416, arts. segundo (umbrales en UF) y noveno (micro y pequeñas empresas en rol de consumidoras): https://www.bcn.cl/leychile/navegar?idNorma=1010668 (consultada 2026-11-30) --}}
    <p>
        Si tu empresa es una <strong>micro o pequeña empresa</strong> (ingresos anuales del giro de
        hasta 25.000 unidades de fomento, art. segundo de la Ley 20.416), puedes optar por que se te
        apliquen las normas de la Ley 19.496 a favor de los consumidores que indica el artículo
        noveno de la Ley 20.416, entre ellas el derecho a retracto. Si lo haces, los apartados para
        consumidores se te aplican también, salvo lo que se refiere al papel del SERNAC.
    </p>
    <p>
        Si la propuesta o un contrato firmado entre las partes dice algo distinto, prevalece lo
        firmado, salvo que perjudique los derechos que la ley reconoce a los consumidores, que son
        irrenunciables (art. 4 de la Ley 19.496).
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
        forma de pago, la duración y, si eres consumidor, la información sobre tu derecho a retracto.
        La propuesta es válida durante treinta (30) días corridos desde que te la enviamos.
    </p>
    <p>
        El contrato se celebra cuando aceptas la propuesta por escrito (correo electrónico, firma o
        mensaje que la identifique claramente) y pagas el anticipo del 50 %. Después te enviamos por
        correo electrónico la confirmación escrita del contrato, con estos términos adjuntos o
        enlazados, para que puedas guardarla e imprimirla (art. 12 A de la Ley 19.496). El contrato se
        celebra en español.
    </p>

    <h2 id="precios">5. Precios, impuestos y pagos</h2>
    <p>
        <strong>Moneda:</strong> los precios se expresan y se facturan en dólares estadounidenses
        (USD). La propuesta indica el precio total que pagarás, incluidos los impuestos que
        correspondan.
    </p>
    {{-- Fuente: arts. 30 (precio total con impuestos) y 32 (información en moneda de curso legal, con otra moneda solo de forma adicional) de la Ley 19.496: https://www.bcn.cl/leychile/navegar?idNorma=1160403 (consultada 2026-11-30). Que el precio en pesos sea el tope es criterio prudente (ver pendientes para el abogado). --}}
    <p>
        Si eres consumidor, la propuesta te indica además el precio total en <strong>pesos
        chilenos</strong>, la moneda de curso legal en Chile (art. 32 de la Ley 19.496). Si por el
        tipo de cambio hubiera diferencia, no pagarás más que el precio en pesos que te informamos
        en la propuesta.
    </p>
    <p>
        <strong>Impuestos:</strong> los impuestos aplicables se indican en la propuesta y en la factura, según la normativa vigente.
    </p>
    <p>
        <strong>Pagos:</strong> como facturamos desde México, el pago se hace por transferencia
        bancaria, PayPal o Stripe. En todos los servicios se paga un anticipo del 50 % al aceptar la
        propuesta. Cada factura se paga dentro de los quince (15) días hábiles siguientes a su
        emisión. No cobramos intereses por pago tardío. Las comisiones bancarias y las de la pasarela
        de pago las asume RankPro.
    </p>
    <p>
        La inversión publicitaria en plataformas como Google Ads o Meta es independiente de nuestros
        honorarios y la pagas directamente a la plataforma desde tu cuenta, salvo que se acuerde otra
        cosa por escrito. Si una factura queda sin pagar, podremos suspender el servicio después de
        avisarte por escrito con siete (7) días corridos de anticipación.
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
        automatizaciones) son tuyos para usarlos en tu actividad. Seguimos siendo titulares de
        nuestras metodologías, plantillas, herramientas internas y del código que ya teníamos antes,
        sobre los que te damos una licencia de uso en la medida necesaria para usar el entregable. El
        software de terceros (por ejemplo, n8n o plugins) se rige por sus propias licencias.
    </p>
    {{-- Fuente: arts. 8 (programas por encargo se reputan cedidos salvo estipulación escrita), 20 (contenido de la autorización) y 73 (cesión por instrumento público o privado ante notario e inscripción en 60 días) de la Ley 17.336: https://www.bcn.cl/leychile/navegar?idNorma=28933 (consultada 2026-11-30). La licencia exclusiva mientras no se formalice es criterio prudente (ver pendientes para el abogado). --}}
    <p>
        En cuanto a los derechos de autor (Ley 17.336 de propiedad intelectual): los derechos sobre
        los programas computacionales que desarrollemos por encargo tuyo, como sitios web,
        aplicaciones y automatizaciones, se entienden cedidos a ti, con la única reserva del código
        previo indicada arriba (art. 8). Para ceder los derechos patrimoniales sobre los demás
        entregables, como textos y diseños, la ley exige un instrumento público o privado autorizado
        ante notario, que se inscribe en el Registro de Propiedad Intelectual (art. 73). Si lo pides,
        lo firmaremos; mientras tanto, te autorizamos a usar esos entregables en exclusiva, sin
        límite de tiempo ni de territorio, y su remuneración está incluida en el precio de la
        propuesta.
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
        tratamiento</strong> por cuenta del cliente, conforme a la Ley 19.628 reformada por la Ley
        21.719. Antes de acceder a ellos firmaremos un contrato que fijará qué datos tratamos, para
        qué, durante cuánto tiempo, con qué medidas de seguridad y con qué proveedores. El cliente
        garantiza que tiene una base de licitud para ese tratamiento.
    </p>
    <p>
        Los datos de los clientes y de sus personas de contacto los tratamos como responsables según
        nuestra <a href="{{ $urlPolitica }}">política de privacidad</a>.
    </p>

    <h2 id="duracion">10. Duración, terminación y reembolsos</h2>
    <p>
        Cada encargo dura lo que indique su propuesta: un proyecto cerrado termina con su entrega.
        Los servicios recurrentes, como un servicio mensual, <strong>no tienen permanencia
        mínima</strong>: se mantienen hasta que los canceles avisándonos por escrito con siete (7)
        días corridos de anticipación. Puedes avisarnos por el mismo medio con el que contrataste, y
        la cancelación no tiene penalización: solo pagas lo prestado hasta la fecha en que surte
        efecto.
    </p>
    <p>
        Cualquiera de las partes puede terminar el contrato si la otra incumple sus obligaciones y no
        lo corrige en el plazo indicado en la propuesta, de entre treinta (30) y sesenta (60) días
        corridos según el servicio, desde que recibe el aviso por escrito. Al terminar, entregamos el trabajo pagado y
        los accesos, y el cliente paga lo prestado hasta esa fecha.
    </p>
    <p>
        <strong>Reembolsos:</strong> no devolvemos los montos ya pagados ni el anticipo. Esto se
        entiende siempre sin perjuicio de los derechos irrenunciables que la ley te reconoce si eres
        consumidor, en particular el <a href="#retracto">derecho a retracto de diez (10) días</a>
        (apartado 12) y tus derechos si el servicio no se presta conforme a lo contratado
        (arts. 20 y 41 de la Ley 19.496).
    </p>

    <h2 id="responsabilidad">11. Responsabilidad</h2>
    <p>
        No respondemos por las decisiones de plataformas de terceros (suspensión de cuentas o
        anuncios, cambios de algoritmo) cuando se deban a los productos del cliente o a contenidos que
        él haya aprobado, ni por caídas o pérdidas de datos atribuibles a proveedores que no hayamos
        elegido nosotros.
    </p>
    <p>
        Frente a empresas, nuestra responsabilidad total por el contrato se limita al monto total que
        el cliente nos haya pagado en los doce (12) meses anteriores al hecho que origina la
        reclamación, y no cubre el lucro cesante ni los daños indirectos. Esta limitación no se aplica
        en caso de dolo o culpa grave y <strong>no se aplica a los consumidores</strong>: frente a
        ellos no producen efecto las limitaciones absolutas de responsabilidad que puedan privarles
        de su derecho a ser resarcidos por deficiencias que afecten la utilidad o finalidad esencial
        del servicio (art. 16, letra e, de la Ley 19.496).
    </p>
    {{-- Fuente: art. 16, letra e, de la Ley 19.496: https://www.bcn.cl/leychile/navegar?idNorma=1160403 (consultada 2026-11-30) --}}

    <h2 id="retracto">12. Derecho a retracto (solo consumidores)</h2>
    {{-- Fuentes: art. 3 bis, letra b, de la Ley 19.496 en su texto refundido vigente (DFL 3 de 2019, versión del 11-07-2025, que incorpora la Ley 21.398): https://www.bcn.cl/leychile/navegar?idNorma=1160403; días corridos por el art. 50 del Código Civil: https://www.bcn.cl/leychile/navegar?idNorma=172986 (consultadas 2026-11-30) --}}
    <p>
        Como el contrato se celebra a distancia, si eres consumidor puedes retractarte, sin necesidad
        de justificarlo, dentro de los <strong>diez (10) días corridos</strong> siguientes a la
        celebración del contrato (art. 3 bis, letra b, de la Ley 19.496; como la ley no dice que
        sean hábiles, se cuentan también los feriados, art. 50 del Código Civil). Si no te
        hubiéramos enviado la confirmación escrita del apartado 4, el plazo se extiende a noventa
        (90) días. No excluimos este derecho.
    </p>
    <p>
        Para ejercerlo, avísanos antes de que venza el plazo por el mismo medio con el que
        contrataste o con un correo a
        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>.
        Te devolveremos lo que hayas pagado, sin retener gastos, a la mayor brevedad posible y, en
        cualquier caso, antes de <strong>cuarenta y cinco (45) días</strong> desde que nos comuniques
        el retracto (art. 3 bis).
    </p>
    {{-- Apoyo legal de la excepción: art. 3 bis («antes de la prestación del mismo» y «la devolución sólo comprenderá aquellas sumas abonadas que no correspondan a servicios ya prestados»). Su aplicación a fases y anticipos es criterio prudente (ver pendientes para el abogado). --}}
    <p>
        <strong>Excepción:</strong> en los servicios, la ley dispone que la devolución solo comprende
        lo que hayas pagado por servicios que aún no te hayamos prestado a la fecha del retracto
        (art. 3 bis de la Ley 19.496). Por eso solo empezaremos a trabajar dentro de esos diez días si
        nos lo pides expresamente, y te recordaremos que lo ya prestado no se devuelve. Si te
        retractas después, solo pagarás la parte prestada hasta ese momento, calculada en proporción
        al trabajo realizado según la propuesta, aunque el servicio sea por fases y la fase en curso
        no haya terminado; si el anticipo que pagaste supera esa parte, te devolvemos la diferencia.
    </p>

    <h2 id="reclamos">13. Reclamos</h2>
    <p>
        Puedes enviarnos cualquier consulta o reclamo a
        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>
        o al <a href="tel:+525562230266">+52 55 6223 0266</a>. Los atiende la Administración de
        RankPro y te responderemos por escrito en un plazo máximo de diez (10) días hábiles desde
        que los recibamos. Si eres consumidor, también puedes presentar un reclamo ante el Servicio Nacional del Consumidor
        (SERNAC, <a href="https://www.sernac.cl" target="_blank" rel="noopener">www.sernac.cl</a>).
    </p>

    <h2 id="ley">14. Ley aplicable y tribunales</h2>
    <p>
        Estos términos se rigen por la legislación de los Estados Unidos Mexicanos. Para resolver
        cualquier controversia, las partes se someten a los tribunales competentes del estado de
        Morelos, México.
    </p>
    {{-- Fuentes: arts. 4 y 50 A de la Ley 19.496: https://www.bcn.cl/leychile/navegar?idNorma=1160403; art. noveno n.º 4 de la Ley 20.416: https://www.bcn.cl/leychile/navegar?idNorma=1010668 (consultadas 2026-11-30). Que la ley mexicana no desplace la protección chilena es criterio prudente (ver pendientes para el abogado). --}}
    <p>
        <strong>Si eres consumidor y resides en Chile</strong>, esta elección no te priva de la
        protección de la Ley 19.496 y de las demás normas chilenas que sean irrenunciables, ni de
        acudir al SERNAC. La sumisión a los tribunales de Morelos no se te aplica: puedes presentar
        tu denuncia ante el juzgado de policía local de tu domicilio o del nuestro, a tu elección, y
        la ley prohíbe pactar otra cosa (art. 50 A de la Ley 19.496). Si eres una micro o pequeña
        empresa y optas por las normas de la Ley 19.496, es competente el juzgado de policía local
        del lugar en que se celebró el contrato, se produjo la infracción o se empezó a ejecutar el
        servicio, a tu elección (art. noveno de la Ley 20.416).
    </p>
    <p>
        Podemos actualizar estos términos. Se aplicará la versión vigente cuando aceptaste la
        propuesta, salvo que ambas partes acuerden otra cosa.
    </p>
@endsection
