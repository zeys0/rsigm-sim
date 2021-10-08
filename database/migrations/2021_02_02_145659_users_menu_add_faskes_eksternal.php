<?php

use App\UsersGroupsGetMenu;
use App\UsersMenu;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class usersMenuAddFaskesEksternal extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    
    public function up()
    {
        if (UsersMenu::where('menu_name', 'Faskes Eksternal')->count() == 0) {
            $maxNumber = DB::table('users_menu')->max('menu_number') + 1;

            DB::insert(
                "INSERT INTO users_menu 
                (menu_number, menu_name, menu_description, menu_icon, menu_link, menu_sort, menu_is_main, created_at, updated_at)
                VALUES 
                ($maxNumber, 'Faskes Eksternal', 'Menu untuk mengakses data Fasker Eksternal', 'sub-item', '/admin/faskesEksternal', 19, 2, now(), now());"    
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
        $datas = UsersMenu::where('menu_name', 'Faskes Eksternal')->get();

        foreach ($datas as $data) {
            UsersMenu::destroy($data->id);
            UsersGroupsGetMenu::where('users_menu_id', $data->id)->delete();
        }
    }
}
