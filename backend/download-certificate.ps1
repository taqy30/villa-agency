# Script untuk download certificate bundle untuk Laragon
Write-Host "=== Download Certificate Bundle untuk Laragon ===" -ForegroundColor Green
Write-Host ""

$certUrl = "https://curl.se/ca/cacert.pem"
$certPath = "C:\laragon\etc\ssl\cacert.pem"

# Buat folder jika belum ada
if (-not (Test-Path "C:\laragon\etc\ssl")) {
    New-Item -ItemType Directory -Path "C:\laragon\etc\ssl" -Force | Out-Null
    Write-Host "✅ Folder C:\laragon\etc\ssl sudah dibuat" -ForegroundColor Green
}

# Download certificate bundle
Write-Host "📥 Downloading certificate bundle..." -ForegroundColor Yellow
try {
    Invoke-WebRequest -Uri $certUrl -OutFile $certPath -UseBasicParsing
    Write-Host "✅ Certificate bundle berhasil didownload ke: $certPath" -ForegroundColor Green
    Write-Host ""
    Write-Host "📝 Langkah selanjutnya:" -ForegroundColor Yellow
    Write-Host "1. Buka php.ini di Laragon (klik kanan Laragon → PHP → php.ini)" -ForegroundColor White
    Write-Host "2. Cari section [curl]" -ForegroundColor White
    Write-Host "3. Pastikan ada baris: curl.cainfo=`"$certPath`"" -ForegroundColor White
    Write-Host "4. Jika belum ada, tambahkan baris tersebut" -ForegroundColor White
    Write-Host "5. Save php.ini" -ForegroundColor White
    Write-Host "6. Restart Laragon" -ForegroundColor White
    Write-Host "7. Ubah .env: MAIL_MAILER=smtp" -ForegroundColor White
    Write-Host "8. Clear config: php artisan config:clear" -ForegroundColor White
} catch {
    Write-Host "❌ Error downloading certificate bundle: $_" -ForegroundColor Red
    Write-Host ""
    Write-Host "📝 Alternatif: Download manual dari https://curl.se/ca/cacert.pem" -ForegroundColor Yellow
    Write-Host "   Simpan ke: $certPath" -ForegroundColor White
}


















