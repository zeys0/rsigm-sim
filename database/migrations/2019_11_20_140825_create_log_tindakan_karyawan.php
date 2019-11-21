<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogTindakanKaryawan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create(
            'log_tindakan_karyawan', 
            function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('log_tindakan_id')->unsigned();
                $table->bigInteger('karyawan_id')->unsigned();
                $table->string('sebagai', 45)->default('Perawat');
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
        Schema::dropIfExists('log_tindakan_karyawan');
    }
}
