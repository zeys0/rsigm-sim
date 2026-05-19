<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class MigrateDataIgd extends Migration
{
    public function up()
    {
        DB::statement("
            INSERT INTO log_rekam_medis (
                log_pendaftaran_id, tipe, master_form, tanggal_mulai,
                instalasi_id, unit_id, dokter_id, pasien_id,
                keluhan_utama, information, total, status, sort, user_id,
                referensi_id, referensi_tabel, log_kontrol_id,
                created_at, updated_at, deleted_at
            )
            SELECT
                a.log_pendaftaran_id,
                CONCAT('IGD - ', a.igd_type),
                CASE a.igd_type
                    WHEN 'Dental' THEN 'igd-dental-3'
                    WHEN 'Umum'   THEN 'igd-umum-3'
                    ELSE 'igd-dental-3'
                END,
                a.datetime,
                c.instalasi_id,
                b.unit_id,
                a.dokter_id,
                a.pasien_id,
                a.keluhan_utama,
                a.information,
                b.total_cost,
                a.status,
                b.sort_riwayat_pasien,
                a.user_id,
                a.id,
                'log_igd',
                a.log_kontrol_id,
                a.created_at,
                a.updated_at,
                a.deleted_at
            FROM log_igd a
                INNER JOIN riwayat_pasien b ON a.id = b.log_id AND b.log_table = 'log_igd'
                INNER JOIN log_pendaftaran c ON a.log_pendaftaran_id = c.id
            WHERE NOT EXISTS (
                SELECT 1 FROM log_rekam_medis
                WHERE referensi_id = a.id AND referensi_tabel = 'log_igd'
            )
        ");
    }

    public function down()
    {
        // Data migration — tidak di-rollback
    }
}
