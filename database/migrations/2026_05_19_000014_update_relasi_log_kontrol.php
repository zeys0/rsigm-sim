<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateRelasiLogKontrol extends Migration
{
    public function up()
    {
        $batchSize = 5000;
        $oldTables = ['log_oral_screening', 'log_spesialis', 'log_igd', 'log_rawat_inap', 'log_klinik_integrasi', 'log_radiologi'];

        foreach ($oldTables as $oldTable) {
            do {
                $affected = DB::update("
                    UPDATE log_kontrol lk
                        INNER JOIN (
                            SELECT lk2.id, lrm.id AS new_log_id
                            FROM log_kontrol lk2
                            INNER JOIN log_rekam_medis lrm
                                ON lrm.referensi_id = lk2.log_id
                                AND lrm.referensi_tabel = '{$oldTable}'
                            WHERE lk2.log_table = '{$oldTable}'
                            LIMIT {$batchSize}
                        ) tmp ON tmp.id = lk.id
                    SET lk.log_id    = tmp.new_log_id,
                        lk.log_table = 'log_rekam_medis'
                ");
            } while ($affected > 0);
        }
    }

    public function down()
    {
        // Tidak di-rollback
    }
}
