{{--
    Botón de arrepentimiento para Argentina (Resolución 424/2020 de la
    Secretaría de Comercio Interior, que desarrolla el art. 34 de la Ley 24.240
    y los arts. 1110 a 1116 del Código Civil y Comercial).

    La resolución pide que quien vende por internet tenga un enlace visible y de
    fácil acceso para revocar la aceptación, sin registro previo ni otro trámite,
    y que el proveedor informe un código de identificación del pedido dentro de
    las 24 horas por el mismo medio. Esta página es ese destino: explica el
    plazo, qué mandar por correo, el código y la devolución.

    Por qué solo correo y no un formulario: el sitio no tiene todavía un
    formulario de revocación, y el correo cumple lo esencial (sin registro, por
    escrito y con constancia). Si el abogado concluye que hace falta un
    formulario, o que el enlace debe estar en la primera pantalla y no solo en
    el pie, queda como [COMPLETAR].

    Plazo de devolución: no lo fija la resolución ni lo dio el dueño; no se
    inventa, queda como [COMPLETAR].
--}}
@extends('pages.paises.legal._marco')

@php
    $urlTerminos = \App\Support\PaisesLegal::url('es-ar', 'terminos-y-condiciones');
    $urlPrivacidad = \App\Support\PaisesLegal::url('es-ar', 'politica-de-privacidad');
    $correo = 'administracion@rankprosolutions.com.mx';
    $asunto = 'Arrepentimiento - revocación de la contratación';
@endphp

@section('indice')
    <li><a href="#derecho">Tu derecho a arrepentirte</a></li>
    <li><a href="#como">Cómo pedir la revocación</a></li>
    <li><a href="#codigo">Código de tu pedido</a></li>
    <li><a href="#devolucion">Devolución del dinero</a></li>
    <li><a href="#servicios">Servicios ya empezados</a></li>
    <li><a href="#baja">Arrepentimiento y baja</a></li>
    <li><a href="#alcance">A quién se aplica</a></li>
@endsection

@section('texto')
    <h2 id="derecho">1. Tu derecho a arrepentirte</h2>
    <p>
        Si contrataste un servicio de RankPro a distancia (por internet, correo, WhatsApp o
        teléfono) <strong>como consumidor</strong>, podés revocar la aceptación dentro de los
        <strong>diez (10) días corridos</strong> desde que se celebró el contrato, sin explicar por
        qué y sin costo ni responsabilidad alguna (art. 34 de la Ley 24.240 de Defensa del Consumidor
        y arts. 1110 a 1116 del Código Civil y Comercial). Es un derecho irrenunciable.
    </p>
    <p>
        El contrato se celebra el día en que aceptás la propuesta y pagás el anticipo, como explican
        los <a href="{{ $urlTerminos }}">términos y condiciones</a>. [COMPLETAR: verificar con abogado
        el cómputo del plazo, en particular si se prorroga cuando el último día es inhábil.]
    </p>

    <h2 id="como">2. Cómo pedir la revocación</h2>
    <p>
        No necesitás registrarte ni hacer ningún trámite previo. Mandanos un correo a
        <a href="mailto:{{ $correo }}?subject={{ rawurlencode($asunto) }}"><strong>{{ $correo }}</strong></a>
        con el asunto «{{ $asunto }}» y estos datos:
    </p>
    <ul>
        <li>Tu nombre y apellido (o la razón social, si contrató una persona jurídica como consumidora) y tu DNI o CUIT.</li>
        <li>El servicio que contrataste y la fecha en que aceptaste la propuesta.</li>
        <li>Si lo tenés a mano, el número de propuesta o de factura.</li>
        <li>El medio con el que pagaste (transferencia, PayPal o Stripe) y, si fue por transferencia, los datos de la cuenta donde querés recibir la devolución.</li>
        <li>Un teléfono o correo de contacto, si querés que te respondamos por otro medio.</li>
    </ul>
    <p>
        Basta con que lo mandes dentro de los diez días: cuenta la fecha en que nos llega el correo.
        Si nos falta algún dato, igual registramos tu pedido y te lo pedimos después. También podés
        avisarnos por el mismo medio por el que contrataste o llamar al
        <a href="tel:+525562230266">+52 55 6223 0266</a>; en ese caso, te pedimos que lo confirmes por
        correo para que quede constancia escrita.
    </p>
    <p>
        [COMPLETAR: verificar con abogado si la Resolución 424/2020 exige, además del correo, un
        formulario en el sitio para pedir la revocación.]
    </p>

    <h2 id="codigo">3. Código de tu pedido</h2>
    <p>
        Dentro de las <strong>veinticuatro (24) horas</strong> de recibido tu pedido te respondemos
        por el mismo medio con un <strong>código de identificación</strong> de la solicitud de
        arrepentimiento. Guardalo: sirve para hacer el seguimiento y como constancia de que pediste la
        revocación a tiempo.
    </p>

    <h2 id="devolucion">4. Devolución del dinero</h2>
    <p>
        Cuando revocás la aceptación, ninguna de las partes queda obligada por el contrato y te
        devolvemos <strong>todo lo que pagaste</strong>, anticipo incluido, sin descuentos ni
        retenciones (art. 1113 del Código Civil y Comercial). La política de «sin reembolsos» de los
        términos y condiciones no se aplica a este derecho.
    </p>
    <ul>
        <li><strong>Forma:</strong> por el mismo medio con el que pagaste (transferencia bancaria, PayPal o Stripe) y en la misma moneda, dólares estadounidenses (USD). Las comisiones de la devolución las asume RankPro.</li>
        <li><strong>Plazo:</strong> [COMPLETAR: plazo máximo para devolver el dinero, a confirmar por el dueño y el abogado].</li>
    </ul>
    <p>
        Si usaste una tarjeta o una pasarela de pago, el momento en que ves el dinero en tu cuenta
        puede depender también de su emisor.
    </p>

    <h2 id="servicios">5. Servicios ya empezados</h2>
    <p>
        Para no afectar tu derecho, solo empezamos a trabajar dentro de esos diez días si nos lo
        pedís expresamente. [COMPLETAR: verificar con abogado si, cuando el consumidor pidió empezar
        antes y revoca dentro del plazo, puede descontarse la parte del servicio ya prestada; el Código
        Civil y Comercial no excluye expresamente los servicios ya empezados (art. 1116).]
    </p>

    <h2 id="baja">6. Arrepentimiento y baja</h2>
    <p>
        Pasados los diez días ya no podés arrepentirte, pero sí dar de baja un servicio recurrente
        cuando quieras, sin permanencia y por el mismo medio por el que lo contrataste (art. 10 ter de
        la Ley 24.240). Cómo hacerlo está en los <a href="{{ $urlTerminos }}#duracion">términos y
        condiciones</a>.
    </p>

    <h2 id="alcance">7. A quién se aplica</h2>
    <p>
        Este derecho es de los consumidores, es decir, de quienes contratan el servicio como
        destinatarios finales y no para integrarlo en su actividad comercial o profesional (art. 1 de
        la Ley 24.240). Si contrataste como empresa, rige lo pactado en la propuesta y en los
        <a href="{{ $urlTerminos }}">términos y condiciones</a>. Si tenés dudas sobre tu caso,
        escribinos igual y lo vemos.
    </p>
    <p>
        [COMPLETAR: verificar con abogado si la Resolución 424/2020 obliga a un proveedor extranjero
        sin establecimiento en Argentina y si el enlace al botón de arrepentimiento debe estar en la
        primera pantalla del sitio además del pie.]
    </p>
    <p>
        Los datos que nos mandes para revocar los usamos solo para tramitar tu pedido, según la
        <a href="{{ $urlPrivacidad }}">política de privacidad</a>.
    </p>
@endsection
