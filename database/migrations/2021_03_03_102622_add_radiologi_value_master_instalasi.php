<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddRadiologiValueMasterInstalasi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (DB::table('master_instalasi')->where('nama', 'Radiologi')->count() == 0) {
            DB::insert(
                "INSERT INTO master_instalasi 
                (nama, deskripsi, created_at, updated_at)
                VALUES
                ('Radiologi', 'Radiologi', now(), now());"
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
        $maxNumber = DB::table('master_instalasi')->max('id');

        DB::insert(
            "DELETE FROM master_instalasi where nama='Radiologi'"
        );

        DB::statement("ALTER TABLE master_instalasi AUTO_INCREMENT = $maxNumber");

    }
}
