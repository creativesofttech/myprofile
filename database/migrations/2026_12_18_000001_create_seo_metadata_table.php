<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seo_metadata', function (Blueprint $table): void {
            $table->id();
            $table->string('entity_type', 20);
            $table->string('entity_key', 120);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image_source', 20)->default('default');
            $table->string('og_image')->nullable();
            $table->boolean('twitter_use_og')->default(true);
            $table->string('twitter_title')->nullable();
            $table->text('twitter_description')->nullable();
            $table->string('twitter_image_source', 20)->default('og');
            $table->string('twitter_image')->nullable();
            $table->timestamps();

            $table->unique(['entity_type', 'entity_key']);
            $table->index(['entity_type', 'updated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_metadata');
    }
};
