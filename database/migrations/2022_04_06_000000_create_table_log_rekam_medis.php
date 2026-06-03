<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableLogRekamMedis extends Migration
{
    public function up()
    {
        if (Schema::hasTable('log_rekam_medis')) return;

        Schema::create('log_rekam_medis', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('log_pendaftaran_id')->nullable();
            $table->string('tipe');
            $table->string('master_form')->nullable();
            $table->dateTime('tanggal_mulai')->nullable();
            $table->dateTime('tanggal_selesai')->nullable();
            $table->unsignedBigInteger('instalasi_id')->nullable();
            $table->unsignedBigInteger('unit_id')->nullable();
            $table->unsignedBigInteger('kamar_id')->nullable();
            $table->unsignedBigInteger('dokter_id')->nullable();
            $table->unsignedBigInteger('pasien_id')->nullable();
            $table->text('keluhan_utama')->nullable();
            $table->text('information')->nullable();
            $table->decimal('total', 15, 2)->nullable();
            $table->string('status')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->integer('sort')->nullable();
            $table->unsignedBigInteger('referensi_id')->nullable();
            $table->string('pasien')->nullable();
            $table->string('telepon')->nullable();
            $table->string('estimasi')->nullable();
            $table->dateTime('tanggal_estimasi')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        // Schema::dropIfExists('log_rekam_medis');
    }
}
