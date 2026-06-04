<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNoResepToLogResep extends Migration
{
    /**
     * Tambah kolom no_resep ke log_resep.
     *
     * Data lama dibiarkan NULL — tidak di-backfill.
     * no_resep hanya terisi untuk resep baru yang dibuat setelah
     * migration ini dijalankan, di-generate oleh
     * LogResepRepository::generateNoResep().
     *
     * STRATEGI ANTI-DUPLIKAT (dua lapis):
     *   Lapis 1 — MySQL Advisory Lock (GET_LOCK) di repository
     *             → mustahil dua request dapat nomor sama
     *   Lapis 2 — UNIQUE constraint di kolom ini
     *             → DB tolak duplikat sebagai jaring pengaman
     *
     * NULL diabaikan oleh MySQL UNIQUE index, sehingga data lama
     * yang NULL tidak akan bentrok satu sama lain.
     */
    public function up()
    {
        Schema::table('log_resep', function (Blueprint $table) {
            if (!Schema::hasColumn('log_resep', 'no_resep')) {
                $table->string('no_resep', 20)
                      ->nullable()
                      ->unique()
                      ->after('log_id')
                      ->comment('Format RES-YYYYMMDD-NNNN. Di-generate LogResepRepository::generateNoResep(). Data lama NULL.');
            }
        });
    }

    public function down()
    {
        Schema::table('log_resep', function (Blueprint $table) {
            if (Schema::hasColumn('log_resep', 'no_resep')) {
                $table->dropUnique(['no_resep']);
                $table->dropColumn('no_resep');
            }
        });
    }
}