<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('user_configs', 'motto_font_size')) {
            Schema::table('user_configs', function (Blueprint $table) {
                $table->unsignedTinyInteger('motto_font_size')->default(16)->after('motto_position');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('user_configs', 'motto_font_size')) {
            Schema::table('user_configs', function (Blueprint $table) {
                $table->dropColumn('motto_font_size');
            });
        }
    }
};
