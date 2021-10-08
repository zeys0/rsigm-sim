<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertUsersMenuDashboardDireksi extends Migration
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
            (76, '  Dashboard', 'menu dashboard untuk direksi', 'fas fa-tachometer-alt', '/dashboard_direksi', 0, 0, now(), now());"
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
            "DELETE FROM users_menu WHERE menu_number=76;"
        );

        DB::statement('ALTER TABLE users_menu AUTO_INCREMENT = 76');
    }
}
