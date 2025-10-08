# E-Learning 2025

Sistem informasi e-learning berbasis Laravel yang menyediakan manajemen peran **super admin**, **admin prodi**, **dosen**, dan **mahasiswa**. Platform ini memungkinkan dosen mengunggah materi pembelajaran dalam format PDF atau PPT sementara mahasiswa dapat mengakses materi sesuai hak aksesnya.

## Fitur Utama

- Autentikasi sederhana dengan halaman login kustom.
- Manajemen program studi, mata kuliah, dan pengguna (khusus super admin / admin prodi).
- Penugasan dosen dan mahasiswa ke mata kuliah.
- Unggah materi pembelajaran (PDF, PPT, PPTX) dengan kontrol visibilitas (publik atau khusus mahasiswa terdaftar).
- Dashboard ringkasan aktivitas untuk memantau statistik utama.
- Struktur database siap dengan seeder awal untuk peran, program studi, dan pengguna contoh.

## Persyaratan

- PHP 8.2 atau lebih baru
- Composer
- Node.js & NPM (untuk aset frontend opsional)
- Database MySQL/MariaDB (default), PostgreSQL, atau SQLite

## Langkah Instalasi

1. **Kloning repositori** dan instal dependensi backend:

   ```bash
   composer install
   ```

2. **Salin berkas `.env` dan generate key aplikasi`**:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Konfigurasi koneksi database** pada `.env`, lalu jalankan migrasi dan seeder awal:

   ```bash
   php artisan migrate --seed
   ```

4. **(Opsional) Instal dependensi frontend dan build aset**:

   ```bash
   npm install
   npm run build # atau npm run dev untuk mode pengembangan
   ```

5. **Jalankan server pengembangan**:

   ```bash
   php artisan serve
   ```

   Akses aplikasi melalui `http://localhost:8000`.

## Akun Awal

Seeder membuat empat akun berikut (password default `password`):

| Peran         | Email                    |
| ------------- | ------------------------ |
| Super Admin   | `superadmin@example.com` |
| Admin Prodi   | `adminprodi@example.com` |
| Dosen         | `dosen@example.com`      |
| Mahasiswa     | `mahasiswa@example.com`  |

## Struktur Role dan Hak Akses

- **Super Admin**: Mengelola seluruh data (program studi, mata kuliah, pengguna, materi).
- **Admin Prodi**: Mengelola program studi dan mata kuliah.
- **Dosen**: Mengunggah dan mengelola materi mata kuliah yang diampu.
- **Mahasiswa**: Mengakses materi publik dan materi dari mata kuliah yang diambil.

## Testing

Karena dependensi vendor belum tersedia di repositori, jalankan pengujian setelah menjalankan `composer install`:

```bash
php artisan test
```

## Catatan

- Repositori ini menyertakan struktur standar Laravel 11 secara manual. Pastikan menjalankan `composer install` untuk menarik seluruh paket yang diperlukan (termasuk `laravel/framework` dan `spatie/laravel-permission`).
- Direktori `storage` dan `bootstrap/cache` memerlukan izin tulis yang sesuai pada lingkungan produksi.

Selamat mengembangkan lebih lanjut sistem e-learning Anda!
