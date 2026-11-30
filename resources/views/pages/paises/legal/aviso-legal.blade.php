{{--
    Aviso legal para España (art. 10 de la LSSI, Ley 34/2002).

    La LSSI se aplica también a prestadores de fuera de la UE que dirigen sus
    servicios específicamente a España (art. 4), que es el caso de /es-es: por eso
    existe esta página aunque el titular esté en México. Marco y estilos en _marco.
--}}
@extends('pages.paises.legal._marco')

@php
    $urlPrivacidad = \App\Support\PaisesLegal::url('es-es', 'politica-de-privacidad');
    $urlCookies = \App\Support\PaisesLegal::url('es-es', 'politica-de-cookies');
    $urlCondiciones = \App\Support\PaisesLegal::url('es-es', 'condiciones-de-contratacion');
@endphp

@section('indice')
    <li><a href="#titular">Titular del sitio web</a></li>
    <li><a href="#objeto">Objeto del sitio</a></li>
    <li><a href="#uso">Condiciones de uso</a></li>
    <li><a href="#propiedad">Propiedad intelectual e industrial</a></li>
    <li><a href="#responsabilidad">Responsabilidad</a></li>
    <li><a href="#enlaces">Enlaces a otros sitios</a></li>
    <li><a href="#ley">Ley aplicable y jurisdicción</a></li>
@endsection

@section('texto')
    <h2 id="titular">1. Titular del sitio web</h2>
    <p>
        En cumplimiento del artículo 10 de la Ley 34/2002, de 11 de julio, de servicios de la
        sociedad de la información y de comercio electrónico (LSSI), te informamos de que este
        sitio web (rankprosolutions.com.mx), incluida su versión para España, es titularidad de:
    </p>
    <ul>
        <li><strong>Titular:</strong> Dilan Yovani García González. Nombre comercial: RankPro.</li>
        <li><strong>Domicilio:</strong> calle Pascual Ortiz Rubio 7, colonia Los Presidentes, C.P. 62980, Tlaquiltenango, Morelos, México. RankPro no tiene establecimiento en España.</li>
        <li><strong>Identificación fiscal:</strong> RFC (Registro Federal de Contribuyentes de México) GAGD0501272L4.</li>
        <li><strong>Correo electrónico:</strong> <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a></li>
        <li><strong>Teléfono y WhatsApp:</strong> <a href="tel:+525562230266">+52 55 6223 0266</a> (México; las llamadas desde España son internacionales).</li>
    </ul>
    {{-- Fuente: art. 10.1.c, d y g de la LSSI, https://www.boe.es/buscar/act.php?id=BOE-A-2002-13758 (consultada 2026-11-30).
         Que el marketing digital no exija autorización ni sea profesión regulada es criterio
         nuestro (no hay norma que lo regule), pendiente de confirmar por abogado. --}}
    <p>
        La actividad de RankPro (servicios de marketing digital) no es una profesión regulada ni
        requiere autorización administrativa previa, y RankPro no está adherida a ningún código de
        conducta, por lo que no hay datos que indicar sobre esos puntos (artículo 10.1, letras c, d
        y g, de la LSSI).
    </p>

    <h2 id="objeto">2. Objeto del sitio</h2>
    <p>
        Este sitio presenta los servicios de marketing digital de RankPro (posicionamiento SEO,
        campañas en Google Ads, gestión de redes sociales, diseño web, desarrollo de aplicaciones,
        automatización de procesos y analítica web) y permite contactar con nosotros por correo
        electrónico o WhatsApp. El sitio no permite comprar en línea: cualquier contratación se
        formaliza después, mediante presupuesto aceptado, según nuestras
        <a href="{{ $urlCondiciones }}">condiciones de contratación</a>.
    </p>

    <h2 id="uso">3. Condiciones de uso</h2>
    <p>
        Acceder al sitio es gratuito y no exige registrarse. Al navegar por él te comprometes a usarlo
        conforme a la ley, a la buena fe y a este aviso legal, y a no realizar acciones que puedan
        dañar el sitio, impedir su uso normal o acceder sin permiso a sus sistemas, como introducir
        programas maliciosos, extraer contenidos de forma masiva o intentar acceder a zonas
        restringidas como el panel de administración.
    </p>
    <p>
        Los datos personales que nos facilites se tratan según la
        <a href="{{ $urlPrivacidad }}">política de privacidad</a>, y las cookies, según la
        <a href="{{ $urlCookies }}">política de cookies</a>.
    </p>

    <h2 id="propiedad">4. Propiedad intelectual e industrial</h2>
    <p>
        Los textos, el diseño, el código, los logotipos, la marca RankPro y el resto de contenidos del
        sitio pertenecen a su titular o se usan con licencia de sus legítimos propietarios. Puedes
        consultarlos y compartir enlaces a ellos, pero no reproducirlos, distribuirlos, transformarlos
        ni comunicarlos públicamente con fines comerciales sin nuestra autorización por escrito.
    </p>
    <p>
        Las marcas de terceros que se mencionan (por ejemplo, Google, Meta, WhatsApp o n8n) pertenecen
        a sus titulares y se citan solo para describir los servicios; su mención no implica relación,
        patrocinio ni respaldo por su parte.
    </p>

    <h2 id="responsabilidad">5. Responsabilidad</h2>
    <p>
        Procuramos que la información del sitio sea correcta y esté actualizada, pero tiene carácter
        general y no constituye una oferta vinculante: el alcance, el precio y las condiciones de cada
        servicio se fijan en el presupuesto. No garantizamos que el sitio funcione sin interrupciones
        ni errores, aunque trabajamos para corregirlos cuanto antes.
    </p>
    <p>
        RankPro no responde de los daños derivados de un uso del sitio contrario a este aviso legal ni
        de interrupciones causadas por fallos técnicos ajenos, ataques informáticos o causas de fuerza
        mayor. Esta limitación no se aplica cuando la ley lo impida, en particular en caso de dolo o
        culpa grave, ni limita los derechos que la normativa de consumo reconoce a los consumidores.
    </p>

    <h2 id="enlaces">6. Enlaces a otros sitios</h2>
    <p>
        El sitio incluye enlaces a servicios de terceros, como WhatsApp o redes sociales. No
        controlamos esos sitios ni respondemos de sus contenidos o de sus políticas de privacidad. Si
        tenemos conocimiento efectivo de que un sitio enlazado es ilícito, retiraremos el enlace con
        diligencia, como prevé el artículo 17 de la LSSI.
    </p>

    <h2 id="ley">7. Ley aplicable y jurisdicción</h2>
    <p>
        Este aviso legal se rige por la legislación de los Estados Unidos Mexicanos y, para cualquier
        controversia, las partes se someten a los tribunales competentes del estado de Morelos, México.
    </p>
    <p>
        Si eres consumidor y resides en España, esta elección no te priva de la protección que te
        conceden las normas imperativas españolas (artículo 6 del Reglamento (CE) n.º 593/2008, Roma I),
        y puedes acudir a los tribunales de tu domicilio (artículo 18 del Reglamento (UE)
        n.º 1215/2012). Para cualquier duda sobre este aviso, escríbenos a
        <a href="mailto:administracion@rankprosolutions.com.mx">administracion@rankprosolutions.com.mx</a>.
    </p>
@endsection
