# DOKUMENTASI REST API BACKEND PUPR PERIZINAN

Aplikasi Backend REST API PUPR Perizinan dikembangkan menggunakan **Laravel 12**, **MySQL**, dan **Laravel Sanctum**.

---

## 1. FORMAT RESPONSE KRITERIA & ERROR HANDLING (PHASE 16)

Semua response API mengembalikan JSON dengan format konsisten:

### Standard Success Response
```json
{
    "success": true,
    "message": "Pesan sukses...",
    "data": {}
}
```

### Standard Error Response
```json
{
    "success": false,
    "message": "Pesan error...",
    "errors": {}
}
```

### HTTP Status Code Usage:
- `200 OK` — Permintaan berhasil.
- `201 Created` — Resource baru berhasil dibuat.
- `400 Bad Request` — Permintaan tidak valid.
- `401 Unauthorized` — Token Sanctum tidak terlampir/invalid.
- `403 Forbidden` — User tidak memiliki hak akses role yang sesuai.
- `404 Not Found` — Resource data tidak ditemukan.
- `422 Unprocessable Entity` — Kegagalan validasi Form Request.
- `500 Server Error` — Kesalahan internal server / exception.

---

## 2. PENGGUNA DEFAULT (SEEDER)

Semua akun default menggunakan password: `password`

| Role | Email | Deskripsi |
|---|---|---|
| `admin` | `admin@pupr.test` | Staf IT Dinas (Kelola User, Master Data, Monitoring, Dashboard) |
| `operator` | `operator@pupr.test` | Bagian Umum (Pemeriksaan Administrasi & Disposisi) |
| `petugas` | `petugas@pupr.test` | Bagian Tata Ruang (Pemeriksaan Teknis, Survey, Rekomendasi) |
| `verifikator` | `verifikator@pupr.test` | Kabid & Kadis (Verifikasi, Persetujuan, Penolakan, Revisi) |
| `pemohon` | `pemohon@pupr.test` | Pemohon / Masyarakat (Pengajuan, Dokumen, Profile) |

---

## 3. KATALOG ENDPOINT REST API

### 01. AUTHENTICATION (PUBLIC & PRIVATE)

#### `POST /api/auth/register`
- **Authentication**: None (Public)
- **Request Body**:
  ```json
  {
    "name": "Masyarakat Fulan",
    "nik": "3201010000000001",
    "phone": "081234567890",
    "email": "fulan@gmail.com",
    "password": "password123",
    "password_confirmation": "password123"
  }
  ```
- **Response**: `201 Created` (Otomatis role `pemohon` + Sanctum Token)

#### `POST /api/auth/login`
- **Authentication**: None (Public)
- **Request Body**:
  ```json
  {
    "email": "pemohon@pupr.test",
    "password": "password"
  }
  ```
- **Response**: `200 OK` (User details + Sanctum Bearer Token)

#### `GET /api/auth/me`
- **Authentication**: `auth:sanctum`
- **Response**: `200 OK` (Data user login & roles)

#### `POST /api/auth/logout`
- **Authentication**: `auth:sanctum`
- **Response**: `200 OK` (Token dihapus)

---

### 02. PROFILE (SEMUA ROLE)

#### `GET /api/profile`
- **Authentication**: `auth:sanctum`

#### `PUT /api/profile`
- **Authentication**: `auth:sanctum`
- **Request Body** (Partial):
  ```json
  {
    "name": "Nama Terbaru",
    "phone": "081299998888"
  }
  ```

#### `PUT /api/profile/password`
- **Authentication**: `auth:sanctum`
- **Request Body**:
  ```json
  {
    "current_password": "password",
    "password": "newpassword123",
    "password_confirmation": "newpassword123"
  }
  ```

---

### 03. USER MANAGEMENT (ADMIN)

- **Authentication**: `auth:sanctum`
- **Role**: `role:admin`

| Method | Endpoint | Keterangan |
|---|---|---|
| `GET` | `/api/admin/users` | List user (Filter: `?role=operator`, `?is_active=1`, `?search=nama`) |
| `POST` | `/api/admin/users` | Buat user internal (`operator`, `petugas`, `verifikator`, `admin`) |
| `GET` | `/api/admin/users/{id}` | Detail user |
| `PUT` | `/api/admin/users/{id}` | Update user (nama, role, status aktif, reset password) |
| `DELETE` | `/api/admin/users/{id}` | Hapus user |

---

### 04. MASTER DATA PERIZINAN (ADMIN)

- **Authentication**: `auth:sanctum`
- **Role**: `role:admin`

| Method | Endpoint | Keterangan |
|---|---|---|
| `GET` | `/api/admin/jenis-perizinan` | List jenis perizinan (Filter: `?status=aktif`, `?search=kode`) |
| `POST` | `/api/admin/jenis-perizinan` | Tambah jenis perizinan baru |
| `GET` | `/api/admin/jenis-perizinan/{id}` | Detail jenis perizinan |
| `PUT` | `/api/admin/jenis-perizinan/{id}` | Edit jenis perizinan |
| `DELETE` | `/api/admin/jenis-perizinan/{id}` | Hapus jenis perizinan |

---

### 05. PENGAJUAN PERMOHONAN (PEMOHON)

- **Authentication**: `auth:sanctum`
- **Role**: `role:pemohon`

#### `GET /api/permohonan`
Daftar permohonan milik sendiri. Filter: `?status=draft`, `?search=nomor`

#### `POST /api/permohonan`
Buat permohonan baru (Status otomatis `draft`).
- **Request Body**:
  ```json
  {
    "jenis_perizinan_id": 1,
    "keterangan": "Pengajuan Izin Mendirikan Bangunan"
  }
  ```

#### `GET /api/permohonan/{id}`
Detail permohonan + riwayat status.

#### `PUT /api/permohonan/{id}`
Update permohonan (Hanya saat status `draft` atau `tidak_lengkap`).

#### `POST /api/permohonan/{id}/ajukan`
Submit permohonan (Transisi dari `draft` / `tidak_lengkap` → `diajukan`).

---

### 06. DOKUMEN / BERKAS (PEMOHON)

- **Authentication**: `auth:sanctum`
- **Role**: `role:pemohon`

#### `GET /api/permohonan/{id}/dokumen`
Daftar dokumen permohonan.

#### `POST /api/permohonan/{id}/dokumen`
Upload berkas (Format: `multipart/form-data`, file ≤ 5MB, Mimes: `pdf,jpg,jpeg,png`).

#### `DELETE /api/permohonan/{id}/dokumen/{dokumen_id}`
Hapus berkas.

---

### 07. OPERATOR (BAGIAN UMUM)

- **Authentication**: `auth:sanctum`
- **Role**: `role:operator`

#### `GET /api/operator/permohonan`
Daftar permohonan masuk ke bagian umum.

#### `POST /api/operator/permohonan/{id}/periksa-administrasi`
Set status ke `lengkap` atau `tidak_lengkap` + catatan + verifikasi dokumen individual.

#### `POST /api/operator/permohonan/{id}/teruskan`
Diteruskan ke Petugas Tata Ruang (status: `didisposisikan`).

---

### 08. PETUGAS (BAGIAN TATA RUANG)

- **Authentication**: `auth:sanctum`
- **Role**: `role:petugas`

#### `GET /api/petugas/permohonan`
Daftar permohonan tugas teknis.

#### `POST /api/petugas/permohonan/{id}/pemeriksaan`
Catatan teknis (status → `pemeriksaan_teknis`).

#### `POST /api/petugas/permohonan/{id}/survey`
Hasil survey lapangan (status → `survey`).

#### `POST /api/petugas/permohonan/{id}/rekomendasi`
Rekomendasi teknis & teruskan ke Verifikator (status → `menunggu_verifikasi`).

---

### 09. VERIFIKATOR (KABID & KADIS)

- **Authentication**: `auth:sanctum`
- **Role**: `role:verifikator`

#### `GET /api/verifikator/permohonan`
Daftar permohonan siap verifikasi.

#### `POST /api/verifikator/permohonan/{id}/setujui`
Persetujuan perizinan (status → `disetujui` → `selesai`).

#### `POST /api/verifikator/permohonan/{id}/tolak`
Penolakan perizinan (status → `ditolak`).

#### `POST /api/verifikator/permohonan/{id}/revisi`
Pengembalian revisi (status → `revisi`).

---

### 10. NOTIFICATIONS

- **Authentication**: `auth:sanctum` (Semua Role)

| Method | Endpoint | Keterangan |
|---|---|---|
| `GET` | `/api/notifications` | Daftar notifikasi permohonan milik user |
| `POST` | `/api/notifications/{id}/read` | Tandai 1 notifikasi dibaca |
| `POST` | `/api/notifications/read-all` | Tandai semua notifikasi dibaca |

---

### 11. DASHBOARD

- **Authentication**: `auth:sanctum`

| Method | Endpoint | Role | Keterangan |
|---|---|---|---|
| `GET` | `/api/dashboard/pemohon` | `pemohon` | Stats total, draft, diproses, disetujui, ditolak |
| `GET` | `/api/dashboard/operator` | `operator` | Stats permohonan masuk, belum diperiksa, lengkap, dll |
| `GET` | `/api/dashboard/petugas` | `petugas` | Stats tugas masuk, pemeriksaan, survey, rekomendasi |
| `GET` | `/api/dashboard/verifikator` | `verifikator` | Stats menunggu verifikasi, disetujui, ditolak, revisi |
| `GET` | `/api/dashboard/admin` | `admin` | Total user per role, total permohonan, stats per jenis & status |

---

### 12. ADMIN MONITORING

- **Authentication**: `auth:sanctum`
- **Role**: `role:admin`

#### `GET /api/admin/monitoring`
Monitoring seluruh permohonan, user penanggung jawab (Pemohon, Operator, Petugas, Verifikator), durasi waktu proses (dalam hari), dan audit trail lengkap.
