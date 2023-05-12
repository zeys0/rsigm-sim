<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogKontrol extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'log_kontrol',
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('log_pendaftaran_id');
                $table->string('log_type');
                $table->string('log_table');
                $table->bigInteger('log_id');
                $table->unsignedBigInteger('unit_id');
                $table->unsignedBigInteger('dokter_id');
                $table->unsignedBigInteger('pasien_id');
                $table->dateTime('tanggal_rencana_kontrol');
                $table->string('jam_rencana_kontrol');
                $table->text('keterangan');
                $table->dateTime('tanggal_kunjungan')->nullable();
                $table->unsignedBigInteger('kunjungan_id')->nullable();
                $table->timestamps();
                $table->softDeletes();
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
        Schema::dropIfExists('log_kontrol');
    }
}
