<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('website_sections')) {
            if (Schema::hasColumn('website_sections', 'bg_image')) {
                foreach (DB::table('website_sections')->whereNotNull('bg_image')->pluck('bg_image') as $image) {
                    $path = ltrim(str_replace(['\\', '/storage/', 'storage/', 'public/'], ['/', '', '', ''], $image), '/');
                    if ($path !== '') {
                        Storage::disk('public')->delete($path);
                    }
                }
            }

            Schema::drop('website_sections');
        }

        Schema::dropIfExists('website_sections');
        Schema::dropIfExists('website_themes');
    }

    public function down(): void
    {
        // Website theme configuration was removed with the Education website module.
    }
};
