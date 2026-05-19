<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateRelasiLogResep extends Migration
{
    public function up()
    {
        DB::statement("
            UPDATE log_resep lr
                INNER JOIN log_rekam_medis lrm
                    ON lrm.referensi_id = lr.log_id
                    AND lrm.referensi_tabel = lr.log_table
            SET lr.log_id    = lrm.id,
                lr.log_table = 'log_rekam_medis'
            WHERE lr.log_table IN (
                'log_oral_screening',
                'log_spesialis',
                'log_igd',
                'log_rawat_inap',
                'log_klinik_integrasi',
                'log_radiologi'
            )
        ");
    }

    public function down()
    {
        // Tidak di-rollback
    }
}
