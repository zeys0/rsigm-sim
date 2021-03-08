<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddRadiologiValueMasterDepartemen extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (DB::table('master_departemen')->where('nama', 'Radiologi')->count() == 0) {
            $instalasiId = DB::table('master_instalasi')->where('nama', 'Radiologi')->first();
            DB::insert(
                "INSERT INTO master_departemen
                (nama, instalasi_id, deskripsi, created_at, updated_at, deleted_at)
                VALUES('Radiologi', $instalasiId->id, 'Radiologi', NOW(), NOW(), NULL);"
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
        $maxNumber = DB::table('master_departemen')->max('id');

        DB::insert(
            "DELETE FROM master_departemen where nama='Radiologi'"
        );

        DB::statement("ALTER TABLE master_departemen AUTO_INCREMENT = $maxNumber");
    }
}
