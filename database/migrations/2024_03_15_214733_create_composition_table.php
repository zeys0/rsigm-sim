<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCompositionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('composition', function (Blueprint $table) {
            $table->string('uuid')->primary();
            $table->bigInteger('log_satusehat_id')->index();
            $table->string('status')->nullable();
            $table->string('status_text_diet')->nullable();
            $table->string('text_diet')->nullable();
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
        Schema::dropIfExists('composition');
    }
}
