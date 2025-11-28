# SIM Rumah Sakit

## Setup Linter

1. Run `composer install` and make sure that `php_codesniffer` is installed
2. Install Visual Studio Code extension phpcs 
3. Have fun :)

## Deployment Production 

### Remote Server

- ssh root@103.28.220.98
- cd /var/www/rsigm-sim

### Deploy

- git pull origin master
- composer install

## Rules Merge Request
### 1. HOTFIX
* Create branch dari `master`
* Merge request nantinya akan ditujukan ke `master`

### 2. Update Fitur
* Create branch dari `develop`
* Merge request nantinya akan ditujukan ke `develop`

### Test Saja

### Update Rawat Inap & IBS
* Tambahkan `master_unit` dengan ID 22
```
INSERT INTO master_unit
(id, departemen_id, tarif_jenis_id, unit, deskripsi, log_type, log_table, created_at, updated_at, deleted_at, sort_master_unit, rujukan, master_form)
VALUES
(22, 2, 1, 'IBS', 'Instalasi Bedah Sentral', 'Instalasi Bedah Sentral', 'log_rekam_medis', '2025-11-25 00:00:00', '2025-11-25 00:00:00', NULL, 0, 'Aktif', 'instalasi-bedah-sentral');
```
