<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class TablePasienAddFieldNoBpjs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'pasien',
            function (Blueprint $table) {
                $table->string('no_bpjs')->after('passport')->nullable();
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
            'pasien',
            function (Blueprint $table) {
                $table->dropColumn('no_bpjs');
            }
        );
    }
}
