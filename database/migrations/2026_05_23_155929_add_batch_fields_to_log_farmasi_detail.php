<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddBatchFieldsToLogFarmasiDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_farmasi_detail', function (Blueprint $table) {
            if (!Schema::hasColumn('log_farmasi_detail', 'merek')) {
                $table->string('merek', 100)->nullable()->after('nama_obat');
            }
            if (!Schema::hasColumn('log_farmasi_detail', 'sedian_obat')) {
                $table->string('sedian_obat', 100)->nullable()->after('merek');
            }
            if (!Schema::hasColumn('log_farmasi_detail', 'aturan_pakai')) {
                $table->string('aturan_pakai', 100)->nullable()->after('cara_pemberian');
            }
            if (!Schema::hasColumn('log_farmasi_detail', 'nomor_batch')) {
                $table->string('nomor_batch', 100)->nullable()->after('jumlah');
            }
            if (!Schema::hasColumn('log_farmasi_detail', 'expired_date')) {
                $table->date('expired_date')->nullable()->after('nomor_batch');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('log_farmasi_detail', function (Blueprint $table) {
            $columns = ['aturan_pakai', 'nomor_batch', 'expired_date', 'merek', 'sedian_obat'];

            $existing = array_filter($columns, function ($col) {
                return Schema::hasColumn('log_farmasi_detail', $col);
            });

            if (!empty($existing)) {
                $table->dropColumn(array_values($existing));
            }
        });
    }
}
