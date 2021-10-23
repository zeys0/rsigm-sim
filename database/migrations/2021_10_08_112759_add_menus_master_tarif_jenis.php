<?php

use App\UsersMenu;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddMenusMasterTarifJenis extends Migration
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
            ($newMenuNumber, 'Jenis Tarif', 'Pengelolaan master Jenis Tarif', 'sub-menu', '/admin/jenistarif', 17, 2, now(), now());"
        );
        DB::insert(
            "INSERT INTO users_groups_get_menu 
            (users_groups_id, users_menu_id, created_at, updated_at)
            VALUES
            (1, $newMenuNumber, now(), now());"
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $jenisTrfId = UsersMenu::where('menu_name', 'Jenis Tarif')->first()->id;
        DB::statement(
            "DELETE FROM users_groups_get_menu WHERE users_menu_id = $jenisTrfId;"
        );
        DB::statement(
            "DELETE FROM users_menu WHERE menu_name = 'Jenis Tarif';"
        );

        $totalMenu = UsersMenu::orderby('id', 'desc')->first();

        DB::statement("ALTER TABLE users_menu AUTO_INCREMENT = $totalMenu->id");
    }
}
