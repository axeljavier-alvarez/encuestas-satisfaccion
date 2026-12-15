<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Collection;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;

class DesarrolloSocialService
{
    /* obtener dependencias de la api */
    public function dependencias(): Collection
    {
        try {

            $datos = Cache::remember(
                'desarrollo_social_dependencias_v3',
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

                    return $respuesta['data'] ?? [];
                }
            );

            return collect($datos)
                ->map(fn($dependencia) => (object) $dependencia)
                // retornar solo dependencias que tengan programas activos
                ->filter(function ($dependencia) {

                    return $this->programas((int) $dependencia->id)
                        ->isNotEmpty();
                })
                ->sortBy('nombre')
                ->values();
        } catch (ConnectionException | RequestException $e) {

            report($e);

            return collect();
        }
    }

    /* obtener una dependencia por su ID */
    public function dependencia(int $dependenciaId): ?object
    {
        return $this->dependencias()
            ->firstWhere('id', $dependenciaId);
    }

    /* Obtener programas de una dependencia */
    public function programas(int $dependenciaId): Collection
    {
        try {

            $datos = Cache::remember(
                "desarrollo_social_programas_{$dependenciaId}",
                now()->addMinutes(15),
                function () use ($dependenciaId) {

                    $respuesta = Http::acceptJson()
                        ->connectTimeout(5)
                        ->timeout(15)
                        ->get(
                            config('services.desarrollo_social.url')
                                . '/programas',
                            [
                                'dependencia_id' => $dependenciaId,
                            ]
                        )
                        ->throw()
                        ->json();

                    return $respuesta['data'] ?? [];
                }
            );

            return collect($datos)
                ->map(function ($programa) {

                    $programa = (object) $programa;

                    $programa->escuela =
                        $programa->escuela ?? null;

                    return $programa;
                })
                ->filter(function ($programa) {
                    return ($programa->estado ?? 'A') === 'A';
                })
                ->sortBy([
                    ['nombre', 'asc'],
                    ['escuela', 'asc'],
                ])
                ->values();
        } catch (ConnectionException | RequestException $e) {

            report($e);

            return collect();
        }
    }
    // Obtener únicamente programas que tienen cursos.
    public function programasConCursos(int $dependenciaId): Collection
    {
        return $this->programas($dependenciaId)
            ->filter(function ($programa) {

                return $this->recursos((int) $programa->id)
                    ->isNotEmpty();

            })
            ->values();
    }

    /* detalle curso de cada programa */
    public function recursos(int $programaId): Collection
    {
        try {
            $datos = Cache::remember(
                "desarrollo_social_recursos_{$programaId}",
                now()->addMinutes(15),
                function () use ($programaId) {

                    $respuesta = Http::acceptJson()
                        ->connectTimeout(5)
                        ->timeout(15)
                        ->get(
                            config('services.desarrollo_social.url') . '/recursos',
                            [
                                'programa_id' => $programaId,
                            ]
                        )
                        ->throw()
                        ->json();

                    return $respuesta['data']['cursos'] ?? [];
                }
            );

            return collect($datos)
                ->filter(fn($detalle) => isset($detalle['id']))
                ->values();
        } catch (ConnectionException | RequestException $e) {

            report($e);

            return collect();
        }
    }
    /* obtener beneficiarios inscritos en un detalle de curso */
    // public function inscritos(
    //     int $detalleCursoId,
    //     int $anioInscripcion
    // ): Collection {
    //     try {

    //     } catch()
    // }

}
