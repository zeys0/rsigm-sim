<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class MigrateDataRadiologi extends Migration
{
    public function up()
    {
        // radiologi_teknik_id tidak punya kolom di log_rekam_medis,
        // disimpan ke dalam information JSON agar tidak hilang
        DB::statement("
            INSERT INTO log_rekam_medis (
                log_pendaftaran_id, tipe, master_form, tanggal_mulai,
                instalasi_id, unit_id, dokter_id, pasien_id,
                pasien_type, tarif_jenis_id,
                information, total, status, sort, user_id,
                referensi_id, referensi_tabel,
                created_at, updated_at, deleted_at
            )
            SELECT
                a.log_pendaftaran_id,
                'Radiologi',
                'radiologi',
                a.datetime,
                c.instalasi_id,
                b.unit_id,
                a.dokter_id,
                a.pasien_id,
                a.pasien_type,
                a.tarif_jenis_id,
                JSON_SET(
                    COALESCE(a.information, '{}'),
                    '$.teknik_radiologi_id', a.teknik_radiologi_id
                ),
                b.total_cost,
                a.status,
                b.sort_riwayat_pasien,
                a.user_id,
                a.id,
                'log_radiologi',
                a.created_at,
                a.updated_at,
                a.deleted_at
            FROM log_radiologi a
                INNER JOIN riwayat_pasien b ON a.id = b.log_id AND b.log_table = 'log_radiologi'
                INNER JOIN log_pendaftaran c ON a.log_pendaftaran_id = c.id
            WHERE NOT EXISTS (
                SELECT 1 FROM log_rekam_medis
                WHERE referensi_id = a.id AND referensi_tabel = 'log_radiologi'
            )
        ");
    }

    public function down()
    {
        // Data migration — tidak di-rollback
    }
}
