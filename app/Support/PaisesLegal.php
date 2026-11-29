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
 * del banner de cookies del país.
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
                    'actualizado' => '2026-11-29',
                ],
                'politica-de-privacidad' => [
                    'slug' => 'politica-de-privacidad',
                    'vista' => 'pages.paises.legal.politica-de-privacidad',
                    'nombre' => 'Política de privacidad',
                    'meta_title' => 'Política de privacidad para España | RankPro',
                    'meta_description' => 'Cómo trata RankPro tus datos personales según el RGPD y la LOPDGDD: finalidades, base legal, plazos, transferencias y cómo ejercer tus derechos.',
                    'lead' => 'Qué datos personales tratamos, para qué, con qué base legal, durante cuánto tiempo y cómo puedes ejercer tus derechos conforme al RGPD y la LOPDGDD.',
                    'actualizado' => '2026-11-29',
                ],
                'politica-de-cookies' => [
                    'slug' => 'politica-de-cookies',
                    'vista' => 'pages.paises.legal.politica-de-cookies',
                    'nombre' => 'Política de cookies',
                    'meta_title' => 'Política de cookies para España | RankPro',
                    'meta_description' => 'Qué cookies usa el sitio de RankPro en España, para qué sirven, cuánto duran y cómo aceptarlas, rechazarlas o retirar tu consentimiento.',
                    'lead' => 'Qué cookies y tecnologías similares usa este sitio, quién las instala, cuánto duran y cómo puedes aceptarlas, rechazarlas o cambiar de opinión.',
                    'actualizado' => '2026-11-29',
                ],
                'condiciones-de-contratacion' => [
                    'slug' => 'condiciones-de-contratacion',
                    'vista' => 'pages.paises.legal.condiciones-de-contratacion',
                    'nombre' => 'Condiciones de contratación',
                    'meta_title' => 'Condiciones de contratación en España | RankPro',
                    'meta_description' => 'Condiciones de contratación de RankPro para empresas y consumidores de España: presupuesto, precios en euros, IVA, desistimiento y ley aplicable.',
                    'lead' => 'Reglas con las que prestamos nuestros servicios a empresas, autónomos y particulares de España, incluido el derecho de desistimiento de los consumidores.',
                    'actualizado' => '2026-11-29',
                ],
            ],
        ];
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
