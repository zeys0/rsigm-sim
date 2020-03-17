<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class MasterUnitAddFieldTarifJenis extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->table(
            'master_unit',
            function (Blueprint $table) {
                $table->unsignedBigInteger('tarif_jenis_id')->after('departemen_id')->default(1);

                // $table->foreign('tarif_jenis_id')->references('id')->on('master_tarif_jenis')->onDelete('cascade')->onUpdate('cascade');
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
            'master_unit',
            function (Blueprint $table) {
                // $table->dropForeign(['tarif_jenis_id']);
                $table->dropColumn('tarif_jenis_id');
            }
        );
    }
}
