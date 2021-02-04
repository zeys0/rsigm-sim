<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UsersMenuAddMenuDokterEksternal extends Migration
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
            ($maxNumber, 'Dokter Eksternal', 'Menu untuk mengakses data Dokter Eksternal', 'sub-item', '/admin/dokterEksternal', 19, 2, now(), now());"
        );

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $maxNumber = DB::table('users_menu')->max('menu_number') + 1;

        DB::statement(
            "DELETE FROM users_menu WHERE menu_name='Dokter Eksternal';"
        );

        DB::statement("ALTER TABLE users_menu AUTO_INCREMENT = $maxNumber;");
    }
}
