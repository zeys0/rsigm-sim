<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class LogSpesialisAddUnitId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->table(
            'log_spesialis',
            function (Blueprint $table) {
                $table->bigInteger('unit_id')->after('id')->unsigned();
                // $table->foreign('unit_id')->references('id')->on('master_unit');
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
            'log_spesialis',
            function (Blueprint $table) {
                // $table->dropForeign(['unit_id']);
                $table->dropColumn('unit_id');
            }
        );
    }
}
