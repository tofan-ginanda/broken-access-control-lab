# Sistem Helpdesk Layanan Internal

Broken Access Control Laboratory untuk penelitian:

> Simulasi dan Analisis Kerentanan Broken Access Control pada Aplikasi Web Menggunakan Metode Penetration Testing berbasis OWASP Framework

Repository ini berisi aplikasi Laravel helpdesk internal dengan dua mode yang memakai source code, route, controller, view, database, akun, data uji, endpoint, dan request pengujian yang sama.

## Peringatan Laboratorium

Aplikasi hanya untuk localhost, `APP_ENV=local`, `APP_ENV=testing`, atau jaringan laboratorium terisolasi. Jangan menjalankan `LAB_MODE=vulnerable` pada production. Provider aplikasi akan menolak kombinasi `APP_ENV=production` dan `LAB_MODE=vulnerable`.

Password akun uji hanya untuk laboratorium lokal.

## Teknologi

- Laravel 12
- PHP 8.2+
- MySQL/MariaDB untuk lokal
- SQLite in-memory untuk test
- Laravel Blade
- Bootstrap dan Bootstrap Icons melalui Vite
- Laravel Sanctum
- PHPUnit Feature Test

## Instalasi

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Atur database lokal:

```env
DB_CONNECTION=mysql
DB_DATABASE=broken_access_control_lab
DB_USERNAME=root
DB_PASSWORD=
LAB_MODE=secure
```

Jalankan migrasi, seeder, asset, dan server:

```bash
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

## Akun Pengujian

| ID | Nama | Email | Password | Role |
|---:|---|---|---|---|
| 1 | User A | user_a@example.test | Password123! | user |
| 2 | User B | user_b@example.test | Password123! | user |
| 3 | Staff 1 | staff_1@example.test | Password123! | staff |
| 4 | Admin 1 | admin_1@example.test | Password123! | admin |

## Mode Secure

```bash
scripts/use-secure-mode.sh
php artisan migrate:fresh --seed
```

PowerShell:

```powershell
.\scripts\use-secure-mode.ps1
php artisan migrate:fresh --seed
```

## Mode Vulnerable

```bash
scripts/use-vulnerable-mode.sh
php artisan migrate:fresh --seed
```

PowerShell:

```powershell
.\scripts\use-vulnerable-mode.ps1
php artisan migrate:fresh --seed
```

## Menjalankan Test

```bash
php artisan test --testsuite=Secure
php artisan test --testsuite=Vulnerable
php artisan test
```

Secure test berhasil bila akses rentan ditolak. Vulnerable test berhasil bila perilaku rentan terkontrol dapat direproduksi.

## Skenario

1. Akses tanpa autentikasi.
2. Forced Browsing.
3. Horizontal Privilege Escalation.
4. Vertical Privilege Escalation.
5. IDOR.
6. BOLA.
7. BFLA.
8. Mass Assignment atau Object Property Manipulation.

## Dokumentasi

- `docs/authorization-matrix.md`
- `docs/test-accounts.md`
- `docs/testing-scenarios.md`
- `docs/scenario-coverage-matrix.md`
- `docs/endpoints.md`
- `docs/testing-guide.md`
- `docs/ui-guide.md`
- `docs/ui-screenshot-checklist.md`
- `docs/openapi.yaml`
- `docs/postman/broken-access-control-lab.postman_collection.json`

## Troubleshooting

Jika perubahan `LAB_MODE` tidak terbaca:

```bash
php artisan config:clear
```

Reset database ke kondisi deterministik:

```bash
php artisan migrate:fresh --seed
```

Jika asset belum tersedia:

```bash
npm run build
```
