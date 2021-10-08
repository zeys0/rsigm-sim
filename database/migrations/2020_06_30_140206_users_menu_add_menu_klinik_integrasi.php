<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UsersMenuAddMenuKlinikIntegrasi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::insert(
            "INSERT INTO users_menu 
            (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES
            (80, 'Bahan', 'Menu untuk pengolahan data Bahan', 'sub-item', '/admin/dataBahan', 16, 2, now(), now()),
            (81, 'Klinik Integrasi', 'Menu Pendaftaran untuk Pasien Klinik Integrasi', 'sub-item', '/pendaftaran/form?id=4', 3, 3, now(), now()),
            (82, ' Klinik Integrasi', 'Menu untuk mengakses data kunjungan Klinik Integrasi', 'fas fa-file-medical', '/klinikIntegrasi', 8, 0, now(), now());"
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement(
            "DELETE FROM users_menu WHERE menu_number IN (80, 81, 82);"
        );

        DB::statement('ALTER TABLE users_menu AUTO_INCREMENT = 80');
    }
}
