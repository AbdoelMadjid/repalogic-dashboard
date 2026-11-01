<?php

namespace App\Http\Controllers\Admin\DukunganAplikasi;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DukunganAplikasi\KonfigurasiWebsiteRequest;
use App\Models\Admin\DukunganAplikasi\WebsiteSection;
use App\Models\Admin\DukunganAplikasi\WebsiteTheme;
use App\Traits\HasMenuPermission;
use App\Traits\HasNotification;
use App\Traits\AuthorizesMenuPermissions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class KonfigurasiWebsiteController extends Controller
{
    use HasNotification, HasMenuPermission, AuthorizesMenuPermissions;

    /**
     * Display website configuration management page.
     */
    public function index(Request $request)
    {
        $this->authorizeMenuPermission('read', 'dukunganaplikasi/konfigurasi-website');
        // If theme_id is passed in query string, store in session and redirect to clean URL
        if ($request->has('theme_id')) {
            $queryThemeId = $request->query('theme_id');
            if ($queryThemeId) {
                session(['admin_selected_website_theme_id' => $queryThemeId]);
            }
            return redirect()->route('admin.dukunganaplikasi.konfigurasi-website.index');
        }

        $themes = WebsiteTheme::with('sections')->get();
        
        $selectedThemeId = session('admin_selected_website_theme_id');
        if ($selectedThemeId) {
            $activeTheme = WebsiteTheme::with('sections')->find($selectedThemeId);
        } else {
            $activeTheme = WebsiteTheme::where('is_active', true)->with('sections')->first();
        }

        if (!$activeTheme && $themes->isNotEmpty()) {
            $activeTheme = $themes->first();
        }

        return view('admin.dukunganaplikasi.konfigurasi-website', compact('themes', 'activeTheme'));
    }

    /**
     * Switch view/manage theme cleanly via session.
     */
    public function switchTheme($id)
    {
        $this->authorizeMenuPermission('read', 'dukunganaplikasi/konfigurasi-website');
        $theme = WebsiteTheme::findOrFail($id);
        session(['admin_selected_website_theme_id' => $theme->id]);

        return redirect()->route('admin.dukunganaplikasi.konfigurasi-website.index');
    }

    /**
     * Store new or update theme.
     */
    public function storeTheme(Request $request)
    {
        $this->authorizeMenuPermission($request->filled('theme_id') ? 'update' : 'create', 'dukunganaplikasi/konfigurasi-website');
        $request->validate([
            'name' => 'required|string|max:255',
            'folder' => 'required|string|max:100',
            'description' => 'nullable|string',
        ]);

        $themeId = $request->input('theme_id');
        $slug = Str::slug($request->input('name'));

        if ($themeId) {
            $theme = WebsiteTheme::findOrFail($themeId);
            $theme->update([
                'name' => $request->input('name'),
                'slug' => $slug,
                'folder' => Str::slug($request->input('folder')),
                'description' => $request->input('description'),
            ]);
            $this->notifySuccess("Tema \"{$theme->name}\" berhasil diperbarui.");
        } else {
            $theme = WebsiteTheme::create([
                'name' => $request->input('name'),
                'slug' => $slug,
                'folder' => Str::slug($request->input('folder')),
                'description' => $request->input('description'),
                'is_active' => WebsiteTheme::count() === 0,
            ]);
            $this->notifySuccess("Tema baru \"{$theme->name}\" berhasil ditambahkan.");
        }

        WebsiteTheme::clearCache();
        session(['admin_selected_website_theme_id' => $theme->id]);

        return redirect()->route('admin.dukunganaplikasi.konfigurasi-website.index');
    }

    /**
     * Activate a theme.
     */
    public function activateTheme($id)
    {
        $this->authorizeMenuPermission('update', 'dukunganaplikasi/konfigurasi-website');
        $theme = WebsiteTheme::findOrFail($id);

        WebsiteTheme::query()->update(['is_active' => false]);
        $theme->update(['is_active' => true]);

        WebsiteTheme::clearCache();
        session(['admin_selected_website_theme_id' => $theme->id]);

        $this->notifySuccess("Tema \"{$theme->name}\" berhasil diaktifkan untuk Tampilan Website Utama!");

        return redirect()->route('admin.dukunganaplikasi.konfigurasi-website.index');
    }

    /**
     * Store new section for a theme.
     */
    public function storeSection(Request $request)
    {
        $this->authorizeMenuPermission('create', 'dukunganaplikasi/konfigurasi-website');
        $request->validate([
            'website_theme_id' => 'required|exists:website_themes,id',
            'section_name' => 'required|string|max:255',
            'section_file' => 'required|string|max:255',
            'nav_title' => 'nullable|string|max:100',
            'target_id' => 'nullable|string|max:100',
            'orders' => 'nullable|integer',
            'bg_type' => 'nullable|string|max:50',
            'bg_image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        $themeId = $request->input('website_theme_id');
        $sectionName = $request->input('section_name');
        $sectionKey = Str::slug($sectionName);

        $maxOrders = WebsiteSection::where('website_theme_id', $themeId)->max('orders') ?? 0;

        $file = trim($request->input('section_file'));
        if (!Str::endsWith($file, '.blade.php')) {
            $file .= '.blade.php';
        }

        $targetId = trim($request->input('target_id'));
        if (empty($targetId)) {
            $targetId = Str::slug($request->input('nav_title') ?: $sectionKey);
        }

        $bgImage = null;
        $imgW = null;
        $imgH = null;
        $imgOrient = null;

        if ($request->hasFile('bg_image_file')) {
            $fileObj = $request->file('bg_image_file');
            list($imgW, $imgH, $imgOrient) = $this->getImageMeta($fileObj);
            $bgImage = $fileObj->store('sections', 'public');
        }

        $bgColorClasses = [
            'light'     => 'bg-light bg-opacity-30 border-top border-bottom border-light',
            'secondary' => 'bg-body-secondary border-top border-bottom',
            'dark'      => 'bg-dark text-white',
            'primary'   => 'bg-primary text-white',
            'image'     => 'website-section-bg-image text-white',
            'default'   => null,
        ];

        $bgType = $request->input('bg_type', 'default');
        $bgColorClass = $bgColorClasses[$bgType] ?? $request->input('bg_color_class');

        WebsiteSection::create([
            'website_theme_id' => $themeId,
            'section_name' => $sectionName,
            'section_key' => $sectionKey,
            'section_file' => $file,
            'nav_title' => $request->input('nav_title'),
            'target_id' => $targetId,
            'show_in_nav' => $request->has('show_in_nav'),
            'is_active' => $request->has('is_active'),
            'orders' => $request->input('orders', $maxOrders + 1),
            'bg_type' => $bgType,
            'bg_color_class' => $bgColorClass,
            'bg_image' => $bgImage,
            'bg_position_y' => $request->input('bg_position_y', 50),
            'bg_size' => $request->input('bg_size', 'cover'),
            'bg_attachment' => $request->input('bg_attachment', 'scroll'),
            'bg_image_width' => $imgW,
            'bg_image_height' => $imgH,
            'bg_image_orientation' => $imgOrient,
        ]);

        WebsiteTheme::clearCache();
        session(['admin_selected_website_theme_id' => $themeId]);

        $this->notifySuccess("Seksi halaman \"{$sectionName}\" berhasil ditambahkan.");

        return redirect()->route('admin.dukunganaplikasi.konfigurasi-website.index');
    }

    /**
     * Update existing section.
     */
    public function updateSection(Request $request, $id)
    {
        $this->authorizeMenuPermission('update', 'dukunganaplikasi/konfigurasi-website');
        $section = WebsiteSection::findOrFail($id);

        $request->validate([
            'section_name' => 'required|string|max:255',
            'section_file' => 'required|string|max:255',
            'nav_title' => 'nullable|string|max:100',
            'target_id' => 'nullable|string|max:100',
            'orders' => 'nullable|integer',
            'bg_type' => 'nullable|string|max:50',
            'bg_position_y' => 'nullable|integer|min:0|max:100',
            'bg_size' => 'nullable|string|max:50',
            'bg_attachment' => 'nullable|string|max:50',
            'bg_image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        $file = trim($request->input('section_file'));
        if (!Str::endsWith($file, '.blade.php')) {
            $file .= '.blade.php';
        }

        $targetId = trim($request->input('target_id'));
        if (empty($targetId)) {
            $targetId = Str::slug($request->input('nav_title') ?: $section->section_key);
        }

        $bgImage = $section->bg_image;
        $imgW = $section->bg_image_width;
        $imgH = $section->bg_image_height;
        $imgOrient = $section->bg_image_orientation;

        if ($request->hasFile('bg_image_file')) {
            if ($bgImage && \Illuminate\Support\Facades\Storage::disk('public')->exists($bgImage)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($bgImage);
            }
            $fileObj = $request->file('bg_image_file');
            list($imgW, $imgH, $imgOrient) = $this->getImageMeta($fileObj);
            $bgImage = $fileObj->store('sections', 'public');
        }

        $bgColorClasses = [
            'light'     => 'bg-light bg-opacity-30 border-top border-bottom border-light',
            'secondary' => 'bg-body-secondary border-top border-bottom',
            'dark'      => 'bg-dark text-white',
            'primary'   => 'bg-primary text-white',
            'image'     => 'website-section-bg-image text-white',
            'default'   => null,
        ];

        $bgType = $request->input('bg_type', 'default');
        $bgColorClass = $bgColorClasses[$bgType] ?? $request->input('bg_color_class');

        $section->update([
            'section_name' => $request->input('section_name'),
            'section_file' => $file,
            'nav_title' => $request->input('nav_title'),
            'target_id' => $targetId,
            'show_in_nav' => $request->has('show_in_nav'),
            'is_active' => $request->has('is_active'),
            'orders' => $request->input('orders', $section->orders),
            'bg_type' => $bgType,
            'bg_color_class' => $bgColorClass,
            'bg_image' => $bgImage,
            'bg_position_y' => $request->input('bg_position_y', $section->bg_position_y ?? 50),
            'bg_size' => $request->input('bg_size', $section->bg_size ?? 'cover'),
            'bg_attachment' => $request->input('bg_attachment', $section->bg_attachment ?? 'scroll'),
            'bg_image_width' => $imgW,
            'bg_image_height' => $imgH,
            'bg_image_orientation' => $imgOrient,
        ]);

        WebsiteTheme::clearCache();
        session(['admin_selected_website_theme_id' => $section->website_theme_id]);

        $this->notifySuccess("Seksi halaman \"{$section->section_name}\" berhasil diperbarui.");

        return redirect()->route('admin.dukunganaplikasi.konfigurasi-website.index');
    }

    /**
     * Delete section.
     */
    public function destroySection($id)
    {
        $this->authorizeMenuPermission('delete', 'dukunganaplikasi/konfigurasi-website');
        $section = WebsiteSection::findOrFail($id);
        $themeId = $section->website_theme_id;
        $name = $section->section_name;

        $section->delete();

        WebsiteTheme::clearCache();
        session(['admin_selected_website_theme_id' => $themeId]);

        $this->notifySuccess("Seksi halaman \"{$name}\" berhasil dihapus.");

        return redirect()->route('admin.dukunganaplikasi.konfigurasi-website.index');
    }

    /**
     * Toggle active state of section via AJAX/Form.
     */
    public function toggleActiveSection($id)
    {
        $this->authorizeMenuPermission('update', 'dukunganaplikasi/konfigurasi-website');
        $section = WebsiteSection::findOrFail($id);
        $section->update(['is_active' => !$section->is_active]);

        WebsiteTheme::clearCache();

        $statusStr = $section->is_active ? 'diaktifkan' : 'dinonaktifkan';
        $this->notifySuccess("Seksi \"{$section->section_name}\" berhasil {$statusStr}.");

        return redirect()->back();
    }

    /**
     * Reorder sections (Supports AJAX Drag & Drop and Standard Form Submit).
     */
    public function reorderSections(Request $request)
    {
        $this->authorizeMenuPermission('update', 'dukunganaplikasi/konfigurasi-website');
        $orders = $request->input('orders', []);

        if (is_array($orders)) {
            // Check if it's a zero-indexed list of section IDs [id1, id2, id3, ...]
            if (array_is_list($orders)) {
                foreach ($orders as $index => $id) {
                    WebsiteSection::where('id', $id)->update(['orders' => $index + 1]);
                }
            } else {
                // Key-value map [id => orderVal]
                foreach ($orders as $id => $orderVal) {
                    WebsiteSection::where('id', $id)->update(['orders' => (int) $orderVal]);
                }
            }
        }

        WebsiteTheme::clearCache();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Urutan seksi halaman berhasil diperbarui.',
            ]);
        }

        $this->notifySuccess("Urutan seksi halaman berhasil diperbarui.");

        return redirect()->back();
    }

    /**
     * Update background position Y and background options of a section via AJAX.
     */
    public function updateSectionPosition(Request $request, $id)
    {
        $this->authorizeMenuPermission('update', 'dukunganaplikasi/konfigurasi-website');
        $section = WebsiteSection::findOrFail($id);
        $posY = (int) $request->input('bg_position_y', $section->bg_position_y ?? 50);
        $bgSize = $request->input('bg_size', $section->bg_size ?? 'cover');
        $bgAttachment = $request->input('bg_attachment', $section->bg_attachment ?? 'scroll');

        $section->update([
            'bg_position_y' => $posY,
            'bg_size'       => $bgSize,
            'bg_attachment' => $bgAttachment,
        ]);
        WebsiteTheme::clearCache();

        return response()->json([
            'status'        => 'success',
            'message'       => "Pengaturan latar gambar seksi \"{$section->section_name}\" berhasil diperbarui.",
            'pos_y'         => $posY,
            'bg_size'       => $bgSize,
            'bg_attachment' => $bgAttachment,
        ]);
    }

    /**
     * Get Blade script content for a website section.
     */
    public function getSectionScript($id)
    {
        abort_unless(auth()->user()->hasRole('superadmin'), 403, 'Editor kode website hanya tersedia untuk superadmin.');
        $section = WebsiteSection::with('theme')->findOrFail($id);
        $themeFolder = $section->theme->folder ?? 'default';
        $fileName = $section->section_file;
        if (!Str::endsWith($fileName, '.blade.php')) {
            $fileName .= '.blade.php';
        }

        // Clean directory path
        $themeFolder = basename(str_replace(['..', '\\'], '', $themeFolder));
        $fileName = basename(str_replace(['..', '\\'], '', $fileName));

        $relativeFilePath = "views/website/{$themeFolder}/{$fileName}";
        $fullPath = resource_path($relativeFilePath);

        $fileExists = File::exists($fullPath);
        $content = $fileExists ? File::get($fullPath) : '';
        $lastModified = $fileExists ? date('d M Y H:i:s', File::lastModified($fullPath)) : null;
        $fileSize = $fileExists ? File::size($fullPath) : 0;

        return response()->json([
            'status'        => 'success',
            'section_id'    => $section->id,
            'section_name'  => $section->section_name,
            'theme_name'    => $section->theme->name ?? 'Default',
            'theme_folder'  => $themeFolder,
            'file_name'     => $fileName,
            'relative_path' => "resources/{$relativeFilePath}",
            'content'       => $content,
            'file_exists'   => $fileExists,
            'last_modified' => $lastModified,
            'file_size'     => $fileSize,
        ]);
    }

    /**
     * Save Blade script content for a website section via GUI.
     */
    public function saveSectionScript(Request $request, $id)
    {
        abort_unless(auth()->user()->hasRole('superadmin'), 403, 'Editor kode website hanya tersedia untuk superadmin.');
        $section = WebsiteSection::with('theme')->findOrFail($id);
        $themeFolder = $section->theme->folder ?? 'default';
        $fileName = $section->section_file;
        if (!Str::endsWith($fileName, '.blade.php')) {
            $fileName .= '.blade.php';
        }

        // Sanitize to prevent path traversal
        $themeFolder = basename(str_replace(['..', '\\'], '', $themeFolder));
        $fileName = basename(str_replace(['..', '\\'], '', $fileName));

        $dirPath = resource_path("views/website/{$themeFolder}");
        $fullPath = "{$dirPath}/{$fileName}";

        if (!File::isDirectory($dirPath)) {
            File::makeDirectory($dirPath, 0755, true);
        }

        $content = $request->input('content', '');

        // Backup existing file before saving
        try {
            if (File::exists($fullPath)) {
                $backupDir = storage_path("app/blade_backups/{$themeFolder}");
                if (!File::isDirectory($backupDir)) {
                    File::makeDirectory($backupDir, 0755, true);
                }
                $backupFile = "{$backupDir}/" . pathinfo($fileName, PATHINFO_FILENAME) . '_' . date('Ymd_His') . '.blade.php';
                File::copy($fullPath, $backupFile);
            }
        } catch (\Throwable $e) {
            // Non-critical backup logging
        }

        File::put($fullPath, $content);

        // Clear view cache so updates reflect immediately
        try {
            Artisan::call('view:clear');
        } catch (\Throwable $e) {}

        return response()->json([
            'status'        => 'success',
            'message'       => "Script Blade untuk seksi \"{$section->section_name}\" berhasil disimpan!",
            'last_modified' => date('d M Y H:i:s'),
            'file_size'     => strlen($content),
        ]);
    }

    /**
     * Helper to get image dimensions & orientation.
     */
    private function getImageMeta($file)
    {
        if (!$file) return [null, null, null];
        try {
            $info = @getimagesize($file->getRealPath());
            if ($info && isset($info[0]) && isset($info[1])) {
                $w = $info[0];
                $h = $info[1];
                $orient = $w > $h ? 'landscape' : ($h > $w ? 'portrait' : 'square');
                return [$w, $h, $orient];
            }
        } catch (\Throwable $e) {}
        return [null, null, null];
    }
}
