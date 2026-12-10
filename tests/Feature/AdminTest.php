<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\Role;
use App\Models\Setting;
use App\Models\Story;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['email' => 'admin@example.test', 'role_id' => Role::where('slug', 'admin')->value('id')]);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/stories')->assertRedirect('/admin/login');
    }

    public function test_login_works_and_rejects_bad_password(): void
    {
        User::factory()->create(['email' => 'a@b.test', 'password' => 'secret-pass-1']);
        $this->post('/admin/login', ['email' => 'a@b.test', 'password' => 'nope'])->assertSessionHasErrors('email');
        $this->post('/admin/login', ['email' => 'a@b.test', 'password' => 'secret-pass-1'])->assertRedirect('/admin');
    }

    public function test_every_resource_index_and_create_page_loads(): void
    {
        $this->actingAs($this->admin());
        $this->get('/admin')->assertOk();
        foreach (array_keys(config('admin.resources')) as $key) {
            $this->get("/admin/{$key}")->assertOk();
            if (in_array('create', config("admin.resources.{$key}.actions"))) {
                $this->get("/admin/{$key}/create")->assertOk();
            }
        }
        $this->get('/admin/settings')->assertOk();
        $this->get('/admin/account')->assertOk();
    }

    public function test_story_crud(): void
    {
        $this->actingAs($this->admin());
        $payload = ['title' => 'Hello Field', 'slug' => '', 'category' => 'featured', 'excerpt' => 'Short', 'body' => "Para one\n\nPara two",
            'image' => 'sunset-wheat', 'author' => 'Me', 'read_time' => '3 min read', 'published_at' => '2026-01-01', 'is_featured' => '1'];
        $this->post('/admin/stories', $payload)->assertRedirect('/admin/stories');
        $story = Story::firstWhere('slug', 'hello-field');
        $this->assertNotNull($story);
        $this->assertStringContainsString('<p>Para two</p>', $story->body);

        $this->get('/our-stories/hello-field')->assertOk()->assertSee('Hello Field');

        $this->put("/admin/stories/{$story->id}", ['title' => 'Renamed'] + $payload + [])->assertRedirect();
        $this->assertSame('Renamed', $story->fresh()->title);

        $admin = User::firstWhere('email', 'admin@example.test');
        $this->delete("/admin/stories/{$story->id}")->assertRedirect();
        // soft deleted: row stays, with who/when
        $this->assertSoftDeleted('stories', ['id' => $story->id, 'deleted_by' => $admin->id]);
        $this->get('/our-stories/hello-field')->assertNotFound();
        $this->get('/admin/stories?trash=1')->assertOk()->assertSee('Renamed');
        $this->post("/admin/stories/{$story->id}/restore")->assertRedirect();
        $this->assertNull(Story::find($story->id)->deleted_at);
        $this->assertNull(Story::find($story->id)->deleted_by);
    }

    public function test_html_is_sanitised(): void
    {
        $this->actingAs($this->admin());
        $this->post('/admin/news', ['title' => 'X', 'category' => 'update', 'excerpt' => 'e', 'image' => 'crop-rows', 'published_at' => '2026-01-01',
            'body' => '<p onclick="x()">Hi</p><script>alert(1)</script>']);
        $body = \App\Models\NewsArticle::first()->body;
        $this->assertStringNotContainsString('<script', $body);
        $this->assertStringNotContainsString('onclick', $body);
    }

    public function test_validation_errors_and_product_lines(): void
    {
        $this->actingAs($this->admin());
        $this->post('/admin/products', [])->assertSessionHasErrors(['name', 'category', 'summary', 'description']);
        $this->post('/admin/products', ['name' => 'Seed', 'category' => 'seeds', 'summary' => 's', 'description' => 'd', 'features' => "One\nTwo", 'image' => 'crop-rows']);
        $this->assertSame(['One', 'Two'], Product::first()->features);
    }

    public function test_settings_override_site_config(): void
    {
        $this->actingAs($this->admin());
        $this->put('/admin/settings', ['contact_email' => 'new@agro.test', 'tagline' => 'x'])->assertRedirect();
        $this->assertSame('new@agro.test', Setting::firstWhere('key', 'contact.email')->value);
    }

    public function test_messages_can_be_read_and_deleted(): void
    {
        $this->actingAs($this->admin());
        $m = ContactMessage::create(['name' => 'N', 'email' => 'n@x.test', 'subject' => 'S', 'message' => 'Hello there']);
        $this->get("/admin/messages/{$m->id}")->assertOk();
        $this->assertNotNull($m->fresh()->read_at);
        $this->delete("/admin/messages/{$m->id}")->assertRedirect();
        $this->assertSoftDeleted('contact_messages', ['id' => $m->id]);
    }

    public function test_unknown_resource_is_404(): void
    {
        $this->actingAs($this->admin());
        $this->get('/admin/nonsense')->assertNotFound();
    }

    public function test_role_permissions_limit_menus(): void
    {
        $role = Role::create(['name' => 'Writer', 'slug' => 'writer', 'permissions' => ['stories' => ['view', 'create']]]);
        $writer = User::factory()->create(['role_id' => $role->id]);
        $this->actingAs($writer);

        $this->get('/admin/stories')->assertOk();
        $this->get('/admin/stories/create')->assertOk();
        $this->get('/admin/news')->assertForbidden();
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/settings')->assertForbidden();
        $this->get('/admin/visitors')->assertForbidden();
        $story = Story::create(['slug' => 's', 'title' => 'T', 'category' => 'featured', 'excerpt' => 'e', 'body' => 'b', 'image' => 'crop-rows', 'author' => 'a', 'read_time' => '1', 'published_at' => '2026-01-01']);
        $this->delete("/admin/stories/{$story->id}")->assertForbidden();
        $this->get("/admin/stories/{$story->id}/edit")->assertForbidden();
        $this->get('/admin')->assertOk();
    }

    public function test_users_and_roles_crud_with_guards(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin);
        $perms = ['stories' => ['view', 'edit'], 'bogus' => ['view']];
        $this->post('/admin/roles', ['name' => 'Editor Two', 'description' => 'd', 'permissions' => $perms])->assertRedirect('/admin/roles');
        $role = Role::firstWhere('slug', 'editor-two');
        $this->assertSame(['stories' => ['view', 'edit']], $role->permissions);

        $this->post('/admin/users', ['name' => 'Ann', 'email' => 'ann@x.test', 'role_id' => $role->id, 'password' => 'longpassword1', 'is_active' => '1'])->assertRedirect('/admin/users');
        $ann = User::firstWhere('email', 'ann@x.test');
        $this->assertTrue(\Hash::check('longpassword1', $ann->password));
        $this->post('/admin/users', ['name' => 'X', 'email' => 'ann@x.test', 'role_id' => $role->id, 'password' => 'longpassword1'])->assertSessionHasErrors('email');

        // keep password when left empty on edit
        $this->put("/admin/users/{$ann->id}", ['name' => 'Ann B', 'email' => 'ann@x.test', 'role_id' => $role->id, 'password' => '', 'is_active' => '1'])->assertRedirect();
        $this->assertTrue(\Hash::check('longpassword1', $ann->fresh()->password));

        // cannot delete role in use, self, or built-in admin role
        $this->delete("/admin/roles/{$role->id}")->assertSessionHas('error');
        $this->delete("/admin/users/{$admin->id}")->assertSessionHas('error');
        $this->delete('/admin/roles/'.Role::firstWhere('slug', 'admin')->id)->assertSessionHas('error');
        $this->assertNull($admin->fresh()->deleted_at);

        // inactive users cannot log in
        $ann->forceFill(['is_active' => false])->save();
        auth()->logout();
        $this->post('/admin/login', ['email' => 'ann@x.test', 'password' => 'longpassword1'])->assertSessionHasErrors('email');
    }

    public function test_dropdown_options_are_managed_and_protected(): void
    {
        $this->actingAs($this->admin());
        $this->post('/admin/story_categories', ['label' => 'Research Notes', 'sort' => 5, 'is_active' => '1'])->assertRedirect();
        $opt = \App\Models\Option::firstWhere('key', 'research-notes');
        $this->assertSame('story_category', $opt->group);

        // used by a story => cannot delete
        Story::create(['slug' => 'r', 'title' => 'R', 'category' => 'research-notes', 'excerpt' => 'e', 'body' => 'b', 'image' => 'crop-rows', 'author' => 'a', 'read_time' => '1', 'published_at' => '2026-01-01']);
        $this->delete("/admin/story_categories/{$opt->id}")->assertSessionHas('error');
        $this->assertNull($opt->fresh()->deleted_at);
        $this->assertSame('Research Notes', \App\Models\Option::where('group', 'story_category')->where('key', 'research-notes')->value('label'));
    }

    public function test_visits_are_tracked_and_reported(): void
    {
        $ua = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 Version/17.0 Mobile/15E148 Safari/604.1';
        $this->withHeaders(['User-Agent' => $ua, 'Referer' => 'https://www.google.com/search'])->get('/about-agro-harvest')->assertOk();
        $this->withHeaders(['User-Agent' => 'Googlebot/2.1'])->get('/about-agro-harvest')->assertOk();
        $this->assertDatabaseCount('visits', 1);
        $this->assertDatabaseHas('visits', ['path' => '/about-agro-harvest', 'device' => 'Mobile', 'os' => 'iOS', 'referrer' => 'www.google.com']);

        $this->actingAs($this->admin());
        $this->get('/admin/visitors')->assertOk()->assertSee('/about-agro-harvest');
        $this->get('/admin')->assertOk()->assertSee('Visitors today');
        $this->get('/admin/guide')->assertOk()->assertSee('How to use this admin panel');
        $this->assertDatabaseCount('visits', 1); // admin pages are not tracked
    }
}
