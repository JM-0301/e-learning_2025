# E-Learning 2025

Sistem informasi e-learning berbasis Laravel untuk mendukung pembelajaran daring dengan peran Super Admin, Admin Prodi, Dosen, dan Mahasiswa. Dosen dapat mengunggah materi perkuliahan dalam format PDF atau PPT, sementara mahasiswa dapat mengakses materi secara online.

## Fitur Utama

- Manajemen program studi oleh Super Admin dan Admin Prodi
- Manajemen mata kuliah dan relasi dengan program studi serta dosen pengampu
- Unggah materi kuliah (PDF/PPT) oleh dosen dan Super Admin
- Hak akses berbasis peran menggunakan [spatie/laravel-permission](https://spatie.be/docs/laravel-permission)
- Dashboard ringkas menampilkan statistik program studi, mata kuliah, dan materi
- API dasar menggunakan Laravel Sanctum untuk integrasi ke depannya

## Persyaratan

- PHP 8.2 atau lebih baru
- Composer 2.x
- MySQL 8 / MariaDB 10.5+ (atau database lain yang kompatibel)
- Ekstensi PHP: OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath

## Instalasi

1. **Kloning repositori**
   ```bash
   git clone <repo-url>
   cd e-learning_2025
   ```
2. **Instal dependensi**
   ```bash
   composer install
   npm install && npm run build # opsional jika menambahkan asset frontend
   ```
3. **Konfigurasi lingkungan**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Atur koneksi basis data** pada berkas `.env` sesuai kredensial yang digunakan.
5. **Jalankan migrasi dan seeder**
   ```bash
   php artisan migrate --seed
   ```
6. **Jalankan server pengembangan**
   ```bash
   php artisan serve
   ```

## Akun Awal

Seeder menyediakan beberapa akun default:

| Peran        | Email                      | Kata Sandi |
|--------------|---------------------------|------------|
| Super Admin  | superadmin@elearning.test | password   |
| Dosen        | dosen@elearning.test      | password   |
| Mahasiswa    | mahasiswa@elearning.test  | password   |

Anda dapat menyesuaikan data awal tersebut pada `database/seeders/DatabaseSeeder.php`.

## Pengembangan Lanjutan

- Implementasi modul penilaian dan kuis daring
- Integrasi video conference dan forum diskusi
- Pengembangan aplikasi mobile menggunakan API Sanctum

## Lisensi

Hak cipta 2025. Seluruh kode pada repositori ini dapat digunakan dan dimodifikasi sesuai kebutuhan proyek internal.
