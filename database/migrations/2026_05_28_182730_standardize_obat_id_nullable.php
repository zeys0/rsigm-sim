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
        DB::statement("
            ALTER TABLE log_resep_detail
            MODIFY COLUMN obat_id BIGINT(20) UNSIGNED NULL DEFAULT NULL
        ");

        DB::statement("
            ALTER TABLE log_farmasi_detail
            MODIFY COLUMN obat_id BIGINT(20) UNSIGNED NULL DEFAULT NULL
        ");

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
     * @return void
     */
    public function down()
    {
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
