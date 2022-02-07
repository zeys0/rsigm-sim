<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogLabDentalTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_lab_dental', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('lab_dental_type');
            $table->date('tanggal_masuk');
            $table->date('tanggal_selesai');
            $table->bigInteger('unit_id')->unsigned()->nullable();
            $table->bigInteger('dokter_id')->unsigned()->nullable();
            $table->bigInteger('rekanan_id')->unsigned()->nullable();
            $table->string('pasien');
            $table->string('telepon')->nullable();
            $table->string('handphone')->nullable();
            $table->integer('estimasi');
            $table->date('estimasi_tanggal')->nullable();
            $table->string('form_type');
            $table->text('information')->nullable();
            $table->string('status', 50)->default('Ready');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('log_lab_dental');
    }
}
