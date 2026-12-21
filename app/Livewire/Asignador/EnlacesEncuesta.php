<?php

namespace App\Livewire\Asignador;

use App\Models\Plantilla;
use App\Services\DesarrolloSocialService;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use App\Services\QrCodeService;
use Flux\Flux;
use Livewire\Component;

class EnlacesEncuesta extends Component
{
    #[Locked]
    public int $plantillaId;

    #[Locked]
    public ?int $cursoQrId = null;

    public function mount(int $plantilla): void
    {
        $this->plantillaId = $plantilla;
        $this->obtenerPlantilla();
    }

    private function obtenerPlantilla(): Plantilla
    {
        return Plantilla::query()
            ->whereHas('usuarios', function ($query) {

                $query->where('users.id', auth()->id());
            })
            ->where('estado', 'publicada')
            ->with('cursos.plantilla')
            ->findOrFail($this->plantillaId);
    }

    #[Computed]
    public function plantilla(): Plantilla
    {
        return $this->obtenerPlantilla();
    }

    #[Computed]
    public function cursos(): Collection
    {
        $plantilla = $this->plantilla;

        $cursosApi = $plantilla->programa_id
            ? app(DesarrolloSocialService::class)
            ->recursos((int) $plantilla->programa_id)
            ->keyBy(fn($detalle) => (int) $detalle['id'])
            : collect();

        return $plantilla->cursos->map(function ($curso) use ($cursosApi) {

            return [
                'id' => $curso->id,
                'detalle_curso_id' => $curso->detalle_curso_id,
                'enlace' => $curso->enlace_publico,
                'informacion' => $cursosApi->get(
                    $curso->detalle_curso_id
                ),
            ];
        })->values();
    }

    // obtener el curso
    private function obtenerCursoQr(int $id): array
    {
        $curso = $this->cursos->firstWhere('id', $id);

        abort_unless(
            $curso && filled($curso['enlace']),
            404,
            'El enlace de la encuesta no está disponible.'
        );
        return $curso;
    }

    // abrir el modal
    public function mostrarQr(int $id): void
    {
        $this->obtenerCursoQr($id);

        $this->cursoQrId = $id;

        unset($this->cursoQr, $this->codigoQr);

        Flux::modal('codigo-qr')->show();
    }

    // obtener información del curso seleccionado
    #[Computed]
    public function cursoQr(): ?array
    {
        if ($this->cursoQrId === null) {
            return null;
        }

        return $this->obtenerCursoQr($this->cursoQrId);
    }

    // generar el codigo qr
    #[Computed]
    public function codigoQr(): ?string
    {
        if (!$this->cursoQr) {
            return null;
        }

        return app(QrCodeService::class)->generar(
            $this->cursoQr['enlace'],
            400
        );
    }

    // limpiar la selección
    public function cerrarQr(): void
    {
        $this->cursoQrId = null;

        unset($this->cursoQr, $this->codigoQr);
    }

    // descargar el codigo QR
    public function descargarQr()
    {
        abort_if($this->cursoQrId === null, 404);
        $curso = $this->obtenerCursoQr($this->cursoQrId);
        $png = app(QrCodeService::class)->generarPng(
            $curso['enlace'],
            600
        );

        $nombre = 'QR-' . $this->plantilla->codigo
            . '-Curso-' . $curso['detalle_curso_id']
            . '.png';

        // generar y entregar el archivo directamente
        return response()->streamDownload(
            function () use ($png) {
                echo $png;
            },
            $nombre,
            [
                'Content-Type' => 'image/png',
            ]
        );
    }

    public function render()
    {
        return view('livewire.asignador.enlaces-encuesta');
    }
}
