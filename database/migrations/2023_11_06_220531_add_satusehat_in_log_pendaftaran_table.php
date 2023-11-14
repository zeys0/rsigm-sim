<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSatusehatInLogPendaftaranTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_pendaftaran', function (Blueprint $table) {
            $table->string('uuid_satusehat')->nullable()->after('status_pasien');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('log_pendaftaran', function (Blueprint $table) {
            $table->dropColumn('uuid_satusehat');
        });
    }
}
