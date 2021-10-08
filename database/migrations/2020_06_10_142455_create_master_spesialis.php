<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMasterSpesialis extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'master_spesialis', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('kode', 50);     // Belum mendapat Nomor Rekam Medis
                $table->string('nama', 50);
                $table->text('keterangan')->nullabble();
                $table->timestamps();
                $table->softDeletes();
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
        Schema::dropIfExists('master_spesialis');
    }
}
