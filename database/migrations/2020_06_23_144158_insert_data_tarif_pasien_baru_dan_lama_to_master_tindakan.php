<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertDataTarifPasienBaruDanLamaToMasterTindakan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::insert(
            "INSERT INTO master_tindakan 
            (kode_tindakan, type, tindakan, status, master_unit_id, harga,created_at, updated_at)
            VALUES
            ('PB1', 'Pendaftaran', 'Tarif Pasien Baru', 'fixed', 0, 0, now(), now()),
            ('PL1', 'Pendaftaran', 'Tarif Pasien Lama', 'fixed', 0, 0,  now(), now());"
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DELETE FROM master_tindakan WHERE tindakan IN ('Tarif Pasien Baru', 'Tarif Pasien Lama');");
    }
}
