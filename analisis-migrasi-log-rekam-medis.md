# Analisis Migrasi ke `log_rekam_medis`

## Keputusan Teknis

### Menggunakan Laravel Migration File untuk Migrasi Data

Migration data dimasukkan ke file migration Laravel (bukan seeder/command), dengan ketentuan:
- Method `down()` **dikosongkan** — tidak ada rollback data (terlalu berisiko)
- Setiap migration data bersifat **idempotent** via guard `WHERE NOT EXISTS`
- Migration schema (ALTER TABLE) harus dibuat **sebelum** migration data

### Kolom `referensi_tabel` — Perlu Ditambahkan

`referensi_id` saja tidak cukup sebagai flag idempotency karena ID bisa tumpang tindih antar tabel sumber (misal `referensi_id=5` bisa dari `log_igd` atau `log_spesialis`). Perlu kombinasi keduanya:

```
referensi_id=5 + referensi_tabel='log_igd'      → unik, aman dicek
referensi_id=5 + referensi_tabel='log_spesialis' → record berbeda, tidak konflik
```

Untuk record yang sudah langsung masuk `log_rekam_medis` (IBS, Rawat Inap baru, Pemeriksaan Fisik), `referensi_tabel` akan **NULL** — ini OK.

### Pola Idempotency (Guard WHERE NOT EXISTS)

```sql
INSERT INTO log_rekam_medis (...)
SELECT ...
FROM log_igd a
  INNER JOIN riwayat_pasien b ON ...
  INNER JOIN log_pendaftaran c ON ...
WHERE NOT EXISTS (
    SELECT 1 FROM log_rekam_medis
    WHERE referensi_id = a.id
      AND referensi_tabel = 'log_igd'
);
```

### Urutan Migration Files

```
xxxx_add_referensi_tabel_to_log_rekam_medis.php   ← schema dulu
xxxx_migrate_data_oral_screening.php               ← data
xxxx_migrate_data_spesialis.php                    ← data
xxxx_migrate_data_igd.php                          ← data
xxxx_migrate_data_rawat_inap.php                   ← data
xxxx_migrate_data_klinik_integrasi.php             ← data
xxxx_update_relasi_riwayat_pasien.php              ← update relasi
xxxx_update_relasi_log_tindakan.php                ← update relasi
xxxx_update_relasi_log_resep.php                   ← update relasi
... dst (satu file per tabel relasi)
```

### Konfirmasi Keputusan
- [x] `referensi_tabel` → `varchar(100)`
- [x] Update relasi (`riwayat_pasien`, `log_tindakan`, dll) → **dipisah per file migration**

---

## Perubahan Arsitektur

### Sebelum
```
log_pendaftaran
    └── riwayat_pasien (log_table, log_id, log_type)
            ├── log_igd
            ├── log_spesialis
            ├── log_oral_screening
            ├── log_rawat_inap
            ├── log_klinik_integrasi
            └── dst...

log_tindakan  (log_table='log_igd', log_id=X)      → log_igd
log_resep     (log_table='log_igd', log_id=X)      → log_igd
log_odontogram(log_table='log_igd', log_id=X)      → log_igd
log_bahan     (log_table='log_spesialis', log_id=X) → log_spesialis
dst...
```

### Sesudah
```
log_pendaftaran
    └── log_rekam_medis (log_pendaftaran_id) — langsung, tanpa intermediary

log_tindakan  (log_table='log_rekam_medis', log_id=Y) → log_rekam_medis
log_resep     (log_table='log_rekam_medis', log_id=Y) → log_rekam_medis
log_odontogram(log_table='log_rekam_medis', log_id=Y) → log_rekam_medis
log_bahan     (log_table='log_rekam_medis', log_id=Y) → log_rekam_medis
dst...
```

> `riwayat_pasien` tidak dihapus dulu — masih dipakai untuk tracking status per unit
> dan untuk billing. Tapi `log_table`/`log_id`-nya perlu diupdate ke `log_rekam_medis`.

---

## Tabel yang Terdampak Migrasi

### Kelompok 1 — Tabel sumber (data dipindahkan ke `log_rekam_medis`)

| Tabel | Status Query Migrasi |
|---|---|
| `log_oral_screening` | Ada di `noted.txt` — perlu perbaikan |
| `log_spesialis` | Ada di `noted.txt` — perlu perbaikan |
| `log_igd` | Ada di `noted.txt` — perlu perbaikan |
| `log_rawat_inap` | **Belum ada** |
| `log_klinik_integrasi` | **Belum ada** |
| `log_radiologi` | Perlu dicek — kemungkinan belum ada |

### Kelompok 2 — Tabel relasi (referensi `log_table`/`log_id` perlu diupdate)

| Tabel | Kolom Polymorphic | Catatan |
|---|---|---|
| `riwayat_pasien` | `log_table`, `log_id`, `log_type` | Update ke `log_rekam_medis` |
| `log_tindakan` | `log_table`, `log_id`, `log_type` | Update ke `log_rekam_medis` |
| `log_resep` | `log_table`, `log_id`, `log_type` | Update ke `log_rekam_medis` |
| `log_odontogram` | `log_table`, `log_id`, `log_type` | Update ke `log_rekam_medis` |
| `log_bahan` | `log_table`, `log_id`, `log_type` | Update ke `log_rekam_medis` |
| `log_deposit` | `log_table`, `log_id`, `log_type` | Update ke `log_rekam_medis` |
| `log_kontrol` | `log_table`, `log_id`, `log_type` | Update ke `log_rekam_medis` |
| `laporan_keuangan` | `log_table`, `log_id`, `log_type` | Update ke `log_rekam_medis` |
| `notifications` | `log_table`, `log_id`, `log_type` | Update ke `log_rekam_medis` |

### Kelompok 3 — Tidak terdampak (relasi sudah langsung ke `log_pendaftaran_id`)

| Tabel | Keterangan |
|---|---|
| `log_icd9` | Relasi via `log_pendaftaran_id` dan `log_rekam_medis_cppt_id` |
| `log_icd10` | Relasi via `log_pendaftaran_id` dan `log_rekam_medis_cppt_id` |
| `log_tindakan_karyawan` | Relasi langsung ke `log_tindakan_id` |
| `rujukan` | Relasi via `riwayat_pasien_id` — tidak ada polymorphic |

---

## Gap Analysis: Perbaikan Query di `noted.txt`

### Oral Screening
**Bug**: UPDATE `master_form` pakai `'Oral Screening - Dewasa'`, tapi nilai `tipe_pasien` di tabel adalah `'Umum'`.

```sql
-- SALAH (noted.txt):
UPDATE log_rekam_medis SET master_form='oral-screening-2' WHERE tipe='Oral Screening - Dewasa';

-- BENAR:
UPDATE log_rekam_medis SET master_form='oral-screening-2'
  WHERE tipe='Oral Screening - Umum' OR tipe='Oral Screening - Dewasa';
UPDATE log_rekam_medis SET master_form='oral-screening-pediatric' WHERE tipe='Oral Screening - Pediatric';
UPDATE log_rekam_medis SET master_form='oral-screening-geriatri'  WHERE tipe='Oral Screening - Geriatri';
```

### Spesialis
**Missing**: `pasien_type` dari `log_spesialis` tidak dimigrasi — sudah diperbaiki di migration `000003`.

```sql
-- Tambahkan setelah INSERT:
UPDATE log_rekam_medis lrm
  INNER JOIN log_spesialis ls ON ls.id = lrm.referensi_id
SET lrm.pasien_type = ls.pasien_type
WHERE lrm.tipe = 'Spesialis';
-- Catatan: cek dulu apakah kolom pasien_type perlu ditambah ke log_rekam_medis
```

### IGD
**Missing**: `keluhan_utama` dan `log_kontrol_id` tidak dimigrasi — sudah diperbaiki di migration `000004`.

**Hasil cek data aktual (rsigm_20260406):**

```sql
-- Query cek distribusi data log_igd
SELECT
    COUNT(*) AS total,
    SUM(CASE WHEN information IS NULL OR information = '' THEN 1 ELSE 0 END) AS information_kosong,
    SUM(CASE WHEN JSON_VALID(information) = 1 THEN 1 ELSE 0 END) AS valid_json,
    SUM(CASE WHEN information = '[]' THEN 1 ELSE 0 END) AS empty_array,
    SUM(CASE WHEN JSON_LENGTH(information) > 0 THEN 1 ELSE 0 END) AS ada_data,
    MIN(created_at) AS record_tertua,
    MAX(created_at) AS record_terbaru
FROM log_igd;
```

**Hasil:**
| total | information_kosong | valid_json | empty_array | ada_data | record_tertua |
|---|---|---|---|---|---|
| 128 | 0 | 128 | 28 | 100 | 2020-07-22 |

**Temuan penting:**
1. **Kolom struktural (boolean/integer) sudah tidak ada** — sudah pernah di-drop di masa lalu. Tidak perlu script konversi.
2. **28 record** punya `information = '[]'` (array kosong) — data form tidak ada, tapi `keluhan_utama` tetap terisi. Ini record lama (2021–2022) yang mungkin diisi manual tanpa mengisi form digital.
3. **100 record** punya data JSON lengkap di `information`.
4. **Tidak ada data loss risk** dari sisi struktural columns — aman untuk dimigrasi.

```sql
-- Perbaikan: tambah keluhan_utama dan log_kontrol_id
INSERT INTO log_rekam_medis (
  log_pendaftaran_id, tipe, tanggal_mulai, instalasi_id, unit_id,
  dokter_id, pasien_id, keluhan_utama, information, total, status,
  sort, user_id, referensi_id, log_kontrol_id, created_at, updated_at, deleted_at
)
SELECT
  a.log_pendaftaran_id, CONCAT('IGD - ', a.igd_type), a.datetime, c.instalasi_id, b.unit_id,
  a.dokter_id, a.pasien_id, a.keluhan_utama, a.information, b.total_cost, a.status,
  b.sort_riwayat_pasien, a.user_id, a.id, a.log_kontrol_id, a.created_at, a.updated_at, a.deleted_at
FROM log_igd a
  INNER JOIN riwayat_pasien b ON a.id = b.log_id AND b.log_table = 'log_igd'
  INNER JOIN log_pendaftaran c ON a.log_pendaftaran_id = c.id;
```

> Untuk record IGD lama dengan kolom struktural: perlu script konversi terpisah
> yang membaca semua kolom boolean/integer dan membentuk JSON ke `information`.

---

## Query Baru yang Perlu Dibuat

### Rawat Inap

```sql
INSERT INTO log_rekam_medis (
  log_pendaftaran_id, tipe, master_form, tanggal_mulai, instalasi_id, unit_id,
  kamar_id, dokter_id, pasien_id, information, status, user_id,
  referensi_id, created_at, updated_at, deleted_at
)
SELECT
  a.log_pendaftaran_id, 'Rawat Inap', 'rawat-inap', a.datetime, c.instalasi_id, 19,
  a.kamar_id, a.dokter_id, a.pasien_id, a.information, a.status, a.user_id,
  a.id, a.created_at, a.updated_at, a.deleted_at
FROM log_rawat_inap a
  INNER JOIN log_pendaftaran c ON c.id = a.log_pendaftaran_id;
```

### Klinik Integrasi
✅ Struktur sudah dicek. Query migrasi sudah dibuat di `2026_05_19_000006`.
- `supervisor_id` → dipetakan ke `dokter_id`
- `tanggal` (date) → dipetakan ke `tanggal_mulai`

---

## Migration Files (Sudah Dibuat)

Semua migration files ada di `database/migrations/` dengan prefix `2026_05_19_`:

| File | Keterangan |
|---|---|
| `000001_add_referensi_tabel_to_log_rekam_medis` | Schema: tambah kolom `referensi_tabel varchar(100)` |
| `000002_migrate_data_oral_screening` | Data: oral screening + fix master_form via CASE |
| `000003_migrate_data_spesialis` | Data: spesialis |
| `000004_migrate_data_igd` | Data: IGD + keluhan_utama + log_kontrol_id |
| `000005_migrate_data_rawat_inap` | Data: rawat inap |
| `000006_migrate_data_klinik_integrasi` | Data: klinik integrasi |
| `000007_migrate_data_radiologi` | Data: radiologi + radiologi_teknik_id ke information JSON |
| `000008_update_relasi_riwayat_pasien` | Relasi: update log_id & log_table |
| `000009_update_relasi_log_tindakan` | Relasi: update log_id & log_table |
| `000010_update_relasi_log_resep` | Relasi: update log_id & log_table |
| `000011_update_relasi_log_odontogram` | Relasi: update log_id & log_table |
| `000012_update_relasi_log_bahan` | Relasi: update log_id & log_table |
| `000013_update_relasi_log_deposit` | Relasi: update log_id & log_table |
| `000014_update_relasi_log_kontrol` | Relasi: update log_id & log_table |
| `000015_update_relasi_laporan_keuangan` | Relasi: update log_id & log_table |
| `000016_update_relasi_notifications` | Relasi: update log_id & log_table |

Semua migration data: idempotent via `WHERE NOT EXISTS (referensi_id + referensi_tabel)`.
Semua migration relasi: idempotent karena filter `WHERE log_table IN (...)` otomatis 0 baris setelah dijalankan.
Semua `down()` dikosongkan — tidak ada rollback data.

---

## Dampak ke Kode PHP

### Services (10 files) — perlu update parameter log_table/log_type
- `OralScreeningService` — saat create, kirim `'log_rekam_medis'` bukan `'log_oral_screening'`
- `IgdService` — saat create, kirim `'log_rekam_medis'` bukan `'log_igd'`
- `KlinikIntegrasiService` — saat create, kirim `'log_rekam_medis'`
- `PendaftaranService` — banyak hardcode `log_table`/`log_type` lama
- `ResepService`, `OdontogramService`, `FarmasiService`, `BillingService`, `RadiologiService`

### Repositories (3 files)
- `RiwayatPasienRepository` — query masih pakai `log_type` & `log_table`
- `LogTindakanRepository` — `simpanTindakan()` menerima `$log_type`, `$log_table`, `$log_id`
- `BillingRepository` — banyak query JOIN ke `riwayat_pasien` dengan kondisi `log_type`

### Models (10+ files) — relasi hardcode ke tabel lama
- `LogIgd`, `LogSpesialis` — relasi `tindakan()`, `resep()`, `odontogram()` pakai `log_type` & `log_table`
- `LogBahan` — relasi hardcode ke `LogSpesialis`
- `RiwayatPasien` — accessor `getDokterAttribute()` query dinamis via `$this->log_table`

### Controllers (9+ files)
- `RawatInapController` — query `riwayat_pasien` dengan `log_type='Rawat Inap' AND log_table='log_rawat_inap'`
- `LaporanKeuanganController`, `LaporanKeuanganV2Controller` — banyak query JOIN dengan `log_type`/`log_table`
- `PendaftaranController` — loop switch-case per `log_type` untuk render form

---

## Risiko

| Risiko | Level | Mitigasi |
|---|---|---|
| Data lama IGD (structured columns) tidak masuk `information` JSON | **Tinggi** | Buat script konversi sebelum migrasi |
| Data duplikat jika migrasi dijalankan dua kali | **Tinggi** | Cek EXISTS sebelum INSERT, atau gunakan staging env |
| `log_tindakan` masih menunjuk ke tabel lama setelah migrasi | **Tinggi** | Update segera setelah INSERT ke log_rekam_medis |
| Billing report rusak karena query lewat `riwayat_pasien` | **Sedang** | Test billing flow setelah update riwayat_pasien |
| Laporan keuangan rusak karena query JOIN `log_type`/`log_table` | **Sedang** | Verifikasi semua laporan setelah migrasi |

---

## Checklist

### Persiapan
- [x] Cek struktur `log_klinik_integrasi` — query migrasi sudah dibuat
- [x] Cek struktur `log_radiologi` — migration sudah dibuat
- [x] Tambah kolom `referensi_tabel varchar(100)` ke `log_rekam_medis` (migration `000001`)
- [x] Tambah `referensi_tabel` ke `$fillable` di `LogRekamMedis` model
- [x] Cek record IGD lama — kolom struktural sudah di-drop, semua 128 record pakai JSON. 28 record punya `information = '[]'` tapi `keluhan_utama` tetap terisi. Tidak perlu script konversi.
- [x] ~~Buat script konversi structured columns IGD → JSON~~ — tidak diperlukan
- [x] Cek `pasien_type` Spesialis — 22.642 `pasien` + **408 `pasien_luar`**. Kolom `pasien_type varchar(45) default 'pasien'` ditambahkan ke migration `000001`. Migration `000003` diupdate untuk ikutkan `a.pasien_type`.
- [x] Tambah migration index `000017`: `log_pendaftaran_id`, `tipe`, `unit_id`, `pasien_id`, `deleted_at`, composite `(referensi_id, referensi_tabel)`
- [ ] Backup database production sebelum jalankan migration

### Migration Files
- [x] `000001` — Schema: tambah `referensi_tabel`
- [x] `000002` — Data: Oral Screening
- [x] `000003` — Data: Spesialis
- [x] `000004` — Data: IGD
- [x] `000005` — Data: Rawat Inap
- [x] `000006` — Data: Klinik Integrasi
- [x] `000007` — Data: Radiologi
- [x] `000007b` — Schema: index `log_table` di 9 tabel relasi (**wajib jalan sebelum `000008`+ untuk performa di production**)
- [x] `000008` — Relasi: riwayat_pasien
- [x] `000009` — Relasi: log_tindakan
- [x] `000010` — Relasi: log_resep
- [x] `000011` — Relasi: log_odontogram
- [x] `000012` — Relasi: log_bahan
- [x] `000013` — Relasi: log_deposit
- [x] `000014` — Relasi: log_kontrol
- [x] `000015` — Relasi: laporan_keuangan
- [x] `000016` — Relasi: notifications

### Pengujian di Staging
- [ ] Jalankan `php artisan migrate` di staging
- [ ] Verifikasi COUNT per tipe: `SELECT tipe, COUNT(*) FROM log_rekam_medis GROUP BY tipe`
- [ ] Bandingkan COUNT dengan tabel sumber (log_igd, log_spesialis, dll)
- [ ] Spot check 5–10 record per unit: cek `information` JSON tidak kosong, `referensi_id` benar
- [ ] Cek halaman `/pendaftaran/{id}` untuk pasien yang punya semua jenis kunjungan
- [ ] Cek laporan keuangan masih benar
- [ ] Cek export PDF & Excel laporan per unit
- [ ] Cek billing flow masih berjalan normal

### Update Kode PHP (setelah data valid di staging)

> **Penting**: SQL update queries di services sudah **broken** setelah migration `000008` jalan
> karena `riwayat_pasien.log_table` sudah berubah ke `'log_rekam_medis'`.
> Ketiga bagian di bawah harus dikerjakan **sekaligus** — saling bergantung:
> - Fix `create()` tanpa fix `PendaftaranController` → record baru tidak tampil di form
> - Fix `create()` + `PendaftaranController` tanpa fix `update()` → finalisasi broken

#### Bagian 1 — SQL update queries di Services (URGENT — broken sekarang)
Pattern fix: lookup `log_rekam_medis.id` via `referensi_id` + `referensi_tabel` untuk translate old ID ke new ID.

| File | Baris yang perlu difix | Keterangan |
|---|---|---|
| `IgdService::update()` | baris 112–113, 116–118, 121–123 | 3 query UPDATE riwayat_pasien + log_tindakan |
| `OralScreeningService::update()` | baris 118–121 | 1 query UPDATE riwayat_pasien |
| `KlinikIntegrasiService::update()` | baris ~206–224 | 4 query UPDATE riwayat_pasien |
| `RadiologiService::update()` | baris 44–46, 50–52 | 2 query UPDATE riwayat_pasien |
| `IgdService::update()` | baris 138 | `simpanTindakan(..., 'log_igd', ...)` |
| `OralScreeningService::update()` | baris 134, 138 | `simpanTindakan` + `odontogramService->save` masih pakai `'log_oral_screening'` |
| `KlinikIntegrasiService::update()` | baris 239, 243, 283 | `simpanTindakan`, `odontogramService`, `resepService` masih pakai `'log_klinik_integrasi'` |

#### Bagian 2 — Create methods di Services
| File | Method | Perubahan |
|---|---|---|
| `IgdService` | `createLogIgd()` | Ganti `logIgdRepository->create()` → `RekamMedisRepository::create()`, riwayat_pasien → `'log_rekam_medis'` |
| `OralScreeningService` | `createOralScreening()` | Ganti `LogOralScreening::create()` → `RekamMedisRepository::create()`, riwayat_pasien → `'log_rekam_medis'` |
| `KlinikIntegrasiService` | `createKlinikIntegrasi()` | Ganti `LogKlinikIntegrasi::create()` → `RekamMedisRepository::create()`, riwayat_pasien → `'log_rekam_medis'` |
| `PendaftaranService` | beberapa method | Hardcode `log_table`/`log_type` lama perlu diupdate |

#### Bagian 3 — Form loading di PendaftaranController
- [ ] Update `detailKunjunganPasien()`: case `LogType::IGD`, `ORAL_SCREENING`, `KLINIK_INTEGRASI`, `RADIOLOGI`, `SPESIALIS` → load dari `log_rekam_medis` seperti pola Rawat Inap/IBS

#### Bagian 4 — Repositories & Models
- [ ] Update `LogTindakanRepository::simpanTindakan()`: pastikan `log_table` yang masuk adalah `'log_rekam_medis'` untuk unit yang sudah dimigasi
- [ ] Update `BillingRepository`: query JOIN riwayat_pasien
- [ ] Update relasi di Model (`LogIgd`, `LogSpesialis`, `LogBahan`, dll)
- [ ] Update `LaporanKeuanganController` & `V2`: query log_type/log_table

### Production
- [ ] Backup database production
- [ ] Jalankan `php artisan migrate` di production
- [ ] Monitor error log 1x24 jam

### Cleanup (setelah semua fitur berjalan normal ≥ 1 sprint)
- [ ] DROP tabel lama: `log_igd`, `log_spesialis`, `log_oral_screening`, `log_rawat_inap`, `log_klinik_integrasi`, `log_radiologi`
- [ ] Hapus model lama yang sudah tidak digunakan
- [ ] Hapus kode Service/Repository yang khusus untuk tabel lama
