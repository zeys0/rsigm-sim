<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UsersMenuAddRekapitulasi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $maxNumber = DB::table('users_menu')->max('menu_number') + 1;
        DB::insert(
            "INSERT INTO users_menu
            (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES
            ($maxNumber, 'Omset', 'Menu untuk melihat omset', 'sub-item', '/rekapitulasi/omset', 1, 108, now(), now());"
        );

        $maxNumberForPasien = $maxNumber + 1;
        DB::insert(
            "INSERT INTO users_menu
            (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES
            ($maxNumberForPasien, 'Rekapitulasi Pasien', 'Menu untuk melihat pasien', 'sub-item', '/rekapitulasi/pasien', 2, 108, now(), now());"
        );

        $maxNumberPenanganan = $maxNumberForPasien + 1;
        DB::insert(
            "INSERT INTO users_menu
            (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES
            ($maxNumberPenanganan, 'Rekapitulasi 10 Penanganan Terbanyak', 'Menu untuk melihat Rekapitulasi 10 Penanganan Terbanyak', 'sub-item', '/rekapitulasi/10-penanganan-terbanyak', 3, 108, now(), now());"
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
            "DELETE FROM users_menu WHERE menu_name = 'Omset';"
        );

        DB::statement(
            "DELETE FROM users_menu WHERE menu_name = 'Rekapitulasi Pasien';"
        );
        DB::statement(
            "DELETE FROM users_menu WHERE menu_name = 'Rekapitulasi 10 Penanganan Terbanyak';"
        );
    }
}
