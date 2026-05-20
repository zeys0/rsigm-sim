<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CleanupDuplikatOralScreening extends Migration
{
    public function up()
    {
        $batchSize = 5000;

        do {
            $affected = DB::delete("
                DELETE FROM log_rekam_medis
                WHERE id IN (
                    SELECT id FROM (
                        SELECT lrm.id
                        FROM log_rekam_medis lrm
                        LEFT JOIN (
                            SELECT MIN(id) AS min_id, referensi_id
                            FROM log_rekam_medis
                            WHERE referensi_tabel = 'log_oral_screening'
                            GROUP BY referensi_id
                        ) canonical
                            ON canonical.min_id       = lrm.id
                            AND canonical.referensi_id = lrm.referensi_id
                        WHERE lrm.referensi_tabel = 'log_oral_screening'
                          AND canonical.min_id IS NULL
                        LIMIT {$batchSize}
                    ) t
                )
            ");
        } while ($affected > 0);
    }

    public function down()
    {
        // Tidak di-rollback
    }
}
