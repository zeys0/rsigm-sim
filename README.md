# SIM RS IGM

Sistem Informasi Manajemen Rumah Sakit IGM. Mengelola alur pendaftaran pasien, rekam medis, rawat inap, IBS, farmasi, radiologi, billing, dan integrasi BPJS serta SatuSehat.

## Teknologi

| Komponen | Versi |
|----------|-------|
| PHP | ^7.1.3 |
| Laravel | 5.8 |
| Database | MySQL / MariaDB |
| Auth | JWT (tymon/jwt-auth) |
| Permission | spatie/laravel-permission |
| Datatable | yajra/laravel-datatables-oracle ~9.0 |
| Excel | phpoffice/phpspreadsheet |
| PDF | spipu/html2pdf |
| Testing | PHPUnit ^7.5 |

## Instalasi

### 1. Clone & Install Dependency

```bash
git clone <repo-url>
cd rsigm-sim
composer install
```

### 2. Konfigurasi Environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`, sesuaikan minimal bagian berikut:

```env
APP_NAME='SIM RSIGM'
APP_URL=http://localhost

DB_HOST=localhost
DB_DATABASE=rsigm_sim
DB_USERNAME=root
DB_PASSWORD=

# Opsional — integrasi BPJS
BPJS_BASE_URL=
BPJS_CONS_ID=
BPJS_CONS_PWD=
BPJS_USER_KEY=

# Opsional — SatuSehat
SATUSEHAT_BASE_URL=
SATUSEHAT_CLIENT_ID=
SATUSEHAT_CLIENT_SECRET=
```

### 3. Migrasi Database

```bash
php artisan migrate
```

Jalankan seeder jika tersedia:

```bash
php artisan db:seed
```

### 4. Storage & Cache

```bash
php artisan storage:link
php artisan config:clear
php artisan cache:clear
```

## Unit Test

### Menjalankan Semua Test

```bash
php vendor/bin/phpunit
```

atau via composer:

```bash
composer test
```

### Menjalankan Per Suite

```bash
# Hanya Unit test
php vendor/bin/phpunit --testsuite Unit

# Hanya Feature test
php vendor/bin/phpunit --testsuite Feature
```

### Menjalankan File Test Tertentu

```bash
php vendor/bin/phpunit tests/Unit/Repositories/RawatInapRepositoryTest.php
```

### Struktur Test

```
tests/
├── Unit/
│   ├── Repositories/
│   │   ├── DokterEksternalRepositoryTest.php
│   │   ├── LogRekamMedisRepositoryTest.php
│   │   └── RawatInapRepositoryTest.php
│   └── Services/
│       └── DokterEksternalServiceTest.php
└── Feature/
    ├── IgdControllerTest.php
    ├── PendaftaranControllerTest.php
    ├── RawatInapControllerTest.php
    └── ... (controller lainnya)
```

> Test berjalan dengan `APP_ENV=testing` dan Telescope dinonaktifkan otomatis. Tidak memerlukan koneksi database eksternal untuk Unit test.

## Linter

```bash
# Cek kode
php vendor/bin/phpcs --standard=PSR2 app/

# Fix otomatis
php vendor/bin/phpcbf --standard=PSR2 app/
```

Untuk VS Code: install ekstensi **phpcs** dan pastikan `php_codesniffer` sudah terinstall via `composer install`.

## Deployment Production

```bash
ssh username@ip_server
cd /var/www/rsigm-sim

git pull origin master
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
```

## Branching

| Tipe | Branch asal | Target MR |
|------|-------------|-----------|
| Hotfix | `master` | `master` |
| Fitur / Update | `develop` | `develop` |
