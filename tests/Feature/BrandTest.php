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
}
