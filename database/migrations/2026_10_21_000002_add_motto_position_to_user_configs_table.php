<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('user_configs', 'motto_position')) {
            Schema::table('user_configs', function (Blueprint $table) {
                $table->string('motto_position', 20)->default('middle_center')->after('motto_color');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('user_configs', 'motto_position')) {
            Schema::table('user_configs', function (Blueprint $table) {
                $table->dropColumn('motto_position');
            });
        }
    }
};
