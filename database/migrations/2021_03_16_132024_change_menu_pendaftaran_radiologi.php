<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ChangeMenuPendaftaranRadiologi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::insert(
            "UPDATE users_menu SET menu_name = ' Pasien Luar' WHERE menu_link = '/pendaftaran/form?id=5'"    
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::insert(
            "UPDATE users_menu SET menu_name = ' Radiologi' WHERE menu_link = '/pendaftaran/form?id=5'"    
        );
    }
}
