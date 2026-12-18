<?php

namespace App\Services;

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class QRCodeService
{
    public function generar(
        string $contenido,
        int $tamano = 300
    ): string {
        $renderer = new ImageRenderer(
            new RendererStyle($tamano, 4),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        return $writer->writeString($contenido);
    }
}
