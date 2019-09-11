<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableLogOralScreening extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'log_oral_screening',
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('riwayat_id')->unsigned();
                $table->dateTime('tanggal');
                $table->bigInteger('user_id')->unsigned();
                $table->bigInteger('dokter_id')->unsigned()->nullable();
                $table->bigInteger('pasien_id')->unsigned();
                // $table->json('information');
                $table->text('information')->nullable();
                $table->string('status');
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('riwayat_id')->references('id')->on('riwayat_pasien');
                $table->foreign('dokter_id')->references('id')->on('karyawan');
                $table->foreign('pasien_id')->references('id')->on('pasien');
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
        Schema::dropIfExists('log_oral_screening');
    }
}
