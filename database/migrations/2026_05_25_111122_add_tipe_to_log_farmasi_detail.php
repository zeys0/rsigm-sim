<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddTipeToLogFarmasiDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_farmasi_detail', function (Blueprint $table) {
            if (!Schema::hasColumn('log_farmasi_detail', 'tipe')) {
                $table->enum('tipe', ['NC', 'SD', 'EP', 'LF'])
                      ->default('NC')
                      ->after('log_farmasi_id')
                      ->comment(
                          'Tipe obat sesuai SATU SEHAT MedicationType | ' .
                          'NC=Non-compound (non-racik) | ' .
                          'SD=Give of such doses (racik d.t.d) | ' .
                          'EP=Divide equal part (racik non-d.t.d / luar formularium) | ' .
                          'LF=Luar Formularium (beli sendiri, tidak masuk billing)'
                      );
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
            if (Schema::hasColumn('log_farmasi_detail', 'tipe')) {
                $table->dropColumn('tipe');
            }
        });
    }
}