<?php

namespace App\Services;

use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrCodeService
{
    public function generateDataUri(string $text, int $size = 180): string
    {
        $options = new QROptions([
            'version' => 5,
            'outputInterface' => QRGdImagePNG::class,
            'outputBase64' => true,
            'scale' => max(2, intdiv($size, 24)),
            'margin' => 2,
            'quality' => 9,
        ]);

        return (new QRCode($options))->render($text);
    }
}
