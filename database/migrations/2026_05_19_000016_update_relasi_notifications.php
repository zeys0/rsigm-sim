<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateRelasiNotifications extends Migration
{
    public function up()
    {
        DB::statement("
            UPDATE notifications n
                INNER JOIN log_rekam_medis lrm
                    ON lrm.referensi_id = n.log_id
                    AND lrm.referensi_tabel = n.log_table
            SET n.log_id    = lrm.id,
                n.log_table = 'log_rekam_medis'
            WHERE n.log_table IN (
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
