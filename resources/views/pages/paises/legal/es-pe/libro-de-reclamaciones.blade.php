{{--
    Libro de reclamaciones para Perú (art. 150 de la Ley 29571, Código de
    Protección y Defensa del Consumidor, y su Reglamento del Libro de
    Reclamaciones, Decreto Supremo 011-2011-PCM y sus modificaciones).

    Por qué es una página y no (todavía) un formulario: el art. 150 del Código
    (Ley 32495, 2025) exige libro a «toda plataforma digital de comercio
    electrónico», y el Reglamento (DS 006-2014-PCM, art. 4-B) pide al
    «proveedor virtual» (definido como proveedor CON RUC, art. 3.6) el libro
    virtual en la página de inicio, con copia automática por correo y fecha y
    hora. RankPro no tiene RUC ni vende en línea, pero se aplica el criterio
    prudente: se asumen esas reglas y, mientras no exista el formulario web,
    el canal es el correo, que es el mínimo que el art. 24.5 del Código (DL
    1729, 2026) exige a los proveedores no domiciliados. El formulario queda
    como acción para quien integra (ver pendientes-es-pe.md).

    Plazo: 15 días hábiles improrrogables (art. 24.1 del Código, Ley 31435;
    arts. 6 y 6-B del Reglamento, DS 101-2022-PCM), para reclamos y quejas.
--}}
@extends('pages.paises.legal._marco')

@php
    $urlTerminos = \App\Support\PaisesLegal::url('es-pe', 'terminos-y-condiciones');
    $urlPrivacidad = \App\Support\PaisesLegal::url('es-pe', 'politica-de-privacidad');
@endphp

@section('indice')
    <li><a href="#que-es">Qué es el libro de reclamaciones</a></li>
    <li><a href="#reclamo-queja">Reclamo o queja: cuál presentar</a></li>
    <li><a href="#como">Cómo presentarlo</a></li>
    <li><a href="#datos">Datos que debes incluir</a></li>
    <li><a href="#plazo">Constancia y plazo de respuesta</a></li>
    <li><a href="#indecopi">Indecopi</a></li>
    <li><a href="#proveedor">Datos del proveedor</a></li>
@endsection

@section('texto')
    <h2 id="que-es">1. Qué es el libro de reclamaciones</h2>
    <p>
        El libro de reclamaciones es el medio que el Código de Protección y Defensa del Consumidor
        (Ley 29571, art. 150) pone a tu disposición para que dejes constancia de tu disconformidad con
        un proveedor y recibas una respuesta en un plazo determinado. Puedes usarlo si contrataste o
        pensabas contratar nuestros servicios desde Perú.
    </p>
    <p>
        El Código exige libro de reclamaciones, físico o virtual, a los establecimientos comerciales y a
        toda plataforma digital de comercio electrónico (art. 150), y su Reglamento regula el libro
        virtual de quienes venden por internet. RankPro no tiene establecimiento ni RUC en Perú, pero
        aplica estas reglas como si estuviera obligado: cada reclamo o queja recibe un número
        correlativo, te enviamos una copia con la fecha y la hora en que lo presentaste, lo respondemos
        dentro del plazo legal y lo conservamos al menos dos (2) años. Además, como proveedor no
        domiciliado en Perú, mantenemos operativo el correo del apartado 3 para que puedas hacernos
        preguntas, reclamos y sugerencias (art. 24.5 del Código).
    </p>
    {{-- Fuente: https://diariooficial.elperuano.pe/Normas/obtenerDocumento?idNorma=17 (Código, arts. 24.5 y 150, texto actualizado al 12/02/2026) y https://busquedas.elperuano.pe/api/visor_html/1041477-1 (DS 006-2014-PCM: arts. 3.6, 4-B, 5 y 12 del Reglamento del Libro de Reclamaciones) (consultada 2026-11-30) --}}

    <h2 id="reclamo-queja">2. Reclamo o queja: cuál presentar</h2>
    <ul>
        <li><strong>Reclamo:</strong> cuando no estás conforme con el servicio que contrataste o que te ofrecimos. Por ejemplo, si no se entregó lo acordado en la propuesta, si se entregó tarde o si lo que recibiste no corresponde a lo ofrecido.</li>
        <li><strong>Queja:</strong> cuando tu disconformidad no tiene que ver con el servicio en sí, sino con la atención que recibiste. Por ejemplo, si no respondimos tus mensajes o el trato no fue el adecuado.</li>
    </ul>
    <p>
        Si no sabes cuál elegir, no te preocupes: indícalo como mejor te parezca y lo atenderemos igual.
    </p>

    <h2 id="como">3. Cómo presentarlo</h2>
    <p>
        Escríbenos a <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>
        con el asunto «Libro de reclamaciones: reclamo» o «Libro de reclamaciones: queja». Lo atiende
        la Administración de RankPro. Si prefieres, puedes llamarnos al
        <a href="tel:+525562230266">+52 55 6223 0266</a> y te ayudaremos a dejarlo por escrito, pero
        el correo te sirve como constancia de la fecha en que lo presentaste.
    </p>

    <h2 id="datos">4. Datos que debes incluir</h2>
    <p>Para que podamos registrarlo y responderte, incluye los mismos datos que pide la hoja de reclamación:</p>
    <ul>
        <li><strong>Tu nombre completo.</strong></li>
        <li><strong>Tu documento de identidad:</strong> tipo y número (DNI, carné de extranjería o pasaporte).</li>
        <li><strong>Tu domicilio.</strong></li>
        <li><strong>Tu correo electrónico</strong> y, si quieres, un teléfono.</li>
        <li><strong>Si eres menor de edad</strong>, el nombre y el documento de tu padre, madre o representante.</li>
        <li><strong>El servicio</strong> al que se refiere (por ejemplo, la propuesta o el proyecto contratado).</li>
        <li><strong>El monto reclamado</strong>, si lo hay.</li>
        <li><strong>Si es un reclamo o una queja.</strong></li>
        <li><strong>El detalle:</strong> qué pasó, cuándo y, si los tienes, los documentos que lo respalden.</li>
        <li><strong>Tu pedido:</strong> qué solución esperas de nosotros.</li>
    </ul>
    <p>
        Usaremos estos datos solo para atender tu reclamo o queja y conservar su registro, como se
        explica en la <a href="{{ $urlPrivacidad }}">política de privacidad</a>.
    </p>

    <h2 id="plazo">5. Constancia y plazo de respuesta</h2>
    <p>
        Cuando recibamos tu reclamo o queja te enviaremos por correo una copia con la fecha y la hora
        de recepción y un número de registro con el formato <code>LR-AAAA-NNN</code>: el año y un número
        correlativo que empieza en 001 cada año (por ejemplo, <code>LR-2026-001</code>).
    </p>
    <p>
        Te responderemos por escrito, al correo que nos indiques, en un plazo máximo de
        <strong>quince (15) días hábiles</strong> improrrogables contados desde el día en que lo
        recibamos, tanto si es un reclamo como si es una queja (art. 24.1 del Código, modificado por la
        Ley 31435, y arts. 6 y 6-B del Reglamento del Libro de Reclamaciones). No condicionamos la
        atención de tu reclamo a que pagues antes el servicio ni ninguna otra cantidad (art. 24.3 del
        Código).
    </p>
    {{-- Fuente: https://leyes.congreso.gob.pe/Documentos/2021_2026/ADLP/Texto_Consolidado/31435-TXM.pdf (Ley 31435, art. 24.1) y https://busquedas.elperuano.pe/api/visor_html/2095978-1 (DS 101-2022-PCM, arts. 6 y 6-B) (consultada 2026-11-30) --}}

    <h2 id="indecopi">6. Indecopi</h2>
    <p>
        Presentar un reclamo o una queja en este libro no es requisito previo ni te impide acudir a
        otras vías de solución de controversias ni presentar una denuncia ante el Instituto Nacional
        de Defensa de la Competencia y de la Protección de la Propiedad Intelectual (Indecopi,
        <a href="https://www.indecopi.gob.pe" target="_blank" rel="noopener">www.indecopi.gob.pe</a>).
    </p>

    <h2 id="proveedor">7. Datos del proveedor</h2>
    <ul>
        <li><strong>Proveedor:</strong> Dilan Yovani García González, persona física con actividad empresarial en México, nombre comercial «RankPro».</li>
        <li><strong>Identificación tributaria:</strong> RFC GAGD0501272L4 (México). No tiene RUC en Perú.</li>
        <li><strong>Domicilio:</strong> calle Pascual Ortiz Rubio 7, colonia Los Presidentes, C.P. 62980, Tlaquiltenango, Morelos, México.</li>
        <li><strong>Correo electrónico:</strong> <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a></li>
        <li><strong>Teléfono:</strong> <a href="tel:+525562230266">+52 55 6223 0266</a></li>
    </ul>
    <p>
        Las condiciones con las que prestamos los servicios están en los
        <a href="{{ $urlTerminos }}">términos y condiciones</a>.
    </p>
@endsection
