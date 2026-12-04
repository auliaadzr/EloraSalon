# EloraSalon – Sistem Reservasi dan Pengelolaan Salon Berbasis Web

## Deskripsi Aplikasi

EloraSalon merupakan aplikasi berbasis web yang dikembangkan menggunakan Laravel untuk memudahkan pelanggan dalam melakukan reservasi layanan salon serta membantu admin dan pegawai dalam mengelola operasional salon.

Pelanggan dapat melihat informasi cabang dan layanan salon, memilih layanan, menentukan jadwal reservasi, serta melakukan pemesanan tanpa perlu registrasi atau login.

## Fitur Utama

### 1. Pelanggan
- Melihat informasi cabang salon.
- Melihat informasi layanan, harga, dan estimasi durasi.
- Memilih layanan yang ingin dipesan.
- Memilih tanggal dan waktu reservasi.
- Memilih pegawai tertentu (opsional).
- Melakukan reservasi tanpa registrasi atau login.
- Melihat konfirmasi reservasi.

### 2. Admin
- Login ke sistem.
- Mengelola data cabang salon.
- Mengelola data layanan salon.
- Mengelola data pegawai dan akun pegawai.
- Mengelola jadwal kerja pegawai.
- Melihat dan mengelola data reservasi.
- Memperbarui status reservasi.

### 3. Pegawai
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

### 1. Clone Repository

```bash
git clone https://github.com/auliaadzr/EloraSalon.git
```

### 2. Masuk ke Direktori Project

```bash
cd EloraSalon
```

### 3. Install Dependency Laravel

```bash
composer install
```

### 4. Membuat File Konfigurasi .env

Salin file `.env.example`, kemudian ubah nama salinannya menjadi `.env`.

Pada Windows, buka terminal di dalam folder project, kemudian jalankan:

```bash
copy .env.example .env
```

### 5. Konfigurasi File .env

Buka file `.env`, kemudian sesuaikan konfigurasi database dengan pengaturan MySQL yang digunakan.

Buat database dengan nama `elorasalon` melalui phpMyAdmin, kemudian pastikan konfigurasi berikut sudah sesuai:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=elorasalon
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

Ubah konfigurasi session menjadi:

```env
SESSION_DRIVER=file
```

Simpan perubahan pada file `.env`.

**Catatan:** Sesuaikan username dan password database dengan konfigurasi MySQL masing-masing.

### 6. Generate Application Key

Jalankan perintah berikut:

```bash
php artisan key:generate
```

### 7. Menjalankan Migration

Jalankan perintah berikut untuk membuat tabel-tabel database:

```bash
php artisan migrate
```

### 8. Memasukkan Data Awal ke Database (Seeder)

Jalankan perintah berikut:

```bash
php artisan db:seed
```

Perintah tersebut digunakan untuk memasukkan data awal ke dalam database sesuai dengan Seeder yang tersedia pada aplikasi.

### 9. Install Dependency Frontend

```bash
npm install
```

### 10. Build Asset Frontend

```bash
npm run build
```

### 11. Menjalankan Aplikasi

Jalankan server Laravel menggunakan perintah:

```bash
php artisan serve
```

### 12. Membuka Aplikasi

Setelah server berhasil dijalankan, aplikasi dapat diakses melalui alamat berikut:

**Halaman Pelanggan:**

http://127.0.0.1:8000

**Halaman Login Admin dan Pegawai:**

http://127.0.0.1:8000/login

Pelanggan dapat langsung menggunakan halaman reservasi tanpa login. Sementara itu, admin dan pegawai perlu login menggunakan akun yang telah disediakan.

## Struktur Database

EloraSalon menggunakan MySQL dengan tabel utama sebagai berikut:

1. `users`
2. `branches`
3. `employees`
4. `services`
5. `employee_schedules`
6. `reservations`
7. `reservation_details`

## Anggota Kelompok

1. Septi – 10124197
2. Aulia Adzmi Ramadhani – 10124219

## Kontribusi
Septi (10124197)
1. Membuat laporan bagian login dan CRUD.
2. Membuat ERD untuk tabel Users, Employees, Employee_Schedules, dan Branches.
3. Membuat menu Admin: Pegawai, Akun Pegawai, Jadwal Pegawai, dan Reservasi.
4. Membuat menu Pegawai: Dashboard dan Reservasi.
5. Membuat menu Pelanggan: Beranda dan Cabang.

Aulia Adzmi Ramadhani (10124219)
1. Membuat laporan bagian deskripsi aplikasi, permasalahan, dan fitur aplikasi.
2. Membuat ERD untuk tabel Reservations, Reservation_Details, dan Services.
3. Membuat menu Admin: Dashboard, Cabang, dan Layanan.
4. Membuat menu Pegawai: Jadwal Kerja dan Informasi Layanan.
5. Membuat menu Pelanggan: Form Reservasi (pilih layanan, hitung total, dan cek jam), Kode Booking, dan Bukti Reservasi.
