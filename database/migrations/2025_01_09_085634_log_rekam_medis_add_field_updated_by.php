<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogRekamMedisAddFieldUpdatedBy extends Migration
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
                $table->string('created_by')->after('created_at')->nullable();
                $table->string('updated_by')->after('updated_at')->nullable();
                $table->string('deleted_by')->after('deleted_at')->nullable();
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
                $table->dropColumn('created_by', 'updated_by', 'deleted_by');
            }
        );
    }
}
