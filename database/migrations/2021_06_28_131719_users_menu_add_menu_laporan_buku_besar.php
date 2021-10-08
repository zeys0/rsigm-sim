<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UsersMenuAddMenuLaporanBukuBesar extends Migration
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
            (92, 'Lap. Buku Besar', 'Menu untuk melihat laporan penerimaan lengkap dengan attribut pentarifannya', 'sub-item', '/laporanKeuangan/bukuBesar', 3, 61, now(), now());"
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
            "DELETE FROM users_menu WHERE menu_number IN (92);"
        );

        DB::statement('ALTER TABLE users_menu AUTO_INCREMENT = 92');
    }
}
