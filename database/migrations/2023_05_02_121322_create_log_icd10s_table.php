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
            $table->unsignedBigInteger('log_pendaftaran_id');
            $table->integer('icd10_id');
            $table->string('kode_icd10');
            $table->string('nama_icd10');
            $table->string('tipe_icd10')->default('primer')->comment('Detail tipe Primer atau Sekunder');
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
