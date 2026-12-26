<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->string('title', 150);
            $table->string('slug', 170)->unique();
            $table->string('student_name', 100);
            $table->string('student_nim', 20);
            $table->unsignedSmallInteger('year');
            $table->longText('description');
            $table->string('image_path')->nullable();
            $table->string('repo_url', 255)->nullable();
            $table->string('demo_url', 255)->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_projects');
    }
};
