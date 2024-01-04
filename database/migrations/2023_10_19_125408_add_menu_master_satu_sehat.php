<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddMenuMasterSatuSehat extends Migration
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
            ($maxNumber1, 'Master Satu Sehat', 'Menu master data untuk Satu Sehat', 'fas fa-briefcase-medical', '#satusehat', 0, 0, now(), now());"
        );

        $maxNumber2 = DB::table('users_menu')->max('menu_number') + 1;

        DB::insert(
            "INSERT INTO users_menu
            (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES
            ($maxNumber2, 'Organisasi', 'Master data organisasi satu sehat', 'sub-item', '/satusehat/organisasi', 0, $maxNumber1, now(), now());"
        );

        $maxNumber2 = DB::table('users_menu')->max('menu_number') + 1;

        DB::insert(
            "INSERT INTO users_menu
            (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES
            ($maxNumber2, 'Lokasi', 'Master data lokasi satu sehat', 'sub-item', '/satusehat/lokasi', 1, $maxNumber1, now(), now());"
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
            "DELETE FROM users_menu WHERE menu_name = 'Master Satu Sehat'"
        );

        DB::statement(
            "DELETE FROM users_menu WHERE menu_name = 'Organisasi';"
        );

        DB::statement(
            "DELETE FROM users_menu WHERE menu_name = 'Lokasi';"
        );
    }
}
