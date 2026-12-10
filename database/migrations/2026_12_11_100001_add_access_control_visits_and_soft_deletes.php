<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Tables that get deleted_at + deleted_by. */
    private array $tables = [
        'users', 'stories', 'news_articles', 'products', 'job_openings', 'job_applications',
        'subscribers', 'contact_messages', 'slides', 'stats', 'team_members', 'content_items',
    ];

    public function up(): void
    {
        Schema::create('roles', function (Blueprint $t) {
            $t->id();
            $t->string('name', 60);
            $t->string('slug', 60)->unique();
            $t->text('description')->nullable();
            $t->json('permissions')->nullable();
            $t->softDeletes();
            $t->unsignedBigInteger('deleted_by')->nullable();
            $t->timestamps();
        });

        Schema::create('options', function (Blueprint $t) {
            $t->id();
            $t->string('group', 40)->index();
            $t->string('key', 80);
            $t->string('label', 120);
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_active')->default(true);
            $t->softDeletes();
            $t->unsignedBigInteger('deleted_by')->nullable();
            $t->timestamps();
            $t->unique(['group', 'key']);
        });

        Schema::create('visits', function (Blueprint $t) {
            $t->id();
            $t->string('visitor', 40)->index();
            $t->string('path', 255);
            $t->string('referrer', 120)->nullable();
            $t->string('device', 12);
            $t->string('browser', 24);
            $t->string('os', 24);
            $t->string('ip', 45)->nullable();
            $t->timestamp('created_at')->nullable()->index();
        });

        Schema::table('users', function (Blueprint $t) {
            $t->foreignId('role_id')->nullable()->after('password');
            $t->boolean('is_active')->default(true)->after('role_id');
        });

        foreach ($this->tables as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->softDeletes();
                $t->unsignedBigInteger('deleted_by')->nullable();
            });
        }

        // Built-in administrator role (full access) — everyone who already exists keeps full access.
        $adminId = DB::table('roles')->insertGetId([
            'name' => 'Administrator', 'slug' => 'admin', 'description' => 'Full access to everything, including users and roles.',
            'permissions' => null, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('users')->update(['role_id' => $adminId]);
    }

    public function down(): void
    {
        foreach ($this->tables as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn(['deleted_at', 'deleted_by']));
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role_id', 'is_active']));
        Schema::dropIfExists('visits');
        Schema::dropIfExists('options');
        Schema::dropIfExists('roles');
    }
};
