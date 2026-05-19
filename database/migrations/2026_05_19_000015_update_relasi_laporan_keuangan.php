<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateRelasiLaporanKeuangan extends Migration
{
    public function up()
    {
        DB::statement("
            UPDATE laporan_keuangan lk
                INNER JOIN log_rekam_medis lrm
                    ON lrm.referensi_id = lk.log_id
                    AND lrm.referensi_tabel = lk.log_table
            SET lk.log_id    = lrm.id,
                lk.log_table = 'log_rekam_medis'
            WHERE lk.log_table IN (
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
