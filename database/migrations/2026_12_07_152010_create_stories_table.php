<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stories', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('category', 40)->index();
            $table->string('excerpt', 300);
            $table->longText('body');
            $table->string('image', 80);
            $table->string('author', 80);
            $table->string('read_time', 20)->default('5 min read');
            $table->boolean('is_featured')->default(false);
            $table->date('published_at')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stories');
    }
};
