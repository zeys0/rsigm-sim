<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogFarmasiDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'log_farmasi_detail', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('log_farmasi_id')->unsigned();
                $table->bigInteger('obat_id')->unsigned();
                $table->string('nama_obat', 150)->nullable();
                $table->string('dosis', 150)->nullable();
                $table->string('jumlah', 150)->nullable();
                $table->string('cara_pemberian', 150)->nullable();
                $table->string('waktu_pemberian', 150)->nullable();
                $table->decimal('harga_jual', 12, 0)->default(0);
                $table->timestamps();
                $table->softdeletes();

                // $table->foreign('log_farmasi_id')->references('id')->on('log_farmasi')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('log_farmasi_detail');
    }
}
