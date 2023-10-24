<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMasterOrganisasiSatusehatTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('master_organisasi_satusehat', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nama');
            $table->string('organisasi_id');
            $table->string('kode_internal');
            $table->string('referensi_id')->nullable();
            $table->char('telepon', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('tipe');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('master_organisasi_satusehat');
    }
}
