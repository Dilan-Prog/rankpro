<?php

namespace App\Support\Blog;

use App\Models\Articulo;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;

/**
 * Lectura en caché de los artículos publicados, para el sitio público.
 *
 * El hosting rechaza conexiones a MySQL cuando llegan varias visitas a la vez
 * ("[2002] Operation not permitted"), y casi todas las páginas públicas
 * consultaban `articulos` en cada visita: con 4 peticiones simultáneas, 31 de
 * 177 URLs dieron 500 (2026-12-28). Con esto una página caliente no abre
 * conexión, y si la copia caducó y MySQL no contesta se sirve la anterior.
 *
 * Cada entrada guarda la versión con la que se escribió. Al guardar o borrar un
 * artículo la versión cambia (Articulo::booted) y ninguna copia anterior vuelve
 * a servirse, ni siquiera de respaldo: un artículo retirado no reaparece.
 */
class ArticulosPublicos
{
    /** Diez minutos: es lo que puede tardar en salir un artículo programado. */
    private const VIGENCIA = 600;

    private const CLAVE_VERSION = 'blog.publico.version';

    /** Todo menos el cuerpo, que solo hace falta en la ficha. */
    private const COLUMNAS = [
        'id', 'slug', 'titulo', 'meta_title', 'meta_description', 'resumen', 'palabras',
        'cluster', 'estado', 'fecha_publicacion', 'fecha_actualizacion',
        'imagen_destacada', 'imagen_alt', 'og_image',
    ];

    /**
     * Publicados sin el cuerpo, del más reciente al más antiguo.
     *
     * @return Collection<int, Articulo>
     */
    public static function lista(): Collection
    {
        return self::recordar('blog.publico.lista', fn () => Articulo::publicados()
            ->with('relacionServicios:id,articulo_id,servicio_slug')
            ->get(self::COLUMNAS));
    }

    /** Ficha completa, o null si no existe o no está publicada. */
    public static function encontrar(string $slug): ?Articulo
    {
        // Lo que no está en la lista es un 404 sin tocar la base ni la caché.
        if (! self::lista()->contains('slug', $slug)) {
            return null;
        }

        return self::recordar('blog.publico.articulo.'.$slug, fn () => Articulo::publicados()
            // Solo el nombre del autor: el modelo User lleva el hash de la contraseña
            // y aquí se escribe en disco.
            ->with(['autor:id,name', 'relacionados', 'relacionServicios:id,articulo_id,servicio_slug'])
            ->where('slug', $slug)
            ->first());
    }

    /** Descarta todas las copias. */
    public static function olvidar(): void
    {
        Cache::forever(self::CLAVE_VERSION, uniqid('', true));
    }

    private static function recordar(string $clave, Closure $consulta): mixed
    {
        $version = Cache::get(self::CLAVE_VERSION, 'inicial');
        $copia = Cache::get($clave);

        if (! is_array($copia) || ($copia['version'] ?? null) !== $version) {
            $copia = null;
        }

        if ($copia !== null && $copia['caduca'] > now()->getTimestamp()) {
            return $copia['datos'];
        }

        try {
            // El rechazo dura un instante: con dos reintentos suele entrar.
            $datos = retry(3, $consulta, 150, static fn (\Throwable $e): bool => self::sinConexion($e));
        } catch (QueryException $e) {
            if ($copia !== null && self::sinConexion($e)) {
                return $copia['datos'];
            }

            throw $e;
        }

        if ($datos !== null) {
            Cache::forever($clave, [
                'version' => $version,
                'caduca' => now()->getTimestamp() + self::VIGENCIA,
                'datos' => $datos,
            ]);
        }

        return $datos;
    }

    /** 2002: no se pudo conectar. 1040 y 1203: demasiadas conexiones. */
    private static function sinConexion(\Throwable $e): bool
    {
        return $e instanceof QueryException
            && preg_match('/\[(2002|1040|1203)\]/', $e->getMessage()) === 1;
    }
}
