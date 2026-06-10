# [008] Buat Unit Test Untuk Menampilkan semua halaman yang ada di route

**Type:** `feat`
**Branch:** `008-feat-buat-unit-test-untuk-menampilkan-semua-halaman`
**Date:** 2026-06-10
**Status:** Open

## Description

Aplikasi sudah memiliki terlalu banyak fitur yang saling berkaitan. Diperlukan unit test untuk memastikan semua halaman (routing) dapat diakses tanpa error setiap kali ada update fitur, sehingga regresi dapat terdeteksi lebih awal.

## Acceptance Criteria

- [ ] Semua route GET yang menampilkan halaman (view) ter-cover oleh test
- [ ] Test memverifikasi HTTP status 200 untuk halaman yang memerlukan autentikasi
- [ ] Test memverifikasi redirect ke login (302) untuk halaman yang diakses tanpa login
- [ ] Test dapat dijalankan dengan `php artisan test` atau `phpunit`

## Notes

- Fokus pada route GET yang merender view (bukan API/POST endpoint)
- Gunakan user dummy dengan `actingAs()` untuk test yang butuh autentikasi
- Kelompokkan per modul/controller agar mudah di-maintain
