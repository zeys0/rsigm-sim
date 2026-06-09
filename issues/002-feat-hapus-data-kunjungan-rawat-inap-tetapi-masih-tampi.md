# [002] Hapus Data Kunjungan Rawat Inap Tetapi Masih Tampil Pada Antrian

**Type:** `feat`
**Branch:** `002-feat-hapus-data-kunjungan-rawat-inap-tetapi-masih-tampi`
**Date:** 2026-05-26
**Status:** Open

## Description

Ketika ada penghapusan data di `log_pendaftaran`, data-data yang menyertai di tabel `riwayat_pasien` (berdasarkan `log_table` dan `log_id`) seharusnya ikut terhapus.

**Pengecualian:** Jika record di `riwayat_pasien` adalah `log_oral_screening`, jangan hapus jika `log_pendaftaran_id` pada record `log_oral_screening` tersebut **tidak sama** dengan pendaftaran yang dihapus — karena `riwayat_pasien` bisa mereferensikan oral screening dari kunjungan sebelumnya.

## Steps to Reproduce *(untuk fix)*

1. Buka halaman kunjungan di `/kunjungan`
2. Hapus salah satu data kunjungan (log_pendaftaran)
3. Cek antrian — data yang sudah dihapus masih tampil karena record di `riwayat_pasien` tidak ikut terhapus

## Acceptance Criteria

- [ ] Hapus `log_pendaftaran` → semua `riwayat_pasien` terkait ikut terhapus
- [ ] Pengecualian: `riwayat_pasien` dengan `log_table = 'log_oral_screening'` tidak dihapus jika `log_pendaftaran_id` pada `log_oral_screening` bukan milik pendaftaran yang dihapus

## Notes

- Route halaman hapus kunjungan: `/kunjungan`
- Tabel utama: `log_pendaftaran`, `riwayat_pasien`
- Relasi: `riwayat_pasien.log_table` + `riwayat_pasien.log_id` menentukan record mana yang terkait
