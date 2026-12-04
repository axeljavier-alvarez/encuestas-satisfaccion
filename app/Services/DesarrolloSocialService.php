<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Collection;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

class DesarrolloSocialService
{
    /**
     * Obtener las dependencias desde la API.
     */
    public function dependencias(): Collection
    {
        try {

            $datos = Cache::remember(
                'desarrollo_social_dependencias_v2',
                now()->addMinutes(15),
                function () {

                    $respuesta = Http::acceptJson()
                        ->connectTimeout(5)
                        ->timeout(15)
                        ->get(
                            config('services.desarrollo_social.url')
                            . '/dependencias'
                        )
                        ->throw()
                        ->json();

                    return $respuesta['data'] ?? $respuesta;
                }
            );

            // Convertir los arreglos a objetos después
            // de recuperar los datos de la caché.
            return collect(
                json_decode(json_encode($datos))
            );

        } catch (ConnectionException | RequestException $e) {

            report($e);

            return collect();
        }
    }

    /**
     * Obtener una dependencia por su ID.
     */
    public function dependencia(int $dependenciaId): ?object
    {
        return $this->dependencias()
            ->firstWhere('id', $dependenciaId);
    }

    /**
     * Obtener los programas activos de una dependencia.
     */
    public function programas(int $dependenciaId): Collection
    {
        $dependencia = $this->dependencia($dependenciaId);

        return collect($dependencia?->programas ?? [])
            ->where('estado', 'A')
            ->sortBy('nombre')
            ->values();
    }
}