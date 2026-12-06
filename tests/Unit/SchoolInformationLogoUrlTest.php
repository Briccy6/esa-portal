<?php

namespace Tests\Unit;

use App\Models\SchoolInformation;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SchoolInformationLogoUrlTest extends TestCase
{
    private const PNG_1X1 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/l9sAAAAASUVORK5CYII=';

    public function test_it_returns_a_data_url_for_a_logo_blob(): void
    {
        $image = base64_decode(self::PNG_1X1, true);
        $schoolInformation = new SchoolInformation(['logo' => $image]);

        $this->assertStringStartsWith('data:image/png;base64,', $schoolInformation->logo_url);
    }

    public function test_it_resolves_a_legacy_logo_path_instead_of_encoding_it_as_an_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('school-images/logo.png', base64_decode(self::PNG_1X1, true));

        $schoolInformation = new SchoolInformation(['logo' => 'school-images/logo.png']);

        $this->assertSame(
            Storage::disk('public')->url('school-images/logo.png'),
            $schoolInformation->logo_url
        );
    }
}
