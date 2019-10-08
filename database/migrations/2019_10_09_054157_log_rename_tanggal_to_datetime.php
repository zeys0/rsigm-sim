<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogRenameTanggalToDatetime extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->table(
            'log_radiologi',
            function (Blueprint $table) {
                $table->renameColumn('tanggal', 'datetime');
            }
        );
        Schema::connection('mysql')->table(
            'log_oral_screening',
            function (Blueprint $table) {
                $table->renameColumn('tanggal', 'datetime');
            }
        );
        Schema::connection('mysql')->table(
            'log_rawat_inap',
            function (Blueprint $table) {
                $table->renameColumn('tanggal', 'datetime');
            }
        );
        Schema::connection('mysql')->table(
            'log_spesialis',
            function (Blueprint $table) {
                $table->renameColumn('tanggal', 'datetime');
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
            'log_radiologi',
            function (Blueprint $table) {
                $table->renameColumn('datetime', 'tanggal');
            }
        );
        Schema::connection('mysql')->table(
            'log_oral_screening',
            function (Blueprint $table) {
                $table->renameColumn('datetime', 'tanggal');
            }
        );
        Schema::connection('mysql')->table(
            'log_rawat_inap',
            function (Blueprint $table) {
                $table->renameColumn('datetime', 'tanggal');
            }
        );
        Schema::connection('mysql')->table(
            'log_spesialis',
            function (Blueprint $table) {
                $table->renameColumn('datetime', 'tanggal');
            }
        );
    }
}
