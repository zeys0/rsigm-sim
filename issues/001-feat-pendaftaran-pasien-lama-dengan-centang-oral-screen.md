# [001] Pendaftaran Pasien Lama dengan Centang Oral Screening Muncul Tarif Pendaftaran Pasien Baru

**Type:** `feat`
**Branch:** `001-feat-pendaftaran-pasien-lama-dengan-centang-oral-screen`
**Date:** 2026-05-26
**Status:** Fixed

## Description

Bug pada proses pendaftaran pasien: ketika pasien lama memiliki oral screening terakhir lebih dari 3 bulan, sistem mewajibkan oral screening ulang — namun tarif yang dikenakan adalah **Tarif Pasien Baru**, seharusnya tetap **Tarif Pasien Lama**.

**Aturan bisnis:**
1. Pasien Baru → wajib oral screening → dikenakan **Tarif Pasien Baru**
2. Pasien Lama, oral screening terakhir < 3 bulan → tidak perlu oral screening → dikenakan **Tarif Pasien Lama**
3. Pasien Lama, oral screening terakhir > 3 bulan → wajib oral screening ulang → dikenakan **Tarif Pasien Lama** *(bug: saat ini muncul Tarif Pasien Baru)*

## Steps to Reproduce *(untuk fix)*

1. Login dan buka form pendaftaran
2. Pilih pasien lama yang oral screening terakhirnya sudah lebih dari 3 bulan
3. Centang oral screening pada form pendaftaran
4. Perhatikan tarif yang muncul — seharusnya Tarif Pasien Lama

## Acceptance Criteria

- [x] Pasien lama dengan oral screening > 3 bulan dikenakan Tarif Pasien Lama
- [x] Pasien baru tetap dikenakan Tarif Pasien Baru
- [x] Pasien lama dengan oral screening < 3 bulan tetap dikenakan Tarif Pasien Lama

## Notes

- Route untuk reproduce: `/pendaftaran/form?id=2` (id=2 = Rawat Jalan)
- Form ID mapping: 1=IGD, 2=Rawat Jalan, 3=Rawat Inap, 4=Klinik Integrasi, 5=Pasien Luar
- Function `createPendaftaran()` sangat kompleks — **jangan ubah sesuatu yang tidak berkaitan dengan issue ini**
