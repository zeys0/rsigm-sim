<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tambah index pada kolom log_table di semua tabel relasi SEBELUM
 * migration update relasi (000008-000016) dijalankan.
 * Tanpa index ini, UPDATE JOIN akan full scan dan sangat lambat.
 */
class AddIndexesRelasiTablesBeforeUpdate extends Migration
{
    public function up()
    {
        $tables = [
            'riwayat_pasien',
            'log_tindakan',
            'log_resep',
            'log_odontogram',
            'log_bahan',
            'log_deposit',
            'log_kontrol',
            'laporan_keuangan',
            'notifications',
        ];

        foreach ($tables as $table) {
            $exists = collect(DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = 'idx_log_table'"))->isNotEmpty();
            if (!$exists) {
                Schema::table($table, function (Blueprint $blueprint) {
                    $blueprint->index('log_table', 'idx_log_table');
                });
            }
        }
    }

    public function down()
    {
        $tables = [
            'riwayat_pasien',
            'log_tindakan',
            'log_resep',
            'log_odontogram',
            'log_bahan',
            'log_deposit',
            'log_kontrol',
            'laporan_keuangan',
            'notifications',
        ];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->dropIndex('idx_log_table');
            });
        }
    }
}
