<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogPeriodeApproval extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'log_periode_approval', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('log_periode_id');
                $table->string('jabatan', 200);
                $table->integer('tingkat');
                $table->bigInteger('karyawan_id');        // Belum mendapat Nomor Rekam Medis
                $table->string('keterangan', 200)->nullable();
                $table->string('status_approve', 200)->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->index('log_periode_id');
                $table->index('karyawan_id');
                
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
        Schema::dropIfExists('log_periode_approval');
    }
}
