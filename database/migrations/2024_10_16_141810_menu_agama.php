<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MenuAgama extends Migration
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
            ($maxNumber, 'Agama', 'Master data agama', 'sub-item', '/admin/agama', 18, 2, now(), now());"
        );

        $newID = DB::table('users_menu')->max('id') + 1;

        DB::insert(
            "INSERT INTO users_groups_get_menu
            (users_groups_id,users_menu_id, created_at, updated_at)
            VALUES
            (1, $newID, now(), now()),
            (16, $newID, now(), now()),
            (22, $newID, now(), now());"
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('DELETE FROM users_menu WHERE menu_name = "Agama"');
    }
}
