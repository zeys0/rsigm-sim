<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateRelasiLogBahan extends Migration
{
    public function up()
    {
        $batchSize = 5000;
        $oldTables = ['log_oral_screening', 'log_spesialis', 'log_igd', 'log_rawat_inap', 'log_klinik_integrasi', 'log_radiologi'];

        foreach ($oldTables as $oldTable) {
            do {
                $affected = DB::update("
                    UPDATE log_bahan lb
                        INNER JOIN log_rekam_medis lrm
                            ON lrm.referensi_id = lb.log_id
                            AND lrm.referensi_tabel = '{$oldTable}'
                    SET lb.log_id    = lrm.id,
                        lb.log_table = 'log_rekam_medis'
                    WHERE lb.log_table = '{$oldTable}'
                    LIMIT {$batchSize}
                ");
            } while ($affected > 0);
        }
    }

    public function down()
    {
        // Tidak di-rollback
    }
}
