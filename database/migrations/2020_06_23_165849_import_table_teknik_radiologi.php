<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ImportTableTeknikRadiologi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::table('log_radiologi',function(Blueprint $table) {
            $table->bigInteger('teknik_radiologi_id')->unsigned()->after('pasien_id');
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
            //
        });
    }
}
