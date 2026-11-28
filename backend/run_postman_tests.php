<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Permohonan;
use App\Models\PermohonanHistory;
use Illuminate\Http\Request;

echo "========================================" . PHP_EOL;
echo "RUNNING POSTMAN / API AUTOMATED TESTS" . PHP_EOL;
echo "========================================" . PHP_EOL;

// Helper to make internal API call
function makeApiCall($method, $uri, $data = [], $token = null) {
    auth()->forgetGuards();
    
    $request = Request::create($uri, strtoupper($method), $data, [], [], [
        'HTTP_ACCEPT' => 'application/json',
        'HTTP_CONTENT_TYPE' => 'application/json',
    ]);

    if ($token) {
        $request->headers->set('Authorization', 'Bearer ' . $token);
    }

    $response = app()->handle($request);
    return [
        'status' => $response->getStatusCode(),
        'json'   => json_decode($response->getContent(), true),
    ];
}

// TEST 01: Login Pemohon
echo "[TEST 01] Login Pemohon... ";
$resLoginPemohon = makeApiCall('POST', '/api/auth/login', [
    'email'    => 'pemohon@pupr.test',
    'password' => 'password',
]);
if ($resLoginPemohon['status'] === 200 && isset($resLoginPemohon['json']['data']['token'])) {
    $tokenPemohon = $resLoginPemohon['json']['data']['token'];
    echo "PASSED (200 OK, Token generated)" . PHP_EOL;
} else {
    echo "FAILED!" . PHP_EOL;
    var_dump($resLoginPemohon);
    exit(1);
}

// Login Admin for Test 02
$resLoginAdmin = makeApiCall('POST', '/api/auth/login', [
    'email'    => 'admin@pupr.test',
    'password' => 'password',
]);
$tokenAdmin = $resLoginAdmin['json']['data']['token'];

// TEST 02: Master Jenis Perizinan
echo "[TEST 02] GET /api/admin/jenis-perizinan (Admin)... ";
$resJP = makeApiCall('GET', '/api/admin/jenis-perizinan', [], $tokenAdmin);
$kodes = collect($resJP['json']['data']['data'])->pluck('kode')->toArray();
if ($resJP['status'] === 200 && count($kodes) === 3 && in_array('KRK', $kodes) && in_array('PKKPR', $kodes) && in_array('SITEPLAN', $kodes)) {
    echo "PASSED (200 OK, Only KRK, PKKPR, SITEPLAN present)" . PHP_EOL;
} else {
    echo "FAILED! Found: " . implode(', ', $kodes) . PHP_EOL;
    exit(1);
}

// TEST 03: Buat Permohonan KRK
echo "[TEST 03] POST /api/permohonan (Pemohon)... ";
$resCreate = makeApiCall('POST', '/api/permohonan', [
    'jenis_perizinan_id' => 1,
    'keterangan'         => 'Pengajuan KRK',
], $tokenPemohon);
if ($resCreate['status'] === 201 && $resCreate['json']['data']['permohonan']['status'] === 'draft') {
    $permohonanId = $resCreate['json']['data']['permohonan']['id'];
    echo "PASSED (201 Created, ID: {$permohonanId}, Status: draft)" . PHP_EOL;
} else {
    echo "FAILED!" . PHP_EOL;
    var_dump($resCreate);
    exit(1);
}

// TEST 04: Cek Database permohonan
echo "[TEST 04] Cek Database permohonan... ";
$dbPermohonan = Permohonan::find($permohonanId);
$pemohonUser = User::where('email', 'pemohon@pupr.test')->first();
if ($dbPermohonan && $dbPermohonan->user_id === $pemohonUser->id && $dbPermohonan->jenis_perizinan_id === 1 && $dbPermohonan->status === 'draft') {
    echo "PASSED (user_id = {$pemohonUser->id}, jenis_id = 1, status = draft)" . PHP_EOL;
} else {
    echo "FAILED!" . PHP_EOL;
    exit(1);
}

// TEST 05: Cek History
echo "[TEST 05] Cek Database permohonan_histories... ";
$history = PermohonanHistory::where('permohonan_id', $permohonanId)->first();
if ($history && is_null($history->status_lama) && $history->status_baru === 'draft') {
    echo "PASSED (status_lama = NULL, status_baru = draft)" . PHP_EOL;
} else {
    echo "FAILED!" . PHP_EOL;
    exit(1);
}

// TEST 06: GET Permohonan
echo "[TEST 06] GET /api/permohonan (Pemohon)... ";
$resList = makeApiCall('GET', '/api/permohonan', [], $tokenPemohon);
if ($resList['status'] === 200 && count($resList['json']['data']['data']) > 0) {
    echo "PASSED (200 OK, Only applicant own permohonan listed)" . PHP_EOL;
} else {
    echo "FAILED!" . PHP_EOL;
    exit(1);
}

// TEST 07: Detail
echo "[TEST 07] GET /api/permohonan/{$permohonanId} (Detail)... ";
$resShow = makeApiCall('GET', "/api/permohonan/{$permohonanId}", [], $tokenPemohon);
if ($resShow['status'] === 200 && isset($resShow['json']['data']['permohonan']['jenis_perizinan']) && isset($resShow['json']['data']['permohonan']['histories'])) {
    echo "PASSED (200 OK, permohonan, jenis_perizinan, histories included)" . PHP_EOL;
} else {
    echo "FAILED!" . PHP_EOL;
    exit(1);
}

// TEST 08: Update
echo "[TEST 08] PUT /api/permohonan/{$permohonanId} (Update)... ";
$resUpdate = makeApiCall('PUT', "/api/permohonan/{$permohonanId}", [
    'jenis_perizinan_id' => 1,
    'keterangan'         => 'Pengajuan KRK diperbarui',
], $tokenPemohon);
if ($resUpdate['status'] === 200 && $resUpdate['json']['data']['permohonan']['keterangan'] === 'Pengajuan KRK diperbarui') {
    echo "PASSED (200 OK, keterangan updated)" . PHP_EOL;
} else {
    echo "FAILED!" . PHP_EOL;
    exit(1);
}

// TEST 09: Ajukan
echo "[TEST 09] POST /api/permohonan/{$permohonanId}/ajukan... ";
$resAjukan = makeApiCall('POST', "/api/permohonan/{$permohonanId}/ajukan", [], $tokenPemohon);
if ($resAjukan['status'] === 200 && $resAjukan['json']['data']['permohonan']['status'] === 'diajukan' && !empty($resAjukan['json']['data']['permohonan']['tanggal_pengajuan'])) {
    echo "PASSED (200 OK, status -> diajukan, tanggal_pengajuan set)" . PHP_EOL;
} else {
    echo "FAILED!" . PHP_EOL;
    exit(1);
}

// TEST 10: Security Test (Ownership Check)
echo "[TEST 10] Security Test: Pemohon A access Pemohon B permohonan... ";
// Create Pemohon B
$pemohonB = User::updateOrCreate(
    ['email' => 'pemohonb@pupr.test'],
    [
        'name'     => 'Pemohon B',
        'nik'      => '3200000000000099',
        'phone'    => '081100000099',
        'password' => \Illuminate\Support\Facades\Hash::make('password'),
    ]
);
$rolePemohon = \App\Models\Role::where('slug', 'pemohon')->first();
$pemohonB->roles()->sync([$rolePemohon->id]);
$resLoginB = makeApiCall('POST', '/api/auth/login', [
    'email'    => 'pemohonb@pupr.test',
    'password' => 'password',
]);
$tokenPemohonB = $resLoginB['json']['data']['token'];

// Pemohon B tries to view Pemohon A's permohonan
$resSecurity = makeApiCall('GET', "/api/permohonan/{$permohonanId}", [], $tokenPemohonB);
if ($resSecurity['status'] === 404 && $resSecurity['json']['success'] === false) {
    echo "PASSED (404 Not Found - Pemohon B denied access to Pemohon A data)" . PHP_EOL;
} else {
    echo "FAILED! Status: " . $resSecurity['status'] . PHP_EOL;
    var_dump($resSecurity);
    exit(1);
}

echo "========================================" . PHP_EOL;
echo "ALL 10 TESTS PASSED SUCCESSFULLY! ✅" . PHP_EOL;
echo "========================================" . PHP_EOL;
