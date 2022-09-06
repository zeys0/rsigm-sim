<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableBpjsKetersediaantt extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bpjs_ketersediaantt', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('kamar_type_id')->nullable();
            $table->string('kode_kelas');
            $table->string('nama_kelas');
            $table->string('kode_ruang');
            $table->string('nama_ruang');
            $table->string('kapasitas');
            $table->string('tersedia');
            $table->string('tersedia_l');
            $table->string('tersedia_p');
            $table->string('tersedia_lp');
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
        Schema::dropIfExists('bpjs_ketersediaantt');
    }
}
