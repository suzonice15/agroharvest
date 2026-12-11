<?php

namespace Tests\Feature;

use App\Models\InodeScan;
use App\Models\Role;
use App\Models\User;
use App\Services\Inode\InodeScanner;
use App\Services\Inode\PathGuard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InodeManagerTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role_id' => Role::where('slug', 'admin')->value('id')]);
    }

    public function test_every_inode_page_loads_for_admin(): void
    {
        $this->actingAs($this->admin());
        foreach (['', '/analysis', '/explorer', '/large', '/cleanup', '/history', '/settings', '/unused'] as $p) {
            $this->get('/admin/inode'.$p)->assertOk();
        }
        $this->get('/admin/inode/cleanup/data')->assertOk()->assertJsonStructure(['html']);
        $this->get('/admin/guide')->assertOk();
    }

    public function test_guests_and_users_without_permission_are_blocked(): void
    {
        $this->get('/admin/inode')->assertRedirect('/admin/login');
        $role = Role::create(['name' => 'Editor', 'slug' => 'editor', 'permissions' => ['stories' => ['view']]]);
        $this->actingAs(User::factory()->create(['role_id' => $role->id]));
        $this->get('/admin/inode')->assertForbidden();
        $this->postJson('/admin/inode/scan/start', [])->assertForbidden();
    }

    public function test_view_only_role_cannot_scan_or_delete(): void
    {
        $role = Role::create(['name' => 'Viewer', 'slug' => 'viewer', 'permissions' => ['inode' => ['view']]]);
        $this->actingAs(User::factory()->create(['role_id' => $role->id]));
        $this->get('/admin/inode')->assertOk();
        $this->postJson('/admin/inode/scan/start', [])->assertForbidden();
        $this->postJson('/admin/inode/cleanup/run', ['category' => 'x', 'confirm' => 'yes'])->assertForbidden();
        $this->postJson('/admin/inode/unused/delete', ['paths' => ['public/uploads/a.jpg'], 'confirm' => 'yes'])->assertForbidden();
    }

    public function test_scan_runs_to_completion_and_settings_save(): void
    {
        $this->actingAs($this->admin());
        $res = $this->postJson('/admin/inode/scan/start', ['scope' => 'config'])->assertOk()->json();
        $this->assertTrue($res['ok']);
        for ($i = 0; $i < 50; $i++) {
            $r = $this->postJson('/admin/inode/scan/tick', ['id' => $res['id']])->json();
            if (! in_array($r['status'], ['running', 'queued'], true)) {
                break;
            }
        }
        $this->assertSame('completed', InodeScan::find($res['id'])->status);
        $this->get('/admin/inode/history')->assertOk()->assertSee('scan_started');

        $this->post('/admin/inode/settings', ['quota_limit' => 250000, 'warn_percent' => 80, 'large_threshold' => 1000, 'log_days' => 14,
            'temp_days' => 1, 'backup_days' => 30, 'keep_scans' => 10, 'schedule_frequency' => 'daily', 'schedule_time' => '03:00', 'shell_mode' => 'auto', 'excluded' => ''])
            ->assertRedirect('admin/inode/settings');
        $this->get('/admin/inode/settings')->assertSee('250000');
    }

    public function test_path_guard_blocks_escape_and_protects_code_and_uploads(): void
    {
        $this->assertNull(PathGuard::clean('../outside'));
        $this->assertTrue(PathGuard::isProtected('app/Models/User.php'));
        $this->assertTrue(PathGuard::isProtected('public/uploads/2026/01/a.jpg'));
        $this->assertTrue(PathGuard::isProtected('.env'));
        $this->assertSame(InodeScan::class, get_class(new InodeScan));
        $this->assertTrue(method_exists(InodeScanner::class, 'tick'));
    }

    public function test_unused_image_is_found_and_used_image_is_kept(): void
    {
        $this->actingAs($this->admin());
        $dir = public_path('uploads/2020/01');
        @mkdir($dir, 0777, true);
        file_put_contents($dir.'/orphan-test-image.png', 'x');
        file_put_contents($dir.'/used-test-image.png', 'x');
        touch($dir.'/orphan-test-image.png', time() - 3 * 86400);
        touch($dir.'/used-test-image.png', time() - 3 * 86400);
        \App\Models\Setting::create(['key' => 'x_img', 'value' => 'uploads/2020/01/used-test-image.png']);
        try {
            $html = $this->getJson('/admin/inode/unused/data?fresh=1')->assertOk()->json('html');
            $this->assertStringContainsString('orphan-test-image.png', $html);
            $this->assertStringNotContainsString('used-test-image.png', $html);
            $this->postJson('/admin/inode/unused/delete', ['paths' => ['public/uploads/2020/01/used-test-image.png', 'public/uploads/2020/01/orphan-test-image.png'], 'confirm' => 'yes'])->assertOk();
            $this->assertFileExists($dir.'/used-test-image.png');
            $this->assertFileDoesNotExist($dir.'/orphan-test-image.png');
        } finally {
            @unlink($dir.'/used-test-image.png');
            @unlink($dir.'/orphan-test-image.png');
            @rmdir($dir);
            @rmdir(dirname($dir));
        }
    }
}
