<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MasterUnitAddValueKlinikIntegrasi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::insert(
            "INSERT INTO master_unit 
            (departemen_id, tarif_jenis_id, unit, deskripsi, log_type, log_table, created_at, updated_at, rujukan)
            VALUES
            (4, 3, 'Klinik Integrasi', 'Klinik Integrasi', 'Klinik Integrasi', 'log_klinik_integrasi', now(), now(), 'Tidak');"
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
            "DELETE FROM master_unit WHERE id IN (20);"
        );

        DB::statement('ALTER TABLE master_unit AUTO_INCREMENT = 20');
    }
}
