<?php

namespace App\Support;

/**
 * Páginas legales propias de un país: /es-es/aviso-legal, /es-es/politica-de-privacidad...
 *
 * Van aparte de Paises::paginas() a propósito: aquellas son páginas comerciales
 * con equivalente en México (hreflang, llms.txt, menú). Una legal no tiene
 * equivalente: el aviso legal español (LSSI) y el aviso de privacidad mexicano
 * (LFPDPPP) responden a leyes distintas, así que enlazarlas por hreflang le
 * diría a Google que son la misma página traducida, y no lo son.
 *
 * De aquí salen la ruta (restringida a estos slugs para no chocar con el
 * comodín /{pais}/{slug}), el sitemap, la columna «Legal» del pie y los enlaces
 * del banner de cookies del país (con sus textos: ver banner()).
 *
 * Cada país tiene sus propios slugs (España no tiene «aviso de privacidad» ni
 * Colombia «aviso legal»). La ruta acepta la unión de todos, así que un slug de
 * otro país (/es-es/aviso-de-privacidad) llega a paisLegal() y da 404 en
 * encontrar(), en vez de caer en el comodín de páginas comerciales.
 */
class PaisesLegal
{
    /**
     * país => slug => datos. `actualizado` es la fecha visible y el lastmod del
     * sitemap: subirla a mano cuando cambie el texto, no al tocar estilos.
     *
     * @return array<string, array<string, array<string, string>>>
     */
    public static function todos(): array
    {
        return [
            'es-es' => [
                'aviso-legal' => [
                    'slug' => 'aviso-legal',
                    'vista' => 'pages.paises.legal.aviso-legal',
                    'nombre' => 'Aviso legal',
                    'meta_title' => 'Aviso legal para España | RankPro',
                    'meta_description' => 'Aviso legal del sitio de RankPro para España (LSSI): titular, datos de contacto, condiciones de uso, propiedad intelectual y ley aplicable.',
                    'lead' => 'Datos del titular de este sitio web y condiciones de uso, tal como exige la Ley 34/2002 de servicios de la sociedad de la información (LSSI).',
                    'actualizado' => '2026-11-30',
                ],
                'politica-de-privacidad' => [
                    'slug' => 'politica-de-privacidad',
                    'vista' => 'pages.paises.legal.politica-de-privacidad',
                    'nombre' => 'Política de privacidad',
                    'meta_title' => 'Política de privacidad para España | RankPro',
                    'meta_description' => 'Cómo trata RankPro tus datos personales según el RGPD y la LOPDGDD: finalidades, base legal, plazos, transferencias y cómo ejercer tus derechos.',
                    'lead' => 'Qué datos personales tratamos, para qué, con qué base legal, durante cuánto tiempo y cómo puedes ejercer tus derechos conforme al RGPD y la LOPDGDD.',
                    'actualizado' => '2026-11-30',
                ],
                'politica-de-cookies' => [
                    'slug' => 'politica-de-cookies',
                    'vista' => 'pages.paises.legal.politica-de-cookies',
                    'nombre' => 'Política de cookies',
                    'meta_title' => 'Política de cookies para España | RankPro',
                    'meta_description' => 'Qué cookies usa el sitio de RankPro en España, para qué sirven, cuánto duran y cómo aceptarlas, rechazarlas o retirar tu consentimiento.',
                    'lead' => 'Qué cookies y tecnologías similares usa este sitio, quién las instala, cuánto duran y cómo puedes aceptarlas, rechazarlas o cambiar de opinión.',
                    'actualizado' => '2026-11-30',
                ],
                'condiciones-de-contratacion' => [
                    'slug' => 'condiciones-de-contratacion',
                    'vista' => 'pages.paises.legal.condiciones-de-contratacion',
                    'nombre' => 'Condiciones de contratación',
                    'meta_title' => 'Condiciones de contratación en España | RankPro',
                    'meta_description' => 'Condiciones de contratación de RankPro para empresas y consumidores de España: presupuesto, precios en euros, IVA, desistimiento y ley aplicable.',
                    'lead' => 'Reglas con las que prestamos nuestros servicios a empresas, autónomos y particulares de España, incluido el derecho de desistimiento de los consumidores.',
                    'actualizado' => '2026-11-30',
                ],
            ],
            // Colombia: Ley 1581 de 2012 y Decreto 1377 de 2013 (compilado en el
            // Decreto 1074 de 2015). Allí la «política de tratamiento» y el
            // «aviso de privacidad» son dos documentos distintos que pide el
            // decreto (arts. 13 a 15); por eso hay cuatro y no un aviso legal a la
            // española. La política conserva el slug politica-de-privacidad para
            // que el banner use el mismo slug en todos los países.
            'es-co' => [
                'politica-de-privacidad' => [
                    'slug' => 'politica-de-privacidad',
                    'vista' => 'pages.paises.legal.es-co.politica-de-privacidad',
                    'nombre' => 'Política de tratamiento de datos personales',
                    'meta_title' => 'Política de tratamiento de datos en Colombia | RankPro',
                    'meta_description' => 'Cómo trata RankPro los datos personales en Colombia según la Ley 1581 de 2012: finalidades, derechos del titular, consultas, reclamos y transferencias.',
                    'lead' => 'Cómo recogemos, usamos y protegemos sus datos personales y cómo puede ejercer sus derechos conforme a la Ley 1581 de 2012 y el Decreto 1377 de 2013.',
                    'actualizado' => '2026-11-30',
                ],
                'aviso-de-privacidad' => [
                    'slug' => 'aviso-de-privacidad',
                    'vista' => 'pages.paises.legal.es-co.aviso-de-privacidad',
                    'nombre' => 'Aviso de privacidad',
                    'meta_title' => 'Aviso de privacidad para Colombia | RankPro',
                    'meta_description' => 'Aviso de privacidad de RankPro para Colombia: quién trata sus datos, para qué, qué derechos tiene y dónde consultar la política de tratamiento.',
                    'lead' => 'Resumen de quién trata sus datos personales, para qué y cómo ejercer sus derechos. El detalle completo está en la política de tratamiento de datos personales.',
                    'actualizado' => '2026-11-30',
                ],
                'politica-de-cookies' => [
                    'slug' => 'politica-de-cookies',
                    'vista' => 'pages.paises.legal.es-co.politica-de-cookies',
                    'nombre' => 'Política de cookies',
                    'meta_title' => 'Política de cookies para Colombia | RankPro',
                    'meta_description' => 'Qué cookies usa el sitio de RankPro en Colombia, para qué sirven, cuánto duran y cómo aceptarlas, rechazarlas o cambiar su decisión.',
                    'lead' => 'Qué cookies y tecnologías similares usa este sitio, quién las instala, cuánto duran y cómo puede aceptarlas, rechazarlas o cambiar de opinión.',
                    'actualizado' => '2026-11-30',
                ],
                'terminos-y-condiciones' => [
                    'slug' => 'terminos-y-condiciones',
                    'vista' => 'pages.paises.legal.es-co.terminos-y-condiciones',
                    'nombre' => 'Términos y condiciones',
                    'meta_title' => 'Términos y condiciones en Colombia | RankPro',
                    'meta_description' => 'Términos con los que RankPro presta servicios a empresas y consumidores de Colombia: propuesta, pagos, retracto, reversión del pago y ley aplicable.',
                    'lead' => 'Reglas con las que prestamos nuestros servicios a empresas y particulares de Colombia, incluidos el derecho de retracto y la reversión del pago de los consumidores.',
                    'actualizado' => '2026-11-30',
                ],
            ],
            'es-ec' => [
                'politica-de-privacidad' => [
                    'slug' => 'politica-de-privacidad',
                    'vista' => 'pages.paises.legal.es-ec.politica-de-privacidad',
                    'nombre' => 'Política de protección de datos personales',
                    'meta_title' => 'Política de protección de datos en Ecuador | RankPro',
                    'meta_description' => 'Cómo trata RankPro tus datos personales en Ecuador según la Ley Orgánica de Protección de Datos Personales: finalidades, derechos y cómo ejercerlos.',
                    'lead' => 'Qué datos personales tratamos, para qué y cómo puedes ejercer tus derechos conforme a la Ley Orgánica de Protección de Datos Personales de Ecuador.',
                    'actualizado' => '2026-11-30',
                ],
                'politica-de-cookies' => [
                    'slug' => 'politica-de-cookies',
                    'vista' => 'pages.paises.legal.es-ec.politica-de-cookies',
                    'nombre' => 'Política de cookies',
                    'meta_title' => 'Política de cookies para Ecuador | RankPro',
                    'meta_description' => 'Qué cookies usa el sitio de RankPro en Ecuador, para qué sirven, cuánto duran y cómo aceptarlas, rechazarlas o cambiar tu decisión en cualquier momento.',
                    'lead' => 'Qué cookies y tecnologías similares usa este sitio, quién las instala, cuánto duran y cómo puedes aceptarlas, rechazarlas o cambiar de opinión.',
                    'actualizado' => '2026-11-30',
                ],
                'terminos-y-condiciones' => [
                    'slug' => 'terminos-y-condiciones',
                    'vista' => 'pages.paises.legal.es-ec.terminos-y-condiciones',
                    'nombre' => 'Términos y condiciones',
                    'meta_title' => 'Términos y condiciones en Ecuador | RankPro',
                    'meta_description' => 'Términos con los que RankPro presta servicios a empresas y consumidores de Ecuador: propuesta, pagos, derecho de devolución, responsabilidad y ley aplicable.',
                    'lead' => 'Reglas con las que prestamos nuestros servicios a empresas y particulares de Ecuador, incluidos los derechos de los consumidores.',
                    'actualizado' => '2026-11-30',
                ],
            ],
            'es-ar' => [
                'politica-de-privacidad' => [
                    'slug' => 'politica-de-privacidad',
                    'vista' => 'pages.paises.legal.es-ar.politica-de-privacidad',
                    'nombre' => 'Política de privacidad',
                    'meta_title' => 'Política de privacidad para Argentina | RankPro',
                    'meta_description' => 'Cómo trata RankPro tus datos personales en Argentina según la Ley 25.326: finalidades, derechos de acceso, rectificación y supresión, y cómo ejercerlos.',
                    'lead' => 'Qué datos personales tratamos, para qué y cómo podés ejercer tus derechos conforme a la Ley 25.326 de Protección de los Datos Personales.',
                    'actualizado' => '2026-11-30',
                ],
                'politica-de-cookies' => [
                    'slug' => 'politica-de-cookies',
                    'vista' => 'pages.paises.legal.es-ar.politica-de-cookies',
                    'nombre' => 'Política de cookies',
                    'meta_title' => 'Política de cookies para Argentina | RankPro',
                    'meta_description' => 'Qué cookies usa el sitio de RankPro en Argentina, para qué sirven, cuánto duran y cómo aceptarlas, rechazarlas o cambiar tu decisión en cualquier momento.',
                    'lead' => 'Qué cookies y tecnologías similares usa este sitio, quién las instala, cuánto duran y cómo podés aceptarlas, rechazarlas o cambiar de opinión.',
                    'actualizado' => '2026-11-30',
                ],
                'terminos-y-condiciones' => [
                    'slug' => 'terminos-y-condiciones',
                    'vista' => 'pages.paises.legal.es-ar.terminos-y-condiciones',
                    'nombre' => 'Términos y condiciones',
                    'meta_title' => 'Términos y condiciones en Argentina | RankPro',
                    'meta_description' => 'Términos con los que RankPro presta servicios a empresas y consumidores de Argentina: propuesta, pagos, revocación, responsabilidad y ley aplicable.',
                    'lead' => 'Reglas con las que prestamos nuestros servicios a empresas y particulares de Argentina, incluido el derecho a revocar la aceptación.',
                    'actualizado' => '2026-11-30',
                ],
                'boton-de-arrepentimiento' => [
                    'slug' => 'boton-de-arrepentimiento',
                    'vista' => 'pages.paises.legal.es-ar.boton-de-arrepentimiento',
                    'nombre' => 'Botón de arrepentimiento',
                    'meta_title' => 'Botón de arrepentimiento para Argentina | RankPro',
                    'meta_description' => 'Cómo revocar la contratación de un servicio de RankPro desde Argentina dentro de los 10 días corridos, según la Ley 24.240 y la Resolución 424/2020.',
                    'lead' => 'Si contrataste como consumidor, podés revocar la aceptación dentro de los 10 días corridos. Acá te explicamos cómo hacerlo.',
                    'actualizado' => '2026-11-30',
                ],
            ],
            'es-cl' => [
                'politica-de-privacidad' => [
                    'slug' => 'politica-de-privacidad',
                    'vista' => 'pages.paises.legal.es-cl.politica-de-privacidad',
                    'nombre' => 'Política de privacidad',
                    'meta_title' => 'Política de privacidad para Chile | RankPro',
                    'meta_description' => 'Cómo trata RankPro tus datos personales en Chile según la Ley 19.628 y la Ley 21.719: finalidades, derechos y cómo ejercerlos ante nosotros.',
                    'lead' => 'Qué datos personales tratamos, para qué y cómo puedes ejercer tus derechos conforme a la Ley 19.628 y su reforma, la Ley 21.719.',
                    'actualizado' => '2026-11-30',
                ],
                'politica-de-cookies' => [
                    'slug' => 'politica-de-cookies',
                    'vista' => 'pages.paises.legal.es-cl.politica-de-cookies',
                    'nombre' => 'Política de cookies',
                    'meta_title' => 'Política de cookies para Chile | RankPro',
                    'meta_description' => 'Qué cookies usa el sitio de RankPro en Chile, para qué sirven, cuánto duran y cómo aceptarlas, rechazarlas o cambiar tu decisión en cualquier momento.',
                    'lead' => 'Qué cookies y tecnologías similares usa este sitio, quién las instala, cuánto duran y cómo puedes aceptarlas, rechazarlas o cambiar de opinión.',
                    'actualizado' => '2026-11-30',
                ],
                'terminos-y-condiciones' => [
                    'slug' => 'terminos-y-condiciones',
                    'vista' => 'pages.paises.legal.es-cl.terminos-y-condiciones',
                    'nombre' => 'Términos y condiciones',
                    'meta_title' => 'Términos y condiciones en Chile | RankPro',
                    'meta_description' => 'Términos con los que RankPro presta servicios a empresas y consumidores de Chile: propuesta, pagos, derecho a retracto, responsabilidad y ley aplicable.',
                    'lead' => 'Reglas con las que prestamos nuestros servicios a empresas y particulares de Chile, incluido el derecho a retracto de los consumidores.',
                    'actualizado' => '2026-11-30',
                ],
            ],
            'es-pe' => [
                'politica-de-privacidad' => [
                    'slug' => 'politica-de-privacidad',
                    'vista' => 'pages.paises.legal.es-pe.politica-de-privacidad',
                    'nombre' => 'Política de privacidad',
                    'meta_title' => 'Política de privacidad para Perú | RankPro',
                    'meta_description' => 'Cómo trata RankPro tus datos personales en Perú según la Ley 29733 y su reglamento: finalidades, derechos ARCO y cómo ejercerlos ante nosotros.',
                    'lead' => 'Qué datos personales tratamos, para qué y cómo puedes ejercer tus derechos conforme a la Ley 29733 de Protección de Datos Personales.',
                    'actualizado' => '2026-11-30',
                ],
                'politica-de-cookies' => [
                    'slug' => 'politica-de-cookies',
                    'vista' => 'pages.paises.legal.es-pe.politica-de-cookies',
                    'nombre' => 'Política de cookies',
                    'meta_title' => 'Política de cookies para Perú | RankPro',
                    'meta_description' => 'Qué cookies usa el sitio de RankPro en Perú, para qué sirven, cuánto duran y cómo aceptarlas, rechazarlas o cambiar tu decisión en cualquier momento.',
                    'lead' => 'Qué cookies y tecnologías similares usa este sitio, quién las instala, cuánto duran y cómo puedes aceptarlas, rechazarlas o cambiar de opinión.',
                    'actualizado' => '2026-11-30',
                ],
                'terminos-y-condiciones' => [
                    'slug' => 'terminos-y-condiciones',
                    'vista' => 'pages.paises.legal.es-pe.terminos-y-condiciones',
                    'nombre' => 'Términos y condiciones',
                    'meta_title' => 'Términos y condiciones en Perú | RankPro',
                    'meta_description' => 'Términos con los que RankPro presta servicios a empresas y consumidores de Perú: propuesta, pagos, derechos del consumidor, responsabilidad y ley aplicable.',
                    'lead' => 'Reglas con las que prestamos nuestros servicios a empresas y particulares de Perú, incluidos los derechos del Código de Protección y Defensa del Consumidor.',
                    'actualizado' => '2026-11-30',
                ],
                'libro-de-reclamaciones' => [
                    'slug' => 'libro-de-reclamaciones',
                    'vista' => 'pages.paises.legal.es-pe.libro-de-reclamaciones',
                    'nombre' => 'Libro de reclamaciones',
                    'meta_title' => 'Libro de reclamaciones para Perú | RankPro',
                    'meta_description' => 'Cómo presentar un reclamo o una queja sobre los servicios de RankPro desde Perú, conforme al Código de Protección y Defensa del Consumidor.',
                    'lead' => 'Si quieres presentar un reclamo o una queja sobre nuestros servicios, aquí te explicamos cómo hacerlo y en qué plazo respondemos.',
                    'actualizado' => '2026-11-30',
                ],
            ],
        ];
    }

    /**
     * Textos del banner de cookies de cada país con legales propias.
     *
     * Viven aquí y no en la vista porque cambian con el país: en España el
     * banner tutea y enlaza la «política de privacidad» (RGPD); en Colombia
     * habla de usted, como sus legales, y enlaza la política de tratamiento y
     * el aviso de privacidad, los dos documentos del Decreto 1377. Los botones
     * son siempre «Rechazar» y «Aceptar» con el mismo peso: en España lo exige
     * la AEPD y en Colombia la autorización debe ser libre e informada (Ley 1581,
     * arts. 4 y 9), así que tampoco conviene empujar hacia «Aceptar».
     *
     * `enlaces`: slug de la legal => [artículo, texto del enlace], para poder
     * unirlos en una frase («en la política de cookies, la... y el...»).
     *
     * @return array{titulo: string, texto: string, enlaces: array<string, array{0: string, 1: string}>}
     */
    public static function banner(string $pais): array
    {
        $textos = [
            'es-es' => [
                'titulo' => 'Tu privacidad: cookies',
                'texto' => 'En RankPro usamos cookies propias técnicas y, solo si las aceptas, cookies de Google para analizar el uso del sitio y medir nuestros anuncios. Puedes rechazarlas sin perder ninguna función y cambiar de opinión cuando quieras en «Configurar cookies», al pie de la página.',
                'enlaces' => [
                    'politica-de-cookies' => ['la', 'política de cookies'],
                    'politica-de-privacidad' => ['la', 'política de privacidad'],
                ],
            ],
            'es-co' => [
                'titulo' => 'Su privacidad: cookies',
                'texto' => 'En RankPro usamos cookies técnicas propias y, solo si usted las acepta, cookies de Google para analizar el uso del sitio y medir nuestros anuncios. Puede rechazarlas sin perder ninguna función y cambiar su decisión cuando quiera en «Configurar cookies», al pie de la página.',
                'enlaces' => [
                    'politica-de-cookies' => ['la', 'política de cookies'],
                    'politica-de-privacidad' => ['la', 'política de tratamiento de datos personales'],
                    'aviso-de-privacidad' => ['el', 'aviso de privacidad'],
                ],
            ],
            'es-ec' => [
                'titulo' => 'Tu privacidad: cookies',
                'texto' => 'Usamos cookies técnicas propias y, solo si las aceptas, cookies de Google para analizar el uso del sitio y medir nuestros anuncios. Puedes rechazarlas sin perder ninguna función y cambiar de opinión cuando quieras en «Configurar cookies», al pie de la página.',
                'enlaces' => [
                    'politica-de-cookies' => ['la', 'política de cookies'],
                    'politica-de-privacidad' => ['la', 'política de protección de datos personales'],
                ],
            ],
            'es-ar' => [
                'titulo' => 'Tu privacidad: cookies',
                'texto' => 'Usamos cookies técnicas propias y, solo si las aceptás, cookies de Google para analizar el uso del sitio y medir nuestros anuncios. Podés rechazarlas sin perder ninguna función y cambiar de opinión cuando quieras en «Configurar cookies», al pie de la página.',
                'enlaces' => [
                    'politica-de-cookies' => ['la', 'política de cookies'],
                    'politica-de-privacidad' => ['la', 'política de privacidad'],
                ],
            ],
            'es-cl' => [
                'titulo' => 'Tu privacidad: cookies',
                'texto' => 'Usamos cookies técnicas propias y, solo si las aceptas, cookies de Google para analizar el uso del sitio y medir nuestros anuncios. Puedes rechazarlas sin perder ninguna función y cambiar de opinión cuando quieras en «Configurar cookies», al pie de la página.',
                'enlaces' => [
                    'politica-de-cookies' => ['la', 'política de cookies'],
                    'politica-de-privacidad' => ['la', 'política de privacidad'],
                ],
            ],
            'es-pe' => [
                'titulo' => 'Tu privacidad: cookies',
                'texto' => 'Usamos cookies técnicas propias y, solo si las aceptas, cookies de Google para analizar el uso del sitio y medir nuestros anuncios. Puedes rechazarlas sin perder ninguna función y cambiar de opinión cuando quieras en «Configurar cookies», al pie de la página.',
                'enlaces' => [
                    'politica-de-cookies' => ['la', 'política de cookies'],
                    'politica-de-privacidad' => ['la', 'política de privacidad'],
                ],
            ],
        ];

        return $textos[$pais];
    }

    /** @return array<string, string>|null */
    public static function encontrar(string $pais, string $slug): ?array
    {
        return self::todos()[$pais][$slug] ?? null;
    }

    public static function tiene(string $pais): bool
    {
        return isset(self::todos()[$pais]);
    }

    public static function url(string $pais, string $slug): string
    {
        return url(Paises::ruta($pais, $slug));
    }

    /** Países con legales propias, para restringir la ruta. */
    public static function patronPaises(): string
    {
        return implode('|', array_map('preg_quote', array_keys(self::todos())));
    }

    /**
     * Slugs legales de cualquier país. La ruta se restringe a ellos para que el
     * resto de /{pais}/{slug} siga llegando a PaginasController::pais.
     */
    public static function patronSlugs(): string
    {
        $slugs = [];

        foreach (self::todos() as $paginas) {
            array_push($slugs, ...array_keys($paginas));
        }

        return implode('|', array_map('preg_quote', array_unique($slugs)));
    }

    /** @return list<array{label: string, url: string}> */
    public static function enlaces(string $pais): array
    {
        return array_values(array_map(
            static fn (array $p): array => ['label' => $p['nombre'], 'url' => self::url($pais, $p['slug'])],
            self::todos()[$pais] ?? []
        ));
    }
}
