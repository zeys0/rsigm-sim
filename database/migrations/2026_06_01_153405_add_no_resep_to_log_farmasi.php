<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNoResepToLogFarmasi extends Migration
{
    /**
     * Tambah kolom no_resep ke log_farmasi.
     *
     * Data lama dibiarkan NULL — tidak di-backfill.
     * no_resep hanya terisi untuk resep baru, disinkron dari
     * log_resep.no_resep oleh LogResepRepository::findOrCreateLogResep().
     * Tidak pernah di-generate sendiri di sini.
     *
     * Index biasa (bukan UNIQUE) karena log_farmasi adalah turunan
     * dari log_resep — satu no_resep bisa muncul lebih dari sekali
     * jika ada revisi resep. Index diperlukan untuk performa query
     * filter riwayat pasien dan cetak struk.
     *
     * Jalankan SETELAH 2026_06_01_153405_add_no_resep_to_log_resep.php.
     */
    public function up()
    {
        Schema::table('log_farmasi', function (Blueprint $table) {
            if (!Schema::hasColumn('log_farmasi', 'no_resep')) {
                $table->string('no_resep', 20)
                      ->nullable()
                      ->index()
                      ->after('log_resep_id')
                      ->comment('Disinkron dari log_resep.no_resep. Tidak di-generate sendiri. Data lama NULL.');
            }
        });
    }

    public function down()
    {
        Schema::table('log_farmasi', function (Blueprint $table) {
            if (Schema::hasColumn('log_farmasi', 'no_resep')) {
                $table->dropIndex(['no_resep']);
                $table->dropColumn('no_resep');
            }
        });
    }
}