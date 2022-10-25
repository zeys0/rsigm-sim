<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddMenuKetersediaanKamar extends Migration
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
            ($maxNumber, 'Aplicares', 'Menu untuk melihat ketersediaan kamar', 'fas fa-procedures', '#aplicares', 32, 0, now(), now());"
        );

        $maxNumber2 = $maxNumber + 1;

        DB::insert(
            "INSERT INTO users_menu
            (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES
            ($maxNumber2, 'Ketersediaan Kamar', 'Menu untuk melihat ketersediaan kamar', 'sub-item', '/aplicares', 0, $maxNumber, now(), now());"
        );

        $maxNumber2++;

        DB::insert(
            "INSERT INTO users_menu
            (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES
            ($maxNumber2, 'Referensi Kamar', 'Menu untuk melihat referensi kamar dari BPJS', 'sub-item', '/aplicares/dataref', 1, $maxNumber, now(), now());"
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
            "DELETE FROM users_menu WHERE menu_name = 'Aplicares';"
        );
        DB::statement(
            "DELETE FROM users_menu WHERE menu_name = 'Ketersediaan Kamar';"
        );
        DB::statement(
            "DELETE FROM users_menu WHERE menu_name = 'Referensi Kamar';"
        );
    }
}
