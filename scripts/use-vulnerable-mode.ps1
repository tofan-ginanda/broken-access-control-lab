$envPath = Join-Path (Get-Location) ".env"
if (-not (Test-Path $envPath)) {
    Write-Error "File .env tidak ditemukan. Salin .env.example terlebih dahulu."
    exit 1
}

$content = Get-Content -LiteralPath $envPath
if ($content -match '^LAB_MODE=') {
    $content = $content -replace '^LAB_MODE=.*$', 'LAB_MODE=vulnerable'
} else {
    $content += 'LAB_MODE=vulnerable'
}
$content | Set-Content -LiteralPath $envPath
php artisan config:clear
Write-Host "Mode aktif: vulnerable"
