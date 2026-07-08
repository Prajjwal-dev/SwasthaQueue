<?php

namespace Tests\Unit;

use App\Services\QrCodeService;
use PHPUnit\Framework\TestCase;

class QrCodeServiceTest extends TestCase
{
    public function test_it_generates_a_png_data_uri_for_text(): void
    {
        $service = new QrCodeService();

        $dataUri = $service->generateDataUri('https://example.com', 160);

        $this->assertStringStartsWith('data:image/png;base64,', $dataUri);
        $this->assertNotSame('data:image/png;base64,', $dataUri);
    }
}
