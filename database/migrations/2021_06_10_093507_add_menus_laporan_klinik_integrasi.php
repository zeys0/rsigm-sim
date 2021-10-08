<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use App\UsersMenu;

class AddMenusLaporanKlinikIntegrasi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $totalMenu = UsersMenu::orderby('id', 'desc')->first();
        $newMenuNumber = $totalMenu->id + 1;

        DB::insert(
            "INSERT INTO users_menu 
            (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
            VALUES
            ($newMenuNumber, 'Lap. Klinik Integrasi', 'Laporan keuangan khusus Klinik Integrasi', 'sub-menu', '/laporanKeuangan/klinikIntegrasi', 2, 61, now(), now());"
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
            "DELETE FROM users_menu WHERE menu_name = 'Lap. Klinik Integrasi';"
        );

        $totalMenu = UsersMenu::orderby('id', 'desc')->first();

        DB::statement("ALTER TABLE users_menu AUTO_INCREMENT = $totalMenu->id");
    }
}
