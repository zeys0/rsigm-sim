<?php

use App\UsersMenu;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddMenusMasterRas extends Migration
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
            ($newMenuNumber, ' Ras', 'Pengelolaan master Ras', 'sub-menu', '/admin/ras', 17, 2, now(), now());"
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
            "DELETE FROM users_menu WHERE menu_name = ' Ras';"
        );

        $totalMenu = UsersMenu::orderby('id', 'desc')->first();

        DB::statement("ALTER TABLE users_menu AUTO_INCREMENT = $totalMenu->id");
    }
}
