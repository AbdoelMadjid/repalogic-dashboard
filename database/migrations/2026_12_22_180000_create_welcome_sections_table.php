<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('welcome_sections', function (Blueprint $table) {
            $table->id();
            $table->string('section_key', 50)->unique();
            $table->string('section_name', 100);
            $table->string('section_file', 100);
            $table->string('nav_title', 60)->nullable();
            $table->boolean('show_in_nav')->default(true);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('orders')->default(0);
            $table->timestamps();
        });

        $now = now();
        $sections = [
            ['hero', 'Hero', 'section-hero', 'Home'],
            ['services', 'Services', 'section-service', 'Services'],
            ['features', 'Features', 'section-features', 'Features'],
            ['plans', 'Plans', 'section-plans', 'Plans'],
            ['cta', 'Call to Action', 'section-cta', ''],
            ['reviews', 'Reviews', 'section-reviews', 'Reviews'],
            ['blog', 'Blog', 'section-blog', 'Blog'],
            ['contact', 'Contact', 'section-contact', 'Contact'],
        ];

        foreach ($sections as $index => [$key, $name, $file, $navTitle]) {
            DB::table('welcome_sections')->insert([
                'section_key' => $key,
                'section_name' => $name,
                'section_file' => $file,
                'nav_title' => $navTitle,
                'show_in_nav' => $navTitle !== '',
                'is_active' => true,
                'orders' => $index + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('welcome_sections');
    }
};
