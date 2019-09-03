<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MasterRiwayatPasienTambahFieldTypeLog extends Migration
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
                $table->string('log_type', 100)->nullable()->after('nomor_rm');
            }
        );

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
                $table->dropColumn('log_type');
            }
        );

        Schema::connection('mysql')->table(
            'riwayat_pasien',
            function (Blueprint $table) {
                $table->renameColumn('log_table', 'log');
            }
        );
    }
}
