<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMasterTarifJenis extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'master_tarif_jenis', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('nama_tarif_jenis', 45);
                $table->timestamps();
                $table->softdeletes();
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
        Schema::dropIfExists('master_tarif_jenis');
    }
}
