<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateRelasiLogBahan extends Migration
{
    public function up()
    {
        DB::statement("
            UPDATE log_bahan lb
                INNER JOIN log_rekam_medis lrm
                    ON lrm.referensi_id = lb.log_id
                    AND lrm.referensi_tabel = lb.log_table
            SET lb.log_id    = lrm.id,
                lb.log_table = 'log_rekam_medis'
            WHERE lb.log_table IN (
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
