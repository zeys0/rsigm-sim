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
            $table->string('id_satusehat_pasien')->nullable();
            $table->string('nama_pasien')->nullable();
            $table->char('ktp_pasien', 30);
            $table->string('id_satusehat_nakes')->nullable();
            $table->string('nama_nakes')->nullable();
            $table->char('ktp_nakes', 30);
            $table->string('waktu_datang')->nullable();
            $table->string('waktu_proses_mulai')->nullable();
            $table->string('waktu_proses_selesai')->nullable();
            $table->string('waktu_pulang')->nullable();
            $table->string('id_lokasi')->nullable();
            $table->string('nama_lokasi')->nullable();
            $table->char('tanggal_kunjungan', 50)->nullable();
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
