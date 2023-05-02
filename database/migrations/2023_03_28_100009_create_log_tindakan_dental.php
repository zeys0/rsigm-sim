<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogTindakanDental extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_tindakan_dental', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('log_tindakan_id')->nullable();
            $table->bigInteger('tindakan_id')->nullable();
            $table->char('nama_tindakan')->nullable();
            $table->bigInteger('tarif_jenis_id')->nullable();
            $table->string('nama_tarif_jenis', 45)->nullable();
            $table->string('kode_tindakan', 45)->nullable();
            $table->decimal('fixed_cost', 12, 0)->default(0);
            $table->decimal('variable_cost', 12, 0)->default(0);
            $table->decimal('total_cost', 12, 0)->default(0);
            $table->decimal('laba', 12, 0)->default(0);
            $table->double('diskon_laba_pr', 5, 2)->default(0);
            $table->double('diskon_laba_rp')->default(0);
            $table->decimal('harga_jual', 12, 0)->default(0);
            $table->decimal('jasa_medis', 12, 0)->default(0);
            $table->double('diskon_jasa_medis_pr', 5, 2)->default(0);
            $table->double('diskon_jasa_medis_rp')->default(0);
            $table->decimal('pph_pr', 5, 2)->default(0);
            $table->decimal('pph_rp', 12, 0)->default(0);
            $table->decimal('tarif', 12, 0)->default(0);
            $table->decimal('tarif_pembulatan', 12, 0)->default(0);
            $table->decimal('jumlah', 2, 0)->default(0);
            $table->decimal('total_tarif', 12, 0)->default(0);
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
        Schema::dropIfExists('log_tindakan_dental');
    }
}
