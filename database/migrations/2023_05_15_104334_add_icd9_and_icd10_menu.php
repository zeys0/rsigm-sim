<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIcd9AndIcd10Menu extends Migration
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
            "INSERT INTO users_menu
            (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES
            (114, 'ICD10', 'Menu untuk manajemen diagnosa ICD10', 'sub-item', '/admin/icd10', 7, 2, now(), now());"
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
            "DELETE FROM users_menu WHERE menu_number = 114 AND menu_name = 'ICD10'"
        );
        DB::statement(
            "DELETE FROM users_menu WHERE menu_number = 113 AND menu_name = 'ICD9'"
        );
        DB::statement('ALTER TABLE users_menu AUTO_INCREMENT = 113');
        DB::statement('ALTER TABLE users_menu AUTO_INCREMENT = 114');
    }
}
