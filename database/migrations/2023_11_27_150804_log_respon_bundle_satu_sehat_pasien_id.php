<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogResponBundleSatuSehatPasienId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->table(
            'log_respon_bundle_satu_sehat',
            function (Blueprint $table) {
                $table->bigInteger('pasien_id')->after('log_pendaftaran_id');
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
            'log_respon_bundle_satu_sehat',
            function (Blueprint $table) {
                $table->dropColumn('pasien_id');
            }
        );
    }
}
