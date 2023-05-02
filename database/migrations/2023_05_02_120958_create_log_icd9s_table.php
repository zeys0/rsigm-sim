<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogIcd9sTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_icd9', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('log_pendaftaran_id');
            $table->integer('icd9_id');
            $table->string('kode_icd9');
            $table->string('nama_icd9');
            $table->string('tipe_icd9');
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
        Schema::dropIfExists('log_icd9');
    }
}
