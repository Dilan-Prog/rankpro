<?php

/**
 * Revisa UNA página de país con las mismas reglas de tests/Feature/PaisesTest.php,
 * sin usar la base de tests.
 *
 * Uso (desde la raíz del proyecto):
 *   php scripts/revisar-pagina-pais.php es-es diseno-web
 *   php scripts/revisar-pagina-pais.php es-es            (el inicio del país)
 *
 * Por qué existe: al redactar varias páginas en paralelo (agentes o personas),
 * `php artisan test` no sirve, porque todas las ejecuciones comparten la base
 * rankpro_testing y se bloquean entre sí. Este script renderiza contra la base
 * local en modo lectura, así que se puede lanzar a la vez desde varios sitios.
 * Al terminar, PaisesTest sigue siendo la prueba que manda.
 */

require getcwd().'/vendor/autoload.php';
$app = require getcwd().'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

use App\Support\Paises;

$pais = $argv[1] ?? null;
$slug = $argv[2] ?? '';

if ($pais === null || ! isset(Paises::todos()[$pais])) {
    fwrite(STDERR, "Uso: php scripts/revisar-pagina-pais.php <pais> [slug]\nPaíses: ".implode(', ', array_keys(Paises::todos()))."\n");
    exit(2);
}

$get = function (string $url) use ($kernel): array {
    $r = $kernel->handle(Illuminate\Http\Request::create($url));

    return [$r->getStatusCode(), $r->getContent()];
};

// Igual que PaisesTest::principal(): solo <main>, sin bloques de marco ni navegación.
$principal = function (string $html): string {
    preg_match('/<main[^>]*>(.*)<\/main>/s', $html, $m);

    return preg_replace(['/<!--comun-->.*?<!--\/comun-->/s', '/<nav.*?<\/nav>/s', '/<svg.*?<\/svg>/s', '/<script.*?<\/script>/s'], ' ', $m[1] ?? '');
};
$texto = fn (string $html): string => html_entity_decode(strip_tags(str_replace('<', ' <', $principal($html))), ENT_QUOTES);
$frases = function (string $html) use ($principal): array {
    $t = html_entity_decode(strip_tags(preg_replace('/<\/(p|h1|h2|h3|li|div|span|button|a)>/', "\n", $principal($html))), ENT_QUOTES);
    $out = [];
    foreach (preg_split('/\n\s*|(?<=[.?!:;])\s+| · /u', $t) as $f) {
        $f = mb_strtolower(trim(preg_replace('/\s+/u', ' ', $f)));
        if (count(explode(' ', $f)) >= 4) {
            $out[$f] = true;
        }
    }

    return array_keys($out);
};

$datosPais = Paises::todos()[$pais];
$pagina = Paises::encontrar($pais, $slug);
if (! $pagina) {
    exit("No existe /$pais/$slug en Paises\n");
}

$ruta = Paises::ruta($pais, $slug);
[$st, $html] = $get($ruta);
$ok = true;
$fallo = function (string $m) use (&$ok): void {
    $ok = false;
    echo "FALLO: $m\n";
};

if ($st !== 200) {
    $fallo("HTTP $st en $ruta");
    exit(1);
}

$t = $texto($html);
preg_match_all('/\S*[\p{L}\p{N}]\S*/u', $t, $p);
$minimo = $slug === '' ? 450 : 750;
echo 'Palabras en <main>: '.count($p[0])." (mínimo $minimo)\n";
if (count($p[0]) < $minimo) {
    $fallo('texto corto');
}
if (preg_match('/[$€]\s?\d|\d\s?€|\d+\s+(semanas|meses|días)|MXN/iu', $t, $mm)) {
    $fallo("precio o plazo: «{$mm[0]}»");
}
if (preg_match($datosPais['prohibido'], $t, $mm)) {
    $fallo("vocabulario que no se usa en {$datosPais['nombre']}: «{$mm[0]}»");
}
if (! str_contains($t, 'México')) {
    $fallo('no dice «México» (dónde está el equipo)');
}
if (str_contains($t, 'PENDIENTE') || str_contains($t, '*')) {
    $fallo('queda texto PENDIENTE o un asterisco sin cerrar');
}

$propias = $frases($html);
$otras = [$pagina['equivale']];
foreach ($datosPais['paginas'] as $s => $_) {
    if ($s !== $slug) {
        $otras[] = Paises::ruta($pais, $s);
    }
}
foreach ($otras as $o) {
    [$so, $ho] = $get($o);
    if ($so !== 200) {
        echo "aviso: $o da $so\n";
        continue;
    }
    $comunes = array_intersect($propias, $frases($ho));
    $r = count($propias) ? count($comunes) / count($propias) : 0;
    if ($r >= 0.10) {
        $fallo(sprintf('%.0f%% de frases iguales con %s: %s', $r * 100, $o, implode(' | ', $comunes)));
    }
}

echo $ok ? "OK: $ruta cumple las reglas de PaisesTest revisadas aquí.\n" : "Hay fallos.\n";
exit($ok ? 0 : 1);
