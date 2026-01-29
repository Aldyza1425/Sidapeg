# SIDAPEG - Sistem Data Pegawai

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.2+-blue?style=for-the-badge&logo=php&logoColor=white" alt="PHP Version">
  <img src="https://img.shields.io/badge/Laravel-12-red?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel Version">
  <img src="https://img.shields.io/badge/Bootstrap-5-purple?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap 5">
  <img src="https://img.shields.io/badge/MySQL-8.0+-orange?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
</p>

---

Aplikasi web untuk pengelolaan data pegawai (ASN dan Non-ASN) yang dibangun menggunakan Laravel 12. SIDAPEG menyediakan fitur lengkap untuk memudahkan administrasi kepegawaian, mulai dari penambahan data pegawai hingga ekspor laporan profesional ke Excel.

## ✨ Fitur Utama

- **Dashboard Interaktif**: Ringkasan statistik data pegawai dengan tampilan modern.
- **CRUD Pegawai**: Tambah, lihat, ubah, dan hapus data pegawai dengan antarmuka yang user-friendly.
- **Modal Detail**: Lihat informasi lengkap pegawai tanpa berpindah halaman.
- **Export ke Excel**: Ekspor seluruh data pegawai ke file `.xlsx` dengan format profesional (header berwarna, auto-width, dan border rapi).
- **Manajemen Profil Admin**: Ubah foto profil, nama, dan password admin.
- **Filter & Pencarian**: Cari pegawai berdasarkan NIP, nama, status, atau unit kerja.
- **UI Premium**: Desain modern dengan tema biru korporat dan animasi halus.

---

## 🛠️ Teknologi yang Digunakan

| Komponen         | Teknologi                                     |
| ---------------- | --------------------------------------------- |
| **Backend**      | PHP 8.2+, Laravel 12                          |
| **Frontend**     | Bootstrap 5, jQuery, FontAwesome, SweetAlert2 |
| **Database**     | MySQL 8.0+ / MariaDB                          |
| **Excel Export** | PhpSpreadsheet                                |
| **Server Lokal** | XAMPP / Laragon                               |

---

## 📋 Prasyarat (Prerequisites)

Pastikan sistem Anda sudah terinstal:

1. **PHP** versi 8.2 atau lebih baru dengan ekstensi berikut diaktifkan:
    - `pdo_mysql`
    - `openssl`
    - `mbstring`
    - `gd`
    - `zip`
2. **Composer** (Manajemen dependensi PHP)
3. **MySQL** atau **MariaDB**
4. **Git** (untuk cloning repository)
5. **Node.js & NPM** (Opsional, untuk kompilasi asset)

---

## 🚀 Instalasi

Ikuti langkah-langkah berikut untuk menginstal dan menjalankan aplikasi di komputer lokal Anda.

### 1. Clone Repository

```bash
git clone https://github.com/your-username/sidapeg-laravel.git
cd sidapeg-laravel
```

> **Catatan**: Ganti `your-username` dengan username GitHub Anda.

### 2. Install Dependensi PHP

```bash
composer install
```

### 3. Salin File Konfigurasi

```bash
cp .env.example .env
```

Atau di Windows (PowerShell):

```powershell
Copy-Item .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Buka file `.env` dan sesuaikan pengaturan database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sidapeg_db   # Nama database Anda
DB_USERNAME=root         # Username MySQL
DB_PASSWORD=             # Password MySQL (kosongkan jika tidak ada)
```

Kemudian buat database baru di MySQL dengan nama yang sesuai (contoh: `sidapeg_db`).

### 6. Jalankan Migrasi dan Seeder

```bash
php artisan migrate --seed
```

Perintah ini akan membuat semua tabel dan mengisi data awal (seeder).

### 7. Jalankan Server Lokal

```bash
php artisan serve
```

Aplikasi akan berjalan di: **http://127.0.0.1:8000**

---

## 🔐 Akun Login Default

Setelah menjalankan seeder, gunakan akun berikut untuk login:

| Role  | Username | Password   |
| ----- | -------- | ---------- |
| Admin | `admin`  | `admin123` |

> ⚠️ **Penting**: Segera ubah password admin setelah login pertama!

---

## 📂 Struktur Proyek

```
sidapeg-laravel/
├── app/
│   ├── Http/Controllers/     # Semua controller aplikasi
│   │   ├── AuthController.php
│   │   ├── PegawaiController.php
│   │   ├── ProfileController.php
│   │   └── ...
│   └── Models/               # Model Eloquent
│       ├── User.php
│       └── Pegawai.php
├── database/
│   ├── migrations/           # Skema database
│   └── seeders/              # Data awal
├── public/
│   └── assets/img/users/     # Foto profil pegawai
├── resources/views/
│   ├── layouts/app.blade.php # Layout utama
│   ├── dashboard.blade.php
│   ├── pegawai/              # Halaman pegawai (index, create, edit, show)
│   └── ...
├── routes/web.php            # Definisi semua route
├── .env.example              # Template konfigurasi
└── composer.json
```

---

## 🌐 Daftar Route Utama

| Method | Route                | Fungsi               |
| ------ | -------------------- | -------------------- |
| GET    | `/login`             | Halaman login        |
| POST   | `/login`             | Proses autentikasi   |
| POST   | `/logout`            | Logout user          |
| GET    | `/dashboard`         | Dashboard admin      |
| GET    | `/pegawai`           | Daftar semua pegawai |
| GET    | `/pegawai/create`    | Form tambah pegawai  |
| POST   | `/pegawai`           | Simpan pegawai baru  |
| GET    | `/pegawai/{id}/edit` | Form edit pegawai    |
| PUT    | `/pegawai/{id}`      | Update data pegawai  |
| DELETE | `/pegawai/{id}`      | Hapus pegawai        |
| GET    | `/pegawai/export`    | Export data ke Excel |
| GET    | `/profile`           | Halaman profil admin |
| POST   | `/profile`           | Update profil admin  |

---

## 📸 Tangkapan Layar

### Dashboard

![Dashboard](https://via.placeholder.com/800x400?text=Dashboard+SIDAPEG)

### Manajemen Pegawai

![Pegawai](https://via.placeholder.com/800x400?text=Manajemen+Pegawai)

> **Catatan**: Ganti placeholder di atas dengan tangkapan layar asli aplikasi Anda.

---

## 🤝 Kontribusi

Kontribusi sangat diterima! Jika Anda ingin berkontribusi:

1. Fork repository ini.
2. Buat branch baru: `git checkout -b feature/nama-fitur`
3. Commit perubahan: `git commit -m 'Add: fitur baru'`
4. Push ke branch: `git push origin feature/nama-fitur`
5. Buat Pull Request.

---

## 📄 Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE).

---

## 👨‍💻 Pengembang

Dikembangkan dengan ❤️ oleh **Tim SIDAPEG**

---

<p align="center">
  <i>SIDAPEG - Mengelola Data Pegawai Jadi Lebih Mudah</i>
</p>
