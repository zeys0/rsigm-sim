<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogPendaftaranAddFieldInformation extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->table(
            'log_pendaftaran',
            function (Blueprint $table) {
                $table->text('information')->default(null)->after('instalasi_id');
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
            'log_pendaftaran',
            function (Blueprint $table) {
                $table->dropColumn('information');
            }
        );
    }
}
