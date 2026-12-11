<?php

namespace App\Services\Inode;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tables of the Inode Manager. Additive only (called from the migration).
 */
class InodeSchema
{
    public static function create(): void
    {
        if (!Schema::hasTable('inode_scans')) {
            Schema::create('inode_scans', function (Blueprint $t) {
                $t->bigIncrements('id');
                $t->string('scope', 500)->default('');        // folder scanned, relative to the project ('' = whole project)
                $t->string('mode', 10)->default('full');       // full | folder
                $t->string('status', 15)->default('queued');   // queued | running | completed | cancelled | failed
                $t->string('method', 10)->default('php');
                $t->string('trigger_by', 15)->default('manual'); // manual | scheduled
                $t->unsignedInteger('user_id')->nullable();
                $t->unsignedInteger('dirs_done')->default(0);
                $t->unsignedInteger('dirs_found')->default(0);
                $t->unsignedBigInteger('total_files')->default(0);
                $t->unsignedBigInteger('total_dirs')->default(0);
                $t->unsignedBigInteger('total_links')->default(0);
                $t->unsignedBigInteger('total_size')->default(0);
                $t->unsignedInteger('errors')->default(0);
                $t->unsignedInteger('lock_until')->nullable();
                $t->text('message')->nullable();
                $t->timestamp('started_at')->nullable();
                $t->timestamp('finished_at')->nullable();
                $t->timestamp('last_tick_at')->nullable();
                $t->timestamps();
                $t->index(['status', 'id']);
                $t->index(['mode', 'status', 'id']);
            });
        }

        if (!Schema::hasTable('inode_scan_dirs')) {
            Schema::create('inode_scan_dirs', function (Blueprint $t) {
                $t->bigIncrements('id');
                $t->unsignedBigInteger('scan_id');
                $t->string('path', 500)->default('');
                $t->string('parent', 500)->default('');
                $t->unsignedSmallInteger('depth')->default(0);
                $t->unsignedInteger('files')->default(0);   // files directly inside
                $t->unsignedInteger('dirs')->default(0);    // sub folders directly inside
                $t->unsignedInteger('links')->default(0);   // symbolic links directly inside
                $t->unsignedBigInteger('size')->default(0); // bytes of the files directly inside
                $t->unsignedTinyInteger('done')->default(0);
                $t->unsignedTinyInteger('error')->default(0);
                $t->index(['scan_id', 'done', 'depth', 'id'], 'isd_pending_idx');
            });
            if (DB::getDriverName() === 'mysql') {
                DB::statement('CREATE INDEX isd_path_idx ON inode_scan_dirs (scan_id, path(191))');
                DB::statement('CREATE INDEX isd_parent_idx ON inode_scan_dirs (scan_id, parent(191))');
            } else {
                Schema::table('inode_scan_dirs', function (Blueprint $t) {
                    $t->index(['scan_id', 'path'], 'isd_path_idx');
                    $t->index(['scan_id', 'parent'], 'isd_parent_idx');
                });
            }
        }

        if (!Schema::hasTable('inode_audit_logs')) {
            Schema::create('inode_audit_logs', function (Blueprint $t) {
                $t->bigIncrements('id');
                $t->unsignedInteger('user_id')->nullable();
                $t->string('action', 50);
                $t->string('target', 500)->nullable();
                $t->text('details')->nullable();
                $t->string('ip', 100)->nullable();
                $t->timestamp('created_at')->nullable();
                $t->index(['created_at']);
            });
        }
    }
}
