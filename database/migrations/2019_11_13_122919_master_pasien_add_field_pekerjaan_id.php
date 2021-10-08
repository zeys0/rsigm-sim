<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MasterPasienAddFieldPekerjaanId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->table(
            'pasien',
            function (Blueprint $table) {
                $table->bigInteger('pendidikan_id')->after('id');
                $table->bigInteger('pekerjaan_id')->after('pendidikan_id');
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
            'pasien',
            function (Blueprint $table) {
                $table->dropColumn('pekerjaan_id');
                $table->dropColumn('penddikan_id');
            }
        );
    }
}
