<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogOralScreeningAddFieldJenisPasien extends Migration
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
                $table->string('tipe_pasien', 10)->default('Umum')->after('log_pendaftaran_id');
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
                $table->dropColumn('tipe_pasien');
            }
        );
    }
}
