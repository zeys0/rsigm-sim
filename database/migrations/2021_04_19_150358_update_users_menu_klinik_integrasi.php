<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateUsersMenuKlinikIntegrasi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::update(
            "UPDATE users_menu SET deleted_at = null WHERE menu_name in ('Klinik Integrasi', ' Klinik Integrasi');"
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::update(
            "UPDATE users_menu SET deleted_at = now() WHERE menu_name in ('Klinik Integrasi', ' Klinik Integrasi');"
        );
    }
}
