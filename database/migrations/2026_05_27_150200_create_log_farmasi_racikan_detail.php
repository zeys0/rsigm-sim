<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogFarmasiRacikanDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('log_farmasi_racikan_detail')) {
            Schema::create('log_farmasi_racikan_detail', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('log_farmasi_detail_id')->unsigned();
                $table->bigInteger('obat_id')->unsigned()->comment('Nullable untuk bahan racikan non-formularium (LF/EP)');
                $table->string('nama_obat', 150)->nullable();
                $table->string('merek')->nullable();
                $table->string('sedian_obat')->nullable();
                $table->decimal('jumlah', 10, 2)->default(0);
                $table->string('dosis')->nullable();
                $table->bigInteger('satuan_id')->unsigned()->nullable();
                $table->string('nama_satuan')->nullable();
                $table->double('harga_jual')->default(0);
                $table->bigInteger('log_stock_movement_id')->unsigned()->nullable()
                      ->comment('FK ke log_stock_movement untuk tracking stok');
                $table->string('nomor_batch', 100)->nullable();
                $table->date('expired_date')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('log_farmasi_detail_id')
                      ->references('id')
                      ->on('log_farmasi_detail')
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
        Schema::dropIfExists('log_farmasi_racikan_detail');
    }
}
