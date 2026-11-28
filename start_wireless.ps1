$ADB = "D:\AndroidSDK\platform-tools\adb.exe"
$DEVICE_IP = "192.168.18.19"
$DEVICE_PORT = "5555"

Write-Host "=== PUPR Perizinan - Wireless Dev Setup ===" -ForegroundColor Cyan

# 1. Cek device yang terhubung
Write-Host "`n[1] Mengecek device..." -ForegroundColor Yellow
& $ADB devices

# 2. Hubungkan ke device via Wi-Fi
Write-Host "`n[2] Menghubungkan ke $DEVICE_IP`:$DEVICE_PORT via Wi-Fi..." -ForegroundColor Yellow
$result = & $ADB connect "${DEVICE_IP}:${DEVICE_PORT}" 2>&1
Write-Host $result

if ($result -match "connected" -or $result -match "already connected") {
    Write-Host "  Terhubung!" -ForegroundColor Green
} else {
    Write-Host "  GAGAL terhubung! Pastikan Wireless Debugging di HP aktif." -ForegroundColor Red
    Write-Host "  IP HP: $DEVICE_IP | Port: $DEVICE_PORT" -ForegroundColor Red
    exit 1
}

# 3. Setup reverse port untuk backend Laravel
Write-Host "`n[3] Setup reverse port 8000 (Backend Laravel)..." -ForegroundColor Yellow
& $ADB -s "${DEVICE_IP}:${DEVICE_PORT}" reverse tcp:8000 tcp:8000
Write-Host "  Port 8000 berhasil diteruskan ke laptop!" -ForegroundColor Green

# 4. Tampilkan device list akhir
Write-Host "`n[4] Device yang terhubung:" -ForegroundColor Yellow
& $ADB devices

Write-Host "`n=== Setup selesai! Sekarang jalankan: flutter run ===" -ForegroundColor Cyan
