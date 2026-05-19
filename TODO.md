# TODO

## RawatInapController — Dead Code & Missing Methods

### Method tidak terpakai (ada di controller, tidak ada route)

| Method | Baris | Keterangan |
|--------|-------|------------|
| `dataDokterSelectOption` | 219 | Tidak ada route `rawatInap/dokter`. Duplikat dari `SelectOptionController@dataDokterSelectOption` (route: `optionDokter`). |

### Route mengarah ke method yang tidak ada di controller

| Route | HTTP | Method yang direferensikan | Keterangan |
|-------|------|---------------------------|------------|
| `rawatInap/getKamarType` | GET | `RawatInapController@getKamarType` | Method tidak ada di controller |
| `ibs/getKamarType` | GET | `RawatInapController@getKamarType` | Method tidak ada di controller |
| `rawatInap/dataDetailRawatInap` | GET | `RawatInapController@formRawatInap` | Method tidak ada di controller |
| `ibs/dataDetailRawatInap` | GET | `RawatInapController@formRawatInap` | Method tidak ada di controller |
| `rawatInap/deleteTindakan` | POST | `RawatInapController@deleteTindakan` | Method tidak ada di controller |

### View memanggil URL yang tidak ada route-nya

| View | URL yang dipanggil | Keterangan |
|------|--------------------|------------|
| `pages/rawat_inap/report_rawat_inap.blade.php` | `rawatInap/dokter` | Filter dokter di laporan rawat inap, route tidak ada |
| `pages/reportRekamMedis.blade.php` | `rawatInap/dokter` | Filter dokter di laporan IBS, route tidak ada |
| `pages/dental/report.blade.php` | `rawatInap/dokter` | Filter dokter di laporan dental, route tidak ada |

---

## RawatInapRepository — Method Tidak Terpakai

File: `app/Repositories/RawatInapRepository.php`

| Method | Baris | Keterangan |
|--------|-------|------------|
| `get()` | 24 | Tidak ada pemanggil di seluruh codebase |
| `getInRange()` | 37 | Tidak ada pemanggil. Digantikan oleh `getInRangeWithStatusFilter()` |
| `create()` | 75 | Tidak ada pemanggil. Data rawat inap kini dibuat via `RekamMedisRepository::create()` di `RawatInapService` |
| `update()` | 101 | Tidak ada pemanggil di seluruh codebase |
| `getByPendaftaran()` | 112 | Tidak ada pemanggil di seluruh codebase |
| `getActiveKamarWithPasien()` | 129 | Tidak ada pemanggil di seluruh codebase |

Method yang masih dipakai: `getInRangeWithStatusFilter()` (RawatInapController, MasterPrintLaporanController), `updateKetersediaanKamar()` (RawatInapController).

---

## PendaftaranController — Dependency Tidak Terpakai

File: `app/Http/Controllers/PendaftaranController.php`

| Item | Keterangan |
|------|------------|
| `RawatInapRepository` di-inject ke `detailKunjunganPasien()` | Parameter di-inject tapi tidak digunakan di dalam body method. Kemungkinan sisa refactoring lama. |
