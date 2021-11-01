<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMasterRekananTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('master_rekanan', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nama', 200)->nullable();
            $table->string('alamat', 250)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('telepon', 50)->nullable();
            $table->string('status', 100)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('master_rekanan');
    }
}
