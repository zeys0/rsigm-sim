<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogResepDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'log_resep_detail', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('log_resep_id')->unsigned();
                $table->bigInteger('obat_id')->unsigned();
                $table->string('dosis', 150)->nullable();
                $table->string('jumlah', 150)->nullable();
                $table->string('cara_pemberian', 150)->nullable();
                $table->string('waktu_pemberian', 150)->nullable();
                $table->decimal('harga_jual', 12, 0)->default(0);
                $table->timestamps();
                $table->softdeletes();

                $table->foreign('log_resep_id')->references('id')->on('log_resep')->onDelete('cascade')->onUpdate('cascade');
                $table->foreign('obat_id')->references('id')->on('master_obat')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('log_resep_detail');
    }
}
