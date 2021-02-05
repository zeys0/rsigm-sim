<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MasterDepartemenAddValueRadiologi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::insert(
            "INSERT INTO master_departemen
            (nama, instalasi_id, deskripsi, created_at, updated_at, deleted_at)
            VALUES('Radiologi', 5, 'Radiologi', NOW(), NOW(), NULL);"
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
            "DELETE FROM master_departemen WHERE nama = 'Radiologi';"
        );

        DB::statement('ALTER TABLE master_departemen AUTO_INCREMENT = $maxNumber');
    }
}
