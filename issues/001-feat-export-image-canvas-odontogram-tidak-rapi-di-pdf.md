# [001] Export image canvas odontogram tidak rapi di PDF

**Type:** `feat`
**Branch:** `001-feat-export-image-canvas-odontogram-tidak-rapi-di-pdf`
**Date:** 2026-06-05
**Status:** Open

## Description

- Data berasal dari tabel `log_odontogram` dengan type `"odontogram"`
- Odontogram memiliki form tersendiri berupa **canvas** untuk input gambar
- Setiap sebelum save, sistem akan men-generate **base64** dari canvas tersebut untuk disimpan sebagai image

## Steps to Reproduce

1. Buka halaman odontogram yang sudah memiliki data tersimpan
2. Lakukan update data dan simpan **1x** → export ke PDF → hasil **berantakan**
3. Ulangi, lakukan save **2x** → export ke PDF → hasil **lebih rapi**

## Acceptance Criteria

- [ ] Export PDF odontogram rapi meski hanya dilakukan 1x simpan
- [ ] Base64 canvas ter-generate dengan benar sebelum proses export PDF

## Notes

- Indikasi awal: metode refresh convert base64 perlu diperbaiki
- Kemungkinan ada perbedaan timing antara awal export dengan load data, terutama jika tabel sudah memiliki data sebelumnya
