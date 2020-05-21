<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class InsertRowsUsersMenuBillingAdmin extends Migration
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
            (menu_number, menu_name, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES
            (72, 'Billing Admin', 'fas fa-file-medical-alt', '/billingAdmin', 16, 0, now(), now());"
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
            "DELETE FROM users_menu WHERE menu_number=72;"
        );

        DB::statement('ALTER TABLE users_menu AUTO_INCREMENT = 72');
    }
}
