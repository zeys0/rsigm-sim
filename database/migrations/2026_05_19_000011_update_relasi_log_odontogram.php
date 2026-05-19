<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateRelasiLogOdontogram extends Migration
{
    public function up()
    {
        DB::statement("
            UPDATE log_odontogram lo
                INNER JOIN log_rekam_medis lrm
                    ON lrm.referensi_id = lo.log_id
                    AND lrm.referensi_tabel = lo.log_table
            SET lo.log_id    = lrm.id,
                lo.log_table = 'log_rekam_medis'
            WHERE lo.log_table IN (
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
