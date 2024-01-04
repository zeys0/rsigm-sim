<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateConditionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('condition', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('log_satusehat_id');
            $table->string('uuid');
            $table->string('clinicalStatus_code');
            $table->string('clinicalStatus_display');
            $table->string('category_code');
            $table->string('category_display');
            $table->string('icd10_code');
            $table->string('icd10_display');
            $table->integer('rank');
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
        Schema::dropIfExists('condition');
    }
}
