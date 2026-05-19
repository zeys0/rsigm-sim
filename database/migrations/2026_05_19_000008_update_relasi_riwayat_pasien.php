<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateRelasiRiwayatPasien extends Migration
{
    public function up()
    {
        DB::statement("
            UPDATE riwayat_pasien rp
                INNER JOIN log_rekam_medis lrm
                    ON lrm.referensi_id = rp.log_id
                    AND lrm.referensi_tabel = rp.log_table
            SET rp.log_id    = lrm.id,
                rp.log_table = 'log_rekam_medis'
            WHERE rp.log_table IN (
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
