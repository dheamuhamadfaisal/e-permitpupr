# E-Permit PUPR — Sistem Informasi Perizinan Tata Ruang

Repository ini berisi keseluruhan project **E-Permit PUPR** (Aplikasi Layanan Perizinan Tata Ruang pada Dinas Pekerjaan Umum dan Penataan Ruang) yang mencakup aplikasi mobile **Flutter**, RESTful API **Laravel 12**, dump database SQL, buku panduan pengguna, dan laporan Kerja Praktik.

---

## Daftar Isi

- [Struktur Repository](#-struktur-repository)
- [Fitur Utama](#-fitur-utama)
- [Role Pengguna](#-role-pengguna)
- [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
- [Cara Menjalankan Project](#-cara-menjalankan-project)
  - [1. Setup Database & Backend (Laravel)](#1-setup-database--backend-laravel)
  - [2. Setup Aplikasi Mobile (Flutter)](#2-setup-aplikasi-mobile-flutter)
  - [3. Koneksi Device ke Backend Lokal](#3-koneksi-device-ke-backend-lokal)
- [Akun Default (Seeder)](#-akun-default-seeder)
- [Dokumentasi Pendukung](#-dokumentasi-pendukung)
- [Pengembang](#-pengembang)

---

## Struktur Repository

```text
e-permitpupr/
├── backend/                          # RESTful API Backend (Laravel 12 + Sanctum)
│   ├── app/                          # Controllers, Models, Middleware, Form Requests
│   ├── database/                     # Migrations & Seeders
│   ├── routes/api.php                # Definisi endpoint REST API
│   └── API_DOCUMENTATION.md          # Dokumentasi endpoint API
├── pupr_perizinan/                   # Aplikasi Mobile (Flutter)
│   ├── lib/                          # Source code aplikasi (features, providers, routes, services)
│   ├── assets/images/                # Aset gambar & ikon aplikasi
│   ├── test/                         # Unit & widget tests
│   └── README.md                     # Dokumentasi khusus aplikasi Flutter
├── Buku Manual/                      # Panduan penggunaan per role (PDF)
│   ├── Manual Book - Admin.pdf
│   ├── Manual Book - Operator.pdf
│   ├── Manual Book - Pemohon.pdf
│   └── Manual Book - Petugas.pdf
├── Laporan KP PUPR 2026.pdf          # Laporan Kerja Praktik
├── pupr_perizinan_from_laragon.sql   # Dump database MySQL
└── start_wireless.ps1                # Script PowerShell setup ADB Wi-Fi & port forwarding
```

---

## Fitur Utama

- **Autentikasi Multi-Metode**: Registrasi dan login menggunakan email/password serta Google Sign-In dengan autentikasi token **Laravel Sanctum**.
- **Pengajuan Permohonan Perizinan**: Pembuatan permohonan perizinan tata ruang (KRK, Site Plan, dsb.), simpan draft, pengajuan, dan perbaikan dokumen revisi.
- **Manajemen Dokumen & Berkas**: Unggah berkas persyaratan serta dukungan tautan Cloud Storage/Google Drive.
- **Alur Pemeriksaan Berjenjang**:
  - Pemeriksaan administrasi dan disposisi oleh **Operator**.
  - Validasi kelengkapan, kunjungan lapangan/survey, analisis teknis, dan penerbitan surat izin/SK oleh **Petugas**.
- **Notifikasi & Pelacakan Status**: Riwayat progres permohonan dan notifikasi pembaruan status secara berkala.
- **Informasi Publik & Berita**: Pengelolaan berita dinas, profil dinas, dan informasi layanan publik.
- **Monitoring & Master Data**: Pengelolaan pengguna, master jenis perizinan, dan monitoring seluruh permohonan oleh **Admin**.

---

## Role Pengguna

| Role | Deskripsi & Hak Akses |
| :--- | :--- |
| `pemohon` | Masyarakat yang mengajukan permohonan, menyimpan draft, mengunggah dokumen persyaratan, melacak status, serta melihat surat/KRK yang terbit. |
| `operator` | Bagian Umum yang menangani pemeriksaan administrasi, disposisi permohonan ke petugas, serta pengelolaan berita, profil dinas, dan informasi layanan. |
| `petugas` | Bagian Tata Ruang yang menangani validasi kelengkapan, kunjungan lapangan/survey, analisis teknis, arsip, dan penerbitan surat izin. |
| `admin` | Staf IT Dinas yang mengelola akun pengguna, master data jenis perizinan, dan monitoring seluruh permohonan. |

---

## Teknologi yang Digunakan

### Backend (`backend/`)
- **PHP** `^8.2`
- **Laravel Framework** `^12.0`
- **Laravel Sanctum** `^4.0`
- **Database**: MySQL (tersedia dump pada `pupr_perizinan_from_laragon.sql`) / SQLite

### Mobile App (`pupr_perizinan/`)
- **Flutter / Dart SDK** `^3.11.0`
- **State Management**: `provider: ^6.1.2`
- **Routing**: `go_router: ^14.6.2`
- **HTTP Client**: `dio: ^5.7.0`
- **Local Storage**: `shared_preferences: ^2.3.3`
- **Autentikasi Google**: `google_sign_in: ^6.2.1`, `firebase_core: 2.32.0`
- **File & Media**: `file_picker: ^8.1.7`, `image_picker: ^1.2.3`, `image_cropper: ^12.2.1`, `open_filex: ^4.7.0`, `path_provider: ^2.1.6`
- **UI & Utilitas**: `curved_navigation_bar: ^1.0.6`, `cupertino_icons: ^1.0.8`, `intl: ^0.20.2`, `url_launcher: ^6.3.1`

---

## Cara Menjalankan Project

### 1. Setup Database & Backend (Laravel)

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Konfigurasikan koneksi database pada file `backend/.env`. Anda dapat menggunakan salah satu dari dua opsi berikut:

- **Opsi A — Import SQL Dump (MySQL/Laragon):**
  Buat database baru di MySQL, sesuaikan `DB_CONNECTION=mysql`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`, lalu import file `pupr_perizinan_from_laragon.sql`.
- **Opsi B — Migrasi & Seeder Laravel:**
  ```bash
  php artisan migrate --seed
  ```

Setelah database siap, buat storage link dan jalankan server Laravel:

```bash
php artisan storage:link
php artisan serve
```

> Untuk pengujian dari perangkat fisik di jaringan lokal, jalankan `php artisan serve --host=0.0.0.0 --port=8000`.

### 2. Setup Aplikasi Mobile (Flutter)

```bash
cd pupr_perizinan
flutter pub get
flutter run
```

### 3. Koneksi Device ke Backend Lokal

Konfigurasi base URL berada pada `pupr_perizinan/lib/core/constants/api_constants.dart` (default Android mengarah ke `http://127.0.0.1:8000`).

- **Menggunakan Kabel USB (ADB Reverse):**
  ```bash
  adb reverse tcp:8000 tcp:8000
  ```
- **Menggunakan Wi-Fi (Wireless Debugging):**
  Sesuaikan `$ADB`, `$DEVICE_IP`, dan `$DEVICE_PORT` pada `start_wireless.ps1`, lalu jalankan script tersebut untuk menghubungkan perangkat dan meneruskan port `8000`, atau ubah `baseUrl` di `api_constants.dart` ke IP lokal komputer Anda.

---

## Akun Default (Seeder)

Jika menggunakan `UserSeeder` (`php artisan db:seed`), akun berikut tersedia untuk keperluan pengembangan dan pengujian dengan password default `password`:

| Role | Email |
| :--- | :--- |
| `admin` | `admin@pupr.test` |
| `operator` | `operator@pupr.test` |
| `petugas` | `petugas@pupr.test` |
| `pemohon` | `pemohon@pupr.test` |

---

## Dokumentasi Pendukung

- Dokumentasi REST API: [`backend/API_DOCUMENTATION.md`](backend/API_DOCUMENTATION.md)
- Dokumentasi Mobile App: [`pupr_perizinan/README.md`](pupr_perizinan/README.md)
- Panduan Pengguna (PDF): Folder [`Buku Manual/`](Buku%20Manual/)
- Laporan Kerja Praktik: [`Laporan KP PUPR 2026.pdf`](Laporan%20KP%20PUPR%202026.pdf)

---

## Pengembang

Dikembangkan dalam rangka pelaksanaan **Kerja Praktik (KP)** di **Dinas Pekerjaan Umum dan Penataan Ruang (PUPR)** tahun **2026** oleh [Dhea Muhamad Faisal Angriawan & Moh Ramdani](https://github.com/dheamuhamadfaisal).

