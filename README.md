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
