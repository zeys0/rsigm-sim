<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogFarmasi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'log_farmasi', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('log_pendaftaran_id')->unsigned(0);
                $table->bigInteger('log_resep_id')->unsigned(0);
                $table->text('keterangan')->nullable();
                $table->bigInteger('user_id')->unsigned();
                $table->timestamps();
                $table->softdeletes();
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
        Schema::dropIfExists('log_farmasi');
    }
}
