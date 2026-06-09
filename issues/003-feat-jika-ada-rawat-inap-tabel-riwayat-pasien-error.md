# [003] Jika ada Rawat Inap, Tabel Riwayat Pasien Error

**Type:** `feat`
**Branch:** `003-feat-jika-ada-rawat-inap-tabel-riwayat-pasien-error`
**Date:** 2026-06-04
**Status:** Open

## Description

Tabel riwayat pelayanan di halaman detail kunjungan pasien menampilkan error jika pasien memiliki data Rawat Inap.

- **Route Page:** `/pendaftaran/89457`
- **Route Ajax Datatable:** `/master/getRiwayatPelayanan`
- **Dugaan penyebab:** Query masih membaca dari tabel `log_rawat_inap`, perlu disesuaikan
- **Catatan:** Kemungkinan perlu pull perubahan dari branch `002-feat-data-ibs-tidak-masuk-ke-laporan-ibs` terlebih dahulu sebelum pengerjaan

## Steps to Reproduce

1. Buka halaman `/pendaftaran/{id}` untuk pasien yang memiliki data Rawat Inap
2. Lihat tabel Riwayat Pelayanan — terjadi error saat AJAX `/master/getRiwayatPelayanan` dipanggil

## Acceptance Criteria

- [ ] Tabel riwayat pelayanan tampil tanpa error untuk pasien dengan data Rawat Inap
- [ ] Query `getRiwayatPelayanan` sudah tidak bergantung pada `log_rawat_inap` secara salah
- [ ] Kompatibel dengan perubahan dari branch `002-feat-data-ibs-tidak-masuk-ke-laporan-ibs`

## Notes

- Cek apakah perlu merge/pull branch `002-feat-data-ibs-tidak-masuk-ke-laporan-ibs` ke branch ini sebelum fix
