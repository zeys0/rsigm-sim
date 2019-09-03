<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MasterRiwayatPasienEditFieldLogToLogTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->table(
            'riwayat_pasien',
            function (Blueprint $table) {
                $table->renameColumn('log', 'log_table');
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
            'riwayat_pasien',
            function (Blueprint $table) {
                $table->renameColumn('log_table', 'log');
            }
        );
    }
}
