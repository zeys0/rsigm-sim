<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMedicationDispenseTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('medication_dispense', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('log_satusehat_id');
            $table->bigInteger('log_farmasi_detail_id');
            $table->string('uuid');
            $table->string('status')->default('completed');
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
        Schema::dropIfExists('medication_dispense');
    }
}
