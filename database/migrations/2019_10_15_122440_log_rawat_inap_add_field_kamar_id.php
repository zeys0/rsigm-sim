<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogRawatInapAddFieldKamarId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->table(
            'log_rawat_inap',
            function (Blueprint $table) {
                $table->bigInteger('log_pendaftaran_id')->after('id')->unsigned();
                // $table->foreign('log_pendaftaran_id')->references('id')->on('log_pendaftaran');
                $table->bigInteger('kamar_id')->after('pasien_id')->unsigned();
                // $table->dropForeign(['riwayat_id']);
                $table->dropColumn('riwayat_id');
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
        Schema::connection('mysql')->table(
            'log_rawat_inap',
            function (Blueprint $table) {
                // $table->dropForeign(['log_pendaftaran_id']);
                $table->dropColumn('log_pendaftaran_id');
                $table->bigInteger('kamar_id')->after('id')->unsigned();
            }
        );
    }
}
