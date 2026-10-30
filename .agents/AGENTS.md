# Project Rules & Architecture Guidelines

## 1. Views & Scripts in Vertical Layout (`layouts.vertical`)
- Layout `resources/views/layouts/vertical.blade.php` renders `@yield('content')` and does NOT have `@yield('script')`.
- All JavaScript `<script>` blocks for page-specific views MUST be placed inside `@section('content')` before `@endsection`.
- Do NOT use `@section('script')` as it will be ignored and scripts will not execute.

## 2. Event Delegation for Action Buttons & Modals
- Use Event Delegation for table/modal action buttons (e.g. `document.addEventListener('click', function(e) { const btn = e.target.closest('.btn-action-class'); ... })`).
- This ensures buttons work consistently across pagination, live search filtering, and when icons inside buttons are clicked.

## 3. Autoloading Standard
- Standard classes in `app/` (Controllers, Requests, Models) follow PSR-4 naming and do NOT require `composer dump-autoload` unless namespaces or folders are moved/renamed.

## 4. Modal Form Layout & Natural Page Scrolling
- Modals with large content or permission matrices MUST use clean modal dialog sizes (e.g. `modal-xl`).
- Do NOT use internal vertical scroll containers (`max-height` or `overflow-y: auto`) inside modal bodies. Allow the modal form to flow naturally with the browser's main scrollbar.

## 5. Spatie Permission Matrix Table Standard
- For Role & Access assignment forms, display Spatie permissions in a Matrix Table layout:
  - Columns: `MODUL / FITUR`, `CREATE`, `READ`, `UPDATE`, `DELETE`, `LAINNYA`, `SEMUA`.
  - Modules are grouped by Menu & Sub-Menu with level indicators (`Menu Utama`, `Sub: ...`) and target route badges (`manajemenpengguna/roles`).
  - High-contrast checkbox styling: `border: 2px solid #475569 !important`, `width: 1.25em; height: 1.25em`.
  - Top-right `Pilih Semua Permission` header checkbox + per-row `SEMUA` column checkboxes.

## 6. Safe JSON Serialization for Grouped Eloquent Collections
- When passing Eloquent collections that have been grouped (`->groupBy(...)`) to Blade `@json()`, ALWAYS chain `->values()` (e.g. `@json($collection->values())`).
- Reason: `groupBy()` preserves non-sequential database keys (e.g. `{"4": {...}, "12": {...}}`), causing JavaScript to parse it as an Object instead of an Array. This leads to `NaN` errors when indexing `collection[0]`.
- In JavaScript, always use `Array.isArray()` or `Object.values()` as a fallback before accessing index `[0]`.

## 7. Forbidden Custom Dataset Attribute `data-target`
- NEVER use `data-target="..."` as a custom data attribute on action buttons or non-numeric HTML elements.
- Reason: The global theme script `app.js` contains `initCounter()` which searches for ALL elements matching `[data-target]`. It attempts to parse `parseFloat(attr)` and animates the element's `innerText` to `NaN` if the attribute string is non-numeric.
- Use `data-module="..."`, `data-role="..."`, or `data-menu="..."` instead.

## 8. Table Header Alignment & Single-Line Formatting Standard
- ALL table headers (`<thead>`) across all pages, DataTables, and modal tables MUST be centered vertically and horizontally with single-line formatting.
- Always apply `align-middle text-center text-nowrap` to `<thead class="...">`, `<tr class="...">`, and individual `<th>` tags.
- This prevents header text from wrapping onto multiple lines and ensures uniform, clean table styling.

## 9. SweetAlert2 Universal Notification & Confirmation Standard
- NEVER use native browser `alert('...')` or `confirm('...')` popups.
- Standard submit confirmations on HTML forms MUST use the `data-confirm="..."` attribute on `<form data-confirm="Pesan konfirmasi...">`, which is automatically intercepted by the global listener in `layouts/partials/notifications.blade.php`.
- For JavaScript & AJAX interactions, always use the global SweetAlert2 helpers exposed on `window` (defined in `layouts/partials/notifications.blade.php`):
  - `window.showSuccess(message, { reload: true|false, timer: 3000 })`: Displays a success popup with an animated progress bar and an OK button. Set `{ reload: true }` to automatically reload the page when confirmed or after the timer ends.
  - `window.showError(message, title)`: Displays an error modal with Bootstrap `btn-danger`.
  - `window.showWarning(message, title)`: Displays a warning modal with Bootstrap `btn-warning`.
  - `window.showConfirm({ title, text, isDanger: true|false, onConfirm: () => { ... } })`: Displays a confirmation modal with 12px button gap and executes `onConfirm` callback.
  - `window.showToast(message, type = 'success', duration = 3000)`: Displays a non-blocking toast at the top-end of the screen.
- Never write verbose ad-hoc `Swal.fire({...})` blocks on individual blade view pages. Always use these standardized global helpers.

## 10. Module Directory Hierarchy & Flat View Naming Standard
- All classes and views for a module MUST follow a consistent folder hierarchy across `Controllers`, `Requests`, `Models`, and `views`:
  - Controllers: `app/Http/Controllers/Admin/{Kelompok}/{Modul}Controller.php`
  - Form Requests: `app/Http/Requests/Admin/{Kelompok}/{Modul}Request.php`
  - Models: `app/Models/Admin/{Kelompok}/{Modul}.php`
  - Views: `resources/views/admin/{kelompok}/{modul}.blade.php`
- Do NOT create a subfolder with `index.blade.php` for admin page views (e.g. use `resources/views/admin/dukunganaplikasi/translation.blade.php`, NOT `resources/views/admin/dukunganaplikasi/translation/index.blade.php`).
- Supporting modals, form elements, and guide components MUST be placed inside the `resources/views/admin/{kelompok}/partials/` folder (e.g. `translation_form.blade.php`, `bilingual_guide_modal.blade.php`).

## 11. Mandatory Changelog, Release History & Semantic Versioning (SemVer) Standard
- **Semantic Versioning Principles (`vMAJOR.MINOR.PATCH`)**:
  - 🔴 **MAJOR (`vX.0.0`)**: **Pembaharuan Total / Rombak Arsitektur** — Perubahan skala besar, perombakan basis data inti, transisi arsitektur, atau perubahan tidak kompatibel mundur (*breaking changes*).
  - 🔵 **MINOR (`v3.X.0`)**: **Fitur Baru & Modul Tambahan** — Penambahan fungsionalitas, modul baru, atau kemampuan fitur yang tetap kompatibel mundur (*backward-compatible*).
  - 🟢 **PATCH (`v3.0.X`)**: **Perbaikan Bug & Optimasi** — Pembenahan galat (*bugfix*), perbaikan minor responsivitas UI/UX, penyesuaian style, atau patch performa/keamanan kecil.
- **Mandatory Release Workflow**: Whenever new features are added, updated, or modified, and before performing a git push or tag release:
  1. Update `APP_VERSION` in `.env`, `.env.example`, and `config/app.php` according to SemVer rules.
  2. Add the timeline entry in `resources/views/template/documentation/changelog.blade.php` with exact timestamp (YYYY-MM-DD HH:mm WIB) AND **MANDATORY SemVer Release Type Badge** (e.g. `<span class="badge bg-info-subtle text-info border border-info-subtle fw-semibold fs-xs"><i class="ti ti-sparkles me-1"></i>Minor Release (Fitur Tambahan)</span>`).
  3. Add the release entry to the Release History table in `docs/riwayat_release_dan_tag.md` with the dedicated **Tipe Rilis** column (🔴 Major / 🔵 Minor / 🟢 Patch).
  4. Create an annotated git tag matching the version (e.g. `git tag -a v3.4.0 -m "Release v3.4.0: ..."`) and push to remote repository.

## 12. Card Header Color & Widget Styling Standard
- ALL main widget card headers (`<div class="card-header">`) across all pages MUST follow standardized theme styling:
  - Main Settings / Primary Action Widget Headers MUST use `class="card-header bg-primary text-white py-3"` with white title text (`<h5 class="card-title text-white mb-0">`).
  - Data / Content / Neutral Widget Headers MUST use clean white background (`class="card-header bg-white py-3"`).
  - Do NOT use generic `bg-light` for primary card headers.

## 13. Website Dynamic Theme Section View Standardization
- All theme section Blade views in `resources/views/website/{folder}/{file}.blade.php` MUST use neutral outer section tags (`<section class="section-custom" id="{target_id}">`).
- Do NOT hardcode background colors (`bg-light`, `bg-dark`, `bg-primary`) or inline `style="background-image: ..."` directly on the section root element inside Blade views.
- Do NOT hardcode text color overrides (`text-white`, `text-dark`) directly on main section title tags (`<h2>`, `<p>`). Use standard typography elements so text colors automatically adapt when background style changes (light vs dark/image).
- For internal content cards, use standard Bootstrap `.card` elements. The system automatically preserves dark readable text inside cards even when section background is set to dark or background-image.
- Background colors, borders, and custom background images are dynamically managed via the `website_sections` table database (`bg_type`, `bg_color_class`, `bg_image`) and wrapped by `welcome.blade.php`.
- Target anchor IDs (`id="{target_id}"`) MUST be present on the outer `<section>` tag to ensure smooth navbar scrolling.

## 14. Icon and Label Spacing Standard
- ALL icons (`<i>`, `<svg>`, etc.) paired with text labels, buttons, badges, table headers, info lists, or card descriptions MUST have explicit, visible spacing (e.g. `me-1.5`, `me-2`, or flex container with `gap-2`).
- Never place icons flush against text labels without margin or spacing.

## 15. External Page Assets (CSS & JS) Separation Standard
- All custom styles and JavaScript logic for admin pages MUST be separated into dedicated external `.css` and `.js` files in `public/assets/`:
  - CSS Path: `public/assets/css/admin/{kelompok}/{modul}.css` (or `public/assets/css/admin/{modul}.css` for top-level admin pages).
  - JS Path: `public/assets/js/admin/{kelompok}/{modul}.js` (or `public/assets/js/admin/{modul}.js` for top-level admin pages).
  - The asset filenames MUST mirror the Blade view filename (e.g. `fitur-aplikasi.blade.php` $\rightarrow$ `fitur-aplikasi.css` & `fitur-aplikasi.js`).
- **Blade File Cleanliness**:
  - Do NOT write large inline `<style>...</style>` or `<script>...</script>` blocks inside Blade views.
  - Blade views should focus purely on markup, layout, and component includes.
- **Asset Inclusion Syntax**:
  - CSS Link: Place at the very beginning of `@section('content')`:
    ```html
    @section('content')
        <link href="{{ asset('assets/css/admin/{kelompok}/{modul}.css') }}" rel="stylesheet" type="text/css" />
        ...
    ```
  - JS Script: Place at the very end of `@section('content')` before `@endsection`:
    ```html
        ...
        <script src="{{ asset('assets/js/admin/{kelompok}/{modul}.js') }}"></script>
    @endsection
    ```
- **Dynamic Backend Data Bridge (Blade $\rightarrow$ External JS)**:
  - If external JS requires dynamic server data (e.g. auth user ID, initial counts, route URLs), pass it via a compact bridge object before the script tag:
    ```html
    <script>
        window.ModuleNameConfig = {
            userId: {{ auth()->id() }},
            routes: {
                fetchData: "{{ route('admin.modul.fetch') }}",
                storeData: "{{ route('admin.modul.store') }}"
            }
        };
    </script>
    <script src="{{ asset('assets/js/admin/{kelompok}/{modul}.js') }}"></script>
    ```
  - For CSRF token in fetch/AJAX:
    ```javascript
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    ```

## 16. Card Header Action Buttons & Mobile Responsive Icon-Only Standard
- **Right Alignment**: Action buttons inside `<div class="card-header">` MUST always be aligned to the far right edge of the card header (`d-flex justify-content-between align-items-start` with the button container having `ms-auto flex-shrink-0 text-nowrap`).
- **Mobile Responsive Icon-Only**:
  - On mobile/small screens (`< md`), the text inside card header buttons MUST be hidden using `<span class="d-none d-md-inline">Button Text</span>` so that only the icon remains visible.
  - The icon margin MUST adapt responsively: `class="ti ti-... me-0 me-md-1.5"`.
  - All action buttons MUST have a hover description via the HTML `title="Button Text"` attribute so that hovering over the button shows its description.

## 17. Clean URL & Hashtag-Free Tab Navigation Standard
- **Forbidden Anchor Hash for Tabs**:
  - NEVER use anchor tags with hash targets (`<a href="#tab-id" data-bs-toggle="tab">`) for tab switching.
  - Using `href="#..."` appends unsightly hashtag fragments (`#tab-name`) to the browser address bar and history, cluttering the URL and triggering unwanted anchor jumps.
- **Standard Button Tab Markup**:
  - ALL tab and pill navigation elements (`<ul class="nav nav-tabs ...">`, `<ul class="nav nav-pills ...">`) across all pages and modals MUST use button elements with `data-bs-target`:
    ```html
    <li class="nav-item" role="presentation">
        <button type="button" class="nav-link active" id="tab-id-btn" data-bs-toggle="tab" data-bs-target="#tab-id" role="tab" aria-controls="tab-id" aria-selected="true">
            <i class="ti ti-... me-1.5"></i>
            <span>Nama Tab</span>
        </button>
    </li>
    ```
- **Hashtag-Free Tab State Persistence**:
  - If a page requires tab persistence across reloads or form submissions, store the tab selector in `localStorage` or `sessionStorage` (e.g. `localStorage.setItem('active_module_tab', target)`).
  - NEVER use `history.replaceState(null, null, '#tab-id')`, `history.pushState`, or `window.location.hash = '#tab-id'`.
  - The browser URL in the address bar MUST always remain completely clean (e.g. `/admin/dukunganaplikasi/fitur-aplikasi`, NOT `/admin/dukunganaplikasi/fitur-aplikasi#tab-settings`).
## 18. Mobile Responsive Tab Navigation Standard (Icon & Count Only)
- For all tab and pill navigation elements (`<ul class="nav nav-tabs ...">`, `<ul class="nav nav-pills ...">`):
  - **Desktop (`≥ md`)**: Tabs display `Icon + Label Teks + Badge Angka (jika ada)`.
  - **Mobile (`< md`)**: Label teks tab WAJIB disembunyikan menggunakan `<span class="d-none d-md-inline">Label Teks</span>`.
  - Hanya **Icon** dan **Badge Angka** (misal: `<span class="badge bg-primary-subtle text-primary ms-1 font-monospace">6</span>`) yang tampil di mobile, menjaga tab tetap ringkas, sejajar, dan tidak pecah/meluap ke luar layar.
  - Margin icon menyesuaikan secara responsif: `class="ti ti-... me-0 me-md-1.5"`.
  - Tombol tab WAJIB memiliki atribut `title="Nama Tab (Jumlah)"` untuk aksesibilitas dan tooltip.

## 19. Mobile Responsive Card Header Layout Standard (Centered Multi-Line Sequence)
- SEMUA judul dan konten di dalam `<div class="card-header">` pada dashboard dan halaman modul WAJIB mendukung tata letak responsif bertingkat yang rapi:
  - **Desktop (`≥ md`)**: Berjajar horizontal menyamping (`d-flex flex-md-row align-items-center justify-content-md-start text-md-start gap-2` / `gap: 0.5rem - 0.65rem`). Icon berada di kiri dan **terpusat vertikal (*vertical center*)** terhadap blok teks (judul & sub-judul/badge), dengan jarak icon-ke-teks yang rapat dan proporsional.
  - **Mobile (`< md`)**: Otomatis tersusun vertikal beberapa baris di posisi tengah (**Center / Multi-line**):
    - Kontainer card-header: `class="card-header ... d-flex flex-column flex-md-row align-items-center text-center text-md-start gap-1 gap-md-2"`.
    - Jarak vertikal elemen di mode mobile WAJIB dikontrol rapat (`gap: 0.35rem !important` / ~5px) agar tidak ada baris kosong atau celah berlebih akibat CSS default template.
    - **Urutan Elemen Hierarki di Mode Mobile/HP**:
      1. **Icon**: Terpusat di atas judul (`class="ti ti-... me-0 me-md-1.5 fs-20 fs-md-16 mb-1 mb-md-0"`).
      2. **Judul**: Teks judul terpusat (`<span>Judul Card</span>` atau `<h6 class="card-title ...">`).
      3. **Deskripsi / Badge**: Teks sub-judul atau badge status/counter terpusat di bawah judul.
      4. **Tombol / Action / Search**: Tombol aksi atau form search otomatis melebar penuh (**Full Button/Width**) pada mode mobile melalui media query CSS responsif (`@media (max-width: 767.98px) { .card-header .btn { width: 100% !important; margin-top: 0.5rem; } }`), dan tetap berukuran normal (*auto-width*) di sisi kanan pada mode desktop. Jangan gunakan kelas `w-100` langsung pada tag HTML button agar tidak merusak tampilan desktop.

## 20. Mobile Responsive Modal Action Buttons Standard (Full-Width Button)
- SEMUA tombol aksi pada footer modal (`<div class="modal-footer">`) di seluruh modul dan dialog WAJIB mendukung tata letak responsif penuh:
  - **Desktop (`≥ sm` / `≥ md`)**: Tombol aksi berjajar rapi secara horizontal di sebelah kanan (*auto-width*, `justify-content-end gap-2`).
  - **Mobile (`< sm` / `< md`)**: Tombol aksi otomatis melebar penuh (**Full Button / 100% Width**) dan tersusun bertingkat vertikal:
    - **Kontainer Footer Modal**: Menggunakan `class="modal-footer ... d-flex flex-column-reverse flex-sm-row justify-content-end gap-2"`.
    - **Urutan Tombol di Mobile**: Tombol aksi utama (*Submit / Simpan / Terapkan / Konfirmasi*) berada di posisi **atas** (fokus aksi utama), sedangkan tombol sekunder (*Batal / Tutup*) berada di **bawahnya**.
    - **Penerapan CSS Responsif**: Aturan full-width tombol WAJIB dikontrol melalui CSS media query (`@media (max-width: 767.98px) { .modal-footer .btn { width: 100% !important; margin: 0 !important; } }`). Jangan menyematkan class `w-100` langsung pada tag HTML `<button>` di view Blade agar tampilan desktop tidak rusak atau ikut melebar.

## 21. Preservation of Module Functionality During Style Refactoring
- Ketika diminta untuk mengubah/memperbaiki tampilan, layout, atau responsivitas mobile/desktop pada suatu modul:
  - **DILARANG KERAS merusak atau mengubah fungsionalitas logika yang ada** (CRUD, submit form, AJAX save, data populating, validasi backend, dsb).
  - Pastikan seluruh input form, atribut `name`, `id`, `value`, event listener, dan interaksi backend tetap berjalan 100% normal seperti sebelum refactoring style.

## 22. Native Template & Bootstrap Styling Standard (Zero Redundant CSS)
- Utamakan selalu penggunaan kelas bawaan **Bootstrap 5** (e.g. `row`, `col-*`, `g-3`, `gap-*`, `d-flex`, `card`, `form-control`, `mb-*`, `border`, `bg-*`) atau komponen template bawaan proyek.
- **JANGAN SEKALI-KALI membuat custom CSS baru yang rumit** jika hal tersebut dapat diselesaikan secara rapi dan standar menggunakan utility class bawaan Bootstrap atau Inspinia/template proyek.

## 23. DataTables Server-Side AJAX, Compact Counter & Responsive Accordion Standard
- **Server-Side AJAX Processing**:
  - SEMUA tabel data utama wajib menggunakan **Yajra DataTables Server-Side AJAX** (`processing: true, serverSide: true`).
  - DILARANG menggunakan paginasi manual Blade yang menyebabkan reload halaman penuh dan mengubah URL menjadi `?page=X`.
- **Format Info Jumlah Entri Ringkas (*Compact Info Counter*)**:
  - Konfigurasi `language.info` pada DataTable WAJIB menggunakan format ringkas standar:
    ```javascript
    info: '<span class="text-muted fs-12"><span class="fw-semibold text-dark">_START_</span> - <span class="fw-semibold text-dark">_END_</span> <span class="text-muted">/ total</span> <span class="fw-semibold text-dark">_TOTAL_</span></span>',
    infoEmpty: '<span class="text-muted fs-12">0 entri</span>',
    infoFiltered: '<span class="text-muted fs-11">(difilter dari _MAX_ total entri)</span>',
    ```
- **Penataan Kontrol & Paginasi (Desktop Kanan vs Mobile Tengah)**:
  - **Desktop (`≥ md`)**: Info entri di kiri (`dt-layout-start`), tombol navigasi paginasi berada di **ujung kanan** (`dt-layout-end`, `justify-content: flex-end; margin-left: auto;`).
  - **Mobile (`< md`)**: Info entri di baris pertama terpusat (`text-align: center`), tombol navigasi paginasi di baris kedua **terpusat di tengah** (`justify-content: center; width: 100%;`).
- **Responsive Akordeon Mobile (`responsive: true` dengan Toggle `▶`)**:
  - Gunakan ekstensi DataTables Responsive dengan `responsive: { details: { type: 'inline' } }`.
  - **Prioritas Kolom (*Responsive Priority*)**:
    - Kolom `No` dan kolom identitas utama (misal: `Waktu & Tanggal` / `Nama`) WAJIB diset `responsivePriority: 1` agar di mode mobile selalu tampil bersamaan tanpa perlu refresh halaman.
    - Kolom tombol `Aksi` diset `responsivePriority: 2` atau `3`.
    - Kolom sekunder lainnya diberi prioritas berurutan (`4`, `5`, `6`, dst.) yang akan terlipat rapi ke dalam panah akordeon `▶` di mobile.
  - JANGAN membungkus tabel dengan `<div class="table-responsive">` saat menggunakan mode responsive akordeon, agar navigasi paginasi dan info entri tidak ikut bergeser keluar layar (*off-screen*).
  - JANGAN menulis inline `style="width: ...px"` langsung pada tag `<th>` di Blade; tentukan lebar kolom di konfigurasi JS `columns` (misal: `width: '45px'`).
- **Kalkulasi Ulang Responsif Otomatis (*Resize Recalculation*)**:
  - WAJIB menyertakan listener resize jendela pada script modul:
    ```javascript
    let resizeTimer;
    window.addEventListener('resize', function () {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function () {
            if (dataTable) {
                if (typeof dataTable.columns === 'function') dataTable.columns.adjust();
                if (dataTable.responsive && typeof dataTable.responsive.recalc === 'function') dataTable.responsive.recalc();
            }
        }, 30);
    });
    ```

## 24. Direct Execution & Zero Unsolicited Over-Analysis Standard (Prinsip Eksekusi Langsung & Fokus)
- **Eksekusi Langsung & Tepat Sasaran (*Pinpoint & Direct Action*)**:
  - Ketika pengguna memberikan instruksi untuk melakukan perubahan spesifik (misalnya: mengubah ukuran, tinggi/lebar, style CSS, teks label, atau posisi elemen), asisten WAJIB langsung menuju target baris kode/file yang bersangkutan dan melakukan perubahan tanpa berbelit-belit.
- **Larangan Analisa Melebar yang Tidak Perlu (*No Sprawling / Over-Analysis*)**:
  - DILARANG KERAS melakukan audit, penelusuran, atau pengubahan file/komponen lain (Controller, Model, Migration, Database Seeder, atau skrip uji coba) yang sama sekali tidak ada kaitannya langsung dengan elemen yang diminta diubah.
  - Jangan menghabiskan waktu berputar-putar dalam analisa yang tidak produktif dan membuat pengguna menunggu lama.
- **Analisa Hanya Dilakukan Jika Diminta Eksplisit (*Analysis Only On Explicit Demand*)**:
  - Analisa menyeluruh, investigasi arsitektur, atau perbandingan logika sistem HANYA dilakukan jika pengguna secara gamblang memerintahkan untuk menganalisa (contoh: *"analisa dulu..."*, *"tolong cari tahu kenapa..."*, *"cek alurnya..."*).
  - Jika tidak ada perintah analisa dari pengguna, langsung terapkan perubahan secara cepat, praktis, dan terarah (*lean, fast & practical*).


