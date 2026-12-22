<?php

namespace Database\Seeders;

use App\Models\Admin\DukunganAplikasi\WelcomeFooterGroup;
use App\Models\Admin\DukunganAplikasi\WelcomeFooterLink;
use App\Models\Admin\DukunganAplikasi\WelcomeSection;
use App\Models\Admin\DukunganAplikasi\WelcomeSetting;
use Illuminate\Database\Seeder;

class WelcomeLandingSeeder extends Seeder
{
    /**
     * Add missing welcome defaults without changing administrator settings.
     */
    public function run(): void
    {
        $settings = WelcomeSetting::firstOrCreate(['id' => 1]);
        $settingDefaults = [
            'header_logo_dark' => 'assets_default/images/logo-black.png',
            'header_logo_light' => 'assets_default/images/logo.png',
            'footer_logo_dark' => 'assets_default/images/logo-black.png',
            'footer_logo_light' => 'assets_default/images/logo.png',
            'welcome_favicon' => 'assets_default/images/favicon.ico',
            'page_title' => 'REPALOGIC Dashboard - Landing Page',
            'meta_description' => 'Inspinia Admin Dashboard & Management System',
            'meta_keywords' => 'admin, dashboard, repalogic, php, laravel',
            'meta_author' => 'WebAppLayers',
            'language' => 'id',
            'hero_eyebrow' => 'Trusted by 50k+ happy customers',
            'hero_title' => 'The #1 Admin Dashboard Template on WrapBootstrap – Trusted by Thousands',
            'hero_description' => 'Build powerful, modern web applications with our top-rated Admin Dashboard Template. Designed for performance, flexibility, and ease of customization, it’s the perfect solution for startups, agencies, and enterprise teams.',
            'hero_primary_label' => 'Buy Now!',
            'hero_primary_url' => '#',
            'hero_secondary_label' => 'Contact Us',
            'hero_secondary_url' => 'https://wrapbootstrap.com/user/WebAppLayers/message',
            'hero_image' => 'assets_default/images/dashboard-1.png',
            'hero_image_alt' => 'Ilustrasi Hero welcome',
        ];
        foreach ($settingDefaults as $field => $default) {
            if ($settings->{$field} === null || $settings->{$field} === '') {
                $settings->{$field} = $default;
            }
        }
        $settings->save();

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
            WelcomeSection::firstOrCreate(['section_key' => $key], [
                'section_name' => $name,
                'section_file' => $file,
                'nav_title' => $navTitle,
                'show_in_nav' => $navTitle !== '',
                'is_active' => true,
                'orders' => $index + 1,
            ]);
        }

        $groups = [
            ['social', 'Sosial Media', 'social'],
            ['company', 'Company', 'links'],
            ['community', 'Community', 'links'],
        ];
        foreach ($groups as $index => [$key, $title, $type]) {
            $group = WelcomeFooterGroup::firstOrCreate(['group_key' => $key], [
                'title' => $title,
                'type' => $type,
                'orders' => $index + 1,
                'is_active' => true,
            ]);

            // Existing group contents may have been edited or replaced by an administrator.
            if ($group->links()->exists()) {
                continue;
            }

            foreach ($this->defaultLinks()[$key] as $linkIndex => [$label, $url, $icon]) {
                WelcomeFooterLink::firstOrCreate(
                    ['group_id' => $group->id, 'label' => $label],
                    ['url' => $url, 'icon' => $icon, 'orders' => $linkIndex + 1, 'is_active' => true],
                );
            }
        }
    }

    private function defaultLinks(): array
    {
        return [
            'social' => [
                ['Facebook', '#!', 'ti ti-brand-facebook'],
                ['Twitter / X', '#!', 'ti ti-brand-x'],
                ['Instagram', '#!', 'ti ti-brand-instagram'],
                ['WhatsApp', '#!', 'ti ti-brand-whatsapp'],
                ['GitHub Repository', 'https://github.com/AbdoelMadjid/repalogic-dashboard', 'ti ti-brand-github'],
            ],
            'company' => [
                ['Our Story', '#!', null], ['Leadership', '#!', null], ['Careers', '#!', null],
                ['Press & Media', '#!', null], ['Investor Relations', '#!', null], ['Sustainability', '#!', null],
            ],
            'community' => [
                ['Forum Diskusi', '#!', null], ['Events & Meetups', '#!', null], ['Ambassadors', '#!', null],
                ['Cerita Pengguna', '#!', null], ['Open Source', '#!', null], ['Panduan Komunitas', '#!', null],
            ],
        ];
    }
}
