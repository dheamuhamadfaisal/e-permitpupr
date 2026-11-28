<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\Admin\JenisPerizinanController as AdminJenisPerizinanController;
use App\Http\Controllers\Api\Admin\MonitoringController;
use App\Http\Controllers\Api\JenisPerizinanController;
use App\Http\Controllers\Api\InformasiLayananController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\PermohonanController;
use App\Http\Controllers\Api\DokumenController;
use App\Http\Controllers\Api\OperatorController;
use App\Http\Controllers\Api\PetugasController;
use App\Http\Controllers\Api\VerifikatorController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\BeritaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes (Public)
|--------------------------------------------------------------------------
*/
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/google', [AuthController::class, 'googleLogin']);

/*
|--------------------------------------------------------------------------
| Authentication Routes (Private)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
});


/*
|--------------------------------------------------------------------------
| Jenis Perizinan — Semua User Login (auth:sanctum)
| Digunakan Pemohon saat membuat permohonan baru
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    // GET /api/jenis-perizinan   daftar jenis perizinan aktif (KRK, SITEPLAN)
    Route::get('/jenis-perizinan', [JenisPerizinanController::class, 'index']);

    // GET /api/informasi-layanan daftar informasi layanan publik (8 statis)
    Route::get('/informasi-layanan', [InformasiLayananController::class, 'index']);

    // Berita & Informasi Terkini
    Route::get('/berita', [BeritaController::class, 'index']);
    Route::get('/berita/{berita}', [BeritaController::class, 'show']);

    // Profil Dinas
    Route::get('/profil-dinas', [\App\Http\Controllers\Api\ProfilDinasController::class, 'show']);
});


/*
|--------------------------------------------------------------------------
| Admin — User Management & Master Data
| Middleware: auth:sanctum + role:admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        // --- User Management ---
        // GET    /api/admin/users         → index  (daftar user + filter)
        // POST   /api/admin/users         → store  (buat user internal)
        // GET    /api/admin/users/{user}  → show   (detail user)
        // PUT    /api/admin/users/{user}  → update (update data/role/status/password)
        // DELETE /api/admin/users/{user}  → destroy (hapus user)
        Route::apiResource('users', AdminUserController::class);

        // --- Master Data: Jenis Perizinan ---
        // GET    /api/admin/jenis-perizinan              → index  (daftar + filter)
        // POST   /api/admin/jenis-perizinan              → store  (buat baru)
        // GET    /api/admin/jenis-perizinan/{id}         → show   (detail)
        // PUT    /api/admin/jenis-perizinan/{id}         → update (edit)
        // DELETE /api/admin/jenis-perizinan/{id}         → destroy (hapus)
        Route::apiResource('jenis-perizinan', AdminJenisPerizinanController::class)
             ->parameters(['jenis-perizinan' => 'jenis_perizinan']);

        // --- Monitoring ---
        // GET    /api/admin/monitoring                   → monitoring seluruh permohonan
        Route::get('/monitoring', [MonitoringController::class, 'index']);
        // GET    /api/admin/monitoring/{id}              → detail monitoring permohonan
        Route::get('/monitoring/{id}', [MonitoringController::class, 'show']);
        // DELETE /api/admin/monitoring/{id}              → hapus permohonan permanen
        Route::delete('/monitoring/{id}', [MonitoringController::class, 'destroy']);

    });

/*
|--------------------------------------------------------------------------
| Profile — Semua role yang sudah login
| Middleware: auth:sanctum
| Catatan: role tidak dapat diubah melalui endpoint ini
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')
    ->prefix('profile')
    ->group(function () {

        // GET /api/profile         → tampilkan profil user saat ini
        Route::get('/',          [ProfileController::class, 'show']);

        // PUT /api/profile         → update profil (name, nik, phone, email)
        Route::put('/',          [ProfileController::class, 'update']);

        // PUT /api/profile/password → ganti password
        Route::put('/password',  [ProfileController::class, 'updatePassword']);

        // POST /api/profile/avatar → ganti foto profil
        Route::post('/avatar',   [ProfileController::class, 'uploadAvatar']);

    });

/*
|--------------------------------------------------------------------------
| Permohonan — Pemohon (Masyarakat)
| Middleware: auth:sanctum + role:pemohon
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'role:pemohon'])
    ->prefix('permohonan')
    ->group(function () {

        // GET    /api/permohonan/my-krk-terbit → daftar Surat KRK terbit milik sendiri
        Route::get('/my-krk-terbit', [PermohonanController::class, 'myKrkTerbit']);

        // GET    /api/permohonan           → daftar permohonan milik sendiri
        Route::get('/',    [PermohonanController::class, 'index']);

        // POST   /api/permohonan           → buat permohonan baru (status: draft)
        Route::post('/',   [PermohonanController::class, 'store']);

        // GET    /api/permohonan/{id}      → detail permohonan (ownership check)
        Route::get('/{permohonan}',  [PermohonanController::class, 'show']);

        // PUT    /api/permohonan/{id}      → update data (hanya saat draft/tidak_lengkap)
        Route::put('/{permohonan}',  [PermohonanController::class, 'update']);

        // POST   /api/permohonan/{id}/ajukan → submit: draft/tidak_lengkap → diajukan
        Route::post('/{permohonan}/ajukan', [PermohonanController::class, 'ajukan']);

        // --- Dokumen / Berkas Persyaratan ---
        // GET    /api/permohonan/{id}/dokumen              → daftar dokumen
        Route::get('/{permohonan}/dokumen', [DokumenController::class, 'index']);

        // POST   /api/permohonan/{id}/dokumen              → upload dokumen baru
        Route::post('/{permohonan}/dokumen', [DokumenController::class, 'store']);

        // DELETE /api/permohonan/{id}/dokumen/{dokumen}    → hapus dokumen
        Route::delete('/{permohonan}/dokumen/{dokumen}', [DokumenController::class, 'destroy']);

    });

/*
|--------------------------------------------------------------------------
| Operator — Bagian Umum
| Middleware: auth:sanctum + role:operator
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'role:operator'])
    ->prefix('operator')
    ->group(function () {

        // GET  /api/operator/permohonan                             → daftar permohonan masuk
        Route::get('/permohonan',                            [OperatorController::class, 'index']);

        // GET  /api/operator/permohonan/{permohonan}                → detail permohonan
        Route::get('/permohonan/{permohonan}',               [OperatorController::class, 'show']);

        // POST /api/operator/permohonan/{permohonan}/periksa-administrasi → periksa administrasi & dokumen
        Route::post('/permohonan/{permohonan}/periksa-administrasi', [OperatorController::class, 'periksaAdministrasi']);

        // POST /api/operator/permohonan/{permohonan}/teruskan             → teruskan permohonan ke petugas
        Route::post('/permohonan/{permohonan}/teruskan',            [OperatorController::class, 'teruskan']);

        // Berita Management
        Route::post('/berita', [BeritaController::class, 'store']);
        Route::post('/berita/{berita}', [BeritaController::class, 'update']);
        Route::delete('/berita/{berita}', [BeritaController::class, 'destroy']);

        // Profil Dinas Management
        Route::post('/profil-dinas', [\App\Http\Controllers\Api\ProfilDinasController::class, 'update']);

        // Kelola Informasi Layanan Publik (Data 8 Layanan Statis)
        Route::put('/informasi-layanan/{id}', [InformasiLayananController::class, 'update']);
    });

/*
|--------------------------------------------------------------------------
| Petugas — Bagian Tata Ruang
| Middleware: auth:sanctum + role:petugas
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'role:petugas'])
    ->prefix('petugas')
    ->group(function () {

        // GET  /api/petugas/permohonan                             → daftar permohonan didisposisikan
        Route::get('/permohonan',                            [PetugasController::class, 'index']);

        // GET  /api/petugas/arsip                                  → daftar arsip (survei/terbit)
        Route::get('/arsip',                                 [PetugasController::class, 'arsip']);

        // GET  /api/petugas/permohonan/{permohonan}                → detail permohonan
        Route::get('/permohonan/{permohonan}',               [PetugasController::class, 'show']);

        // POST /api/petugas/permohonan/{permohonan}/validasi-kelengkapan → ACC / TOLAK kelengkapan
        Route::post('/permohonan/{permohonan}/validasi-kelengkapan', [PetugasController::class, 'validasiKelengkapan']);

        // POST /api/petugas/permohonan/{permohonan}/kunjungan-lapangan → simpan hasil survey
        Route::post('/permohonan/{permohonan}/kunjungan-lapangan',   [PetugasController::class, 'kunjunganLapangan']);

        // POST /api/petugas/permohonan/{permohonan}/analisis           → ACC / TOLAK analisis
        Route::post('/permohonan/{permohonan}/analisis',             [PetugasController::class, 'analisis']);

        // POST /api/petugas/permohonan/{permohonan}/terbit             → upload PDF & terbitkan surat
        Route::post('/permohonan/{permohonan}/terbit',               [PetugasController::class, 'terbit']);

    });

/*
|--------------------------------------------------------------------------
| Notifications — Private (Semua User Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')
    ->prefix('notifications')
    ->group(function () {
        Route::get('/',                      [NotificationController::class, 'index']);
        Route::post('/{id}/read',            [NotificationController::class, 'markAsRead']);
        Route::post('/read-all',             [NotificationController::class, 'markAllAsRead']);
    });

/*
|--------------------------------------------------------------------------
| Dashboard — Berdasarkan Role
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')
    ->prefix('dashboard')
    ->group(function () {
        Route::get('/pemohon',      [DashboardController::class, 'pemohon'])->middleware('role:pemohon');
        Route::get('/operator',     [DashboardController::class, 'operator'])->middleware('role:operator');
        Route::get('/petugas',      [DashboardController::class, 'petugas'])->middleware('role:petugas');
        Route::get('/admin',        [DashboardController::class, 'admin'])->middleware('role:admin');
    });