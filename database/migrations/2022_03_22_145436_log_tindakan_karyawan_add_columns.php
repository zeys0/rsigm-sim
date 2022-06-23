<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogTindakanKaryawanAddColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'log_tindakan_karyawan',
            function (Blueprint $table) {
                $table->decimal('total_jasa_medis', 12, 2)->after('sebagai')->default(0);
                $table->decimal('jasa_medis_pr', 5, 2)->after('total_jasa_medis')->default(0);
                $table->decimal('jasa_medis_rp', 12, 2)->after('jasa_medis_pr')->default(0);
            }
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table(
            'log_tindakan_karyawan',
            function (Blueprint $table) {
                $table->dropColumn('total_jasa_medis');
                $table->dropColumn('jasa_medis_pr');
                $table->dropColumn('jasa_medis_rp');
            }
        );
    }
}
