<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateRelasiLogTindakan extends Migration
{
    public function up()
    {
        DB::statement("
            UPDATE log_tindakan lt
                INNER JOIN log_rekam_medis lrm
                    ON lrm.referensi_id = lt.log_id
                    AND lrm.referensi_tabel = lt.log_table
            SET lt.log_id    = lrm.id,
                lt.log_table = 'log_rekam_medis'
            WHERE lt.log_table IN (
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
