<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateLogIcdAddCpptId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table(
            'log_icd9',
            function (Blueprint $table) {
                $table->unsignedBigInteger('log_rekam_medis_cppt_id')->nullable()->default(null);
            }
        );

        Schema::table(
            'log_icd10',
            function (Blueprint $table) {
                $table->unsignedBigInteger('log_rekam_medis_cppt_id')->nullable()->default(null);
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
            'log_icd9',
            function (Blueprint $table) {
                $table->dropColumn('log_rekam_medis_cppt_id');
            }
        );

        Schema::table(
            'log_icd10',
            function (Blueprint $table) {
                $table->dropColumn('log_rekam_medis_cppt_id');
            }
        );
    }
}
