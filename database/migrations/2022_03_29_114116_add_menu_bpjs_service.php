<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddMenuBpjsService extends Migration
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
            ($maxNumber1, 'BPJS Service', 'Tools untuk membantu pengecheckan data BPJS', 'fas fa-sync', '#bpjsService', 50, 0, now(), now());"
        );

        $maxNumber2 = DB::table('users_menu')->max('menu_number') + 1;

        DB::insert(
            "INSERT INTO users_menu
            (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES
            ($maxNumber2, 'Data SEP', 'List data SEP BPJS', 'sub-item', '/bpjsService/sep/laporan', 0, $maxNumber1, now(), now());"
        );

        $maxNumber2 = DB::table('users_menu')->max('menu_number') + 1;

        DB::insert(
            "INSERT INTO users_menu
            (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES
            ($maxNumber2, 'Data Rencana Kontrol', 'List data Rencana Kontrol BPJS', 'sub-item', '/kunjunganBpjs/rencanaKontrol/laporan', 1, $maxNumber1, now(), now());"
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
            "DELETE FROM users_menu WHERE menu_name = 'BPJS Service';"
        );

        DB::statement(
            "DELETE FROM users_menu WHERE menu_name = 'Data SEP';"
        );

        DB::statement(
            "DELETE FROM users_menu WHERE menu_name = 'Data Rencana Kontrol';"
        );
    }
}
