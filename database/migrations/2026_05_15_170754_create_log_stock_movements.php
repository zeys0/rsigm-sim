<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogStockMovements extends Migration
{
    public function up()
    {
        Schema::create('log_stock_movements', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('master_obat_id');
            $table->string('nomor_batch', 100);
            $table->date('expired_date');
            $table->enum('tipe_pergerakan', [
                'pembelian',
                'penjualan',
                'penyesuaian',
                'pemusnahan'
            ]);
            $table->unsignedBigInteger('referensi_id');
            $table->string('referensi_type', 100);
            $table->integer('kuantitas');   
            $table->integer('stock_sebelumnya');
            $table->integer('stock_setelahnya');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();

            $table->foreign('master_obat_id')->references('id')->on('master_obat');
            $table->foreign('created_by')->references('id')->on('users');

            // Index untuk performa query SUM per batch
            $table->index(['master_obat_id', 'nomor_batch', 'expired_date'], 'idx_lsm_obat_batch_expired');
        });
    }

    public function down()
    {
        Schema::dropIfExists('log_stock_movements');
    }
}