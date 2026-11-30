{{--
    Botón de arrepentimiento para Argentina (Resolución 424/2020 de la
    Secretaría de Comercio Interior, que desarrolla el art. 34 de la Ley 24.240
    y los arts. 1110 a 1116 del Código Civil y Comercial).

    La resolución pide que quien vende por internet tenga un enlace llamado
    «Botón de arrepentimiento» para revocar la aceptación, sin registro previo
    ni otro trámite, y que el proveedor informe un código de identificación del
    pedido dentro de las 24 horas por el mismo medio (art. 1). El art. 2 exige
    además que ese enlace sea «de acceso fácil y directo desde la página de
    inicio» y ocupe «un lugar destacado, en cuanto a visibilidad y tamaño»: un
    enlace solo en el pie probablemente no basta. Eso no se resuelve en esta
    vista: queda como acción para quien integra (inicio de /es-ar).
    Fuente: https://www.boletinoficial.gob.ar/detalleAviso/primera/235729/20201005 (consultada 2026-11-30)

    Por qué correo y no formulario: la resolución no exige un formulario (pide
    un enlace por el que se pueda solicitar la revocación, sin registro), y el
    correo cumple lo esencial (por escrito, con constancia; art. 1112 CCyC).

    Plazo de devolución: ni la resolución ni el CCyC fijan días (el art. 1113
    pide restitución «recíproca y simultánea»). Se pone el criterio prudente
    de devolver sin demora y como máximo en 10 días corridos; lo confirma el
    dueño con el abogado (ver pendientes-es-ar).

    Servicios ya empezados: el art. 1116 CCyC no los excluye, así que se aplica
    el criterio más protector: se devuelve todo, sin descontar lo ya hecho.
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
        los <a href="{{ $urlTerminos }}">términos y condiciones</a>. Si el último día del plazo es
        inhábil, el plazo se extiende hasta el primer día hábil siguiente (art. 1110 del Código Civil
        y Comercial).
    </p>
    {{-- Fuente: art. 34 Ley 24.240 (10 días corridos desde la celebración o la entrega, lo último) http://servicios.infoleg.gob.ar/infolegInternet/anexos/0-4999/638/texact.htm y art. 1110 CCyC (prórroga al primer día hábil) http://servicios.infoleg.gob.ar/infolegInternet/anexos/235000-239999/235975/norma.htm (consultadas 2026-11-30) --}}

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
        No te vamos a pedir que te registres, que uses un formulario determinado ni que hagas ningún
        otro trámite: cualquier aviso por escrito o por medios electrónicos en el que digas que
        revocás la contratación es suficiente (art. 1112 del Código Civil y Comercial y Resolución
        424/2020 de la Secretaría de Comercio Interior).
    </p>
    {{-- Fuente: Res. 424/2020, arts. 1 y 2 (sin registración previa ni otro trámite; no exige formulario) https://www.boletinoficial.gob.ar/detalleAviso/primera/235729/20201005 ; art. 1112 CCyC http://servicios.infoleg.gob.ar/infolegInternet/anexos/235000-239999/235975/norma.htm (consultadas 2026-11-30) --}}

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
        <li><strong>Plazo:</strong> te devolvemos el dinero sin demora y, como máximo, dentro de los <strong>diez (10) días corridos</strong> desde que recibimos tu pedido de revocación.</li>
    </ul>
    <p>
        Si usaste una tarjeta o una pasarela de pago, el momento en que ves el dinero en tu cuenta
        puede depender también de su emisor.
    </p>

    <h2 id="servicios">5. Servicios ya empezados</h2>
    <p>
        Para no afectar tu derecho, solo empezamos a trabajar dentro de esos diez días si nos lo
        pedís expresamente. Aunque nos hayas pedido empezar antes, si revocás dentro del plazo te
        devolvemos todo lo que pagaste, sin descontar el trabajo ya hecho: la ley no excluye de este
        derecho a los servicios ya empezados (art. 1116 del Código Civil y Comercial) y ejercerlo no
        puede costarte nada (art. 1115).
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
        Aunque RankPro no tiene establecimiento en Argentina, aplicamos este derecho y este
        procedimiento a todos los consumidores que nos contratan desde Argentina.
    </p>
    <p>
        Los datos que nos mandes para revocar los usamos solo para tramitar tu pedido, según la
        <a href="{{ $urlPrivacidad }}">política de privacidad</a>.
    </p>
@endsection
