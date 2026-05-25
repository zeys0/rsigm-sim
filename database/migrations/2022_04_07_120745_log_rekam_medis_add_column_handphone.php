<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogRekamMedisAddColumnHandphone extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('log_rekam_medis')) return;

        Schema::table(
            'log_rekam_medis',
            function (Blueprint $table) {
                $table->string('handphone')->after('telepon')->default(0);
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
        if (!Schema::hasTable('log_rekam_medis')) return;

        Schema::table(
            'log_rekam_medis',
            function (Blueprint $table) {
                $table->dropColumn('handphone');
            }
        );
    }
}
