<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UsersMenuAddValueLaporanKeuanganDireksi extends Migration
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
            (menu_number, menu_name, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES
            (73, 'Laporan Keuangan Direksi', 'fas fa-file-medical-alt', '#laporanKeuanganDireksi', 17, 0, now(), now()),
            (74, 'Rekap Keuangan Harian', 'sub-item', '/rekapKeuanganHarian', 0, 73, now(), now()),
            (75, 'Approval Laporan Bulanan', 'sub-item', '/approvalLaporanBulanan', 1, 73, now(), now());"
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
            "DELETE FROM users_menu WHERE menu_number IN(73,74,75);"
        );

        DB::statement("ALTER TABLE users_menu AUTO_INCREMENT = 73;");
    }
}
