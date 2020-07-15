<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class KlinikIntegrasiAddColomPendaftaranId extends Migration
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
                $table->bigInteger('log_pendaftaran_id')->nullable()->after('id');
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
                $table->dropColumn('log_pendaftaran_id');
            }
        );
    }
}
