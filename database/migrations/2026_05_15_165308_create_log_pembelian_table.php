<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogPembelianTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::create('log_pembelian', function (Blueprint $table) {
        $table->bigIncrements('id');
        $table->string('nomor_invoice', 100)->unique();
        $table->date('tanggal_pembelian');
        $table->date('tanggal_jatuh_tempo')->nullable();
        $table->enum('jenis_pembayaran', ['CASH', 'COD', 'JUST IN TIME', 'TEMPO']);
        $table->unsignedBigInteger('supplier_id');
        $table->decimal('total_nilai', 15, 2)->default(0);
        $table->unsignedBigInteger('created_by');
        $table->timestamps();

        $table->foreign('supplier_id')->references('id')->on('master_obat_supplier');
        $table->foreign('created_by')->references('id')->on('users');
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('log_pembelian');
    }
}

