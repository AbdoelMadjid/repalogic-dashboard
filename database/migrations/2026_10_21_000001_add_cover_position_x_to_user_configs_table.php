<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('user_configs', 'cover_position_x')) {
            Schema::table('user_configs', function (Blueprint $table) {
                $table->unsignedTinyInteger('cover_position_x')->default(50)->after('cover_position_y');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('user_configs', 'cover_position_x')) {
            Schema::table('user_configs', function (Blueprint $table) {
                $table->dropColumn('cover_position_x');
            });
        }
    }
};
