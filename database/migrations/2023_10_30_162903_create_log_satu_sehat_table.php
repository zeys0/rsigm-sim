<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogSatuSehatTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_satu_sehat', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('id_pasien');
            $table->string('nama_pasien');
            $table->string('id_nakes');
            $table->string('nama_nakes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('log_satu_sehat');
    }
}
