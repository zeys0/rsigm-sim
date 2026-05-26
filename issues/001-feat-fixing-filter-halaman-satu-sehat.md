# [001] Fixing Filter Halaman Satu Sehat

**Type:** `feat`
**Branch:** `001-feat-fixing-filter-halaman-satu-sehat`
**Date:** 2026-05-26
**Status:** Open

## Description

Ketika melakukan filter data pada halaman Log Satu Sehat terjadi error.

- **Route:** `/log_satusehat`
- **Datatable:** `/log_satusehat/list-log`

## Steps to Reproduce *(untuk fix)*

1. Buka halaman `/log_satusehat`
2. Lakukan filter data pada datatable
3. Error terjadi

## Acceptance Criteria

- [ ] Filter data pada halaman `/log_satusehat` berjalan tanpa error
- [ ] Datatable `/log_satusehat/list-log` menampilkan hasil filter dengan benar

## Fix Checklist (dari Code Review)

### 🔴 Harus Diperbaiki
- [x] **[SatuSehatController.php:122]** Tambah null check pada `$data->logPendaftaran` sebelum akses `->id` — bisa crash jika LEFT JOIN tidak menemukan pasangan `log_pendaftaran`
- [x] **[LogResponseBundleSatuSehatRepository.php:35]** Validasi input `tanggal_awal` dan `tanggal_akhir` — jika kosong `strtotime()` return `false` dan query pakai `1970-01-01`

### ⚠️ Sebaiknya Diperbaiki
- [x] **[LogResponseBundleSatuSehatRepository.php:45]** Sesuaikan nilai option filter status di blade (`Sukses`/`Gagal`) dengan nilai di DB (`success`/`skip`) — filter status tidak akan pernah return data
- [x] **[LogResponseBundleSatuSehatRepository.php:37]** Tambah alias eksplisit pada kolom JOIN di `select()`: `as nomor_pendaftaran`, `as nomor_rm`
- [x] **[base_report_log_satusehat.blade.php:256]** Perbaiki default `order` DataTable — saat ini mengarah ke kolom `nama_pasien` yang `orderable: false`

### 💡 Saran
- [x] **[SatuSehatController.php:104]** Ganti string interpolation `"%$keyword%"` ke `'%' . $keyword . '%'`
- [x] **[SatuSehatController.php:12]** Perbaiki typo `Use` → `use` (kapital)
- [x] **[LogResponseBundleSatuSehatRepository.php:41]** Ganti `DB::raw('LEFT(...)')` ke `whereDate()` untuk filter tanggal

## Notes

-
