<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('welcome_settings', function (Blueprint $table) {
            $table->string('hero_image')->nullable();
            $table->string('hero_image_alt', 180)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('welcome_settings', function (Blueprint $table) {
            $table->dropColumn(['hero_image', 'hero_image_alt']);
        });
    }
};
