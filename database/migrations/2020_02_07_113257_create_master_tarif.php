<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMasterTarif extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'master_tarif', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('tindakan_id');
                $table->unsignedBigInteger('tarif_jenis_id');
                $table->decimal('fixed_cost', 12, 0)->default(0);
                $table->decimal('variable_cost', 12, 0)->default(0);
                $table->decimal('total_cost', 12, 0)->default(0);
                $table->decimal('laba', 12, 0)->default(0);
                $table->decimal('harga_jual', 12, 0)->default(0);
                $table->decimal('jasa_medis', 12, 0)->default(0);
                $table->decimal('tarif', 12, 0)->default(0);
                $table->decimal('tarif_pembulatan', 12, 0)->default(0);
                $table->timestamps();
                $table->softdeletes();

                // $table->foreign('tindakan_id')->references('id')->on('master_tindakan')->onDelete('cascade')->onUpdate('cascade');
                // $table->foreign('tarif_jenis_id')->references('id')->on('master_tarif_jenis')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('master_tarif');
    }
}
