<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogIgdAddFieldLogType extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->table(
            'log_igd',
            function (Blueprint $table) {
                $table->string('igd_type', 45)->default('Dental')->after('log_pendaftaran_id');
                $table->string('status_igd', 45)->default('Pendaftaran')->after('evaluasi_hasil');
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
            'log_igd',
            function (Blueprint $table) {
                $table->dropColumn('igd_type');
                $table->dropColumn('status_igd');
            }
        );
    }
}
