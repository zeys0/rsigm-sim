# RSIGM SIM — Sistem Informasi Manajemen Rumah Sakit Gigi dan Mulut

## Daftar Isi

1. [Overview](#1-overview)
2. [Tech Stack](#2-tech-stack)
3. [Arsitektur Sistem](#3-arsitektur-sistem)
4. [Struktur Direktori](#4-struktur-direktori)
5. [Modul & Fitur](#5-modul--fitur)
   - [5.1 Autentikasi & Manajemen Akses](#51-autentikasi--manajemen-akses)
   - [5.2 Pendaftaran Pasien](#52-pendaftaran-pasien)
   - [5.3 Rekam Medis](#53-rekam-medis)
   - [5.4 Poli Gigi & Tindakan Dental](#54-poli-gigi--tindakan-dental)
   - [5.5 Radiologi](#55-radiologi)
   - [5.6 IGD (Instalasi Gawat Darurat)](#56-igd-instalasi-gawat-darurat)
   - [5.7 Spesialis](#57-spesialis)
   - [5.8 Rawat Inap](#58-rawat-inap)
   - [5.9 Farmasi & Resep](#59-farmasi--resep)
   - [5.10 Billing & Keuangan](#510-billing--keuangan)
   - [5.11 Laporan & Rekap](#511-laporan--rekap)
   - [5.12 Manajemen Mahasiswa/Koas](#512-manajemen-mahasiswakoas)
   - [5.13 Master Data](#513-master-data)
6. [Integrasi Eksternal](#6-integrasi-eksternal)
   - [6.1 BPJS vClaim](#61-bpjs-vclaim)
   - [6.2 SatuSehat (FHIR)](#62-satusehat-fhir)
   - [6.3 iCare BPJS](#63-icare-bpjs)
   - [6.4 ApliCares](#64-aplicares)
   - [6.5 Google OAuth](#65-google-oauth)
7. [Database Overview](#7-database-overview)
8. [Role & Hak Akses](#8-role--hak-akses)
9. [Setup & Instalasi](#9-setup--instalasi)
10. [Konfigurasi Environment](#10-konfigurasi-environment)
11. [API Endpoints](#11-api-endpoints)

---

## 1. Overview

**RSIGM SIM** adalah Sistem Informasi Manajemen yang dikembangkan khusus untuk kebutuhan operasional Rumah Sakit Gigi dan Mulut (RSGM). Sistem ini mencakup seluruh alur pelayanan pasien — dari pendaftaran, pemeriksaan klinis, tindakan medis, billing, hingga pelaporan keuangan.

**Tujuan utama:**
- Digitalisasi seluruh proses pelayanan klinis dan administratif
- Integrasi dengan sistem nasional (BPJS, SatuSehat)
- Mendukung kegiatan pendidikan (koas/mahasiswa kedokteran gigi)
- Menyediakan laporan keuangan dan statistik yang akurat

**Target pengguna:** Dokter, perawat, tenaga farmasi, administrasi, kasir, manajer, dan mahasiswa koas.

---

## 2. Tech Stack

### Backend
| Komponen | Teknologi | Versi |
|---|---|---|
| Framework | Laravel | 5.8 |
| Bahasa | PHP | 7.3 |
| Database Utama | MySQL | - |
| Database Antrian | MySQL (koneksi terpisah) | - |
| Autentikasi API | JWT (tymon/jwt-auth) | dev-develop |
| DataTables Server-side | Yajra DataTables | ~9.0 |
| PDF Generation | spipu/html2pdf | ^5.2 |
| Excel Export | PhpSpreadsheet | ^1.10 |
| Image Processing | Intervention Image | ^2.5 |
| Debugging | Laravel Telescope | - |

### Frontend
| Komponen | Teknologi | Versi |
|---|---|---|
| CSS Framework | Bootstrap | ^4.1.0 |
| DOM Manipulation | jQuery | ^3.2 |

---

## 3. Arsitektur Sistem

### Pola Arsitektur
Sistem menggunakan pola **MVC (Model-View-Controller)** standar Laravel dengan tambahan **Service Layer** untuk memisahkan logika bisnis dari controller.

```
Request (HTTP)
    │
    ▼
Routes (web.php / api.php)
    │
    ▼
Middleware (Auth, Role, CORS)
    │
    ▼
Controller
    │
    ├── Service Layer (Business Logic)
    │       └── Model (Eloquent ORM)
    │               └── MySQL Database
    │
    └── View (Blade Template)
```

### Dual Database Connection
- **`mysql`** — database utama untuk seluruh data SIM RS (`rsigm_sim`)
- **`mysql_antrian`** — database terpisah untuk sistem antrian pendaftaran pasien

### Tipe Endpoint
- **Web Routes** (`routes/web.php`) — untuk antarmuka pengguna berbasis HTML/Blade
- **API Routes** (`routes/api.php`) — untuk komunikasi AJAX, Vue.js, dan integrasi eksternal

### Service Layer
Logika bisnis kompleks dipisahkan ke dalam 27 service class di `app/Services/`, antara lain:
`BpjsVclaimService`, `SatuSehatService`, `PendaftaranService`, `BillingService`, `FarmasiService`, `RadiologiService`, `RawatInapService`, dll.

---

## 4. Struktur Direktori

```
rsigm-sim/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # 74 controller
│   │   └── Middleware/
│   ├── Models/               # 87 model Eloquent
│   └── Services/             # 27 service class (business logic)
├── database/
│   └── migrations/           # 295+ migration file
├── resources/
│   ├── views/                # Blade templates
│   └── assets/               # Vue.js components, SCSS
├── routes/
│   ├── web.php               # Route antarmuka web
│   └── api.php               # Route API
├── public/
│   └── images/               # Gambar pasien, radiologi
├── storage/
│   └── logs/                 # Log aplikasi
└── config/                   # Konfigurasi aplikasi
```

---

## 5. Modul & Fitur

### 5.1 Autentikasi & Manajemen Akses

**Fitur:**
- Login dengan username/password
- Login via Google OAuth (Laravel Socialite)
- JWT token untuk akses API
- Role-based access control (RBAC) via Spatie Permission
- Manajemen grup pengguna dan menu

**Flow Login:**
```
User → Form Login → AuthController
    ├── Verifikasi kredensial (users table)
    ├── Cek role & permission (Spatie)
    └── Redirect ke dashboard sesuai role
```

**Struktur Akses:**
- `users` — akun pengguna
- `users_groups` — kelompok/role
- `users_menu` — item menu yang tersedia
- `users_groups_get_menu` — mapping grup ke menu

---

### 5.2 Pendaftaran Pasien

**Fitur:**
- Pendaftaran pasien baru dan lama
- Pendaftaran online (via form publik, data masuk ke `pasien_temp`)
- Lookup data BPJS peserta real-time
- Pencarian pasien (nama, NIK, nomor rekam medis)
- Manajemen antrian menggunakan database terpisah
- Pemilihan unit/poli tujuan
- Penjadwalan dan kontrol ulang pasien

**Flow Pendaftaran:**
```
Loket → PendaftaranController
    ├── Input data pasien (baru/lama)
    ├── Verifikasi BPJS (BpjsVclaimService → API BPJS)
    ├── Buat log_pendaftaran
    ├── Assign ke antrian unit
    └── Cetak kartu/nomor antrian
```

**Tabel utama:** `pasien`, `log_pendaftaran`, `pasien_temp`, `log_antrian`

---

### 5.3 Rekam Medis

**Fitur:**
- Rekam medis terintegrasi per kunjungan
- CPPT (Catatan Perkembangan Pasien Terintegrasi) — format SOAP
- Riwayat kunjungan lengkap per pasien
- Pencatatan diagnosa ICD-10 dan ICD-9
- Rujukan internal antar poli
- Rujukan eksternal ke fasilitas lain
- Sinkronisasi data ke SatuSehat (FHIR)

**Flow Pemeriksaan:**
```
Pasien dipanggil → Dokter/Perawat buka rekam medis
    ├── Input anamnesis, pemeriksaan fisik
    ├── Input diagnosa (ICD-10/ICD-9)
    ├── Buat CPPT (Subjektif, Objektif, Asesmen, Plan)
    ├── Buat order tindakan / resep
    ├── Input rujukan (jika perlu)
    └── Kirim data ke SatuSehat (opsional)
```

**Tabel utama:** `log_rekam_medis`, `log_rekam_medis_cppt`, `log_icd10`, `log_icd9`, `log_rujukan_internal`, `log_rujukan_eksternal`

---

### 5.4 Poli Gigi & Tindakan Dental

**Fitur:**
- Odontogram digital (peta gigi grafis)
- Pencatatan kondisi tiap gigi
- Oral screening
- Tindakan dental per gigi
- Lab dental (permintaan lab ke laboratorium gigi)
- Default terapi gigi (template tindakan)
- Penilaian koas/mahasiswa per tindakan

**Flow Tindakan Dental:**
```
DentalController
    ├── Buka odontogram pasien
    ├── Update kondisi gigi (log_odontogram_detail)
    ├── Input tindakan per gigi (log_tindakan_dental)
    ├── Assign ke dokter/koas (log_tindakan_karyawan)
    ├── Order lab (log_lab_dental) jika diperlukan
    └── Generate billing otomatis
```

**Tabel utama:** `log_odontogram`, `log_odontogram_detail`, `log_tindakan_dental`, `log_oral_screening`, `log_lab_dental`

---

### 5.5 Radiologi

**Fitur:**
- Permintaan foto radiologi dari poli
- Pencatatan teknik radiologi
- Upload gambar hasil radiologi
- Preview gambar (multiple image per kunjungan)
- Hasil radiologi terintegrasi ke rekam medis

**Flow Radiologi:**
```
Dokter → Buat permintaan radiologi
    ↓
Petugas Radiologi (RadiologiController)
    ├── Terima permintaan (log_radiologi)
    ├── Pilih teknik (master_teknik_radiologi)
    ├── Upload gambar hasil (log_radiologi_image)
    └── Hasil bisa dilihat di rekam medis pasien
```

**Tabel utama:** `log_radiologi`, `log_radiologi_image`, `master_teknik_radiologi`

---

### 5.6 IGD (Instalasi Gawat Darurat)

**Fitur:**
- Triase dan pencatatan kondisi awal pasien IGD
- Rekam medis khusus IGD
- Tindakan dan resep dari IGD
- Integrasi billing IGD

**Tabel utama:** `log_igd`

---

### 5.7 Spesialis

**Fitur:**
- Konsultasi ke dokter spesialis
- Rekam medis per unit spesialis
- Tindakan spesialis (master_spesialis_tindakan)
- Laporan kunjungan per unit spesialis

**Tabel utama:** `log_spesialis`, `master_spesialis`, `master_spesialis_tindakan`

---

### 5.8 Rawat Inap

**Fitur:**
- Admisi pasien rawat inap
- Manajemen kamar dan kelas (VIP, kelas 1/2/3)
- Monitoring ketersediaan tempat tidur real-time
- Pencatatan layanan rawat inap harian
- DPJP (Dokter Penanggung Jawab Pasien) assignment
- Discharge dan resume medis

**Flow Rawat Inap:**
```
Admisi → RawatInapController
    ├── Pilih kamar tersedia (ketersediaan_tempat_tidur)
    ├── Buat log_rawat_inap
    ├── Assign DPJP
    ├── Pencatatan layanan harian (log_rawat_inap_layanan)
    └── Discharge → update status kamar → finalisasi billing
```

**Tabel utama:** `log_rawat_inap`, `log_rawat_inap_layanan`, `kamar`, `kamar_type`, `ketersediaan_tempat_tidur`

---

### 5.9 Farmasi & Resep

**Fitur:**
- Penulisan resep oleh dokter
- Verifikasi dan dispensing oleh farmasi
- Manajemen stok obat
- Master obat dengan kategori, satuan, supplier
- Riwayat resep per pasien

**Flow Resep:**
```
Dokter → Tulis resep (log_resep + log_resep_detail)
    ↓
Farmasi (FarmasiController)
    ├── Terima resep
    ├── Verifikasi ketersediaan stok (master_obat)
    ├── Dispensing obat (log_farmasi + log_farmasi_detail)
    └── Update stok → Pasien ambil obat
```

**Tabel utama:** `log_resep`, `log_resep_detail`, `log_farmasi`, `log_farmasi_detail`, `master_obat`, `master_obat_kategori`, `master_obat_satuan`, `master_obat_supplier`

---

### 5.10 Billing & Keuangan

**Fitur:**
- Generate billing otomatis dari tindakan, farmasi, dan layanan
- Billing bahan habis pakai
- Manajemen deposit pasien
- Pembayaran tunai, BPJS, asuransi
- Jasa medis per dokter/karyawan
- Tarif per unit dan jenis pasien
- Laporan keuangan harian/bulanan/tahunan
- Rekap keuangan untuk direksi
- Periode keuangan dengan approval
- Export Excel dan PDF

**Flow Billing:**
```
Selesai pelayanan → BillingController
    ├── Load semua tindakan & layanan pasien
    ├── Hitung tarif (master_tarif × jenis pasien)
    ├── Kurangi deposit (jika ada)
    ├── Konfirmasi pembayaran (log_billing_bayar)
    ├── Generate kwitansi PDF
    └── Update jasa medis (log_tindakan_karyawan)
```

**Tabel utama:** `log_billing`, `log_billing_bayar`, `log_billing_bahan`, `log_deposit`, `master_tarif`, `master_jenis_tarif`, `laporan_keuangan`

---

### 5.11 Laporan & Rekap

**Laporan yang tersedia:**

| Laporan | Controller |
|---|---|
| Rekapitulasi kunjungan | RekapitulasiController |
| Demografi pasien | DemografiController |
| Laporan keuangan | LaporanKeuanganController |
| Rekap keuangan | RekapKeuanganController |
| Laporan direksi | DireksiController |
| Morbiditas (top 10 penyakit) | MorbiditasController |
| Jasa medis karyawan | LaporanKeuanganController |

**Format output:** Tampilan web (DataTables), export Excel (PhpSpreadsheet), export PDF (html2pdf)

---

### 5.12 Manajemen Mahasiswa/Koas

**Fitur:**
- Pendaftaran mahasiswa koas
- Pengelompokan mahasiswa per kelompok/rotasi
- Tracking tindakan yang dilakukan oleh mahasiswa
- Penilaian kinerja dan kompetensi
- Laporan aktivitas mahasiswa

**Tabel utama:** `karyawan` (dengan tipe mahasiswa), `kelompok_mahasiswa`

---

### 5.13 Master Data

Data referensi yang dikelola admin:

| Master | Keterangan |
|---|---|
| Unit & Instalasi | Poli, ruangan, instalasi |
| Diagnosa (ICD-10/9) | Kode diagnosa standar |
| Tindakan | Prosedur medis dan tarif |
| Obat | Nama, kategori, satuan, supplier |
| Tarif | Tarif per unit dan jenis pasien |
| Karyawan | Dokter, perawat, tenaga kesehatan |
| Kamar | Tipe dan daftar kamar rawat inap |
| Teknik Radiologi | Jenis foto radiologi |
| Dokter/Faskes Eksternal | Rujukan ke luar |
| Wilayah | Provinsi, kota, kecamatan, kelurahan |
| Agama & Ras | Data demografis pasien |

---

## 6. Integrasi Eksternal

### 6.1 BPJS vClaim

Integrasi dengan sistem **vClaim BPJS Kesehatan** untuk verifikasi dan administrasi peserta JKN.

**Fitur:**
- Cek eligibilitas peserta BPJS (real-time)
- Pembuatan SEP (Surat Eligibilitas Peserta)
- Manajemen rujukan BPJS (masuk dan keluar)
- Rujuk balik (reverse referral)
- Rencana kontrol (follow-up appointment)
- Lookup DPJP (Dokter Penanggung Jawab Pasien)
- Monitoring kunjungan BPJS harian

**Konfigurasi (.env):**
```
BPJS_BASE_URL=
BPJS_CONS_ID=
BPJS_CONS_PWD=
BPJS_USER_KEY=
```

**Service:** `BpjsVclaimService`, `BpjsRujukanService`, `BpjsRujukBalikService`, `BpjsRencanaKontrolService`

---

### 6.2 SatuSehat (FHIR)

Integrasi dengan **Platform SatuSehat** Kemenkes RI untuk pertukaran data kesehatan nasional menggunakan standar **HL7 FHIR R4**.

**Resource FHIR yang didukung:**
- `Patient` — data pasien
- `Condition` — diagnosa
- `Observation` — hasil pemeriksaan/observasi
- `Procedure` — tindakan medis
- `Composition` — dokumen rekam medis
- `Organization` — profil fasilitas kesehatan
- `Location` — lokasi/ruangan

**Flow Sinkronisasi:**
```
Pelayanan selesai → SatuSehatService
    ├── Ambil/refresh OAuth token (satusehat_token)
    ├── Build FHIR Bundle resource
    ├── POST ke API SatuSehat
    ├── Simpan response (log_respon_bundle_satu_sehat)
    └── Catat log (log_satu_sehat)
```

**Konfigurasi (.env):**
```
SATUSEHAT_BASE_URL=
SATUSEHAT_OAUTH=
SATUSEHAT_CLIENT_ID=
SATUSEHAT_CLIENT_SECRET=
```

---

### 6.3 iCare BPJS

Integrasi dengan portal **iCare** untuk keperluan tambahan administrasi BPJS. Dikelola via `ICareController`.

---

### 6.4 ApliCares

Integrasi dengan platform **ApliCares** untuk layanan tambahan. Dikonfigurasi via:
```
APLICARE_BASE_URL=
```
Dikelola via `AplicaresController` dan `AplicaresService`.

---

### 6.5 Google OAuth

Login alternatif menggunakan akun Google via **Laravel Socialite**.

**Konfigurasi (.env):**
```
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URL=
```

---

## 7. Database Overview

Database terdiri dari **295+ migration** yang dikelompokkan sebagai berikut:

### Kelompok Tabel

| Kelompok | Tabel Utama |
|---|---|
| **Pasien** | `pasien`, `pasien_temp`, `pasien_jenis`, `pasien_pekerjaan`, `pasien_pendidikan` |
| **Pendaftaran** | `log_pendaftaran`, `log_pendaftaran_temp`, `riwayat_pasien` |
| **Rekam Medis** | `log_rekam_medis`, `log_rekam_medis_cppt`, `log_icd9`, `log_icd10` |
| **Dental** | `log_odontogram`, `log_odontogram_detail`, `log_tindakan_dental`, `log_oral_screening`, `log_lab_dental` |
| **Tindakan** | `log_tindakan`, `log_tindakan_karyawan` |
| **Radiologi** | `log_radiologi`, `log_radiologi_image` |
| **Spesialis** | `log_spesialis` |
| **IGD** | `log_igd` |
| **Rawat Inap** | `log_rawat_inap`, `log_rawat_inap_layanan`, `kamar`, `kamar_type`, `ketersediaan_tempat_tidur` |
| **Farmasi** | `log_resep`, `log_resep_detail`, `log_farmasi`, `log_farmasi_detail` |
| **BPJS** | `bpjs_sep`, `bpjs_rujukan`, `bpjs_rujuk_balik`, `bpjs_rencana_kontrol` |
| **SatuSehat** | `log_satu_sehat`, `log_respon_bundle_satu_sehat`, `satusehat_token`, `composition`, `condition`, `observation`, `procedure` |
| **Rujukan** | `rujukan`, `log_rujukan_internal`, `log_rujukan_eksternal` |
| **Billing** | `log_billing`, `log_billing_bayar`, `log_billing_bahan`, `log_deposit` |
| **Keuangan** | `laporan_keuangan`, `log_periode`, `log_periode_approval`, `setting_approval` |
| **Master Data** | `master_unit`, `master_tindakan`, `master_obat`, `master_tarif`, `master_diagnosa`, `master_icd10`, `master_icd9` |
| **Karyawan** | `karyawan`, `kelompok_mahasiswa` |
| **Users & Akses** | `users`, `users_groups`, `users_menu`, `permissions`, `roles` |
| **Wilayah** | `wilayah_provinsi`, `wilayah_kota`, `wilayah_kecamatan`, `wilayah_kelurahan` |
| **Notifikasi** | `notification` |

### Konvensi
- Semua tabel menggunakan `timestamps` (`created_at`, `updated_at`)
- Tabel yang mendukung soft delete menggunakan `deleted_at`
- Tabel log biasanya prefiks `log_`
- Tabel master data biasanya prefiks `master_`

---

## 8. Role & Hak Akses

Sistem menggunakan **Spatie Laravel Permission** dengan dua konsep utama: **Role** dan **Permission**.

### Hierarki Akses

| Level | Contoh Role | Akses |
|---|---|---|
| Superadmin | Administrator | Semua fitur dan konfigurasi |
| Manajemen | Direktur, Manager | Laporan, dashboard direksi |
| Klinis | Dokter, Dokter Spesialis | Rekam medis, tindakan, resep |
| Paramedis | Perawat, Asisten Dokter | Rekam medis, tindakan, pendaftaran |
| Penunjang | Radiologi, Farmasi, Lab | Modul masing-masing |
| Administrasi | Loket, Kasir | Pendaftaran, billing, laporan keuangan |
| Pendidikan | Mahasiswa/Koas | Tindakan terbatas sesuai rotasi |

### Manajemen Akses
- Role dan permission dikelola via `UsersController`
- Menu yang tampil dikontrol per grup (`users_groups_get_menu`)
- Setiap route kritis dilindungi middleware `permission:` atau `role:`

---

## 9. Setup & Instalasi

### Requirement
- PHP >= 7.1.3 dengan ekstensi: `openssl`, `pdo`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`, `gd`
- MySQL >= 5.7
- Composer
- Node.js & NPM
- Web server: Apache / Nginx

### Langkah Instalasi

```bash
# 1. Clone repository
git clone <repo-url> rsigm-sim
cd rsigm-sim

# 2. Install dependensi PHP
composer install

# 3. Salin dan konfigurasi environment
cp .env.example .env
php artisan key:generate

# 4. Konfigurasi database di .env
# DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 5. Jalankan migrasi dan seeder
php artisan migrate
php artisan db:seed

# 6. Install dependensi frontend
npm install
npm run dev        # development
npm run production # production

# 7. Set permission storage
chmod -R 775 storage bootstrap/cache

# 8. Buat symlink storage
php artisan storage:link

# 9. Generate JWT secret
php artisan jwt:secret
```

### Konfigurasi Web Server (Nginx)

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/rsigm-sim/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

---

## 10. Konfigurasi Environment

Salin `.env.example` ke `.env` dan sesuaikan nilai berikut:

```dotenv
# Aplikasi
APP_NAME="RSIGM SIM"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database Utama
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=rsigm_sim
DB_USERNAME=your_user
DB_PASSWORD=your_password

# Database Antrian (opsional)
DB_ANTRIAN_CONNECTION=mysql
DB_ANTRIAN_HOST=
DB_ANTRIAN_DATABASE=
DB_ANTRIAN_USERNAME=
DB_ANTRIAN_PASSWORD=

# BPJS vClaim
BPJS_BASE_URL=https://apijkn.bpjs-kesehatan.go.id/vclaim-rest
BPJS_CONS_ID=
BPJS_CONS_PWD=
BPJS_USER_KEY=

# SatuSehat
SATUSEHAT_BASE_URL=https://api-satusehat.kemkes.go.id
SATUSEHAT_OAUTH=https://api-satusehat.kemkes.go.id/oauth2/v1
SATUSEHAT_CLIENT_ID=
SATUSEHAT_CLIENT_SECRET=

# ApliCares
APLICARE_BASE_URL=

# Google OAuth
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URL=https://yourdomain.com/auth/google/callback

# ID Pasien Blank (pasien default untuk form kosong)
ID_PASIEN_BLANK=26555

# Force HTTPS di production
FORCE_HTTPS=true

# SatuSehat aktif/nonaktif
SERVICE_SATUSEHAT=true
```

---

## 11. API Endpoints

Endpoint API tersedia di prefix `/api/v1/`. Semua endpoint (kecuali login) memerlukan header:
```
Authorization: Bearer <JWT_TOKEN>
```

### Autentikasi
| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/login` | Login dan dapatkan JWT token |

### Pasien
| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/v1/pasien` | List pasien |
| GET | `/api/v1/pasien/{id}` | Detail pasien |
| POST | `/api/v1/pasien` | Tambah pasien baru |
| PUT | `/api/v1/pasien/{id}` | Update data pasien |

### BPJS
| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/v1/bpjs/peserta/{noKartu}` | Cek eligibilitas peserta |
| GET | `/api/v1/bpjs/rujukan/{noRujukan}` | Cek data rujukan |
| POST | `/api/v1/bpjs/sep` | Buat SEP |

### Select Options (untuk dropdown dinamis)
| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/select/dokter` | List dokter aktif |
| GET | `/api/select/obat` | List obat tersedia |
| GET | `/api/select/tindakan` | List tindakan |
| GET | `/api/select/diagnosa` | List diagnosa ICD-10 |

> Dokumentasi endpoint lengkap dapat dilihat dari `routes/api.php` dan `routes/web.php`.

---

*Dokumentasi ini dibuat berdasarkan analisis codebase. Perbarui setiap kali ada penambahan modul atau perubahan arsitektur signifikan.*
