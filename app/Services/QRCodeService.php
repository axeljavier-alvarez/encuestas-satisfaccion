<?php

namespace App\Services;

use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Renderer\GDLibRenderer;
use BaconQrCode\Writer;

class QRCodeService
{
    // Generar QR en formato SVG para mostrarlo en el modal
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

    // Generar QR en formato PNG
    public function generarPng(
        string $contenido,
        int $tamano = 600
    ): string {
        $renderer = new GDLibRenderer($tamano, 4);

        $writer = new Writer($renderer);

        return $writer->writeString($contenido);
    }
}
