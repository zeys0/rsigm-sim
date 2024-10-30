<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddFieldTipePasienOnLogPendaftaran extends Migration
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
                $table->string('tipe')->default('UMUM')->after('pasien_type');
            }
        );

        DB::statement(
            "UPDATE log_pendaftaran SET tipe='BPJS' WHERE noSep!='';"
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
                $table->dropColumn('tipe');
            }
        );
    }
}
