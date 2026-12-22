# Konfigurasi Welcome Inspinia

Modul tema multi-website dan tema Education dihapus pada rilis `v3.7.6`. Pada `v3.7.7`, menu Konfigurasi Website digunakan kembali khusus untuk mengatur landing page bawaan Inspinia.

Halaman utama `/` memuat `resources/views/website/default/index.blade.php`. Setiap section terkait dengan satu item menu. Sakelar visibilitas menu mengatur apakah menu dan section tampil, sedangkan satu urutan dipakai oleh menu desktop, menu mobile, dan section welcome.

Daftar section berasal dari file Blade bawaan Inspinia dan disimpan di tabel `welcome_sections`. Untuk menambah section kustom, buat file `welcome-section-nama.blade.php` di `resources/views/website/default/partials/` dengan elemen section ber-ID `nama`. Panel mendeteksi file baru itu dan mendaftarkannya ke halaman welcome. Migration `2026_12_22_180000_create_welcome_sections_table` membuat konfigurasi bawaan untuk instalasi baru maupun deployment.

## Alur Menambahkan Section Welcome

1. Buat file baru pada `resources/views/website/default/partials/` dengan pola `welcome-section-<nama>.blade.php`. Bagian `<nama>` hanya boleh berisi huruf kecil, angka, dan tanda hubung. Contoh: `welcome-section-keunggulan.blade.php`.
2. Bungkus konten file dengan elemen `<section class="section-custom" id="keunggulan">`. Nilai `id` harus sama persis dengan `<nama>` pada nama file agar tautan navigasi menuju section yang benar.
3. Commit/push/deploy file Blade tersebut bersama kode aplikasi. File harus tersedia di server sebelum didaftarkan.
4. Buka **Admin → Dukungan Aplikasi → Konfigurasi Website → Menu & Section**. File yang belum terdaftar akan muncul pada pilihan **File Section**. Pilih file lalu tekan **Tambahkan Section**.
5. Section baru masuk ke daftar pengaturan. Atur label menu dan nomor urutnya, lalu centang **Tampilkan menu & section** dan tekan **Simpan Pengaturan**.

Sistem membaca file yang tersedia setiap halaman konfigurasi dibuka. Pendaftaran menyimpan metadata file ke `welcome_sections`; isi Blade tetap menjadi sumber tampilan section. Section yang ditampilkan muncul sebagai menu desktop dan mobile, dan posisinya di halaman mengikuti nomor urut. Jika visibilitas dimatikan, menu dan section sama-sama tidak ditampilkan. File yang sudah terdaftar tidak muncul lagi pada pilihan tambah.

### Contoh File Section

```blade
<section class="section-custom" id="keunggulan">
    <div class="container py-5">
        <h2>Keunggulan Layanan</h2>
        <p>Isi section welcome Anda.</p>
    </div>
</section>
```

Ikuti standar section pada `.agents/AGENTS.md`: root section memakai class `section-custom`, memiliki ID yang cocok dengan key, dan tidak menetapkan warna atau background root secara hardcode. Untuk mengubah isi section yang sudah terdaftar, edit file Blade-nya; label, urutan, dan visibilitasnya diatur dari tab **Menu & Section**.

Logo welcome dikelola terpisah melalui tabel `welcome_settings`: logo header dan footer masing-masing memiliki pilihan mode gelap dan terang. Pengaturan ini tidak mengubah logo dashboard yang dikelola di Profil Aplikasi. Konten footer berada di `welcome_footer_groups` dan `welcome_footer_links`; administrator dapat membuat grup sosial atau menu, menambah tautan, mengubah label/URL/ikon, mengatur urutan, dan menyembunyikan grup atau item. Migration `2026_12_22_190000_create_welcome_branding_and_footer_tables` membuat pengaturan logo dan mengisi grup footer bawaan.

Pada `v3.8.0`, `welcome_settings` juga menyimpan identitas landing (judul halaman, metadata SEO, favicon, dan bahasa) serta teks dan tautan tombol Hero. Nilai identitas dapat diisi terpisah dari Profil Aplikasi; jika kosong, halaman memakai fallback yang sudah ada. Migration `2026_12_22_200000_add_welcome_identity_and_hero_content` menambah kolom-kolom tersebut.

Seeder `WelcomeLandingSeeder` mengisi identitas welcome, logo Inspinia bawaan, konten Hero, section, grup footer, dan tautan yang belum ada. Nilai `welcome_settings` yang kosong diisi dengan default, sedangkan nilai yang sudah diatur administrator tetap dipertahankan. Konten link bawaan hanya dibuat saat grup tersebut masih kosong, sehingga menjalankan `php artisan db:seed --class=WelcomeLandingSeeder` berulang kali tidak menimpa konfigurasi admin. `DatabaseSeeder` juga memanggil seeder ini.

Pengaturan welcome disajikan dalam tab vertikal Logo, Identitas & Hero, Menu & Section, dan Footer. Tab aktif disimpan di browser agar tetap terbuka setelah form disimpan.

Hero mendukung upload ilustrasi sendiri dan teks alternatif; bila tidak ada gambar yang disimpan, template memakai `assets_default/images/dashboard-1.png`. Tombol **Pratinjau** di tab Identitas & Hero membuka landing welcome di tab baru dan mengirim nilai form yang belum disimpan dari jendela admin. Pratinjau hanya mengubah tampilan tab baru di browser; pengaturan baru tersimpan setelah tombol simpan digunakan. File gambar baru juga dapat dilihat di pratinjau sebelum diunggah ke penyimpanan.

Footer menampilkan satu logo pada kolom brand agar varian logo terang dan gelap tidak tampil bersamaan. Link pada setiap grup footer ditata dua kolom.

Pilihan bahasa pada identitas welcome menerapkan bahasa Indonesia atau Inggris untuk teks template yang tersedia di kamus, termasuk navigasi, section Inspinia, form kontak, dan label footer bawaan. Teks khusus administrator yang tidak ada di kamus tetap ditampilkan sesuai nilai yang diisi.
