<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UsersMenuChangeNameAndUrlMasterPasien extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('users_menu')
            ->where('menu_number', 16)
            ->update(['menu_name' => ' Rekam Medis ', 'menu_description' => 'Rekam Medis']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('users_menu')
            ->where('menu_number', 16)
            ->update(['menu_name' => 'Pasien', 'menu_description' => 'Pasien']);
    }
}
