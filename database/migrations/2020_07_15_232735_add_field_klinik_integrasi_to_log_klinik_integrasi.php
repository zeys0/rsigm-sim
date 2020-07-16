<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldKlinikIntegrasiToLogKlinikIntegrasi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'log_klinik_integrasi', 
            function (Blueprint $table) {
                $table->dropColumn('riwayat_id');
                $table->unsignedBigInteger('unit_id')->default(1)->after('log_pendaftaran_id');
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
            'log_klinik_integrasi',
            function (Blueprint $table) {
                $table->dropForeign(['unit_id']);
                $table->dropColumn('unit_id');
            }
        );
    }
}
