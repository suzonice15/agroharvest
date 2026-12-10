<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('slides', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('alt');
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('stats', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('value');
            $table->string('suffix', 8)->nullable();
            $table->string('label');
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->string('image');
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });

        // Values, culture items, sustainability pillars & goals share one table.
        Schema::create('content_items', function (Blueprint $table) {
            $table->id();
            $table->string('group', 30)->index();
            $table->string('title');
            $table->text('text');
            $table->string('image')->nullable();
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['content_items', 'team_members', 'stats', 'slides', 'settings'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
