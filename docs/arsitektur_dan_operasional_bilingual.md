# 🌐 Dokumentasi Arsitektur & Operasional Sistem Bilingual (Modular Internationalization i18n)

> **Status Modul:** Implementasi tersedia; akses CRUD terikat permission server-side; kesiapan produksi belum dinilai ulang
> **Lokasi File Dokumentasi:** `docs/arsitektur_dan_operasional_bilingual.md`
> **Route URL:** `/admin/dukunganaplikasi/translation`
> **Controller:** [`App\Http\Controllers\Admin\DukunganAplikasi\TranslationController`](../app/Http/Controllers/Admin/DukunganAplikasi/TranslationController.php)
> **Aset Terpisah (Rule 15):** [`public/assets/css/admin/dukunganaplikasi/translation.css`](../public/assets/css/admin/dukunganaplikasi/translation.css) & [`public/assets/js/admin/dukunganaplikasi/translation.js`](../public/assets/js/admin/dukunganaplikasi/translation.js)
> **Direktori Kamus Modular:** `public/assets/data/translations/id/` & `public/assets/data/translations/en/`
> **Terakhir Diperbarui:** 01 November 2026 20:58 WIB

---

## 📋 1. Pendahuluan & Ringkasan Modul

Modul **Sistem Bilingual (*Modular Internationalization & Translation Engine*)** pada REPALOGIC Dashboard dirancang menggunakan pendekatan **Domain-Driven Modular Translation Dictionaries** dua arah (Bahasa Indonesia `ID` dan Bahasa Inggris `EN`).

Sistem ini memungkinkan alih bahasa antarmuka secara **100% dinamis dan instan tanpa reload halaman** (*zero page reload*) pada seluruh elemen navigasi sidebar, judul modul, header grup, dan label komponen dengan memanfaatkan pasangan **Atribut `data-lang`**, **Kamus JSON Terjemahan Modular**, serta **Pre-Hydration Anti-Flicker**.

**Kontrol akses operasional (v3.7.3):** pengelolaan kamus melalui `TranslationController` memeriksa permission `read`, `create`, `update`, dan `delete` untuk target `dukunganaplikasi/translation` di server. Loader kamus untuk antarmuka tetap membaca berkas terjemahan yang diperlukan.

```
┌─────────────────────────────────────────────────────────────────────────────────────────────────┐
│                           HUB MODULAR BILINGUAL & TERJEMAHAN i18n                               │
├────────────────────────────────┬────────────────────────────────┬───────────────────────────────┤
│ 1. 6 Domain Kamus Modular      │ 2. Parallel i18n Loader Engine │ 3. Auto-Sync Model Listener   │
│ (id/ & en/ Isolated JSONs)     │ (Promise.all Parallel Loading) │ (Menu::saved -> sidebar_menu) │
├────────────────────────────────┼────────────────────────────────┼───────────────────────────────┤
│ 4. Tab-Based Admin Manager     │ 5. Artisan CLI Code Scanner    │ 6. Anti-Flicker & Fallback    │
│ (Per-Domain GUI CRUD Manager)  │ (php artisan menu:lang-sync)   │ (sessionStorage Pre-Hydration)│
└────────────────────────────────┴────────────────────────────────┴───────────────────────────────┘
```

---

## 🏛️ 2. Arsitektur 6 Domain Kamus Modular

Kamus terjemahan tidak lagi disimpan dalam satu berkas monolitik besar, melainkan dipecah secara rapi ke dalam **6 Domain Kamus Terisolasi**:

```
public/assets/data/translations/
├── id/                                 # 🇮🇩 Kamus Bahasa Indonesia
│   ├── sidebar_template.json           # 1. Template bawaan (config/sidenav-template/*.php)
│   ├── sidebar_menu.json               # 2. Menu dinamis database / hasil input GUI Menu
│   ├── topbar.json                     # 3. Komponen Topbar, Notifikasi, Dropdown User
│   ├── auth.json                       # 4. Login, Register, Lock Screen, Reset Sandi
│   ├── customizer.json                 # 5. Theme Customizer, Layout Mode, Warna
│   └── frontpage.json                  # 6. Landing Page, Hero Banner, Seksi Website
├── en/                                 # 🇺🇸 Kamus Bahasa Inggris
│   ├── sidebar_template.json
│   ├── sidebar_menu.json
│   ├── topbar.json
│   ├── auth.json
│   ├── customizer.json
│   └── frontpage.json
├── id.json                             # Master auto-merged (backward compatibility)
└── en.json                             # Master auto-merged (backward compatibility)
```

### 📊 Rincian 6 Domain Kamus Terjemahan

| No | Modul / Domain | Berkas JSON | Sumber Data | Contoh Key Terjemahan |
| :---: | :--- | :--- | :--- | :--- |
| **1** | **Sidebar Template** | `sidebar_template.json` | `config/sidenav-template/*.php` | `apps-ecommerce-products`, `dashboards-crm`, `charts-apex` |
| **2** | **Sidebar Menu Dinamis** | `sidebar_menu.json` | Database (`menus` table) & GUI | `manajemen-pengguna`, `fitur-aplikasi`, `backup-db`, `menu` |
| **3** | **Topbar & Global UI** | `topbar.json` | Komponen bilah atas & header | `topbar-search`, `notifications`, `mark-all-read`, `profile` |
| **4** | **Autentikasi & Akun** | `auth.json` | Layar login, register, reset sandi | `login-title`, `remember-me`, `forgot-password`, `lock-screen` |
| **5** | **Admin Customizer** | `customizer.json` | Panel konfigurasi tema tampilan | `theme-mode`, `dark-mode`, `sidenav-size`, `topbar-color` |
| **6** | **Landing Page & Website** | `frontpage.json` | Domain terpisah yang kini kosong; halaman publik `/` memakai Blade statis bawaan Inspinia dan tidak ikut pemilihan bahasa admin | — |

---

## ⚡ 3. Alur Kerja Parallel Loader Engine (`I18nManager` di `app.js`)

Saat pengguna berpindah bahasa pada dropdown Topbar, sistem mengeksekusi pemuatan paralel menggunakan `Promise.allSettled`:

```mermaid
flowchart TD
    A["Pengguna Klik Bendera Topbar: ID / EN"] --> B["I18nManager.setLanguage"]
    B --> C["Promise.all: Request 6 Berkas JSON Modular Paralel"]

    C --> D1["fetch id/sidebar_template.json"]
    C --> D2["fetch id/sidebar_menu.json"]
    C --> D3["fetch id/topbar.json"]
    C --> D4["fetch id/auth.json"]
    C --> D5["fetch id/customizer.json"]
    C --> D6["fetch id/frontpage.json"]

    D1 & D2 & D3 & D4 & D5 & D6 --> E["Merge Hasil Menjadi Single In-Memory Dictionary"]
    E --> F["Query Seluruh [data-lang], [data-lang-placeholder], [data-lang-title]"]
    F --> G["Mutasi innerText & Atribut DOM Secara Instan (< 5ms)"]
    G --> H["Simpan Preferensi ke sessionStorage __THEME_LANG__"]
```

### Cuplikan Implementasi Loader di [`public/assets/js/app.js`](../public/assets/js/app.js):
```javascript
async loadTranslations() {
    try {
        let p = this.langPath.startsWith('/') || this.langPath.startsWith('http') ? this.langPath : '/' + this.langPath;
        if (!p.endsWith('/')) p += '/';
        const modules = ['sidebar_template', 'sidebar_menu', 'topbar', 'auth', 'customizer', 'frontpage'];
        const results = await Promise.allSettled(
            modules.map(k => fetch(`${p}${this.selectedLanguage}/${k}.json?v=${Date.now()}`).then(res => res.ok ? res.json() : {}))
        );
        let merged = {};
        results.forEach(res => {
            if (res.status === 'fulfilled' && typeof res.value === 'object' && res.value !== null) {
                Object.assign(merged, res.value);
            }
        });
        // Fallback graceful ke root JSON jika modular kosong
        if (Object.keys(merged).length === 0) {
            try {
                let fb = await fetch(`${p}${this.selectedLanguage}.json?v=${Date.now()}`);
                if (fb.ok) merged = await fb.json();
            } catch (err) {}
        }
        return merged;
    } catch (e) {
        return console.error('Translation load error:', e), {};
    }
}
```

---

## ⚙️ 4. Arsitektur Backend & Manajemen Terjemahan Berbasis Tab

Seluruh operasi manajemen kamus bahasa dikendalikan oleh Controller [`TranslationController.php`](../app/Http/Controllers/Admin/DukunganAplikasi/TranslationController.php).

### 4.1 Daftar Endpoint API Modul

| HTTP Method | Route URI | Nama Route | Fungsi & Deskripsi |
| :---: | :--- | :--- | :--- |
| `GET` | `/admin/dukunganaplikasi/translation` | `admin.dukunganaplikasi.translation.index` | Menampilkan tabel terjemahan modular dengan filter Nav Pills Tab per domain. |
| `POST` | `/admin/dukunganaplikasi/translation` | `admin.dukunganaplikasi.translation.store` | Menambahkan key terjemahan ke domain modular spesifik (`id/{module}.json` & `en/{module}.json`). |
| `PUT / PATCH` | `/admin/dukunganaplikasi/translation/{key}` | `admin.dukunganaplikasi.translation.update` | Memperbarui nama key atau nilai teks terjemahan ID & EN pada modul bersangkutan. |
| `DELETE` | `/admin/dukunganaplikasi/translation/{key}` | `admin.dukunganaplikasi.translation.destroy` | Menghapus key terjemahan dari domain modular bersangkutan. |

### 4.2 Auto-Sync Model Hook & Seeder ([`Menu.php`](../app/Models/Admin/DukunganAplikasi/Menu.php))

Ketika menu baru ditambahkan, diubah, atau dihapus di database (baik via form GUI maupun eksekusi Seeder `php artisan db:seed`), model hook lifecycle Eloquent (`saved`, `deleted`) dan method `Menu::syncAllTranslations()` otomatis mengeksekusi sinkronisasi terjemahan ke `sidebar_menu.json` serta master root JSON files secara instan:

```php
// app/Models/Admin/DukunganAplikasi/Menu.php
protected static function booted()
{
    static::saved(function (Menu $menu) {
        static::syncTranslationKey($menu);
    });

    static::deleted(function (Menu $menu) {
        static::syncAllTranslations();
    });
}
```

### 4.3 Dinamisasi Penuh Komponen Navigasi & Tab Browser (Zero Hardcode)
Sistem bilingual pada seluruh level antarmuka kini **100% dinamis** tanpa ada pemetaan statis (*hardcode*):
- **Tab Browser (`<title data-lang="...">` pada [`title-meta.blade.php`](../resources/views/layouts/partials/title-meta.blade.php)):** Menentukan atribut `data-lang` langsung dari record database tabel `menus` (`$matchedMenu->data_lang ?: Str::slug($matchedMenu->name)`). Tab browser otomatis berganti bahasa secara real-time saat pengguna mengganti bahasa di topbar tanpa merusak nama aplikasi.
- **Header & Breadcrumb ([`page-title.blade.php`](../resources/views/layouts/partials/page-title.blade.php)):** Mengambil judul aktif, kategori header, dan hierarki parent langsung dari database `menus` dengan atribut `data-lang` terpadu.
- **Sidebar Menu ([`sidenav.blade.php`](../resources/views/layouts/partials/sidenav.blade.php) & [`SidebarComposer.php`](../app/Http/ViewComposers/SidebarComposer.php)):** Menampilkan `data-lang` grup kategori dan menu anak langsung dari query rekursif tabel `menus`.

### 4.4 SessionStorage Cache Versioning & Auto Purge Engine (Anti-Flicker)
Untuk mencegah terjadinya kedipan teks (*flicker*) akibat browser membaca cache translasi lama di `sessionStorage`, `I18nManager` dilengkapi dengan mekanisme **Versioned Cache Key (`__TRANS_CACHE_v4_${lang}__`)** dan fungsi pembersihan otomatis `purgeOldCaches()`:
1. Saat halaman dimuat, `I18nManager` mendeteksi dan menghapus seluruh key cache `sessionStorage` versi usang yang tidak cocok dengan `cacheVersion`.
2. File JSON translasi diunduh segar dari server dengan parameter cache-busting `?v=timestamp`.
3. Teks breadcrumb dan menu tampil konsisten (*Title Case*) tanpa ada kedipan menjadi huruf kapital dari cache usang.

---

## 🖥️ 5. Antarmuka Pengguna Admin (Tab Navigation & Event Delegation)

Halaman [`translation.blade.php`](../resources/views/admin/dukunganaplikasi/translation.blade.php) didukung oleh aset terpisah:
- **CSS:** [`public/assets/css/admin/dukunganaplikasi/translation.css`](../public/assets/css/admin/dukunganaplikasi/translation.css)
- **JS:** [`public/assets/js/admin/dukunganaplikasi/translation.js`](../public/assets/js/admin/dukunganaplikasi/translation.js)

Dilengkapi:
1. **Modular Tab Pills Bar**: Filter instan antar domain modul (*Semua*, *Sidebar Menu*, *Sidebar Template*, *Topbar*, *Auth*, *Customizer*, *Landing Page*) tanpa reload halaman melalui URL History Sync.
2. **Standard Thead Single-Line**: Mematuhi Rule 8 (`align-middle text-center text-nowrap`).
3. **Form Modal Cerdas**: Dropdown `Modul / Domain Terjemahan` yang otomatis terisi sesuai Tab yang sedang aktif saat tombol *Tambah* ditekan.
4. **Universal SweetAlert2 Integration**: Konfirmasi penghapusan aman menggunakan helper global Rule 9.

---

## 📑 6. Panduan Praktis Menambah & Mengelola Terjemahan

### A. Menambahkan Terjemahan Menu Aplikasi Baru:
1. Buka **Dukungan Aplikasi > Terjemahan Bahasa** (`/admin/dukunganaplikasi/translation`).
2. Pilih Tab **🧭 Sidebar: Menu Dinamis**.
3. Klik **`+ Tambah Key Terjemahan`** (Domain otomatis terisi *Sidebar: Menu Dinamis*).
4. Masukkan **Key Terjemahan (Slug)** (misal: `laporan-harian`).
5. Masukkan teks **Bahasa Indonesia (ID)** & **Bahasa Inggris (EN)**.
6. Simpan. Key langsung tersimpan di `id/sidebar_menu.json` & `en/sidebar_menu.json`!

### B. Menambahkan Terjemahan Label Autentikasi / Topbar:
1. Pilih Tab **🔐 Autentikasi & Akun** atau **🔔 Topbar**.
2. Klik **`+ Tambah Key Terjemahan`**.
3. Masukkan key dan teks terjemahan ID/EN.
4. Pada elemen Blade, cukup sematkan atribut: `<span data-lang="key-anda">Teks Default</span>`.

---

> 📌 **Dokumentasi ini dikelola secara resmi oleh Tim Pengembang REPALOGIC Dashboard.**
> *Sistem Bilingual telah sepenuhnya termodularisasi dan siap digunakan untuk kebutuhan multi-bahasa skala enterprise.*
