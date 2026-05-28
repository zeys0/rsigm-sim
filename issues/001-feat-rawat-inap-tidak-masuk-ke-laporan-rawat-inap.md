# [001] Rawat Inap Tidak Masuk ke Laporan Rawat Inap

**Type:** `feat`
**Branch:** `001-feat-rawat-inap-tidak-masuk-ke-laporan-rawat-inap`
**Date:** 2026-05-28
**Status:** Open

## Description

Rawat Inap disimpan di tabel `log_rekam_medis` dengan tipe `"Rawat Inap"`, sedangkan sebelumnya disimpan di `log_rawat_inap`. Bisa jadi masih ada salah pembacaan tabel atau kondisi yang belum disesuaikan.

Ketika rawat inap diselesaikan, tidak muncul di halaman antrian rawat inap, sedangkan di laporan rawat inap semua data tampil.

## Steps to Reproduce

1. Buat rawat inap baru dan selesaikan proses rawat inap
2. Cek halaman antrian rawat inap → data tidak muncul
3. Cek laporan rawat inap → data tampil

## Root Cause (Hipotesis)

- Query di halaman antrian rawat inap masih membaca dari tabel `log_rawat_inap` (lama)
- Sedangkan data sudah disimpan di `log_rekam_medis` dengan tipe `"Rawat Inap"`

## Acceptance Criteria

- [ ] Halaman antrian rawat inap menampilkan data yang disimpan di `log_rekam_medis`
- [ ] Laporan rawat inap tetap berfungsi normal
- [ ] Tidak ada regresi di modul lain yang menggunakan `log_rekam_medis`

## Notes

- Route antrian rawat inap: `/rawatInap`
- Route laporan rawat inap: `/rawatInap/report`

## Investigasi — File yang Masih Pakai `log_rawat_inap`

| File | Baris | Konteks | Status |
|------|-------|---------|--------|
| `app/Repositories/RawatInapRepository.php` | 41,49,65–71,124,135 | Query utama antrian & filter data | ✅ Fixed |
| `app/Http/Controllers/RawatInapController.php` | 72,136,142,169 | Query antrian + simpan tindakan | ✅ Fixed |
| `app/Http/Controllers/ApiPublicController.php` | 16,35 | LEFT JOIN kamar + status `Ready` | ✅ Fixed |
| `app/Http/Controllers/HomeController.php` | 21 | LEFT JOIN kamar + status `Ready` | ✅ Fixed |
| `app/Services/PendaftaranService.php` | 421,565 | Set `log_table` saat pendaftaran & import | ✅ Fixed |
| `app/Http/Controllers/MorbiditasController.php` | 171 | Laporan morbiditas | ✅ Fixed |
| `app/Http/Controllers/LaporanKeuanganV2Controller.php` | 557 | Di dalam comment (tidak perlu diubah) | ⬛ Skip |

**Catatan fix per file:**

`RawatInapRepository.php`
- Ganti `LogRawatInap` → `LogRekamMedis` + filter `where('tipe', LogType::RAWAT_INAP)`
- Kolom `datetime` → `tanggal_mulai`
- Raw SQL tambah filter `tipe='Rawat Inap' AND deleted_at IS NULL`

`RawatInapController.php`
- Hapus `use App\LogRawatInap`, tambah `use App\Models\LogType`
- `dataRawatInap()`: ganti ke `LogRekamMedis` + filter tipe
- `updateRawatInap()`: ganti model update + `log_table` tindakan + update `riwayat_pasien` → `log_table='log_rekam_medis'`
- `insertTindakanRawatInap()`: ganti `log_table` tindakan

`ApiPublicController.php`
- `ketersediaanRuangan()` & `fotoRuanganRawatInap()`: LEFT JOIN ke `log_rekam_medis` + filter `tipe='Rawat Inap' AND deleted_at IS NULL`

`HomeController.php`
- Dashboard summary kamar: LEFT JOIN ke `log_rekam_medis` + filter tipe + deleted_at

`PendaftaranService.php`
- Baris 421: `$logTable = 'log_rekam_medis'`
- Baris 565: `case 'log_rekam_medis'` — ⚠️ **Perlu update kolom `master_unit.log_table`** untuk unit Rawat Inap di DB dari `'log_rawat_inap'` → `'log_rekam_medis'`, kalau tidak import pendaftaran rawat inap tidak akan jalan

`MorbiditasController.php`
- Ganti tabel + kolom `datetime` → `tanggal_mulai`
- `TIMESTAMPDIFF` pakai `IFNULL(tanggal_selesai, updated_at)` agar pasien yang belum selesai tetap terhitung

---

## Ide Refactor — Konsolidasi ke `LogRekamMedis*`

**Pertanyaan:** Apakah lebih efektif kalau semua tipe digabung ke satu Controller/Service/Repository (`LogRekamMedisController`, `LogRekamMedisService`, `LogRekamMedisRepository`) lalu dikondisikan by `tipe`?

**Tipe yang ada di `app/Models/LogType.php`:**

| Constant | Value |
|----------|-------|
| `LogType::IGD` | `'IGD'` |
| `LogType::ORAL_SCREENING` | `'Oral Screening'` |
| `LogType::ASSESSMENT_AWAL` | `'Asesmen Awal Gigi dan Mulut'` |
| `LogType::RADIOLOGI` | `'Radiologi'` |
| `LogType::FARMASI` | `'Farmasi'` |
| `LogType::SPESIALIS` | `'Spesialis'` |
| `LogType::RAWAT_INAP` | `'Rawat Inap'` |
| `LogType::BILLING` | `'Billing'` |
| `LogType::KLINIK_INTEGRASI` | `'Klinik Integrasi'` |
| `LogType::LAB_DENTAL` | `'Lab Dental'` |
| `LogType::PEMERIKSAAN_FISIK` | `'Pemeriksaan Fisik'` |
| `LogType::ASSESSMENT_ULANG` | `'Assessment Ulang'` |
| `LogType::IBS` | `'Instalasi Bedah Sentral'` |

**Pro konsolidasi:**
- Query generik (getInRange, getByPendaftaran, dsb) bisa reuse tanpa duplikasi
- Konsisten — satu sumber kebenaran untuk semua tipe

**Con:**
- Controller per modul (RawatInapController, IBSController, dll) punya logic UI yang berbeda — tidak bisa digabung semua
- Lebih cocok digabung di layer **Repository/Service** saja, bukan Controller
