<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('welcome_settings', function (Blueprint $table) {
            $table->string('welcome_favicon')->nullable();
            $table->string('page_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('meta_author')->nullable();
            $table->string('language', 10)->default('id');
            $table->string('hero_eyebrow')->nullable();
            $table->string('hero_title')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('hero_primary_label')->nullable();
            $table->string('hero_primary_url', 2048)->nullable();
            $table->string('hero_secondary_label')->nullable();
            $table->string('hero_secondary_url', 2048)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('welcome_settings', function (Blueprint $table) {
            $table->dropColumn([
                'welcome_favicon', 'page_title', 'meta_description', 'meta_keywords', 'meta_author', 'language',
                'hero_eyebrow', 'hero_title', 'hero_description', 'hero_primary_label', 'hero_primary_url',
                'hero_secondary_label', 'hero_secondary_url',
            ]);
        });
    }
};
