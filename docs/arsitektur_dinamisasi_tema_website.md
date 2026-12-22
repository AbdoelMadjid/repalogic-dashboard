# Penghentian Modul Konfigurasi Website

Modul Konfigurasi Website dan tema Education dihapus pada rilis `v3.7.6`.

Halaman utama `/` sekarang memuat langsung `resources/views/website/default/index.blade.php`, yaitu landing page statis bawaan template Inspinia. Konten section dan navigasinya ditentukan oleh Blade, tanpa tabel tema atau konfigurasi admin.

Route admin `/admin/dukunganaplikasi/konfigurasi-website`, controller, view, aset, route multipage Education, dan tabel `website_themes`/`website_sections` sudah dihapus. Migration `2026_12_22_170000_drop_website_theme_tables` membersihkan tabel lama dan file background yang terdaftar pada section.
