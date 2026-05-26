# [002] Fixing Caption Pada Halaman Pengaturan Tarif

**Type:** `feat`
**Branch:** `002-feat-fixing-caption-pada-halaman-pengaturan-tarif`
**Date:** 2026-05-26
**Status:** Open

## Description

Pada halaman Pengaturan Tarif Pendaftaran terdapat caption yang salah penulisan urutan — seharusnya **Pasien Baru** terlebih dahulu baru **Pasien Lama**. Selain caption, perlu dicek juga apakah ID yang digunakan sudah sesuai dengan data di tabel `master_pendaftaran`.

- **Route:** `/setting/tarifPendaftaran`

## Steps to Reproduce *(untuk fix)*

1. Buka halaman `/setting/tarifPendaftaran`
2. Perhatikan urutan caption Pasien Baru / Pasien Lama
3. Cek ID yang digunakan apakah sesuai dengan data `master_pendaftaran`

## Acceptance Criteria

- [x] Urutan caption sudah benar: Pasien Baru tampil sebelum Pasien Lama
- [x] ID yang digunakan pada halaman sesuai dengan data di `master_tindakan`

## Investigasi

- Data tarif ada di tabel `master_tindakan` dengan `status = 'fixed'`
- `id=343` → `kode_tindakan=PB1` → Tarif Pasien Baru
- `id=344` → `kode_tindakan=PL1` → Tarif Pasien Lama
- ID ini juga dipakai sebagai konstanta hardcode di `PendaftaranService`:
  - `TARIF_PASIEN_BARU_ID = 343` ✅ sesuai
  - `TARIF_PASIEN_LAMA_ID = 344` ✅ sesuai
- Root cause urutan salah: query tanpa `orderBy` → urutan tidak terjamin

## Fix

- `PendaftaranController.php:851` — tambah `->orderBy('id', 'asc')` agar Pasien Baru (id lebih kecil) selalu tampil duluan

## Notes

- ID 343 dan 344 adalah hardcode di `PendaftaranService` — bergantung pada urutan insert di database. Aman untuk environment ini, namun perlu diperhatikan jika ada migrasi ke environment baru.
