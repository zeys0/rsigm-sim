<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableRadiologiImage extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'radiologi_image',
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('log_radiologi_id')->unsigned();
                $table->string('image');
                $table->timestamps();
                $table->softDeletes();

                // $table->foreign('log_radiologi_id')->references('id')->on('log_radiologi');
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
        Schema::dropIfExists('radiologi_image');
    }
}
