<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogResepRacikanDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('log_resep_racikan_detail')) {
            Schema::create('log_resep_racikan_detail', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('log_resep_detail_id')->unsigned();
                $table->bigInteger('obat_id')->unsigned()
                      ->comment('FK ke tabel obat untuk bahan racikan formularium');
                $table->string('nama_obat')->nullable();
                $table->string('merek')->nullable();
                $table->string('sedian_obat')->nullable();
                $table->decimal('jumlah', 10, 2)->default(0);
                $table->string('dosis')->nullable();
                $table->bigInteger('satuan_id')->unsigned()->nullable();
                $table->string('nama_satuan')->nullable();
                $table->double('harga_jual')->default(0);
                $table->timestamps();

                $table->foreign('log_resep_detail_id')
                      ->references('id')
                      ->on('log_resep_detail')
                      ->onDelete('cascade')
                      ->onUpdate('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('log_resep_racikan_detail');
    }
}
