<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableLogPendaftaran extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->create(
            'log_pendaftaran',
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->char('nomor_pendaftaran', 50);
                $table->bigInteger('pasien_id')->unsigned();
                $table->char('nomor_rm', 50);
                $table->datetime('datetime');
                $table->bigInteger('user_id');
                $table->integer('instalasi_id')->nullable();
                $table->foreign('pasien_id')->references('id')->on('pasien');
                $table->timestamps();
                $table->softDeletes();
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
        Schema::connection('mysql')->dropIfExists('log_pendaftaran');
    }
}
