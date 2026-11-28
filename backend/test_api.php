<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
try {
    // Permohonan 2 is probably the one shown in screenshot PM-2026-00002
    $req = Illuminate\Http\Request::create('/api/petugas/permohonan/2/validasi-kelengkapan', 'POST', ['keputusan' => 'acc', 'butuh_kunjungan' => false]);
    $req->setUserResolver(function() { return App\Models\User::find(2); });
    $controller = app()->make(App\Http\Controllers\Api\PetugasController::class);
    $res = $controller->validasiKelengkapan($req, App\Models\Permohonan::find(2));
    echo $res->getContent();
} catch(\Throwable $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n" . $e->getTraceAsString();
}
