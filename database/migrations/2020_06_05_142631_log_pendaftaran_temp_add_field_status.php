<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogPendaftaranTempAddFieldStatus extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'log_pendaftaran_temp', 
            function (Blueprint $table) {
                $table->string('status', 50)->default('Ready')->after('unit_id')->comment('Ready atau Done');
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
            'log_pendaftaran_temp',
            function (Blueprint $table) {
                $table->dropColumn('status');
            }
        );
    }
}
