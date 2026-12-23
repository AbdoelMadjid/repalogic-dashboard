# Panduan Wajib Ganti Password

> **Modul:** Autentikasi dan Profil Pengguna  
> **Status:** Diimplementasikan  
> **Route tujuan:** `/admin/profil-pengguna?tab=password`  
> **Tab tujuan:** `Edit Password`

## Tujuan dan perilaku

Pengguna yang masuk dengan password default atau password yang ditetapkan admin saat reset diarahkan ke tab **Edit Password**. Pengingat navigasi dapat ditunda: **Tidak sekarang** meneruskan pengguna ke halaman yang dipilih, dan klik tautan internal berikutnya menampilkan pengingat lagi. Setelah password berhasil diganti, pengingat berhenti.

Pengingat ini tidak mengunci akses route secara server-side. Tautan logout tetap dapat digunakan kapan saja. Pengguna yang membuka URL secara langsung juga tidak diblokir; penjagaan berlaku saat tautan internal diklik.

## State akun

Tabel `users` memiliki kolom boolean `must_change_password` dengan default `false`, dicast menjadi boolean di model `User`.

| Peristiwa | Nilai state |
| --- | --- |
| Akun lama dengan password selain `password*` saat migration | `false` |
| Akun lama yang hash-nya cocok dengan `password*` saat migration | `true` |
| Akun baru admin/import dengan password default `password*` | `true` |
| Registrasi mandiri dengan password selain `password*` | `false` |
| Reset password admin ke `password*` | `true` |
| Admin mengganti password akun melalui form manajemen pengguna | `true` |
| Reset mandiri melalui token email berhasil | `false` karena pengguna memilih password baru saat proses reset |
| Pengguna berhasil mengubah password lewat tab profil atau form standar akun | `false` |
| Validasi gagal | Tidak berubah |

Migration `2026_12_23_000001_add_must_change_password_to_users_table.php` menambahkan kolom dan menandai akun lama yang password hash-nya cocok dengan `password*`. Password plaintext tidak ditulis ke log, session, atau frontend.

## Alur login

```mermaid
flowchart TD
    A[Pengguna mengirim kredensial] --> B{Password valid?}
    B -- Tidak --> C[Tampilkan error login]
    B -- Ya --> D{2FA aktif?}
    D -- Ya --> E[Verifikasi kode 2FA]
    D -- Tidak --> F[Login berhasil]
    E --> F
    F --> G{must_change_password aktif?}
    G -- Ya --> H[Arahkan ke Profil Pengguna tab Edit Password]
    G -- Tidak --> I[Lanjutkan intended URL atau dashboard]
```

Login biasa memeriksa state di `AuthenticatedSessionController::store()`. Login 2FA memeriksanya setelah challenge berhasil di `TwoFactorAuthenticatedSessionController::store()`.

## Alur klik navigasi

Guard global dimuat dari layout vertical dan horizontal melalui `password-change-guard-config.blade.php`. Bridge layout mengirim boolean state akun dan URL tab Edit Password ke `password-change-guard.js`.

1. Listener capture menerima klik pada tautan internal same-origin.
2. Jika `must_change_password` bernilai `false`, tautan berjalan normal.
3. Jika bernilai `true`, navigasi ditahan dan helper `showConfirm()` menampilkan:
   - **Ya, ganti password** membuka tab Edit Password.
   - **Tidak sekarang** meneruskan URL yang tadi diklik.
4. Pilihan tunda tidak disimpan. Karena state akun tetap aktif, klik navigasi berikutnya akan menampilkan pengingat lagi.
5. Tautan logout, eksternal, download, anchor dalam halaman, dan tautan langsung ke tab Edit Password dikecualikan.

## Transisi state password

- Admin reset password melalui `UserController::resetPassword()` mengatur flag menjadi `true` bersamaan dengan hash password baru.
- Pembuatan akun admin dan import mengatur flag jika password awal yang dipasang adalah `password*`.
- Saat admin mengganti password lewat pengelolaan akun, akun ditandai kembali wajib ganti.
- Form tab Edit Password memvalidasi password saat ini, password baru, dan konfirmasi. Sesudah hash baru tersimpan, `ProfilPenggunaController::updatePassword()` menghapus flag.
- Form password standar akun juga menghapus flag setelah berhasil.
- Reset mandiri melalui email menyimpan password pilihan pengguna dan mengatur flag `false`.

## Berkas terkait

- Migration: `database/migrations/2026_12_23_000001_add_must_change_password_to_users_table.php`
- Model state: `app/Models/User.php`
- Login biasa: `app/Http/Controllers/Auth/AuthenticatedSessionController.php`
- Login 2FA: `app/Http/Controllers/Auth/TwoFactorAuthenticatedSessionController.php`
- Reset token email: `app/Http/Controllers/Auth/NewPasswordController.php`
- Form password standar: `app/Http/Controllers/Auth/PasswordController.php`
- Form profil: `app/Http/Controllers/Admin/ProfilPenggunaController.php`
- Pembuatan/reset admin dan import: `app/Http/Controllers/Admin/ManajemenPengguna/UserController.php`
- Layout bridge: `resources/views/layouts/partials/password-change-guard-config.blade.php`
- Guard navigasi global: `public/assets/js/admin/password-change-guard.js`

## Verifikasi manual

1. Jalankan migration database.
2. Login menggunakan akun dengan flag `true`; pastikan diarahkan ke tab Edit Password, termasuk untuk akun 2FA setelah kode valid.
3. Klik tautan internal, pilih **Tidak sekarang**, pastikan navigasi berlanjut dan klik tautan lain kembali memunculkan pengingat.
4. Pilih **Ya, ganti password**; pastikan tab Edit Password terbuka.
5. Coba password saat ini yang salah; pastikan flag tetap `true`.
6. Simpan password baru yang valid; pastikan flag menjadi `false` dan navigasi berikutnya tidak lagi menampilkan pengingat.
7. Pastikan logout tetap berjalan dan akun lama dengan password non-default tidak diminta mengganti password.
