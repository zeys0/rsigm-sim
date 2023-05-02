<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogIcd10sTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_icd10', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('log_pendaftaran_id');
            $table->integer('icd10_id');
            $table->string('kode_icd10');
            $table->string('nama_icd10');
            $table->string('tipe_icd10');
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
        Schema::dropIfExists('log_icd10');
    }
}
