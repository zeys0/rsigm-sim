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
            $table->string('uuid');
            $table->string('id_satusehat_pasien');
            $table->string('nama_pasien');
            $table->string('id_satusehat_nakes');
            $table->string('nama_nakes');
            $table->datetime('waktu_datang');
            $table->datetime('waktu_proses_mulai');
            $table->datetime('waktu_proses_selesai');
            $table->datetime('waktu_pulang');
            $table->string('id_lokasi');
            $table->string('nama_lokasi');
            $table->string('id_organisasi');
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
