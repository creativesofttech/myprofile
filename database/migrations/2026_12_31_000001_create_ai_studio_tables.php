<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_social_posts', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('client_name');
            $table->string('instagram_username', 120);
            $table->string('instagram_url');
            $table->string('post_type', 60)->default('Carousel');
            $table->string('image_path');
            $table->text('caption')->nullable();
            $table->text('prompt_used')->nullable();
            $table->json('tools_used')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->integer('sort_order')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('ai_code_snippets', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug', 191)->unique();
            $table->string('category', 80)->index();
            $table->string('language', 40)->default('php');
            $table->text('summary');
            $table->longText('code');
            $table->text('prompt_used')->nullable();
            $table->string('related_blog_slug', 191)->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->integer('sort_order')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_code_snippets');
        Schema::dropIfExists('ai_social_posts');
    }
};
