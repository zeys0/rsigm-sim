<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MasterInstalasiAddValueKlinikIntegrasi extends Migration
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
            ('Klinik Integrasi', 'Instalasi khusus untuk Klinik Integrasi', now(), now());"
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
            "DELETE FROM master_instalasi WHERE id IN (4);"
        );

        DB::statement('ALTER TABLE master_instalasi AUTO_INCREMENT = 4');
    }
}
