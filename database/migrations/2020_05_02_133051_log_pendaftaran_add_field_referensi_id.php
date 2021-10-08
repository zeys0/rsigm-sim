<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogPendaftaranAddFieldReferensiId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'log_pendaftaran', 
            function (Blueprint $table) {
                $table->bigInteger('referensi_id')->nullable()->after('information');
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
            'log_pendaftaran',
            function (Blueprint $table) {
                $table->dropColumn('referensi_id');
            }
        );
    }
}
