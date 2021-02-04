<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UsersMenuAddMenuPendaftaranRadiologi extends Migration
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
            ($maxNumber, ' Radiologi', NULL, 'sub-item', '/pendaftaran/form?id=5', 3, 3, now(), now());"    
        );    
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $maxNumber = DB::table('users_menu')->max('menu_number');

        DB::statement(
            "DELETE FROM users_menu WHERE menu_name = ' Radiologi';"
        );

        DB::statement("ALTER TABLE users_menu AUTO_INCREMENT = $maxNumber;");
    }
}
