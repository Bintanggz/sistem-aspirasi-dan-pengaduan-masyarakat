# SAPAMAS - Sistem Aspirasi dan Pengaduan Masyarakat

**SAPAMAS** adalah sistem fullstack web application untuk mengelola aspirasi dan pengaduan masyarakat yang dibangun menggunakan Laravel Framework.

---

## 📋 Daftar Isi

1. [Deskripsi Sistem](#deskripsi-sistem)
2. [Teknologi yang Digunakan](#teknologi-yang-digunakan)
3. [Struktur Database & ERD](#struktur-database--erd)
4. [Fitur Sistem](#fitur-sistem)
5. [Instalasi dan Setup](#instalasi-dan-setup)
6. [Cara Menjalankan](#cara-menjalankan)
7. [Akun Default](#akun-default)

---

## 📖 Deskripsi Sistem

SAPAMAS dirancang untuk membantu Diskominfo dalam mengelola aspirasi dan pengaduan masyarakat secara terstruktur, transparan, dan dapat ditelusuri. Sistem ini memiliki 4 level user dengan hak akses yang berbeda:

1. **Masyarakat** - Dapat mengajukan laporan dan melacak statusnya
2. **Admin Diskominfo** - Mengelola sistem, verifikasi, dan assign laporan
3. **Petugas** - Menangani laporan yang ditugaskan kepadanya
4. **Kepala** - Akses read-only untuk monitoring

---

## 🛠 Teknologi yang Digunakan

- **Backend Framework**: Laravel (latest stable)
- **Frontend**: Blade Template + Bootstrap 5
- **Database**: MySQL
- **Authentication**: Laravel Auth
- **Chart Library**: Chart.js
- **Icons**: Bootstrap Icons

---

## 🗄 Struktur Database & ERD

### Tabel-tabel dalam Database:

#### 1. **users**
Menyimpan data pengguna sistem.
- `id` (Primary Key)
- `name`
- `email` (Unique)
- `password` (Hashed)
- `role_id` (Foreign Key ke roles)
- `email_verified_at`
- `remember_token`
- `created_at`, `updated_at`

#### 2. **roles**
Menyimpan data role/jabatan pengguna.
- `id` (Primary Key)
- `name` (Unique: Masyarakat, Admin Diskominfo, Petugas, Kepala)
- `description`
- `created_at`, `updated_at`

#### 3. **categories**
Menyimpan kategori laporan.
- `id` (Primary Key)
- `name` (Unique)
- `description`
- `created_at`, `updated_at`

#### 4. **reports**
Menyimpan data laporan/aspirasi masyarakat.
- `id` (Primary Key)
- `user_id` (Foreign Key ke users - Masyarakat yang submit)
- `category_id` (Foreign Key ke categories)
- `title`
- `description` (Text)
- `location`
- `image_path` (Path ke file gambar bukti)
- `status` (Enum: submitted, verified, in_process, completed)
- `assigned_to` (Foreign Key ke users - Petugas yang ditugaskan)
- `verified_by` (Foreign Key ke users - Admin yang verifikasi)
- `verified_at` (Timestamp)
- `action_notes` (Text - Catatan tindakan dari Petugas)
- `completion_proof_image` (Path ke file gambar bukti penyelesaian)
- `created_at`, `updated_at`

#### 5. **responses**
Menyimpan respons/respons dari Admin atau Petugas terhadap laporan.
- `id` (Primary Key)
- `report_id` (Foreign Key ke reports)
- `user_id` (Foreign Key ke users - Admin atau Petugas yang merespons)
- `message` (Text)
- `created_at`, `updated_at`

#### 6. **report_status_logs**
Menyimpan riwayat perubahan status laporan untuk audit trail.
- `id` (Primary Key)
- `report_id` (Foreign Key ke reports)
- `status` (Enum: submitted, verified, in_process, completed)
- `changed_by` (Foreign Key ke users - User yang mengubah status)
- `notes` (Text)
- `created_at`, `updated_at`

### Relasi Database:

```
users (1) ────< (many) reports (user_id)
users (1) ────< (many) reports (assigned_to)
users (1) ────< (many) reports (verified_by)
roles (1) ────< (many) users
categories (1) ────< (many) reports
reports (1) ────< (many) responses
reports (1) ────< (many) report_status_logs
users (1) ────< (many) responses
users (1) ────< (many) report_status_logs (changed_by)
```

### Diagram ERD (Entity Relationship Diagram):

```
┌─────────┐         ┌─────────┐         ┌─────────┐
│  roles  │◄────────│  users  │────────►│ reports │
└─────────┘         └─────────┘         └─────────┘
                           │                   │
                           │                   │
                           │                   ├──────────►┌──────────────┐
                           │                   │           │  categories  │
                           │                   │           └──────────────┘
                           │                   │
                           │                   ├──────────►┌──────────────┐
                           │                   │           │  responses   │
                           │                   │           └──────────────┘
                           │                   │
                           │                   ├──────────►┌──────────────────┐
                           │                   │           │report_status_logs│
                           └───────────────────┴───────────└──────────────────┘
```

---

## ✨ Fitur Sistem

### 🔐 Authentication & Authorization
- ✅ Register dan Login untuk user Masyarakat
- ✅ Login untuk Admin, Petugas, dan Kepala
- ✅ Role-based access control menggunakan middleware
- ✅ Password hashing dengan bcrypt

### 👥 Masyarakat (Public User)
- ✅ Submit laporan dengan:
  - Judul
  - Deskripsi
  - Kategori
  - Lokasi
  - Upload gambar bukti (JPG/PNG)
- ✅ Melihat daftar laporan yang telah diajukan
- ✅ Melihat detail laporan
- ✅ Melacak status laporan (Diajukan → Terverifikasi → Diproses → Selesai)
- ✅ Melihat respons dari Admin atau Petugas

### 👨‍💼 Admin Diskominfo
- ✅ Dashboard dengan statistik:
  - Total laporan
  - Laporan per status
  - Tren laporan bulanan (Chart.js)
  - Laporan per kategori
- ✅ Melihat dan memverifikasi semua laporan
- ✅ Assign laporan ke Petugas
- ✅ Update status laporan
- ✅ Berikan respons pada laporan
- ✅ Kelola kategori laporan (CRUD)
- ✅ Export data ke PDF atau Excel (struktur sudah disediakan)

### 👷 Petugas
- ✅ Melihat laporan yang ditugaskan kepadanya
- ✅ Update progress penanganan
- ✅ Tambah catatan tindakan
- ✅ Upload bukti penyelesaian (gambar)
- ✅ Tandai laporan sebagai selesai
- ✅ Berikan respons pada laporan

### 📊 Kepala
- ✅ Dashboard read-only
- ✅ Melihat laporan, chart, dan ringkasan
- ✅ Monitoring tanpa bisa melakukan perubahan

---

## 📥 Instalasi dan Setup

### Persyaratan Sistem:
- PHP >= 8.1
- Composer
- MySQL
- XAMPP (untuk Windows) atau LAMP/MAMP
- Git (opsional)

### Langkah-langkah Instalasi:

1. **Clone atau Download Project**
   ```bash
   cd C:\xampp\htdocs
   # Jika menggunakan Git:
   git clone [repository-url] website-sapamas
   # Atau extract file zip ke folder website-sapamas
   ```

2. **Install Dependencies**
   ```bash
   cd website-sapamas
   composer install
   ```

3. **Setup Environment**
   ```bash
   # Copy file .env.example ke .env
   copy .env.example .env
   
   # Atau di Linux/Mac:
   # cp .env.example .env
   ```

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Konfigurasi Database**
   
   Buka file `.env` dan ubah konfigurasi database:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sapamas_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Buat Database MySQL**
   
   Buka phpMyAdmin atau MySQL Command Line:
   ```sql
   CREATE DATABASE sapamas_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

7. **Jalankan Migrasi dan Seeder**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

8. **Setup Storage Link (untuk upload file)**
   ```bash
   php artisan storage:link
   ```

9. **Jalankan Development Server**
   ```bash
   php artisan serve
   ```

10. **Akses Aplikasi**
    
    Buka browser dan akses: `http://localhost:8000`

---

## 🚀 Cara Menjalankan

### Development Server:
```bash
php artisan serve
```
Aplikasi akan berjalan di `http://localhost:8000`

### Production Server:
Untuk production, pastikan:
1. Set `APP_ENV=production` dan `APP_DEBUG=false` di file `.env`
2. Jalankan `php artisan config:cache`
3. Jalankan `php artisan route:cache`
4. Jalankan `php artisan view:cache`
5. Setup web server (Apache/Nginx) untuk pointing ke folder `public/`

---

## 👤 Akun Default

Setelah menjalankan seeder, akun berikut tersedia:

### Admin Diskominfo
- **Email**: admin@diskominfo.go.id
- **Password**: password

### Petugas
- **Email**: petugas1@diskominfo.go.id
- **Password**: password

- **Email**: petugas2@diskominfo.go.id
- **Password**: password

### Kepala
- **Email**: kepala@diskominfo.go.id
- **Password**: password

### Masyarakat (Demo Users)
- **Email**: budi@example.com
- **Password**: password

- **Email**: siti@example.com
- **Password**: password

- **Email**: ahmad@example.com
- **Password**: password

---

## 📁 Struktur Direktori Project

```
website-sapamas/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   ├── Admin/
│   │   │   ├── Masyarakat/
│   │   │   ├── Petugas/
│   │   │   └── Kepala/
│   │   ├── Middleware/
│   │   └── Requests/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── layouts/
│       ├── auth/
│       ├── admin/
│       ├── masyarakat/
│       ├── petugas/
│       └── kepala/
├── routes/
│   └── web.php
├── storage/
│   └── app/
│       └── public/
└── public/
```

---

## 📝 Catatan Penting

1. **File Upload**: Pastikan folder `storage/app/public` memiliki permission yang benar (775 atau 777)
2. **Storage Link**: Pastikan sudah menjalankan `php artisan storage:link` agar gambar bisa diakses
3. **Database**: Pastikan MySQL service berjalan sebelum menjalankan migrate
4. **Password Default**: Untuk keamanan, ubah semua password default setelah instalasi pertama

---

## 🔧 Troubleshooting

### Error: "SQLSTATE[HY000] [1045] Access denied"
- Periksa username dan password database di file `.env`

### Error: "The stream or file could not be opened"
- Jalankan `php artisan storage:link`
- Pastikan folder `storage` memiliki permission yang benar

### Error: "Class 'X' not found"
- Jalankan `composer dump-autoload`

### Gambar tidak muncul
- Pastikan sudah menjalankan `php artisan storage:link`
- Periksa permission folder `storage/app/public`

---

## 📄 Lisensi

Project ini dibuat untuk keperluan Final Internship / Final School Project (SMK).

---

## 👨‍💻 Developer

Dikembangkan menggunakan Laravel Framework dengan standar akademik dan clean coding practices.

**Happy Coding! 🚀**

