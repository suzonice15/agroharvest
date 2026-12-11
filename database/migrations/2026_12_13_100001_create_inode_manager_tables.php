<?php

use App\Services\Inode\InodeSchema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        InodeSchema::create();
    }

    public function down(): void
    {
        foreach (['inode_audit_logs', 'inode_scan_dirs', 'inode_scans'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
