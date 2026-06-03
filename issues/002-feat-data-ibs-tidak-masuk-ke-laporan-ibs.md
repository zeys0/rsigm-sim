# [002] Data IBS tidak masuk ke Laporan IBS

**Type:** `feat`
**Branch:** `002-feat-data-ibs-tidak-masuk-ke-laporan-ibs`
**Date:** 2026-06-03
**Status:** Open

## Description

Data IBS tidak muncul di Laporan IBS (`/ibs/report/22`) maupun antrian IBS (`/ibs`).
Root cause: inkonsistensi string `tipe` antara query dan data tersimpan di `log_rekam_medis`.

Data IBS tersimpan dengan `tipe = 'Instalasi Bedah Sentral'` (dari `master_unit.unit`),
tapi beberapa query menggunakan string `'IBS'` yang tidak match.

## Bugs Ditemukan

### Bug 1 — Laporan IBS: `unit_id` hardcode ke 6 (Lab Dental)
**File:** `app/Http/Controllers/LogRekamMedisController.php` — method `getDataReport()`

Ketika user filter laporan dengan tanggal, query hardcode `unit_id = 6` (unit Lab Dental)
bukan `unit_id = $request->unit_id`. Akibatnya laporan IBS (unit_id=22) tidak pernah
menampilkan data.

### Bug 2 — PDF IBS: tipe query salah
**File:** `app/Http/Controllers/PdfController.php` — method `ibs()`

Query menggunakan `->where('tipe', '=', 'IBS')` tapi data tersimpan sebagai
`'Instalasi Bedah Sentral'` (= `LogType::IBS`).

### Bug 3 — Antrian IBS: tipe tidak dikirim ke query
**File:** `app/Http/Controllers/RawatInapController.php` + view `transaction_ibs.blade.php`

- Controller set `$data['tipe'] = 'IBS'` tapi seharusnya `LogType::IBS`
- View tidak mengirim `tipe` di AJAX data, sehingga query default ke `'Rawat Inap'`

## Acceptance Criteria

- [ ] Laporan IBS menampilkan data saat filter tanggal diisi
- [ ] PDF IBS bisa di-generate tanpa error
- [ ] Antrian IBS menampilkan data IBS (bukan Rawat Inap)

## Notes

- `LogType::IBS = 'Instalasi Bedah Sentral'` (lihat `app/Models/LogType.php`)
- Data IBS di `log_rekam_medis` tersimpan dengan `tipe = master_unit.unit = 'Instalasi Bedah Sentral'`
