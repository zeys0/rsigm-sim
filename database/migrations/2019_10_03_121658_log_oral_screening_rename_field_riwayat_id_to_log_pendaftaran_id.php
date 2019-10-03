<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogOralScreeningRenameFieldRiwayatIdToLogPendaftaranId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->table(
            'log_oral_screening',
            function (Blueprint $table) {
                $table->renameColumn('riwayat_id', 'log_pendaftaran_id');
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
            'log_oral_screening',
            function (Blueprint $table) {
                $table->renameColumn('log_pendaftaran_id', 'riwayat_id');
            }
        );
    }
}
