<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddSidebarRincianRawatInap extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $maxNumber1 = DB::table('users_menu')->max('menu_number') + 1;

        DB::insert(
            "INSERT INTO users_menu
            (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES
            ($maxNumber1, 'Laporan RS', 'Laporan RS', 'fas fa-file-medical-alt', '#laporanRs', 33, 0, now(), now());"
        );

        $maxNumber2 = DB::table('users_menu')->max('menu_number') + 1;

        DB::insert(
            "INSERT INTO users_menu
            (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES
            ($maxNumber2, 'Rincian Hari Rawat Inap', 'Rincian Hari Rawat Inap', 'sub-item', '/rincianRanap', 1, $maxNumber1, now(), now());"
        );

        DB::statement("UPDATE users_menu SET menu_icon='sub-item', menu_sort=0, menu_is_main=$maxNumber1 WHERE menu_name = 'Morbiditas Pasien Rajal';");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DELETE FROM users_menu WHERE menu_name = 'Rincian Hari Rawat Inap';");
        DB::statement("DELETE FROM users_menu WHERE menu_name = 'Laporan RS';");
    }
}
