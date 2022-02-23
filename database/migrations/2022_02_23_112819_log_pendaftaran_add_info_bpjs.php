<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogPendaftaranAddInfoBpjs extends Migration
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
                $table->string('noSep')->index()->after('referensi_id');
                $table->string('noKartu')->index()->after('noSep');
                $table->bigInteger('sep_bpjs_id')->index()->nullable()->after('noKartu');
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
                $table->dropColumn('noSep');
                $table->dropColumn('noKartu');
                $table->dropColumn('sep_bpjs_id');
            }
        );
    }
}
