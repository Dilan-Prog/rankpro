{{--
    Aviso de privacidad para Colombia (arts. 14 y 15 del Decreto 1377 de 2013,
    arts. 2.2.2.25.3.2 y 2.2.2.25.3.3 del Decreto Único 1074 de 2015).

    Es la versión corta que se muestra al recoger datos: el art. 15 solo pide
    responsable y contacto, tratamiento y finalidad, derechos y cómo consultar
    la política. Todo lo demás remite a la política de tratamiento para no tener
    dos textos que se contradigan con el tiempo.
--}}
@extends('pages.paises.legal._marco')

@php
    $urlPolitica = \App\Support\PaisesLegal::url('es-co', 'politica-de-privacidad');
    $urlCookies = \App\Support\PaisesLegal::url('es-co', 'politica-de-cookies');
@endphp

@section('indice')
    <li><a href="#responsable">Responsable del tratamiento</a></li>
    <li><a href="#finalidades">Tratamiento y finalidades</a></li>
    <li><a href="#derechos">Sus derechos</a></li>
    <li><a href="#politica">Dónde consultar la política</a></li>
@endsection

@section('texto')
    <h2 id="responsable">1. Responsable del tratamiento</h2>
    <p>
        Dilan Yovani García González («RankPro»),
        con domicilio en calle Pascual Ortiz Rubio 7, colonia Los Presidentes, C.P. 62980, Tlaquiltenango, Morelos, México, correo
        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>
        y teléfono <a href="tel:+525562230266">+52 55 6223 0266</a>, es responsable del tratamiento
        de los datos personales que usted nos da en este sitio, por WhatsApp, por correo o por
        teléfono.
    </p>

    <h2 id="finalidades">2. Tratamiento y finalidades</h2>
    <p>
        Recogeremos, almacenaremos y usaremos sus datos de contacto (nombre, correo, número de
        celular, empresa y lo que nos cuente) para:
    </p>
    <ul>
        <li>responder su consulta y prepararle una propuesta;</li>
        <li>prestar los servicios que contrate, facturarlos y cumplir nuestras obligaciones legales;</li>
        <li>enviarle información sobre nuestros servicios, solo si nos autoriza;</li>
        <li>medir el uso del sitio y de nuestras campañas, solo si acepta las cookies (ver la <a href="{{ $urlCookies }}">política de cookies</a>).</li>
    </ul>
    <p>
        Nuestro equipo está en México, por lo que sus datos se tratarán allí y en los servidores de
        nuestros proveedores, como se explica en la política. No pedimos datos sensibles: si alguna
        vez lo hiciéramos, responder sería facultativo. No tratamos datos de menores de edad.
    </p>

    <h2 id="derechos">3. Sus derechos</h2>
    <p>
        Usted puede conocer, actualizar y rectificar sus datos; solicitar prueba de la autorización;
        ser informado del uso que les damos; revocar la autorización o pedir su supresión; acceder a
        ellos gratuitamente y presentar quejas ante la Superintendencia de Industria y Comercio
        después de consultarnos (art. 8 de la Ley 1581 de 2012). Para ejercerlos, escriba a
        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>
        con el asunto «Protección de datos»; sus solicitudes las atiende la Administración de
        RankPro. Atendemos las consultas en diez (10) días hábiles y los
        reclamos en quince (15) días hábiles.
    </p>

    <h2 id="politica">4. Dónde consultar la política</h2>
    <p>
        La <a href="{{ $urlPolitica }}">política de tratamiento de datos personales</a> está siempre
        disponible en este sitio. Allí encontrará el detalle de las finalidades, los encargados, las
        transferencias internacionales y el procedimiento para consultas y reclamos. Si cambia de
        forma sustancial, se lo informaremos por este mismo medio.
    </p>
    <p>
        Al escribirnos después de leer este aviso, usted nos autoriza a tratar sus datos para las
        finalidades de responder su consulta y prepararle una propuesta. Para las demás finalidades,
        como enviarle información sobre nuestros servicios, le pediremos una autorización expresa
        aparte. Su silencio nunca se entenderá como autorización.
    </p>
    {{-- Fuente: https://cancilleria.gov.co/sites/default/files/Normograma/docs/decreto_1377_2013.htm (art. 7, conductas inequívocas; consultada 2026-11-30)
         Criterio prudente (para el abogado): la conducta inequívoca se limita a la finalidad que el
         titular busca al escribir. Mismo criterio que el apartado 5 de la política. --}}
@endsection
