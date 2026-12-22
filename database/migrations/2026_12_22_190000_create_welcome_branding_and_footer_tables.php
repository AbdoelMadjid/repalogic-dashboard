<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('welcome_settings', function (Blueprint $table) {
            $table->id();
            $table->string('header_logo_dark')->nullable();
            $table->string('header_logo_light')->nullable();
            $table->string('footer_logo_dark')->nullable();
            $table->string('footer_logo_light')->nullable();
            $table->timestamps();
        });
        DB::table('welcome_settings')->insert(['id' => 1, 'created_at' => now(), 'updated_at' => now()]);

        Schema::create('welcome_footer_groups', function (Blueprint $table) {
            $table->id();
            $table->string('group_key')->unique();
            $table->string('title');
            $table->string('type', 20)->default('links');
            $table->unsignedSmallInteger('orders')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('welcome_footer_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')->constrained('welcome_footer_groups')->cascadeOnDelete();
            $table->string('label');
            $table->string('url', 2048)->default('#');
            $table->string('icon')->nullable();
            $table->unsignedSmallInteger('orders')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        $groups = [
            ['group_key' => 'social', 'title' => 'Sosial Media', 'type' => 'social', 'orders' => 1, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['group_key' => 'company', 'title' => 'Company', 'type' => 'links', 'orders' => 2, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['group_key' => 'community', 'title' => 'Community', 'type' => 'links', 'orders' => 3, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ];
        DB::table('welcome_footer_groups')->insert($groups);
        $ids = DB::table('welcome_footer_groups')->pluck('id', 'group_key');
        $links = [
            ['social', 'Facebook', '#!', 'ti ti-brand-facebook'], ['social', 'Twitter / X', '#!', 'ti ti-brand-x'],
            ['social', 'Instagram', '#!', 'ti ti-brand-instagram'], ['social', 'WhatsApp', '#!', 'ti ti-brand-whatsapp'],
            ['social', 'GitHub Repository', 'https://github.com/AbdoelMadjid/repalogic-dashboard', 'ti ti-brand-github'],
            ['company', 'Our Story', '#!', null], ['company', 'Leadership', '#!', null], ['company', 'Careers', '#!', null],
            ['company', 'Press & Media', '#!', null], ['company', 'Investor Relations', '#!', null], ['company', 'Sustainability', '#!', null],
            ['community', 'Forum Diskusi', '#!', null], ['community', 'Events & Meetups', '#!', null], ['community', 'Ambassadors', '#!', null],
            ['community', 'Cerita Pengguna', '#!', null], ['community', 'Open Source', '#!', null], ['community', 'Panduan Komunitas', '#!', null],
        ];
        $counts = [];
        foreach ($links as [$key, $label, $url, $icon]) {
            $counts[$key] = ($counts[$key] ?? 0) + 1;
            DB::table('welcome_footer_links')->insert([
                'group_id' => $ids[$key], 'label' => $label, 'url' => $url, 'icon' => $icon,
                'orders' => $counts[$key], 'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('welcome_footer_links');
        Schema::dropIfExists('welcome_footer_groups');
        Schema::dropIfExists('welcome_settings');
    }
};
