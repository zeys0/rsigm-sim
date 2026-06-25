<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMedicationRequestTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('medication_request', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('log_satusehat_id');     
            $table->unsignedBigInteger('log_resep_detail_id');  
            $table->string('uuid');                            
            $table->string('medication_uuid')->nullable();      
            $table->string('status')->default('active');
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
        Schema::dropIfExists('medication_request');
    }
}