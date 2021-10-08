<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMasterDepartemen extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'master_departemen', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('nama', 45);
                $table->unsignedBigInteger('instalasi_id');
                $table->text('deskripsi')->nullable();
                $table->timestamps();
                $table->softdeletes();

                // $table->foreign('instalasi_id')->references('id')->on('master_instalasi')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('master_departemen');
    }
}
