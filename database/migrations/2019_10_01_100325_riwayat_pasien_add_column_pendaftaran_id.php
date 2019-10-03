<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RiwayatPasienAddColumnPendaftaranId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->table(
            'riwayat_pasien',
            function (Blueprint $table) {
                $table->bigInteger('log_pendaftaran_id')->after('id');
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
            'riwayat_pasien',
            function (Blueprint $table) {
                $table->dropColumn('log_pendaftaran_id');
            }
        );
    }
}
