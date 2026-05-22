<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogStockOpname extends Migration
{
    public function up()
    {
        Schema::create('log_stock_opname', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('master_obat_id');
            $table->string('nomor_batch', 100);
            $table->date('expired_date');    
            $table->string('alasan_penyesuaian', 100)->nullable()->default('stock opname'); 
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();

            $table->foreign('master_obat_id')->references('id')->on('master_obat');
            $table->foreign('created_by')->references('id')->on('users');

            $table->index(['master_obat_id', 'nomor_batch', 'expired_date'], 'idx_lso_obat_batch_expired');
        });
    }

    public function down()
    {
        Schema::dropIfExists('log_stock_opname');
    }
}