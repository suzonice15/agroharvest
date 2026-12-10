<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $indexes = [
        'stories' => [['category', 'published_at'], ['is_featured', 'published_at'], ['deleted_at']],
        'news_articles' => [['category', 'published_at'], ['deleted_at']],
        'products' => [['category', 'sort'], ['is_featured', 'sort'], ['deleted_at']],
        'job_openings' => [['is_open', 'posted_at'], ['deleted_at']],
        'job_applications' => [['job_opening_id'], ['created_at']],
        'content_items' => [['group', 'sort']],
        'slides' => [['is_active', 'sort']],
        'contact_messages' => [['read_at'], ['created_at']],
        'visits' => [['path', 'created_at'], ['created_at', 'visitor']],
    ];

    public function up(): void
    {
        foreach ($this->indexes as $table => $list) {
            Schema::table($table, function (Blueprint $t) use ($list) {
                foreach ($list as $cols) {
                    if (! Schema::hasIndex($t->getTable(), $cols)) {
                        $t->index($cols);
                    }
                }
            });
        }
    }

    public function down(): void
    {
        foreach ($this->indexes as $table => $list) {
            Schema::table($table, function (Blueprint $t) use ($list) {
                foreach ($list as $cols) {
                    $t->dropIndex($cols);
                }
            });
        }
    }
};
