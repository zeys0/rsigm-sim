<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTableLogBillingAddFieldMasterTarifJenisId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_radiologi', function (Blueprint $table) {
            $table->bigInteger('tarif_jenis_id')->after('log_pendaftaran_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('log_radiologi', function (Blueprint $table) {
            $table->dropColumn('tarif_jenis_id');
        });
    }
}
