# Panduan Testing

Reset data:

```bash
php artisan migrate:fresh --seed
```

Secure suite:

```bash
php artisan test --testsuite=Secure
```

Vulnerable suite:

```bash
php artisan test --testsuite=Vulnerable
```

Seluruh test:

```bash
php artisan test
```

Test memakai SQLite in-memory, `RefreshDatabase`, dan seeder deterministik.
