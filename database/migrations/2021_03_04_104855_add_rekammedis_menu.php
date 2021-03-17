<?php

use App\UsersGroupsGetMenu;
use App\UsersMenu;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddRekammedisMenu extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (UsersMenu::where('menu_name', 'Rekam Medis')->count() == 0) {
            $maxNumber = DB::table('users_menu')->max('menu_number') + 1;

            DB::insert(
                "INSERT INTO users_menu 
                (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
                VALUES 
                ($maxNumber, 'Rekam Medis', 'Menu untuk mengakses data rekam medis pasien', 'fas fa-clipboard', '/admin/rekammedis', 6, 0, now(), now());"    
            );
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $datas = UsersMenu::where('menu_name', 'Rekam Medis')->get();

        foreach ($datas as $data) {
            UsersMenu::destroy($data->id);
            UsersGroupsGetMenu::where('users_menu_id', $data->id)->delete();
        }
    }
}
