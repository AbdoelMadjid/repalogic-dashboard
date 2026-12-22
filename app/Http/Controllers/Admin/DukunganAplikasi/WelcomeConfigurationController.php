<?php

namespace App\Http\Controllers\Admin\DukunganAplikasi;

use App\Http\Controllers\Controller;
use App\Models\Admin\DukunganAplikasi\WelcomeSection;
use App\Models\Admin\DukunganAplikasi\WelcomeSetting;
use App\Models\Admin\DukunganAplikasi\WelcomeFooterGroup;
use App\Models\Admin\DukunganAplikasi\WelcomeFooterLink;
use App\Traits\AuthorizesMenuPermissions;
use App\Traits\HasNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WelcomeConfigurationController extends Controller
{
    use AuthorizesMenuPermissions, HasNotification;

    public function index()
    {
        $this->authorizeMenuPermission('read', 'dukunganaplikasi/konfigurasi-website');

        $sections = WelcomeSection::orderedForWelcome();
        $availablePartialSections = $this->availablePartialSections();
        $welcomeSettings = WelcomeSetting::firstOrCreate(['id' => 1]);
        $footerGroups = WelcomeFooterGroup::with('links')->orderBy('orders')->orderBy('id')->get();

        return view('admin.dukunganaplikasi.konfigurasi-website', compact('sections', 'availablePartialSections', 'welcomeSettings', 'footerGroups'));
    }

    public function updateBranding(Request $request)
    {
        $this->authorizeMenuPermission('update', 'dukunganaplikasi/konfigurasi-website');
        $validated = $request->validate([
            'header_logo_dark' => ['nullable', 'image', 'max:4096'],
            'header_logo_light' => ['nullable', 'image', 'max:4096'],
            'footer_logo_dark' => ['nullable', 'image', 'max:4096'],
            'footer_logo_light' => ['nullable', 'image', 'max:4096'],
            'clear' => ['sometimes', 'array'],
            'clear.*' => ['in:header_logo_dark,header_logo_light,footer_logo_dark,footer_logo_light'],
        ]);

        $settings = WelcomeSetting::firstOrCreate(['id' => 1]);
        foreach (['header_logo_dark', 'header_logo_light', 'footer_logo_dark', 'footer_logo_light'] as $field) {
            if (in_array($field, $validated['clear'] ?? [], true)) {
                $this->deleteWelcomeLogo($settings->{$field});
                $settings->{$field} = null;
            }
            if ($request->hasFile($field)) {
                $this->deleteWelcomeLogo($settings->{$field});
                $settings->{$field} = $request->file($field)->store('welcome/branding', 'public');
            }
        }
        $settings->save();

        $this->notifySuccess('Logo welcome berhasil diperbarui.', 'Berhasil!');
        return redirect()->route('admin.dukunganaplikasi.konfigurasi-website.index');
    }

    public function updateIdentityAndHero(Request $request)
    {
        $this->authorizeMenuPermission('update', 'dukunganaplikasi/konfigurasi-website');
        $validated = $request->validate([
            'page_title' => ['nullable', 'string', 'max:180'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'meta_author' => ['nullable', 'string', 'max:120'],
            'language' => ['required', 'in:id,en'],
            'welcome_favicon' => ['nullable', 'image', 'max:2048'],
            'clear_favicon' => ['sometimes', 'boolean'],
            'hero_eyebrow' => ['nullable', 'string', 'max:180'],
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_description' => ['nullable', 'string', 'max:1000'],
            'hero_primary_label' => ['nullable', 'string', 'max:60'],
            'hero_primary_url' => ['nullable', 'string', 'max:2048'],
            'hero_secondary_label' => ['nullable', 'string', 'max:60'],
            'hero_secondary_url' => ['nullable', 'string', 'max:2048'],
            'hero_image' => ['nullable', 'image', 'max:5120'],
            'hero_image_alt' => ['nullable', 'string', 'max:180'],
            'clear_hero_image' => ['sometimes', 'boolean'],
        ]);

        $settings = WelcomeSetting::firstOrCreate(['id' => 1]);
        if (!empty($validated['clear_hero_image'])) {
            $this->deleteWelcomeLogo($settings->hero_image);
            $settings->hero_image = null;
        }
        if ($request->hasFile('hero_image')) {
            $this->deleteWelcomeLogo($settings->hero_image);
            $settings->hero_image = $request->file('hero_image')->store('welcome/branding', 'public');
        }
        if (!empty($validated['clear_favicon'])) {
            $this->deleteWelcomeLogo($settings->welcome_favicon);
            $settings->welcome_favicon = null;
        }
        if ($request->hasFile('welcome_favicon')) {
            $this->deleteWelcomeLogo($settings->welcome_favicon);
            $settings->welcome_favicon = $request->file('welcome_favicon')->store('welcome/branding', 'public');
        }
        foreach (['page_title', 'meta_description', 'meta_keywords', 'meta_author', 'language', 'hero_eyebrow', 'hero_title', 'hero_description', 'hero_primary_label', 'hero_primary_url', 'hero_secondary_label', 'hero_secondary_url', 'hero_image_alt'] as $field) {
            $settings->{$field} = $validated[$field] ?? null;
        }
        $settings->save();

        $this->notifySuccess('Identitas welcome dan konten Hero berhasil disimpan.', 'Berhasil!');
        return redirect()->route('admin.dukunganaplikasi.konfigurasi-website.index');
    }

    public function storeFooterGroup(Request $request)
    {
        $this->authorizeMenuPermission('create', 'dukunganaplikasi/konfigurasi-website');
        $validated = $request->validate(['title' => ['required', 'string', 'max:80'], 'type' => ['required', 'in:links,social']]);
        $key = Str::slug($validated['title']) ?: 'group';
        $base = $key;
        $suffix = 2;
        while (WelcomeFooterGroup::where('group_key', $key)->exists()) $key = $base . '-' . $suffix++;
        WelcomeFooterGroup::create(['group_key' => $key, 'title' => $validated['title'], 'type' => $validated['type'], 'orders' => (WelcomeFooterGroup::max('orders') ?? 0) + 1]);
        $this->notifySuccess('Grup footer berhasil ditambahkan.', 'Berhasil!');
        return redirect()->route('admin.dukunganaplikasi.konfigurasi-website.index');
    }

    public function storeFooterLink(Request $request)
    {
        $this->authorizeMenuPermission('create', 'dukunganaplikasi/konfigurasi-website');
        $validated = $request->validate(['group_id' => ['required', 'exists:welcome_footer_groups,id'], 'label' => ['required', 'string', 'max:100'], 'url' => ['required', 'string', 'max:2048'], 'icon' => ['nullable', 'string', 'max:100']]);
        $group = WelcomeFooterGroup::findOrFail($validated['group_id']);
        WelcomeFooterLink::create($validated + ['orders' => ($group->links()->max('orders') ?? 0) + 1]);
        $this->notifySuccess('Tautan footer berhasil ditambahkan.', 'Berhasil!');
        return redirect()->route('admin.dukunganaplikasi.konfigurasi-website.index');
    }

    public function updateFooter(Request $request)
    {
        $this->authorizeMenuPermission('update', 'dukunganaplikasi/konfigurasi-website');
        $validated = $request->validate([
            'groups' => ['required', 'array'], 'groups.*.id' => ['required', 'exists:welcome_footer_groups,id'],
            'groups.*.title' => ['required', 'string', 'max:80'], 'groups.*.orders' => ['required', 'integer', 'min:1', 'max:100'], 'groups.*.is_active' => ['sometimes', 'boolean'],
            'links' => ['sometimes', 'array'], 'links.*.id' => ['required', 'exists:welcome_footer_links,id'],
            'links.*.label' => ['required', 'string', 'max:100'], 'links.*.url' => ['required', 'string', 'max:2048'],
            'links.*.icon' => ['nullable', 'string', 'max:100'], 'links.*.orders' => ['required', 'integer', 'min:1', 'max:100'], 'links.*.is_active' => ['sometimes', 'boolean'],
        ]);
        DB::transaction(function () use ($validated) {
            foreach ($validated['groups'] as $row) {
                $isActive = (bool) ($row['is_active'] ?? false);
                WelcomeFooterGroup::whereKey($row['id'])->update(['title' => $row['title'], 'orders' => $row['orders'], 'is_active' => $isActive]);
            }
            foreach ($validated['links'] ?? [] as $row) {
                $link = WelcomeFooterLink::find($row['id']);
                if (!$link) continue;
                $link->update(['label' => $row['label'], 'url' => $row['url'], 'icon' => $row['icon'] ?? null, 'orders' => $row['orders'], 'is_active' => (bool) ($row['is_active'] ?? false)]);
            }
        });
        $this->notifySuccess('Grup dan tautan footer berhasil disimpan.', 'Berhasil!');
        return redirect()->route('admin.dukunganaplikasi.konfigurasi-website.index');
    }

    private function deleteWelcomeLogo(?string $path): void
    {
        if ($path && str_starts_with($path, 'welcome/branding/')) Storage::disk('public')->delete($path);
    }

    public function storeSection(Request $request)
    {
        $this->authorizeMenuPermission('create', 'dukunganaplikasi/konfigurasi-website');

        $validated = $request->validate([
            'section_key' => ['required', 'string', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'max:50', 'unique:welcome_sections,section_key'],
        ]);

        $available = $this->availablePartialSections()->keyBy('section_key');
        $partial = $available->get($validated['section_key']);
        if (!$partial) {
            abort(422, 'File section tidak tersedia. Tambahkan file welcome-section-<nama>.blade.php di partials.');
        }

        $maxOrder = WelcomeSection::max('orders') ?? 0;
        WelcomeSection::create([
            'section_key' => $partial['section_key'],
            'section_name' => Str::headline($partial['section_key']),
            'section_file' => 'partials.' . $partial['view_name'],
            'nav_title' => Str::headline($partial['section_key']),
            'show_in_nav' => true,
            'is_active' => true,
            'orders' => $maxOrder + 1,
        ]);

        $this->notifySuccess('Section Blade berhasil ditambahkan ke welcome.', 'Berhasil!');

        return redirect()->route('admin.dukunganaplikasi.konfigurasi-website.index');
    }

    public function update(Request $request)
    {
        $this->authorizeMenuPermission('update', 'dukunganaplikasi/konfigurasi-website');

        $validated = $request->validate([
            'sections' => ['required', 'array'],
            'sections.*.id' => ['required', 'integer', 'exists:welcome_sections,id'],
            'sections.*.nav_title' => ['nullable', 'string', 'max:60'],
            'sections.*.is_visible' => ['sometimes', 'boolean'],
            'sections.*.orders' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['sections'] as $sectionData) {
                $isVisible = (bool) ($sectionData['is_visible'] ?? false);
                WelcomeSection::whereKey($sectionData['id'])->update([
                    'nav_title' => trim($sectionData['nav_title'] ?? ''),
                    'show_in_nav' => $isVisible,
                    'is_active' => $isVisible,
                    'orders' => $sectionData['orders'],
                ]);
            }
        });

        $this->notifySuccess('Susunan section dan menu welcome berhasil disimpan.', 'Berhasil!');

        return redirect()->route('admin.dukunganaplikasi.konfigurasi-website.index');
    }

    private function availablePartialSections()
    {
        $partialDirectory = resource_path('views/website/default/partials');
        if (!File::isDirectory($partialDirectory)) {
            return collect();
        }

        $registeredKeys = WelcomeSection::query()->pluck('section_key')->all();

        return collect(File::files($partialDirectory))
            ->map(function ($file) {
                if (!preg_match('/^welcome-section-([a-z0-9]+(?:-[a-z0-9]+)*)\.blade\.php$/', $file->getFilename(), $matches)) {
                    return null;
                }

                return [
                    'section_key' => $matches[1],
                    'view_name' => pathinfo($file->getFilename(), PATHINFO_FILENAME),
                ];
            })
            ->filter()
            ->reject(fn ($partial) => in_array($partial['section_key'], $registeredKeys, true))
            ->sortBy('section_key')
            ->values();
    }
}
