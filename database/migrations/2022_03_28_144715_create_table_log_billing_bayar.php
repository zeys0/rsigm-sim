<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableLogBillingBayar extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_billing_bayar', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('log_pendaftaran_id')->unsigned(0);
            $table->bigInteger('log_billing_id')->unsigned(0);
            $table->bigInteger('pasien_id')->unsigned(0);
            $table->date('pembayaran_tanggal');
            $table->decimal('pembayaran_total', 12, 0)->default(0);
            $table->decimal('pembayaran_diskon', 12, 0)->default(0);
            $table->decimal('pembayaran_bersih', 12, 0)->default(0);
            $table->string('pembayaran_jenis', 10)->default('Tunai')->comment('Tunai/Debit');
            $table->string('pembayaran_debit_bank', 10)->default('Tunai')->comment('Tunai/Debit');
            $table->string('pembayaran_debit_card', 10)->default('Tunai')->comment('Tunai/Debit');
            $table->string('pembayaran_debit_transaksi', 10)->default('Tunai')->comment('Tunai/Debit');
            $table->decimal('pembayaran_debit_nominal', 12, 0)->default(0);
            $table->decimal('pembayaran_tunai', 12, 0)->default(0);
            $table->text('pembayaran_keterangan')->nullable();
            $table->text('pembayaran_status')->nullable();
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
        Schema::dropIfExists('log_billing_bayar');
    }
}
