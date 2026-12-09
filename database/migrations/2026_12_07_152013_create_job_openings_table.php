<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_openings', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('department', 60)->index();
            $table->string('location', 80);
            $table->string('type', 30);
            $table->string('summary', 300);
            $table->json('responsibilities');
            $table->json('requirements');
            $table->boolean('is_open')->default(true);
            $table->date('posted_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_openings');
    }
};
