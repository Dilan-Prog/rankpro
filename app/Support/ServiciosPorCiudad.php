<?php

namespace App\Support;

/**
 * Enlaces entre las landings de distintos servicios en una misma ciudad.
 *
 * Cada familia de landings solo se enlazaba desde su página padre, así que las
 * ciudades con una sola landing (automatización en Puebla, apps en Querétaro)
 * recibían un único enlace interno.
 */
class ServiciosPorCiudad
{
    /**
     * Landings publicadas para la ciudad, sin las del servicio indicado.
     *
     * @return list<array{label: string, url: string}>
     */
    public static function enlaces(string $ciudad, string $servicioActual): array
    {
        $familias = [
            LandingsWeb::SERVICIO => [LandingsWeb::encontrar($ciudad), 'servicios.web'],
            LandingsAutomatizacion::SERVICIO => [LandingsAutomatizacion::encontrar($ciudad), 'servicios.automatizacion'],
            LandingsApps::SERVICIO => [LandingsApps::encontrar($ciudad), 'servicios.apps'],
            LandingsSocial::SERVICIO => [LandingsSocial::encontrar($ciudad), 'servicios.social'],
        ];

        $enlaces = [];

        foreach ($familias as $servicio => [$landing, $ruta]) {
            if ($landing !== null && $servicio !== $servicioActual) {
                $enlaces[] = ['label' => $landing['enlace'], 'url' => route($ruta, $landing['slug'])];
            }
        }

        return $enlaces;
    }
}
