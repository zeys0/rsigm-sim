<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertUsersMenuSettingApproval extends Migration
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
            (77, 'Pengaturan', 'Menu Pengaturan', 'fas fa-cogs', '#setting', 0, 0, now(), now()),
            (78, 'Pengaturan Approval', 'Setting approval Laporan keuangan', 'sub-item', '/setting/approvalLaporanKeuangan', 0, 77, now(), now());"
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
            "DELETE FROM users_menu WHERE menu_number IN (77,78);"
        );

        DB::statement('ALTER TABLE users_menu AUTO_INCREMENT = 77');
    }
}
