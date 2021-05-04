<?php

use Illuminate\Database\Migrations\Migration;

class MasterTarifJenisAddFieldNamaAlias extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::update("ALTER TABLE master_tarif_jenis ADD nama_alias varchar(100) NOT NULL after nama_tarif_jenis;");
        DB::update("UPDATE master_tarif_jenis SET nama_alias='Dokter Umum' WHERE id=1;");
        DB::update("UPDATE master_tarif_jenis SET nama_alias='Dokter Spesialis' WHERE id=2;");
        DB::update("UPDATE master_tarif_jenis SET nama_alias='Dokter Gigi Muda' WHERE id=3;");
        DB::update("UPDATE master_tarif_jenis SET nama_alias='Penelitian' WHERE id=4;");
        DB::update("UPDATE master_tarif_jenis SET nama_alias='Radiologi' WHERE id=5;");
        DB::update("UPDATE master_tarif_jenis SET nama_alias='Laboratorium Dental' WHERE id=6;");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::update("ALTER TABLE master_tarif_jenis DROP COLUMN nama_alias;");
    }
}
