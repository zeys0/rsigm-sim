<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogRujukanInternal extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'log_rujukan_internal',
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('pasien_id')->unsigned();
                $table->bigInteger('riwayat_pasien_asal_id')->unsigned();
                $table->bigInteger('riwayat_pasien_tujuan_id')->unsigned();
                $table->bigInteger('dokter_perujuk')->unsigned();
                $table->bigInteger('dokter_kondultan')->unsigned();
                $table->bigInteger('user_id')->unsigned();
                $table->string('status_rujukan')->default('Umum')->comment('Umum/BPJS/Asuransi Lain');
                $table->string('keperluan_rujukan')->default('Konsultasi')->comment('Konsultasi/Rawat Bersama/Alih Rawat');
                $table->text('anamnesa_rujukan')->nullable();
                $table->text('intruksi_rujukan')->nullable();
                $table->text('jawaban_konsultasi')->nullable();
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
        Schema::dropIfExists('log_rujukan_internal');
    }
}
