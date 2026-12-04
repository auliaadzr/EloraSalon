# EloraSalon – Sistem Reservasi dan Pengelolaan Salon Berbasis Web

## Deskripsi Aplikasi

EloraSalon merupakan aplikasi berbasis web yang dikembangkan menggunakan Laravel untuk memudahkan pelanggan dalam melakukan reservasi layanan salon serta membantu admin dan pegawai dalam mengelola operasional salon.

Pelanggan dapat melihat informasi cabang dan layanan salon, memilih layanan, menentukan jadwal reservasi, serta melakukan pemesanan tanpa perlu registrasi atau login.

## Fitur Utama

### Pelanggan
- Melihat informasi cabang salon.
- Melihat informasi layanan, harga, dan estimasi durasi.
- Memilih layanan yang ingin dipesan.
- Memilih tanggal dan waktu reservasi.
- Memilih pegawai tertentu (opsional).
- Melakukan reservasi tanpa registrasi atau login.
- Melihat konfirmasi reservasi.

### Admin
- Login ke sistem.
- Mengelola data cabang salon.
- Mengelola data layanan salon.
- Mengelola data pegawai dan akun pegawai.
- Mengelola jadwal kerja pegawai.
- Melihat dan mengelola data reservasi.
- Memperbarui status reservasi.

### Pegawai
- Login ke sistem.
- Melihat dashboard pegawai.
- Melihat daftar dan detail reservasi.
- Melihat jadwal kerja.
- Melihat informasi layanan.
- Memperbarui status reservasi sesuai hak akses.

## Teknologi yang Digunakan

- PHP
- Laravel
- MySQL
- Blade Template
- Bootstrap
- JavaScript
- HTML dan CSS

## Instalasi dan Menjalankan Aplikasi

1. Clone repository:

   ```bash
   git clone [https://github.com/auliaadzr/EloraSalon.git]
   ```

2. Masuk ke direktori project:

   ```bash
   cd elorasalon
   ```

3. Install dependency Laravel:

   ```bash
   composer install
   ```

4. Salin file konfigurasi:

   ```bash
   cp .env.example .env
   ```

   Pada Windows, file `.env.example` juga dapat disalin dan diubah namanya menjadi `.env`.

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Buat database MySQL dengan nama `elorasalon`, kemudian sesuaikan konfigurasi database pada file `.env`.

7. Jalankan migration:

   ```bash
   php artisan migrate
   ```

8. Install dependency frontend:

   ```bash
   npm install
   ```

9. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

10. Buka aplikasi melalui:

   `http://127.0.0.1:8000`

## Struktur Database

EloraSalon menggunakan MySQL dengan tabel utama:

- `users`
- `branches`
- `employees`
- `services`
- `employee_schedules`
- `reservations`
- `reservation_details`

## Anggota Kelompok

1. [Septi] – [10124197]
2. [Aulia Adzmi Ramadhani] – [10124219]
