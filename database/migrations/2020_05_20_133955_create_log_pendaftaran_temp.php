<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogPendaftaranTemp extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('mysql')->create(
            'log_pendaftaran_temp',
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->char('nomor_pendaftaran', 50);
                $table->bigInteger('pasien_id');
                $table->char('nomor_rm', 50);
                $table->datetime('datetime');
                $table->bigInteger('user_id');
                $table->bigInteger('instalasi_id')->nullable();
                $table->bigInteger('unit_id')->nullable();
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
        Schema::dropIfExists('log_pendaftaran_temp');
    }
}
