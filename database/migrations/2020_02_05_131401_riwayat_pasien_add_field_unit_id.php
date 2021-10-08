<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RiwayatPasienAddFieldUnitId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'riwayat_pasien', 
            function (Blueprint $table) {
                $table->unsignedBigInteger('unit_id')->default(1)->after('log_pendaftaran_id');
                // $table->foreign('unit_id')->references('id')->on('master_unit')->onDelete('cascade')->onUpdate('cascade');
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
            'riwayat_pasien',
            function (Blueprint $table) {
                $table->dropForeign(['unit_id']);
                $table->dropColumn('unit_id');
            }
        );
    }
}
