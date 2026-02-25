# Sistem Tata Tertib & Poin Pelanggaran Siswa

Sistem informasi untuk manajemen tata tertib dan pencatatan poin pelanggaran siswa berbasis web menggunakan Laravel 11.

## Fitur

### Authentication & Authorization
- Login dan logout
- Middleware role-based access (Admin, Guru/BK)

### Master Data
- CRUD Kelas (Admin only)
- CRUD Siswa
- CRUD Jenis Pelanggaran dengan kategori (ringan, sedang, berat)

### Transaksi Pelanggaran
- Pencatatan pelanggaran siswa
- Otomatis update total poin siswa
- Riwayat pelanggaran per siswa
- Soft delete dan restore

### Dashboard
- Total siswa dan pelanggaran
- Grafik pelanggaran bulanan (Chart.js)
- Top 5 siswa dengan poin tertinggi
- Timeline pelanggaran (FullCalendar)

### UI/UX
- Bootstrap 5 responsive layout
- DataTables untuk semua tabel
- SweetAlert2 untuk konfirmasi aksi
- Heroicons untuk ikon

## Teknologi

- **Backend:** Laravel 11 (PHP 8.2)
- **Database:** MySQL
- **Frontend:** Bootstrap 5, Blade Templating
- **Libraries:** Chart.js, DataTables, FullCalendar, SweetAlert2, Heroicons

## Instalasi

### Prasyarat
- PHP >= 8.2
- Composer
- MySQL / MariaDB
- Node.js & NPM

### Langkah Instalasi

1. **Clone repository**
   ```bash
   git clone <repository-url> sitatib
   cd sitatib
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Setup database**
   
   Edit file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sitatib
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Buat database**
   ```sql
   CREATE DATABASE sitatib CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

6. **Jalankan migrasi dan seeder**
   ```bash
   php artisan migrate --seed
   ```

7. **Jalankan server**
   ```bash
   php artisan serve
   ```

8. **Akses aplikasi:** `http://localhost:8000`

## Akun Demo

| Role  | Email               | Password |
|-------|---------------------|----------|
| Admin | admin@example.com   | password |
| Guru  | guru@example.com    | password |

## Lisensi

MIT License
