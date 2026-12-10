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

    /** Settings are loaded at boot, once per request in real life — emulate the next request. */
    private function nextRequest(): void
    {
        (new \App\Providers\AppServiceProvider($this->app))->boot();
    }

    public function test_page_content_is_editable_and_resets(): void
    {
        $this->actingAs($this->admin());
        $this->get('/admin/content')->assertOk()->assertSee('Hero · big headline');
        foreach (array_keys(config('page_content.pages')) as $page) {
            $this->get("/admin/content/{$page}")->assertOk();
        }

        $this->get('/')->assertOk()->assertSee('Rooted in the field');
        $this->put('/admin/content/home', ['f_hero_title' => 'Grow *Faster* Always', 'f_intro_title' => 'My new intro <b>x</b>'])->assertRedirect();
        $this->nextRequest();
        $this->get('/')->assertOk()->assertSee('Grow')->assertSee('Faster', false)->assertSee('My new intro &lt;b&gt;x&lt;/b&gt;', false);
        $this->assertDatabaseHas('settings', ['key' => 't.home.hero_title']);

        // clearing restores the built-in text and removes the override row
        $this->put('/admin/content/home', ['f_hero_title' => '', 'f_intro_title' => ''])->assertRedirect();
        $this->assertDatabaseMissing('settings', ['key' => 't.home.hero_title']);
        config(['agroharvest.t' => []]);
        $this->nextRequest();
        $this->get('/')->assertSee('Rooted in the field');
    }

    public function test_legal_pages_and_hero_image_come_from_content(): void
    {
        $this->actingAs($this->admin());
        $this->put('/admin/content/legal', ['f_privacy_body' => "We keep your data safe.\n\n## Rights\n\nYou may ask us to delete it."])->assertRedirect();
        $this->nextRequest();
        $this->get('/privacy-policy')->assertOk()->assertSee('We keep your data safe.')->assertSee('<h2>Rights</h2>', false);
        $this->put('/admin/content/about', ['f_hero_image' => 'crop-rows'])->assertRedirect();
        $this->nextRequest();
        $this->get('/about-agro-harvest')->assertOk()->assertSee('crop-rows', false);
    }

    public function test_public_cache_refreshes_when_content_changes(): void
    {
        $this->actingAs($this->admin());
        $this->get('/our-stories')->assertOk()->assertDontSee('Fresh Cached Story');
        $this->post('/admin/stories', ['title' => 'Fresh Cached Story', 'category' => 'featured', 'excerpt' => 'e', 'body' => 'b', 'image' => 'crop-rows',
            'author' => 'a', 'read_time' => '1 min', 'published_at' => '2026-01-01']);
        auth()->logout();
        $this->get('/our-stories')->assertSee('Fresh Cached Story');
        $this->get('/')->assertSee('Fresh Cached Story');
    }

    public function test_migrate_and_seed_routes_need_the_secret_token(): void
    {
        $this->get('/migrate?token=anything')->assertNotFound(); // disabled when no token is configured
        $this->get('/seed?token=anything')->assertNotFound();
        config(['app.setup_token' => 'secret-123']);
        $this->get('/migrate')->assertNotFound();
        $this->get('/seed?token=wrong')->assertNotFound();
        $this->get('/migrate?token=secret-123')->assertOk()->assertSee('migrate finished');
        $this->get('/seed?token=secret-123')->assertOk()->assertSee('db:seed finished');
        $this->get('/clear')->assertOk()->assertSee('optimize:clear finished'); // no token needed
        $this->assertDirectoryExists(public_path('uploads'));
        $this->get('/clear?token=secret-123')->assertOk()->assertSee('optimize:clear finished');
    }

    public function test_cached_public_pages_render_on_repeat_requests(): void
    {
        config(['cache.default' => 'file']);
        \Illuminate\Support\Facades\Cache::flush();
        foreach (['/', '/about-agro-harvest', '/sustainability', '/our-stories', '/newsroom', '/products-and-services', '/careers'] as $url) {
            $this->get($url)->assertOk();
            $this->get($url)->assertOk(); // served from the real cache store
        }
        \Illuminate\Support\Facades\Cache::flush();
    }

    public function test_seo_basics(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin')->assertSee('/sitemap.xml');
        $story = Story::create(['slug' => 'seo-story', 'title' => 'SEO Story', 'category' => 'featured', 'excerpt' => 'Summary here', 'body' => '<p>b</p>', 'image' => 'crop-rows', 'author' => 'Ann', 'read_time' => '1', 'published_at' => '2026-01-01']);
        $job = \App\Models\JobOpening::create(['slug' => 'agronomist', 'title' => 'Agronomist', 'department' => 'Field', 'location' => 'Dhaka', 'type' => 'Full-time', 'summary' => 's', 'responsibilities' => ['a'], 'requirements' => ['b'], 'is_open' => true, 'posted_at' => '2026-01-01']);

        $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->getContent();
        $this->assertStringContainsString('/our-stories/seo-story', $xml);
        $this->assertStringContainsString('/careers/agronomist', $xml);
        $this->assertStringNotContainsString('/admin', $xml);

        $this->get('/')->assertSee('application/ld+json', false)->assertSee('"@type":"Organization"', false)->assertSee('twitter:title', false)->assertSee('index, follow', false);
        $this->get('/our-stories/seo-story')->assertSee('"@type":"Article"', false)->assertSee('BreadcrumbList', false)->assertSee('article:published_time', false);
        $this->get('/careers/agronomist')->assertSee('"@type":"JobPosting"', false)->assertSee('FULL_TIME', false);
        $job->forceFill(['is_open' => false])->save();
        $this->get('/careers/agronomist')->assertSee('noindex', false);

        config(['agroharvest.seo.analytics_id' => 'G-TEST12345', 'agroharvest.seo.verification' => 'abc123']);
        $this->get('/')->assertSee('googletagmanager.com/gtag/js?id=G-TEST12345', false)->assertSee('google-site-verification', false);
    }

    public function test_duplicate_slugs_get_a_number_and_quick_add_works(): void
    {
        $this->actingAs($this->admin());
        $p = ['title' => 'Same Title', 'slug' => '', 'category' => 'featured', 'excerpt' => 'e', 'body' => 'b', 'image' => 'crop-rows', 'author' => 'a', 'read_time' => '1', 'published_at' => '2026-01-01'];
        $this->post('/admin/stories', $p);
        $this->post('/admin/stories', $p);
        $this->post('/admin/stories', $p);
        $this->assertSame(['same-title', 'same-title-1', 'same-title-2'], Story::orderBy('id')->pluck('slug')->all());
        // a slug sent by hand is ignored; editing the title keeps the URL stable
        $this->post('/admin/stories', ['title' => 'Other', 'slug' => 'same-title'] + $p);
        $this->assertTrue(Story::where('slug', 'other')->exists());
        $first = Story::firstWhere('slug', 'same-title');
        $this->put("/admin/stories/{$first->id}", ['title' => 'Brand New Title'] + $p);
        $this->assertSame('same-title', $first->fresh()->slug);
        $this->post('/admin/stories', ['title' => 'বাংলা শিরোনাম'] + $p);
        $this->assertNotSame('', Story::where('title', 'বাংলা শিরোনাম')->value('slug') ?? ''); // never empty

        // "+" button next to the category dropdown
        $this->postJson('/admin/story_categories/quick-add', ['label' => 'Field Days'])->assertOk()->assertJson(['key' => 'field-days', 'label' => 'Field Days']);
        $this->postJson('/admin/story_categories/quick-add', ['label' => 'field days'])->assertStatus(422)->assertJsonValidationErrors('label');
        $this->postJson('/admin/story_categories/quick-add', [])->assertStatus(422);
        $this->postJson('/admin/stories/quick-add', ['label' => 'x'])->assertNotFound();
        $this->get('/admin/stories/create')->assertSee('data-quick-add', false)->assertSee('data-editor', false);

        // a role without create permission on the list cannot add
        $role = Role::create(['name' => 'R', 'slug' => 'r', 'permissions' => ['stories' => ['view', 'create']]]);
        $this->actingAs(User::factory()->create(['role_id' => $role->id]));
        $this->postJson('/admin/story_categories/quick-add', ['label' => 'Nope'])->assertForbidden();
    }

    public function test_uploads_go_to_public_folder_and_are_cleaned_up_safely(): void
    {
        $this->actingAs($this->admin());
        $base = ['title' => 'Pic Story', 'category' => 'featured', 'excerpt' => 'e', 'body' => 'b', 'author' => 'a', 'read_time' => '1', 'published_at' => '2026-01-01'];
        $made = [];
        try {
            $this->post('/admin/stories', $base + ['image' => '', 'image_file' => \Illuminate\Http\UploadedFile::fake()->image('cover.png', 2400, 1200)])->assertRedirect();
            $story = Story::firstWhere('title', 'Pic Story');
            $made[] = $path = $story->image;
            $this->assertMatchesRegularExpression('#^uploads/\d{4}/\d{2}/[a-z0-9]{20}\.jpg$#', $path);
            $this->assertFileExists(public_path($path));
            $this->assertSame(1800, getimagesize(public_path($path))[0]); // downscaled
            $this->assertStringEndsWith('/'.$path, \App\Support\Img::url($path));
            $this->assertStringNotContainsString('/storage/', \App\Support\Img::url($path));
            $this->assertArrayHasKey($path, \App\Support\Img::library());

            // a second record re-uses the same uploaded picture from the library
            $this->post('/admin/stories', ['title' => 'Second', 'image' => $path] + $base)->assertRedirect();
            $second = Story::firstWhere('title', 'Second');

            // replacing it on the first record keeps the file because the second still uses it
            $this->put("/admin/stories/{$story->id}", ['image' => 'crop-rows'] + $base)->assertRedirect();
            $this->assertFileExists(public_path($path));
            // once nobody uses it, replacing removes the file
            $this->put("/admin/stories/{$second->id}", ['title' => 'Second', 'image' => 'crop-rows'] + $base)->assertRedirect();
            $this->assertFileDoesNotExist(public_path($path));

            // made-up paths are refused
            $this->post('/admin/stories', ['title' => 'Bad', 'image' => 'uploads/../../.env'] + $base)->assertStatus(422);
        } finally {
            foreach ($made as $m) {
                @unlink(public_path($m));
            }
        }
    }
}
