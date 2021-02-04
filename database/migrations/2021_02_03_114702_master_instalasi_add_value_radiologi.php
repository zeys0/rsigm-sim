<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MasterInstalasiAddValueRadiologi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::insert(
            "INSERT INTO master_instalasi
            (nama, deskripsi, created_at, updated_at)
            VALUES
            ('Radiologi', 'Radiologi', now(), now());"
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $maxNumber = DB::table('users_menu')->max('menu_number');

        DB::statement(
            "DELETE FROM master_instalasi WHERE nama = 'Radiologi';"
        );

        DB::statement('ALTER TABLE master_instalasi AUTO_INCREMENT = $maxNumber');
    }
}
