# [007] fixing-laporan-ibs-error-report-pdf

**Type:** `fix`
**Branch:** `007-feat-fixing-laporan-ibs-error-report-pdf`
**Date:** 2026-06-10
**Status:** Open

## Description

Error `Undefined variable: reportPdf` muncul saat membuka halaman laporan IBS di `resources/views/pages/reportRekamMedis.blade.php`.

Root cause di `LogRekamMedisController::report()` — switch case `LogType::IBS` set `$data['reportPdf']` ke route Excel yang sama:
```php
case LogType::IBS :
    $data['reportExcel'] = 'logRekamMedis/print/excel';
    $data['reportPdf']   = 'logRekamMedis/print/excel'; // salah, harusnya route PDF
    break;
```
Selain itu, `default` case tidak set `$data['reportPdf']` sama sekali, sehingga unit type lain yang masuk default akan throw error yang sama.

## Steps to Reproduce *(untuk fix)*

1. Login ke sistem
2. Buka halaman Laporan IBS
3. Error: `Undefined variable: reportPdf`

## Acceptance Criteria

- [ ] `$data['reportPdf']` untuk IBS mengarah ke route PDF yang benar
- [ ] Tidak ada `Undefined variable` error di view `reportRekamMedis.blade.php`
- [ ] `default` case pada switch di `report()` tidak menyebabkan error variable undefined

## Notes

- File: `app/Http/Controllers/LogRekamMedisController.php` method `report()` sekitar baris 1005–1008
- View: `resources/views/pages/reportRekamMedis.blade.php`
