{{--
    Términos y condiciones para Colombia: empresas y consumidores.

    Dos públicos con reglas distintas, y por eso se separan en el texto:
     - Empresas: contrato entre comerciantes; rige lo pactado.
     - Consumidores (Ley 1480 de 2011, Estatuto del Consumidor): venta a
       distancia con derecho de retracto de 5 días hábiles (art. 47), que no
       aplica a servicios ya empezados con su acuerdo; reversión del pago en
       pagos electrónicos (art. 51, reglamentado por el Decreto 587 de 2016), y
       las normas de la ley son de orden público (art. 4): por eso la ley
       mexicana se elige «sin perjuicio» de ellas.
    El art. 50 de la Ley 1480 obliga a identificar al proveedor en el comercio
    electrónico (nombre, NIT, dirección, teléfono y correo). RankPro no tiene NIT:
    queda como [COMPLETAR] en lugar de inventarlo.

    IVA y retenciones de servicios prestados desde el exterior: los decide el
    contador. De ahí el [COMPLETAR] literal.
--}}
@extends('pages.paises.legal._marco')

@php
    $urlPolitica = \App\Support\PaisesLegal::url('es-co', 'politica-de-privacidad');
    $urlAviso = \App\Support\PaisesLegal::url('es-co', 'aviso-de-privacidad');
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
    <li><a href="#retracto">Derecho de retracto (consumidores)</a></li>
    <li><a href="#reversion">Reversión del pago (consumidores)</a></li>
    <li><a href="#pqr">Peticiones, quejas y reclamos</a></li>
    <li><a href="#ley">Ley aplicable y tribunales</a></li>
@endsection

@section('texto')
    <h2 id="proveedor">1. Identificación del proveedor</h2>
    <p>
        En cumplimiento del artículo 50 de la Ley 1480 de 2011 (Estatuto del Consumidor), le
        informamos quién presta los servicios:
    </p>
    <ul>
        <li><strong>Nombre o razón social:</strong> Dilan Yovani García González («RankPro»).</li>
        {{-- Criterio prudente (para el abogado): el art. 50 lit. a) pide NIT; sin domicilio ni
             establecimiento en Colombia se da el identificador tributario del país de residencia.
             Fuente: https://cancilleria.gov.co/sites/default/files/Normograma/docs/ley_1480_2011.htm (consultada 2026-11-30) --}}
        <li><strong>Identificación tributaria:</strong> RFC GAGD0501272L4, su número de identificación tributaria en México. Como no tiene domicilio ni establecimiento en Colombia, no tiene NIT colombiano.</li>
        <li><strong>Dirección de notificaciones:</strong> calle Pascual Ortiz Rubio 7, colonia Los Presidentes, C.P. 62980, Tlaquiltenango, Morelos, México.</li>
        <li><strong>Correo electrónico:</strong> <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a></li>
        <li><strong>Teléfono:</strong> <a href="tel:+525562230266">+52 55 6223 0266</a></li>
    </ul>
    <p>
        Los mensajes de datos que intercambiemos (correos, mensajes y documentos electrónicos) tienen
        plena validez para celebrar y probar el contrato, conforme a la Ley 527 de 1999 de comercio
        electrónico.
    </p>

    <h2 id="ambito">2. Ámbito y tipos de cliente</h2>
    <p>
        Estos términos regulan los servicios que RankPro presta en remoto, desde México, a clientes
        de Colombia. Distinguimos dos tipos de cliente, porque la ley les da derechos distintos:
    </p>
    <ul>
        <li><strong>Empresas</strong> y profesionales independientes que contratan para su actividad económica.</li>
        <li><strong>Consumidores</strong>, es decir, personas que contratan para satisfacer una necesidad propia, privada, familiar o doméstica, no ligada a su actividad económica (art. 5 de la Ley 1480 de 2011). Los apartados marcados para consumidores solo se aplican a ellos.</li>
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
        entregables y los plazos de cada encargo se describen en su propuesta. Lo que no figure en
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
        Antes de empezar le enviamos por escrito una propuesta con el servicio, el precio total, la
        forma de pago, la duración y, si usted es consumidor, la información sobre su derecho de
        retracto. La propuesta es válida durante treinta (30) días calendario desde que se la
        enviamos.
    </p>
    <p>
        El contrato se celebra cuando usted acepta la propuesta por escrito (correo electrónico,
        firma o mensaje que la identifique claramente) y paga el anticipo del 50 %. Le
        enviaremos una confirmación de la aceptación por correo electrónico, con estos términos
        adjuntos o enlazados, para que pueda conservarla. El contrato se celebra en español.
    </p>

    <h2 id="precios">5. Precios, impuestos y pagos</h2>
    <p>
        <strong>Moneda:</strong> los precios se expresan y se facturan en dólares estadounidenses,
        euros o pesos mexicanos, según se acuerde en la propuesta. La propuesta indicará el precio total que usted pagará, incluidos los impuestos que
        correspondan.
    </p>
    <p>
        <strong>Impuestos:</strong> los impuestos aplicables se indican en la propuesta y en la
        factura, según la normativa vigente.
    </p>
    {{-- Para el contador: IVA y retenciones en Colombia de servicios prestados desde el exterior. --}}
    <p>
        <strong>Pagos internacionales:</strong> como facturamos desde México, el pago se hace por
        transferencia bancaria, PayPal o Stripe. En todos los servicios se paga un anticipo del 50 %
        al aceptar la propuesta. Cada factura se paga dentro de los quince (15) días hábiles
        siguientes a su emisión. No cobramos intereses por pago tardío. Las comisiones bancarias y
        las de la pasarela de pago las asume RankPro.
    </p>
    <p>
        La inversión publicitaria en plataformas como Google Ads o Meta es independiente de nuestros
        honorarios y usted la paga directamente a la plataforma desde su cuenta, salvo que se acuerde
        otra cosa por escrito. Si una factura queda sin pagar, podremos suspender el servicio después
        de avisarle por escrito con siete (7) días calendario de anticipación.
    </p>

    <h2 id="obligaciones">6. Obligaciones de las partes</h2>
    <p><strong>RankPro se compromete a:</strong></p>
    <ul>
        <li>Prestar los servicios de la propuesta con diligencia y en los plazos acordados.</li>
        <li>Informarle del avance y de las incidencias, y responder sus consultas en un plazo razonable.</li>
        <li>Usar sus accesos y datos solo para el encargo y protegerlos adecuadamente.</li>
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
        Una vez pagados, los entregables hechos para usted (textos, diseños, sitios web, aplicaciones,
        automatizaciones) son suyos para usarlos en su actividad. Seguimos siendo titulares de
        nuestras metodologías, plantillas, herramientas internas y del código que ya teníamos antes,
        sobre los que le damos una licencia de uso en la medida necesaria para usar el entregable. El
        software de terceros (por ejemplo, n8n o plugins) se rige por sus propias licencias.
    </p>
    <p>
        En concreto, con su aceptación por escrito de la propuesta y una vez pagados, le transferimos
        los derechos patrimoniales de autor sobre esos entregables para todas las modalidades de
        explotación, en todo el mundo y por todo el plazo de protección legal. La ley colombiana exige
        que la transferencia conste por escrito y, si no se fija su duración ni su territorio, la
        limita a cinco (5) años y al país en que se hace (art. 183 de la Ley 23 de 1982, modificado por
        el art. 181 de la Ley 1955 de 2019): por eso lo dejamos establecido aquí. Los derechos morales
        del autor, como el de ser reconocido como tal, son irrenunciables y no se transfieren (art. 30
        de la Ley 23 de 1982).
    </p>
    {{-- Fuente: https://cancilleria.gov.co/sites/default/files/Normograma/docs/ley_0023_1982.htm (arts. 20, 30 y 183; consultada 2026-11-30) --}}
    <p>
        Solo mencionaremos su nombre o su logotipo como referencia comercial si nos da permiso expreso.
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
        tratamiento</strong>. Antes de acceder a ellos firmaremos un contrato de transmisión de datos
        (arts. 24 y 25 del Decreto 1377 de 2013) que fijará qué datos tratamos, para qué, durante
        cuánto tiempo, con qué medidas de seguridad y con qué proveedores. El cliente garantiza que
        cuenta con la autorización de los titulares para ese tratamiento.
    </p>
    <p>
        Los datos de los clientes y de sus personas de contacto los tratamos como responsables según
        nuestra <a href="{{ $urlPolitica }}">política de tratamiento de datos personales</a> y el
        <a href="{{ $urlAviso }}">aviso de privacidad</a>.
    </p>

    <h2 id="duracion">10. Duración y terminación</h2>
    <p>
        Cada encargo dura lo que indique su propuesta: un proyecto cerrado termina con su entrega.
        Los servicios recurrentes, como un servicio mensual, <strong>no tienen cláusula de
        permanencia</strong>: se mantienen hasta que usted los cancele avisándonos por escrito con
        siete (7) días calendario de anticipación. Puede avisarnos por el mismo medio con el que
        contrató, y la cancelación no tiene penalización: solo paga lo prestado hasta la fecha en que
        surte efecto.
    </p>
    <p>
        Cualquiera de las partes puede terminar el contrato si la otra incumple sus obligaciones y no
        lo corrige en el plazo indicado en la propuesta, de entre treinta (30) y sesenta (60) días
        calendario según el servicio, desde que recibe el aviso por escrito. Al terminar, entregamos el trabajo pagado y
        los accesos, y el cliente paga lo prestado hasta esa fecha.
    </p>
    <p>
        <strong>Reembolsos:</strong> no devolvemos los valores ya pagados ni el anticipo. Esto se
        entiende siempre sin perjuicio de los derechos irrenunciables que la ley le reconoce si usted
        es consumidor, en particular el <a href="#retracto">derecho de retracto de cinco (5) días
        hábiles</a> (apartado 12) y la <a href="#reversion">reversión del pago</a> (apartado 13).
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
        reclamación, y no cubre
        el lucro cesante ni los daños indirectos. Esta limitación no se aplica en caso de dolo o culpa
        grave y <strong>no se aplica a los consumidores</strong>: las cláusulas que limiten la
        responsabilidad del proveedor frente a ellos no producen efecto (art. 43 de la Ley 1480 de
        2011), y su garantía legal de calidad e idoneidad del servicio queda siempre a salvo.
    </p>
    {{-- Fuente: https://cancilleria.gov.co/sites/default/files/Normograma/docs/ley_1480_2011.htm (consultada 2026-11-30):
         art. 43.1, son ineficaces de pleno derecho las cláusulas que «limiten la responsabilidad del
         productor o proveedor de las obligaciones que por ley les corresponden». --}}

    <h2 id="retracto">12. Derecho de retracto (solo consumidores)</h2>
    <p>
        Como el contrato se celebra a distancia, si usted es consumidor tiene derecho a retractarse
        dentro de los <strong>cinco (5) días hábiles</strong> siguientes a la celebración del contrato,
        sin necesidad de justificarlo (art. 47 de la Ley 1480 de 2011).
    </p>
    <p>
        Para ejercerlo, avísenos antes de que venza el plazo por el mismo medio con el que contrató o
        con un correo a
        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>.
        Le devolveremos el dinero pagado, sin descuentos ni retenciones, en un máximo de treinta (30)
        días calendario desde que ejerza el derecho.
    </p>
    <p>
        <strong>Excepción:</strong> no hay derecho de retracto en los contratos de prestación de
        servicios cuya prestación haya comenzado con su acuerdo (art. 47 de la Ley 1480 de 2011), ni en
        los bienes o servicios hechos según sus especificaciones o claramente personalizados. Por eso
        solo empezaremos a trabajar dentro de esos cinco días si usted nos lo pide expresamente, y le
        recordaremos que con ello pierde el derecho de retracto sobre el servicio ya iniciado.
    </p>
    <p>
        <strong>Anticipo y servicios por fases:</strong> el pago del anticipo no impide el retracto. Si
        se retracta dentro del plazo y no hemos empezado a trabajar, le devolvemos todo lo pagado,
        incluido el anticipo. Si el servicio se presta por fases y nos pidió empezar la primera, puede
        retractarse dentro del mismo plazo de las fases que aún no hayamos empezado, y le devolvemos
        lo que haya pagado por ellas.
    </p>
    {{-- Criterio prudente (para el abogado): el art. 47 excluye servicios «cuya prestación haya
         comenzado con el acuerdo del consumidor»; se aplica la excepción solo a lo ya iniciado.
         Fuente: https://cancilleria.gov.co/sites/default/files/Normograma/docs/ley_1480_2011.htm (consultada 2026-11-30) --}}

    <h2 id="reversion">13. Reversión del pago (solo consumidores)</h2>
    <p>
        Si usted pagó con tarjeta de crédito, débito u otro instrumento de pago electrónico, puede
        pedir la reversión del pago cuando haya sido víctima de fraude, la operación no la haya
        solicitado, no haya recibido el servicio o el que recibió no corresponda a lo contratado o sea
        defectuoso (art. 51 de la Ley 1480 de 2011).
    </p>
    <p>
        Para pedirla, debe presentar su queja ante nosotros y avisar al emisor del instrumento de pago
        dentro de los <strong>cinco (5) días hábiles</strong> siguientes a la fecha en que conoció la
        operación fraudulenta o no solicitada, o en que debió recibir el servicio o lo recibió
        defectuoso.
    </p>
    <p>
        Aplicamos la reversión también a nuestros servicios y a los pagos hechos con PayPal o Stripe.
        Si pagó por transferencia bancaria internacional y se da alguno de los supuestos anteriores,
        puede presentarnos la queja en el mismo plazo y, si procede, le devolveremos directamente el
        dinero pagado.
    </p>
    {{-- Criterio prudente (para el abogado): el art. 51 habla de ventas por comercio electrónico
         pagadas con tarjeta u otro instrumento de pago electrónico; se extiende a servicios y, como
         compromiso propio, a la transferencia bancaria.
         Fuente: https://cancilleria.gov.co/sites/default/files/Normograma/docs/ley_1480_2011.htm (consultada 2026-11-30) --}}

    <h2 id="pqr">14. Peticiones, quejas y reclamos</h2>
    <p>
        Puede enviarnos cualquier petición, queja o reclamo a
        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>
        o al <a href="tel:+525562230266">+52 55 6223 0266</a>. Las atiende la Administración de
        RankPro y le responderemos por escrito en un máximo de <strong>quince (15) días
        hábiles</strong> desde que la recibamos (art. 58, num. 5, de la Ley 1480 de 2011). Las
        consultas y reclamos sobre sus datos personales siguen los plazos de la
        <a href="{{ $urlPolitica }}">política de tratamiento de datos personales</a>. Si es
        consumidor, también puede acudir a la
        Superintendencia de Industria y Comercio (<a href="https://www.sic.gov.co" target="_blank" rel="noopener">www.sic.gov.co</a>).
    </p>
    {{-- Fuente: https://cancilleria.gov.co/sites/default/files/Normograma/docs/ley_1480_2011.htm (consultada 2026-11-30):
         art. 58.5, el proveedor «deberá dar respuesta dentro de los quince (15) días hábiles siguientes
         a la recepción de la reclamación»; solo el literal e) de ese numeral fue derogado (Ley 1564 de 2012). --}}

    <h2 id="ley">15. Ley aplicable y tribunales</h2>
    <p>
        Estos términos se rigen por la legislación de los Estados Unidos Mexicanos. Para resolver
        cualquier controversia, las partes se someten a los tribunales competentes del estado de Morelos, México.
    </p>
    <p>
        <strong>Si usted es consumidor y reside en Colombia</strong>, esta elección no le priva de la
        protección de las normas del Estatuto del Consumidor y demás normas colombianas que sean
        irrenunciables (art. 4 de la Ley 1480 de 2011), ni de acudir a las autoridades colombianas de
        protección al consumidor. En ese caso, puede presentar su reclamo o su demanda en Colombia,
        ante la Superintendencia de Industria y Comercio o ante los jueces colombianos competentes, y
        no tendrá que litigar en México.
    </p>
    {{-- Criterio prudente (para el abogado): frente a consumidores residentes en Colombia se
         reconoce la ley colombiana de consumo y el fuero colombiano; la elección de ley y tribunales
         de México solo rige con empresas. --}}
    <p>
        Podemos actualizar estos términos. Se aplicará la versión vigente cuando usted aceptó la
        propuesta, salvo que ambas partes acuerden otra cosa.
    </p>
@endsection
