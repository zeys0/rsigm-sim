<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdateRelasiNotifications extends Migration
{
    public function up()
    {
        $batchSize = 5000;
        $oldTables = ['log_oral_screening', 'log_spesialis', 'log_igd', 'log_rawat_inap', 'log_klinik_integrasi', 'log_radiologi'];

        foreach ($oldTables as $oldTable) {
            do {
                $affected = DB::update("
                    UPDATE notifications n
                        INNER JOIN (
                            SELECT n2.id, lrm.id AS new_log_id
                            FROM notifications n2
                            INNER JOIN log_rekam_medis lrm
                                ON lrm.referensi_id = n2.log_id
                                AND lrm.referensi_tabel = '{$oldTable}'
                            WHERE n2.log_table = '{$oldTable}'
                            LIMIT {$batchSize}
                        ) tmp ON tmp.id = n.id
                    SET n.log_id    = tmp.new_log_id,
                        n.log_table = 'log_rekam_medis'
                ");
            } while ($affected > 0);
        }
    }

    public function down()
    {
        // Tidak di-rollback
    }
}
