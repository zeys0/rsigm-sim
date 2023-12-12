<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPasienIdToLogResponBundleSatuSehat extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_respon_bundle_satu_sehat', function (Blueprint $table) {
            $table->unsignedBigInteger('pasien_id')->after('log_pendaftaran_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('log_respon_bundle_satu_sehat', function (Blueprint $table) {
            $table->dropColumn('pasien_id');
        });
    }
}
