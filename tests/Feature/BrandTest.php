<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandTest extends TestCase
{
    use RefreshDatabase;

    public function test_site_uses_the_logo_and_admin_can_change_it_and_the_favicon(): void
    {
        $this->get('/')->assertOk()->assertSee('images/logo-transparent.png', false)->assertDontSee('Agricultural Products</span>', false);

        $this->actingAs(User::factory()->create(['role_id' => Role::where('slug', 'admin')->value('id')]));
        $this->get('/admin/settings')->assertOk()->assertSee('Website logo')->assertSee('Browser tab icon');
        $this->put('/admin/settings', ['brand_logo' => 'contact_us.jpeg', 'brand_favicon' => 'logo.png'])->assertRedirect();
        $this->assertSame('contact_us.jpeg', Setting::firstWhere('key', 'brand.logo')->value);
        $this->put('/admin/settings', ['brand_logo' => 'not-a-real-image.jpg'])->assertStatus(422);
    }

    public function test_uploading_a_transparent_png_keeps_it_transparent(): void
    {
        $im = imagecreatetruecolor(40, 30);
        imagesavealpha($im, true);
        imagealphablending($im, false);
        imagefill($im, 0, 0, imagecolorallocatealpha($im, 0, 0, 0, 127));
        imagefilledrectangle($im, 10, 8, 30, 22, imagecolorallocate($im, 200, 30, 30));
        $tmp = tempnam(sys_get_temp_dir(), 'lg').'.png';
        imagepng($im, $tmp);

        $path = \App\Support\Img::store(new \Illuminate\Http\UploadedFile($tmp, 'logo.png', 'image/png', null, true));
        $this->assertStringEndsWith('.png', $path);
        $out = imagecreatefrompng(public_path($path));
        $this->assertGreaterThan(0, (imagecolorat($out, 0, 0) >> 24) & 0x7F, 'corner must stay transparent');
        @unlink(public_path($path));

        // a normal photo-like picture (no transparency) is still saved as a small JPEG
        $ph = imagecreatetruecolor(40, 30);
        imagefill($ph, 0, 0, imagecolorallocate($ph, 10, 120, 10));
        $tmp2 = tempnam(sys_get_temp_dir(), 'ph').'.png';
        imagepng($ph, $tmp2);
        $p2 = \App\Support\Img::store(new \Illuminate\Http\UploadedFile($tmp2, 'p.png', 'image/png', null, true));
        $this->assertStringEndsWith('.jpg', $p2);
        @unlink(public_path($p2));
    }
}
