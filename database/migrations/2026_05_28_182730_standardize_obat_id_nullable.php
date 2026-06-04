<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StandardizeObatIdNullable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // ── log_resep_detail ──────────────────────────────────────────────
        DB::statement("
            ALTER TABLE log_resep_detail
            MODIFY COLUMN obat_id BIGINT(20) UNSIGNED NULL DEFAULT NULL
        ");

        // ── log_farmasi_detail ────────────────────────────────────────────
        DB::statement("
            ALTER TABLE log_farmasi_detail
            MODIFY COLUMN obat_id BIGINT(20) UNSIGNED NULL DEFAULT NULL
        ");

        // Bersihkan nilai legacy obat_id = 0 (hanya baris non-NC / placeholder)
        DB::statement("
            UPDATE log_farmasi_detail
            SET    obat_id = NULL
            WHERE  obat_id = 0
              AND  tipe IN ('LF', 'EP', 'SD')
        ");
    }

    /**
     * Reverse the migrations.
     *
     * PERINGATAN: down() ini hanya aman dijalankan jika TIDAK ADA baris
     * dengan obat_id = NULL di kedua tabel. Jika ada, MySQL akan menolak
     * ALTER dan rollback akan gagal.
     *
     * Sebelum rollback, pastikan tidak ada NULL:
     *   SELECT COUNT(*) FROM log_farmasi_detail WHERE obat_id IS NULL;
     *   SELECT COUNT(*) FROM log_resep_detail    WHERE obat_id IS NULL;
     *
     * @return void
     */
    public function down()
    {
        // Cegah rollback gagal karena masih ada NULL
        $nullFarmasi = DB::table('log_farmasi_detail')->whereNull('obat_id')->count();
        $nullResep   = DB::table('log_resep_detail')->whereNull('obat_id')->count();

        if ($nullFarmasi > 0 || $nullResep > 0) {
            throw new \RuntimeException(
                "Rollback dibatalkan: masih ada baris dengan obat_id = NULL. " .
                "log_farmasi_detail: {$nullFarmasi} baris, " .
                "log_resep_detail: {$nullResep} baris. " .
                "Bersihkan data terlebih dahulu sebelum rollback."
            );
        }

        DB::statement("
            ALTER TABLE log_resep_detail
            MODIFY COLUMN obat_id BIGINT(20) UNSIGNED NOT NULL
        ");

        DB::statement("
            ALTER TABLE log_farmasi_detail
            MODIFY COLUMN obat_id BIGINT(20) UNSIGNED NOT NULL
        ");
    }
}