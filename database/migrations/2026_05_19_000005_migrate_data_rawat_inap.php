<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class MigrateDataRawatInap extends Migration
{
    public function up()
    {
        DB::statement("
            INSERT INTO log_rekam_medis (
                log_pendaftaran_id, tipe, master_form, tanggal_mulai,
                instalasi_id, unit_id, kamar_id, dokter_id, pasien_id,
                information, total, status, sort, user_id,
                referensi_id, referensi_tabel,
                created_at, updated_at, deleted_at
            )
            SELECT
                a.log_pendaftaran_id,
                'Rawat Inap',
                'rawat-inap',
                a.datetime,
                c.instalasi_id,
                b.unit_id,
                a.kamar_id,
                a.dokter_id,
                a.pasien_id,
                a.information,
                b.total_cost,
                a.status,
                b.sort_riwayat_pasien,
                a.user_id,
                a.id,
                'log_rawat_inap',
                a.created_at,
                a.updated_at,
                a.deleted_at
            FROM log_rawat_inap a
                INNER JOIN riwayat_pasien b ON a.id = b.log_id AND b.log_table = 'log_rawat_inap'
                INNER JOIN log_pendaftaran c ON a.log_pendaftaran_id = c.id
            WHERE NOT EXISTS (
                SELECT 1 FROM log_rekam_medis
                WHERE referensi_id = a.id AND referensi_tabel = 'log_rawat_inap'
            )
        ");
    }

    public function down()
    {
        // Data migration — tidak di-rollback
    }
}
