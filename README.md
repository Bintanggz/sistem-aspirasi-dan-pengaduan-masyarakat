# SAPAMAS - Sistem Aspirasi dan Pengaduan Masyarakat

Sistem fullstack web application untuk mengelola aspirasi dan pengaduan masyarakat.

## Teknologi

- Laravel (Backend Framework)
- Blade Template + Bootstrap 5 (Frontend)
- MySQL (Database)
- Chart.js (Chart Library)

## Fitur Utama

- ✅ Authentication & Role-based Access Control
- ✅ Manajemen Laporan untuk Masyarakat
- ✅ Dashboard Admin dengan Chart.js
- ✅ Verifikasi dan Assign Laporan
- ✅ Tracking Status Laporan
- ✅ Manajemen Kategori
- ✅ Export PDF/Excel

## Instalasi Cepat

1. Install dependencies:
   ```bash
   composer install
   ```

2. Setup environment:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

3. Konfigurasi database di `.env`:
   ```env
   DB_DATABASE=sapamas_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Buat database dan jalankan migrasi:
   ```bash
   php artisan migrate
   php artisan db:seed
   php artisan storage:link
   ```

5. Jalankan server:
   ```bash
   php artisan serve
   ```

6. Akses: `http://localhost:8000`

## Akun Default

- **Admin**: admin@diskominfo.go.id / password
- **Petugas**: petugas1@diskominfo.go.id / password
- **Kepala**: kepala@diskominfo.go.id / password
- **Masyarakat**: budi@example.com / password

## Dokumentasi Lengkap

Lihat file `DOCUMENTATION.md` untuk dokumentasi lengkap termasuk ERD, struktur database, dan panduan setup detail.

## License

Project untuk keperluan Final Internship / Final School Project (SMK).
