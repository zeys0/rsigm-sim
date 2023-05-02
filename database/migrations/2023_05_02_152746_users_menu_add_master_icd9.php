<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UsersMenuAddMasterIcd9 extends Migration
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
            (113, 'ICD9', 'Menu untuk manajemen diagnosa ICD9', 'sub-item', '/admin/icd9', 7, 2, now(), now());"
        );
        DB::insert(
            "INSERT INTO users_groups_get_menu
            (users_groups_id, users_menu_id, created_at, updated_at)
            VALUES
            (1, 113, now(), now());"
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
            "DELETE FROM users_menu WHERE menu_number = 113 AND menu_name = 'ICD9'"
        );
        DB::statement('ALTER TABLE users_menu AUTO_INCREMENT = 113');
        DB::statement(
            "DELETE FROM users_groups_get_menu WHERE users_menu_id IN (113);"
        );
    }
}
