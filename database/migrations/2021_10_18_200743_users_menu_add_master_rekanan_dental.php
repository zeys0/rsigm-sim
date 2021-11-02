<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UsersMenuAddMasterRekananDental extends Migration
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
            (96, 'Rekanan', 'Data master rekanan', 'sub-item', '/rekanan', 20, 2, now(), now());"
        );
        DB::insert(
            "INSERT INTO users_groups_get_menu 
            (users_groups_id, users_menu_id, created_at, updated_at)
            VALUES
            (1, 96, now(), now());"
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
            "DELETE FROM users_menu WHERE menu_number IN (96);"
        );

        DB::statement('ALTER TABLE users_menu AUTO_INCREMENT = 96');

        DB::statement(
            "DELETE FROM users_groups_get_menu WHERE users_menu_id IN (96);"
        );
    }
}
